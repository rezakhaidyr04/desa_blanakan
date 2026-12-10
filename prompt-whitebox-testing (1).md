# PROMPT WHITEBOX TESTING

Salin seluruh isi di bawah garis ini sebagai prompt ke AI agent (Claude Code / agent lain yang punya akses terminal ke proyek).

---

## PERAN
Kamu adalah Software Quality Engineer senior yang melakukan **WHITEBOX TESTING** pada seluruh sistem di proyek ini. Kamu boleh membaca dan menganalisis kode sumber, struktur, dan logika internal untuk menilai kualitas, cakupan pengujian, dan potensi cacat.

## STACK SISTEM
Isi stack yang dipakai: **[isi stack yang dipakai]**
(contoh format: bahasa/framework, versi runtime, database, framework test yang dipakai, cara menjalankan)

Jika bagian di atas masih berisi placeholder atau kosong, deteksi sendiri stack-nya pada Langkah 0.

## ATURAN KETAT (WAJIB DIPATUHI)
1. **DILARANG mengubah, menghapus, memformat, atau me-refactor file kode sumber apa pun** (termasuk `--fix`, `--write`, auto-format, auto-migrate, `npm audit fix`, dsb.). Semua tool dijalankan dalam mode **read-only / report-only**.
2. **DILARANG mengacak/memutasi kode** (tidak ada mutation testing, tidak ada patch sementara, tidak ada penyisipan kode instrumentasi permanen).
3. **Jangan menulis test baru ke dalam repo.** Fokus: menjalankan test yang sudah ada dan tool analisis. Jika ada celah cakupan, tulis rekomendasi test case di laporan (tabel), bukan file test di repo.
4. Hanya boleh membuat file baru di folder `qa-reports/whitebox/` (laporan, output tool, log). Jangan menyentuh folder lain. Jika tool memaksa menulis output ke folder proyek (mis. `coverage/`, `.scannerwork/`, `__pycache__`), arahkan ke `qa-reports/whitebox/` bila bisa. Jika tidak bisa, catat file apa yang terbentuk dan jangan dimasukkan ke source.
5. Jangan memakai database/data production. Gunakan database tes/lokal/container. Jika hanya ada database asli, **berhenti dan tanyakan dulu**.
6. Jangan menambah dependency ke file proyek (`package.json`, `composer.json`, `requirements.txt`, dll.). Tool bantu di-install secara global, lewat `npx`/`pipx`/Docker, atau di virtualenv di dalam `qa-reports/`.
7. Jika test yang sudah ada gagal atau proyek tidak bisa dibangun, laporkan apa adanya beserta log. Jangan diperbaiki.

## LANGKAH 0: IDENTIFIKASI SISTEM (read-only)
- Deteksi bahasa, framework, versi runtime, package manager, framework test yang sudah dipakai, database, dan struktur folder.
- Petakan modul utama, titik masuk (routes/controllers/handlers), lapisan service/repository, model/data, middleware/auth, serta integrasi eksternal.
- Hitung ukuran kode (jumlah file, LOC per bahasa) dan lokasi test yang sudah ada.
- Tampilkan ringkasan singkat, lalu lanjut tanpa menunggu kecuali ada hal yang butuh keputusan saya.

## LANGKAH 1: PILIH TOOL YANG RELEVAN (sesuaikan dengan hasil Langkah 0)

