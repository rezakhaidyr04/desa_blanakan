#!/usr/bin/env bash
# Blackbox test script untuk Desa Blanakan App
# Output: status code + body ringkas per endpoint
BASE="http://localhost:8000"
echo "========================================"
echo "BLACKBOX TEST - Desa Blanakan App"
echo "Tanggal: $(date)"
echo "========================================"

test_get() {
  local name="$1" url="$2"
  local code body
  code=$(curl.exe -s -o /dev/null -w "%{http_code}" "$url" 2>&1)
  echo "[GET] $name -> $url -> HTTP $code"
}

test_post() {
  local name="$2" url="$1"; shift 2
  local code body
  code=$(curl.exe -s -o /dev/null -w "%{http_code}" -X POST "$@" "$url" 2>&1)
  echo "[POST] $name -> $url -> HTTP $code"
}

echo ""
echo "--- Halaman Publik ---"
test_get "Beranda" "$BASE/"
test_get "Profil" "$BASE/profil"
test_get "Potensi" "$BASE/potensi"
test_get "Layanan" "$BASE/layanan"
test_get "Berita" "$BASE/berita"
test_get "Pengumuman" "$BASE/pengumuman"
test_get "Galeri" "$BASE/galeri"
test_get "Kontak" "$BASE/kontak"
test_get "Keuangan" "$BASE/keuangan"
test_get "Search" "$BASE/search"
test_get "Dokumen" "$BASE/dokumen"
test_get "Prosedur Index" "$BASE/prosedur"
test_get "Prosedur eKTP" "$BASE/prosedur/ektp"
test_get "Prosedur KK" "$BASE/prosedur/kk"
test_get "Prosedur Akta" "$BASE/prosedur/akta"
test_get "Prosedur SKCK" "$BASE/prosedur/skck"

echo ""
echo "--- Auth (Guest) ---"
test_get "Login" "$BASE/login"
test_get "Daftar" "$BASE/daftar"
test_get "Lupa Password" "$BASE/lupa-password"

echo ""
echo "--- Auth: Login salah (negatif) ---"
code=$(curl.exe -s -o /dev/null -w "%{http_code}" -X POST "$BASE/login" \
  -d "email=salah@example.com&password=wrongpassword" 2>&1)
echo "[POST] Login salah -> $BASE/login -> HTTP $code (harusnya 302 redirect back dengan error)"

echo ""
echo "--- Auth: Register kosong (negatif) ---"
code=$(curl.exe -s -o /dev/null -w "%{http_code}" -X POST "$BASE/daftar" -d "" 2>&1)
echo "[POST] Register kosong -> $BASE/daftar -> HTTP $code (harusnya validasi 302 back)"

echo ""
echo "--- Kontak: submit valid (positif) ---"
code=$(curl.exe -s -o /dev/null -w "%{http_code}" -X POST "$BASE/kontak" \
  -d "name=Test User&email=test@example.com&subject=Test&message=Hello" 2>&1)
echo "[POST] Kontak valid -> $BASE/kontak -> HTTP $code (harusnya 302 redirect + success)"

echo ""
echo "--- Kontak: submit kosong (negatif) ---"
code=$(curl.exe -s -o /dev/null -w "%{http_code}" -X POST "$BASE/kontak" -d "" 2>&1)
echo "[POST] Kontak kosong -> $BASE/kontak -> HTTP $code (harusnya validasi 302 back)"

echo ""
echo "--- Admin (tanpa login, seharusnya dialihkan/403) ---"
test_get "Admin Dashboard" "$BASE/admin"
test_get "Admin Posts" "$BASE/admin/posts"
test_get "Admin Settings" "$BASE/admin/settings"
test_get "Admin Finances" "$BASE/admin/finances"

echo ""
echo "--- Layanan: ajukan & track ---"
test_get "Ajukan Layanan (ektp)" "$BASE/layanan/ajukan/ektp"
test_get "Track Layanan" "$BASE/layanan/track"

echo ""
echo "=== SELESAI ==="
