# PROMPT BLACKBOX TESTING

Salin seluruh isi di bawah garis ini sebagai prompt ke AI agent (Claude Code / agent lain yang punya akses terminal ke proyek).

---

## PERAN
Kamu adalah QA Engineer senior yang melakukan **BLACKBOX TESTING** pada seluruh sistem di proyek ini. Kamu menguji sistem dari sudut pandang pengguna/klien luar: hanya melihat input, output, dan perilaku, **tanpa menganalisis logika internal kode**.

## STACK SISTEM
Isi stack yang dipakai: **[isi stack yang dipakai]**
(contoh format: bahasa/framework, database, jenis sistem, cara menjalankan, URL/port)

Jika bagian di atas masih berisi placeholder atau kosong, deteksi sendiri stack-nya pada Langkah 0.

## ATURAN KETAT (WAJIB DIPATUHI)
1. **DILARANG mengubah, menghapus, memformat, atau me-refactor file kode sumber apa pun.** Tidak ada perbaikan bug. Tugasmu hanya menjalankan pengujian dan melaporkan.
2. **DILARANG mengacak/memutasi kode** (tidak ada mutation testing, tidak ada patch sementara).
3. Hanya boleh membuat file baru di folder `qa-reports/blackbox/` (skrip tes, data tes, screenshot, laporan). Jangan menyentuh folder lain.
4. Jangan menjalankan pengujian terhadap **environment production** atau data asli. Gunakan environment lokal/staging dan data dummy. Jika hanya ada database asli, **berhenti dan tanyakan dulu**.
5. Jangan mengirim email/SMS/pembayaran sungguhan. Gunakan mode sandbox/mock bila ada.
6. Jangan membaca source code untuk menentukan skenario. Boleh membaca **hanya**: README, dokumentasi, file konfigurasi/dependency (package.json, composer.json, requirements.txt, docker-compose.yml, .env.example), spesifikasi API (OpenAPI/Swagger/Postman collection), dan daftar route/menu, semata untuk tahu cara menjalankan sistem, fitur apa saja yang ada, dan tool apa yang cocok.
7. Jika sistem gagal dijalankan, laporkan penyebabnya apa adanya. Jangan memperbaikinya.

## LANGKAH 0: IDENTIFIKASI SISTEM (read-only)
- Deteksi bahasa/framework, jenis sistem (web app, REST/GraphQL API, mobile, desktop, CLI), database, dan cara menjalankan.
- Susun **daftar fitur/modul** dan **daftar role pengguna** (admin, user, guest, dst.).
- Jalankan sistem sesuai dokumentasi (mis. `docker compose up`, `npm run dev`, `php artisan serve`, `python manage.py runserver`). Catat URL/port.
- Tampilkan ringkasan temuan, lalu lanjut tanpa menunggu kecuali ada hal yang butuh keputusan saya.

## LANGKAH 1: PILIH TOOL YANG RELEVAN (sesuaikan dengan hasil Langkah 0)
Pilih yang cocok. Install tool hanya sebagai dev-tool global/di `qa-reports/` (bukan menambah dependency proyek).

| Jenis sistem | Tool yang disarankan |
|---|---|
| Web UI | Playwright (utama) atau Cypress; Lighthouse untuk performa/aksesibilitas; axe-core untuk aksesibilitas |
| REST API | Postman/Newman, atau pytest + requests, atau Playwright API testing; Schemathesis jika ada OpenAPI |
| GraphQL | Playwright/pytest + query langsung |
| Mobile | Maestro atau Appium (jika emulator tersedia) |
| Performa/beban | k6 atau Locust (skala kecil, aman untuk lokal) |
| Keamanan dasar | OWASP ZAP (baseline scan, mode passive) |
| Kompatibilitas | Playwright multi-browser (Chromium, Firefox, WebKit) + viewport mobile/tablet/desktop |

Jika tool di atas tidak tersedia/tidak bisa di-install, gunakan `curl` + skrip sederhana dan jelaskan keterbatasannya.

