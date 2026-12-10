<?php

namespace Tests\Feature;

use App\Models\Finance;
use App\Models\Post;
use App\Models\PublicDocument;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class SecurityAndRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_surat_pengantar_and_sktm_and_dynamic_service_can_be_submitted(): void
    {
        Storage::fake('local');

        $dynamicService = Service::create([
            'name' => 'Surat Keterangan Domisili',
            'slug' => 'surat-keterangan-domisili',
            'icon' => 'document',
            'description' => 'Layanan domisili',
            'requirements' => "1. KTP\n2. KK",
            'is_active' => true,
        ]);

        foreach (['surat-pengantar', 'sktm', $dynamicService->slug] as $idx => $type) {
            $slug = $type === 'surat-pengantar' ? 'surat-pengantar'
                : ($type === 'sktm' ? 'surat-keterangan-tidak-mampu' : $dynamicService->slug);

            $this->get(route('layanan.ajukan', $slug))->assertStatus(200);

            $response = $this->post(route('layanan.store'), [
                'service_type' => $type,
                'name' => 'Warga ' . $idx,
                'nik' => '321300000000000' . $idx,
                'phone' => '08123456789' . $idx,
                'address' => 'Jl. Raya Blanakan No. ' . ($idx + 10),
                'documents' => [
                    UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
                ],
            ]);

            $response->assertRedirect();
            $this->get($response->headers->get('Location'))->assertStatus(200);
        }

        $created = ServiceRequest::firstOrFail();
        $path = $created->documents[0]['path'];
        Storage::disk('local')->assertExists($path);
        $this->assertFalse(Storage::disk('public')->exists($path));
    }

    public function test_layanan_success_requires_valid_signature(): void
    {
        $sr = ServiceRequest::create([
            'service_type' => 'ektp',
            'name' => 'Budi Santoso',
            'nik' => '3213012345678901',
            'phone' => '081234567890',
            'address' => 'Dusun Krajan RT 01 RW 02 Blanakan',
            'status' => 'processing',
        ]);

        $this->get('/layanan/sukses/' . $sr->id)->assertStatus(403);

        $signedUrl = URL::temporarySignedRoute('layanan.success', now()->addMinutes(10), [
            'serviceRequest' => $sr->id,
        ]);

        $this->get($signedUrl)->assertStatus(200)->assertSee('Budi Santoso');
    }

    public function test_check_status_requires_matching_phone_last4_and_masks_contact_info(): void
    {
        ServiceRequest::create([
            'service_type' => 'kk',
            'name' => 'Siti Aminah',
            'nik' => '3213012345678902',
            'phone' => '081234567890',
            'email' => 'siti.aminah@example.com',
            'address' => 'Jl. Nelayan No. 5 Blanakan',
            'status' => 'processing',
        ]);

        $wrong = $this->post(route('layanan.check-status'), [
            'nik' => '3213012345678902',
            'phone_last4' => '9999',
        ]);

        $wrong->assertStatus(200)->assertSee('Tidak Ada Pengajuan');

        $right = $this->post(route('layanan.check-status'), [
            'nik' => '3213012345678902',
            'phone_last4' => '7890',
        ]);

        $right->assertStatus(200)
            ->assertSee('Siti Aminah')
            ->assertDontSee('081234567890')
            ->assertDontSee('siti.aminah@example.com');
    }

    public function test_admin_can_download_private_service_request_document_and_guest_cannot(): void
    {
        Storage::fake('local');
        $path = UploadedFile::fake()->image('kk.jpg')->store('service-requests', 'local');

        $sr = ServiceRequest::create([
            'service_type' => 'kk',
            'name' => 'Ahmad',
            'nik' => '3213012345678903',
            'phone' => '081234567891',
            'address' => 'Dusun Muara RT 02 RW 01 Blanakan',
            'documents' => [['name' => 'kk.jpg', 'path' => $path]],
            'status' => 'processing',
        ]);

        $this->get(route('admin.service-requests.document', [$sr, 0]))
            ->assertRedirect(route('login'));

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)
            ->get(route('admin.service-requests.document', [$sr, 0]))
            ->assertStatus(200);
    }

    public function test_inactive_public_document_cannot_be_downloaded(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->create('formulir.pdf', 50, 'application/pdf')->store('documents', 'public');

        $doc = PublicDocument::create([
            'title' => 'Dokumen Rahasia',
            'slug' => 'dokumen-rahasia',
            'file_path' => $path,
            'is_active' => false,
        ]);

        $this->get(route('dokumen.download', $doc))->assertStatus(404);

        $doc->update(['is_active' => true]);
        $this->get(route('dokumen.download', $doc))->assertStatus(200);
    }

    public function test_admin_setting_validates_image_upload_and_preserves_other_group_booleans(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);

        Setting::create(['key' => 'logo', 'value' => null, 'type' => 'image', 'group' => 'general']);
        Setting::create(['key' => 'maintenance_mode', 'value' => '1', 'type' => 'boolean', 'group' => 'system']);

        $badFile = UploadedFile::fake()->create('evil.html', 10, 'text/html');
        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'settings' => ['logo' => $badFile],
            ])
            ->assertSessionHasErrors('settings.logo');

        $goodImage = UploadedFile::fake()->image('logo.png');
        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'settings' => ['logo' => $goodImage],
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('1', Setting::where('key', 'maintenance_mode')->value('value'));
    }

    public function test_finance_preserves_zero_realization_and_post_without_published_at_renders(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.finances.store'), [
                'year' => 2025,
                'type' => 'belanja',
                'category' => 'Pembangunan',
                'item' => 'Perbaikan Jalan',
                'budget' => 1000000,
                'realization' => 0,
                'order' => 1,
                'is_active' => 1,
            ])
            ->assertSessionHasNoErrors();

        $finance = Finance::firstOrFail();
        $this->assertSame(0, $finance->realization);

        $this->get(route('keuangan', ['year' => 2025]))
            ->assertStatus(200)
            ->assertSee('Realisasi: Rp 0');

        Post::create([
            'title' => 'Berita Tanpa Tanggal Publikasi',
            'slug' => 'berita-tanpa-tanggal',
            'excerpt' => 'Ringkasan berita',
            'body' => 'Isi berita lengkap',
            'category' => 'Pengumuman',
            'published_at' => null,
            'author' => 'Admin',
        ]);

        $this->get(route('berita'))->assertStatus(200)->assertSee('Berita Tanpa Tanggal Publikasi');
    }
}