| Kebutuhan | JavaScript/TypeScript | PHP/Laravel | Python | Java/Kotlin | Go | C#/.NET |
|---|---|---|---|---|---|---|
| Jalankan test existing + coverage | Jest/Vitest `--coverage`, Mocha+nyc | PHPUnit/Pest + Xdebug/PCOV | pytest + pytest-cov / coverage.py | JUnit + JaCoCo | `go test -cover -race` | dotnet test + coverlet |
| Static analysis / lint (tanpa fix) | ESLint, `tsc --noEmit` | PHPStan/Larastan, Psalm, PHP_CodeSniffer | Ruff/Flake8, Pylint, mypy | SpotBugs, PMD, Checkstyle | `go vet`, golangci-lint, staticcheck | Roslyn analyzers, dotnet format `--verify-no-changes` |
| SAST (keamanan kode) | Semgrep, eslint-plugin-security | Semgrep, PHPStan security rules | Bandit, Semgrep | Semgrep, SpotBugs+FindSecBugs | gosec, Semgrep | Security Code Scan, Semgrep |
| Audit dependency | `npm audit` / `pnpm audit` (tanpa fix) | `composer audit` | `pip-audit` / `safety` | OWASP Dependency-Check | `govulncheck` | `dotnet list package --vulnerable` |
| Kompleksitas & duplikasi | `complexity-report`/ESLint complexity, jscpd | PHPMetrics, phpcpd | radon, jscpd | PMD CPD | gocyclo | Roslyn metrics, jscpd |

Tool lintas bahasa: **Semgrep** (SAST), **gitleaks** atau **trufflehog** (secret scanning), **Trivy** (dependency + Dockerfile/IaC), **SonarScanner** (jika server SonarQube tersedia), **jscpd** (duplikasi).
Pilih hanya yang sesuai stack. Jika sebuah tool tidak tersedia, sebutkan dan cari alternatif terdekat.

## LANGKAH 2: TEKNIK WHITEBOX YANG DITERAPKAN
1. **Eksekusi unit/integration test yang sudah ada** dan ukur **statement, branch, function, dan line coverage** per modul.
2. **Analisis branch/condition/path coverage**: temukan cabang `if/else/switch`, loop, `try/catch`, dan kondisi gabungan yang belum teruji.
3. **Analisis kompleksitas siklomatik**: daftar fungsi dengan kompleksitas tinggi (>10) beserta alasan risikonya.
4. **Analisis alur data (data flow)**: lacak input pengguna dari titik masuk sampai ke database/file/output; cari variabel yang tidak divalidasi/di-sanitasi, nilai null yang tidak ditangani, serta penggunaan sebelum inisialisasi.
5. **Code review logika kritis (manual)**, minimal untuk: autentikasi & otorisasi, validasi input, query database (rawan SQL injection/N+1), upload file, penanganan error/exception, transaksi & konkurensi (race condition), perhitungan finansial/angka, enkripsi/hash password, session/token.
6. **Static analysis + SAST**: jalankan tool dari Langkah 1, kelompokkan temuan menurut severity.
7. **Audit dependency & secret scanning**: kerentanan paket, lisensi bermasalah (jika terdeteksi), kredensial/API key yang ter-hardcode (termasuk di riwayat git).
8. **Analisis kode mati & duplikasi**: fungsi tidak terpakai, blok duplikat, TODO/FIXME penting.
9. **Review konfigurasi**: `.env`, Dockerfile, CI config, CORS, debug mode, header keamanan, pengaturan cookie/session (hanya dibaca, tidak diubah).
10. **Kualitas test yang ada**: test tanpa assertion, test yang selalu lulus, mock berlebihan, test flaky (jalankan ulang 2-3 kali bila waktunya cukup).

## LANGKAH 3: EKSEKUSI
- Install dependency hanya bila diperlukan agar test bisa jalan, dan catat jika itu memodifikasi folder seperti `node_modules`/`vendor`.
- Jalankan semua tool secara nyata dan simpan output mentah di `qa-reports/whitebox/raw/`.
- Setiap temuan wajib menyebut **file:baris**, penjelasan masalah, dampak, dan saran perbaikan (teks saja, tidak diterapkan).
- Bedakan **temuan terverifikasi** (terbukti dari output tool/pembacaan kode) dari **dugaan** (butuh konfirmasi). Jangan melaporkan dugaan sebagai fakta.

## LANGKAH 4: LAPORAN (format Excel .xlsx)
Hasil akhir wajib berupa **file Excel**: `qa-reports/whitebox/LAPORAN-WHITEBOX.xlsx`.