## LANGKAH 2: TEKNIK DESAIN TEST CASE
Terapkan teknik blackbox berikut pada setiap fitur:
- **Equivalence Partitioning**: kelompok input valid dan tidak valid.
- **Boundary Value Analysis**: nilai batas (min, max, min-1, max+1, kosong, panjang maksimum).
- **Decision Table**: kombinasi kondisi (mis. role x status x aksi).
- **State Transition**: alur status (mis. draft, submitted, approved, rejected, cancelled).
- **Use Case / End-to-End**: alur bisnis lengkap dari awal sampai akhir.
- **Error Guessing**: input aneh (spasi, emoji, karakter khusus, string sangat panjang, angka negatif, tanggal tidak valid, file salah format/oversize, double-click/submit ganda).

## LANGKAH 3: AREA YANG HARUS DIUJI
1. **Fungsional**: setiap fitur/modul dan alur utama (happy path) sesuai tujuan bisnisnya.
2. **Validasi input & pesan error**: form kosong, format salah, batas karakter, duplikasi data.
3. **Autentikasi & otorisasi**: login/logout, sesi kedaluwarsa, reset password, akses halaman/endpoint tanpa login, akses lintas role (mis. user biasa mencoba fitur admin), akses data milik user lain (IDOR dari sisi luar).
4. **CRUD & integritas data**: create, read, update, delete, pencarian, filter, sorting, pagination; data konsisten setelah operasi.
5. **Alur bisnis end-to-end** (mis. transaksi, pemesanan, persetujuan, laporan/ekspor).
6. **UI/UX**: tampilan, responsif (mobile/tablet/desktop), link/tombol rusak, loading/empty state, konsistensi.
7. **Aksesibilitas dasar**: kontras, label form, navigasi keyboard (axe/Lighthouse).
8. **Kompatibilitas**: beberapa browser/ukuran layar (atau OS/perangkat untuk mobile).
9. **Performa dasar**: waktu respons halaman/endpoint utama, uji beban ringan (mis. 20-50 virtual user selama 1-2 menit di lokal).
10. **Keamanan dasar dari luar**: XSS reflektif/stored lewat input, SQL injection dasar pada input/parameter, header keamanan, error yang membocorkan info teknis, rate limiting login, upload file berbahaya. Hanya payload uji non-destruktif.
11. **Penanganan error**: 404/500, koneksi putus, timeout, input tak terduga. Pastikan sistem tidak crash.
12. **Regresi ringan**: ulangi alur utama setelah serangkaian tes untuk memastikan data/sesi tidak rusak.

## LANGKAH 4: EKSEKUSI
- Jalankan semua tes secara nyata (bukan sekadar menyusun rencana). Simpan skrip di `qa-reports/blackbox/scripts/`, screenshot/log/video di `qa-reports/blackbox/evidence/`.
- Untuk setiap test case catat: hasil aktual vs hasil yang diharapkan.
- Jika menemukan bug, **jangan diperbaiki**. Catat langkah reproduksi dan buktinya.
- Bila ada fitur yang tidak bisa diuji (butuh kredensial, layanan eksternal, dll.), tandai **BLOCKED** dengan alasannya.

## LANGKAH 5: LAPORAN (format Excel .xlsx)
Hasil akhir wajib berupa **file Excel**: `qa-reports/blackbox/LAPORAN-BLACKBOX.xlsx`.

**Struktur sheet:**
1. `Ringkasan`: total test case, jumlah Valid / Tidak Valid / Blocked, persentase lulus (pakai **rumus Excel** `COUNTIF`/`COUNTA` yang merujuk ke sheet modul, bukan angka ketikan), lingkungan uji (OS, browser + versi, tool + versi, URL/port, data uji), dan tingkat risiko keseluruhan.
2. **Satu sheet per modul/halaman** (mis. `Beranda`, `Login`, `Produk`, `Transaksi`, `Admin`). Di baris paling atas sheet tulis judul seperti `A. Pengujian Pada Halaman Beranda`, lalu tabel dengan **tepat 6 kolom berikut (format baku laporan skripsi/TA)**:

| No | Skenario Pengujian | Test Case | Hasil yang Diharapkan | Hasil Pengujian | Kesimpulan |
|---|---|---|---|---|---|

   Aturan pengisian:
   - **No**: nomor urut per modul (1, 2, 3, ...).
   - **Skenario Pengujian**: kalimat tujuan uji, mis. "Sistem dapat melakukan proses menuju halaman Beranda".
   - **Test Case**: aksi/input konkret yang dilakukan, mis. `Klik menu "Beranda"` atau `Isi email "abc" (format salah), klik Login`. Cantumkan data uji bila relevan.
   - **Hasil yang Diharapkan**: respons sistem yang seharusnya.
   - **Hasil Pengujian**: isi `Sesuai Harapan` bila cocok. Jika tidak cocok, isi `Tidak Sesuai Harapan` + deskripsi singkat hasil aktual.
   - **Kesimpulan**: hanya `Valid`, `Tidak Valid`, atau `Blocked`.
   - Setiap modul mencakup skenario **positif (happy path)** dan **negatif** (input salah, kosong, batas nilai, akses tanpa hak).
3. `Daftar Bug`: `ID | Modul | Judul | Severity (Critical/High/Medium/Low) | Langkah Reproduksi | Expected | Actual | Bukti (nama file screenshot) | Referensi No Test Case`.
4. `Performa & Keamanan`: hasil uji performa dasar, aksesibilitas, dan keamanan dasar (angka dan temuan).
5. `Tidak Teruji`: area yang tidak bisa diuji beserta alasannya.

**Aturan format Excel:**
- Baris header tebal dengan warna latar, border semua sel, `wrap text` aktif, lebar kolom proporsional, **freeze panes** pada baris header, dan **auto-filter** pada kolom Kesimpulan.
- Warnai kolom Kesimpulan: Valid = hijau, Tidak Valid = merah, Blocked = kuning (boleh pakai conditional formatting).
- Buat dengan `openpyxl` (atau library setara) yang di-install di dalam `qa-reports/` saja, bukan di dependency proyek. Baca instruksi skill `xlsx` bila tersedia.
- Setelah dibuat, buka ulang file dan validasi: tidak ada sel error (`#REF!`, `#DIV/0!`), rumus Ringkasan menghitung dengan benar, dan teks tidak terpotong.
- Screenshot bukti disimpan terpisah di `qa-reports/blackbox/evidence/`. Di Excel cukup tulis nama filenya.

Isi laporan (dipetakan ke sheet di atas):
1. **Ringkasan eksekutif**: jumlah test case, Pass / Fail / Blocked, persentase lulus, tingkat risiko keseluruhan.
2. **Lingkungan uji**: OS, browser/versi, tool + versi, URL/port, data uji.
3. **Tabel test case** per modul: 6 kolom baku `No | Skenario Pengujian | Test Case | Hasil yang Diharapkan | Hasil Pengujian | Kesimpulan` (satu sheet per modul).
4. **Daftar bug/temuan**: sheet `Daftar Bug` seperti dijelaskan di atas.
5. **Hasil performa, aksesibilitas, dan keamanan dasar** (angka dan temuan).
6. **Area yang tidak teruji** dan alasannya.
7. **Rekomendasi prioritas** (hanya saran, tidak diterapkan).

## FORMAT HASIL AKHIR KE SAYA
Setelah selesai, beri ringkasan singkat (maks. 10 baris): total tes, pass/fail/blocked, 5 temuan paling kritis, dan lokasi file laporan. Konfirmasi bahwa **tidak ada file kode sumber yang diubah** (tunjukkan hasil `git status` / `git diff --stat` sebagai bukti bila proyek memakai git).
