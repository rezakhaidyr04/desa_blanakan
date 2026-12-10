<?php

namespace Tests\Feature;

use App\Mail\ReplyMessage;
use App\Models\Announcement;
use App\Models\Message;
use App\Models\PublicDocument;
use App\Models\User;
use App\Models\VillageStatistic;
use Database\Seeders\AnnouncementSeeder;
use Database\Seeders\PublicDocumentSeeder;
use Database\Seeders\VillageStatisticSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminModulesAndMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_message_reply_sends_mailable_and_saves_reply(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['is_admin' => true]);
        $msg = Message::create([
            'name' => 'Warga Pengadu',
            'email' => 'warga@example.com',
            'subject' => 'Permintaan Informasi',
            'message' => 'Kapan jadwal pelayanan desa?',
            'status' => 'unread',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.messages.reply', $msg), [
                'reply' => 'Pelayanan dibuka Senin sampai Jumat sesuai jam kerja.',
            ])
            ->assertRedirect(route('admin.messages.show', $msg))
            ->assertSessionHas('success');

        Mail::assertSent(ReplyMessage::class, function (ReplyMessage $mail) use ($msg) {
            return $mail->hasTo($msg->email) && $mail->contactMessage->id === $msg->id;
        });

        $msg->refresh();
        $this->assertSame('replied', $msg->status);
        $this->assertNotNull($msg->replied_at);
    }

    public function test_admin_announcement_crud_works_and_renders_on_public_page(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.announcements.index'))
            ->assertStatus(200);

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), [
                'kind' => 'agenda',
                'title' => 'Rapat Warga RW 01',
                'content' => 'Pembahasan keamanan lingkungan.',
                'location' => 'Balai Dusun',
                'is_pinned' => '1',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::firstOrFail();
        $this->assertSame('agenda', $announcement->kind);

        $this->get(route('pengumuman'))
            ->assertStatus(200)
            ->assertSee('Rapat Warga RW 01');

        $this->actingAs($admin)
            ->put(route('admin.announcements.update', $announcement), [
                'kind' => 'pengumuman',
                'title' => 'Pengumuman Diperbarui',
                'content' => 'Isi terbaru.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.announcements.index'));

        $this->assertSame('Pengumuman Diperbarui', $announcement->fresh()->title);

        $this->actingAs($admin)
            ->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseCount('announcements', 0);
    }

    public function test_admin_public_document_crud_works(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);

        $file = UploadedFile::fake()->create('formulir.pdf', 120, 'application/pdf');

        $this->actingAs($admin)
            ->post(route('admin.public-documents.store'), [
                'title' => 'Formulir SKTM',
                'category' => 'Formulir',
                'description' => 'Formulir permohonan SKTM.',
                'file' => $file,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.public-documents.index'));

        $doc = PublicDocument::firstOrFail();
        Storage::disk('public')->assertExists($doc->file_path);

        $this->get(route('dokumen'))
            ->assertStatus(200)
            ->assertSee('Formulir SKTM');

        $this->actingAs($admin)
            ->delete(route('admin.public-documents.destroy', $doc))
            ->assertRedirect(route('admin.public-documents.index'));

        Storage::disk('public')->assertMissing($doc->file_path);
        $this->assertDatabaseCount('public_documents', 0);
    }

    public function test_admin_village_statistic_crud_works_and_enforces_unique_key(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.village-statistics.store'), [
                'key' => 'nelayan',
                'label' => 'Nelayan Aktif',
                'value' => '1.450',
                'unit' => '+',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.village-statistics.index'));

        $this->actingAs($admin)
            ->post(route('admin.village-statistics.store'), [
                'key' => 'nelayan',
                'label' => 'Duplikat',
                'value' => '999',
            ])
            ->assertSessionHasErrors('key');

        $stat = VillageStatistic::firstOrFail();

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Nelayan Aktif')
            ->assertSee('1.450+');

        $this->actingAs($admin)
            ->delete(route('admin.village-statistics.destroy', $stat))
            ->assertRedirect(route('admin.village-statistics.index'));

        $this->assertDatabaseCount('village_statistics', 0);
    }

    public function test_new_seeders_run_idempotently_and_render_public_pages(): void
    {
        Storage::fake('public');

        $this->seed(AnnouncementSeeder::class);
        $this->seed(PublicDocumentSeeder::class);
        $this->seed(VillageStatisticSeeder::class);

        // Run again to verify idempotency
        $this->seed(AnnouncementSeeder::class);
        $this->seed(PublicDocumentSeeder::class);
        $this->seed(VillageStatisticSeeder::class);

        $this->assertGreaterThanOrEqual(4, Announcement::count());
        $this->assertGreaterThanOrEqual(3, PublicDocument::count());
        $this->assertSame(4, VillageStatistic::count());

        $this->get(route('pengumuman'))->assertStatus(200);
        $this->get(route('dokumen'))->assertStatus(200);
        $this->get(route('home'))->assertStatus(200);
    }
}