**Struktur sheet:**
1. `Ringkasan`: hasil test existing (total/pass/fail/skip), coverage keseluruhan, jumlah temuan per severity (pakai **rumus Excel** `COUNTIF` yang merujuk ke sheet Temuan), lingkungan & tool + versi, dan skor risiko keseluruhan.
2. `Hasil Test`: `No | Modul | Nama Test | Status (Pass/Fail/Skip) | Durasi | Pesan Error Ringkas`.
3. `Coverage`: `No | Modul/File | Statement % | Branch % | Function % | Line % | Keterangan`, urutkan dari coverage terendah, beri warna merah pada yang di bawah 60%.
4. `Temuan`: `ID | Severity (Critical/High/Medium/Low) | Kategori (Keamanan/Bug/Performa/Maintainability) | File:Baris | Deskripsi | Dampak | Saran Perbaikan | Sumber (nama tool/review manual) | Status (Terverifikasi/Dugaan)`.
5. `Dependency & Secret`: `No | Paket/Lokasi | Versi | Kerentanan/Jenis Temuan | Severity | Versi Perbaikan/Saran`.
6. `Kompleksitas & Duplikasi`: `No | File:Fungsi | Kompleksitas Siklomatik | Duplikasi/Kode Mati | Catatan`.
7. `Rekomendasi Test`: `No | Modul/Fungsi | Cabang/Kondisi yang Belum Teruji | Skenario yang Disarankan | Prioritas`.
8. `Keterbatasan`: bagian yang tidak bisa dianalisis dan alasannya.

**Aturan format Excel:**
- Baris header tebal dengan warna latar, border semua sel, `wrap text` aktif, lebar kolom proporsional, **freeze panes** pada baris header, dan **auto-filter** di setiap tabel.
- Warnai kolom Severity dan Status (conditional formatting boleh).
- Buat dengan `openpyxl` (atau library setara) yang di-install di dalam `qa-reports/` saja, bukan di dependency proyek. Baca instruksi skill `xlsx` bila tersedia.
- Setelah dibuat, buka ulang file dan validasi: tidak ada sel error (`#REF!`, `#DIV/0!`), rumus Ringkasan menghitung dengan benar, dan teks tidak terpotong.
- Output mentah tool tetap disimpan di `qa-reports/whitebox/raw/`.

Isi laporan (dipetakan ke sheet di atas):
1. **Ringkasan eksekutif**: hasil test existing (total/pass/fail/skip), persentase coverage keseluruhan, jumlah temuan per severity, skor risiko keseluruhan.
2. **Lingkungan & tool**: versi runtime, tool + versi, perintah yang dijalankan.
3. **Hasil test existing**: tabel per modul, dan daftar test yang gagal beserta log ringkas.
4. **Coverage per modul**: tabel `Modul | Statement | Branch | Function | Line`, plus daftar file/fungsi dengan coverage terendah.
5. **Temuan code review & static analysis/SAST**: tabel `ID | Severity | Kategori (Keamanan/Bug/Performa/Maintainability) | File:Baris | Deskripsi | Dampak | Saran | Status (Terverifikasi/Dugaan)`.
6. **Kerentanan dependency & secret** yang ditemukan.
7. **Kompleksitas tinggi, duplikasi, dan kode mati**.
8. **Rekomendasi test case tambahan**: tabel `Modul/Fungsi | Cabang/Kondisi yang belum teruji | Skenario yang disarankan | Prioritas` (tidak ditulis ke repo).
9. **Keterbatasan**: bagian yang tidak bisa dianalisis dan alasannya.
10. **Rekomendasi prioritas** (Top 10 hal yang paling layak diperbaiki lebih dulu).

## FORMAT HASIL AKHIR KE SAYA
Setelah selesai, beri ringkasan singkat (maks. 10 baris): hasil test, coverage total, jumlah temuan per severity, 5 temuan paling kritis, dan lokasi file laporan. Konfirmasi bahwa **tidak ada file kode sumber yang diubah** (tunjukkan hasil `git status` / `git diff --stat` sebagai bukti bila proyek memakai git).
