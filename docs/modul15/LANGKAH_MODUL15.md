# Modul 15 — UAT, keamanan, deployment, demo

Prasyarat: Modul 14 sudah terpasang dan berjalan; akun admin & pembaca ada (DB data awal BK001/BK002).

## 1. Tambah tes
    Copy-Item -Recurse -Force "..\praktikum-web-kode-13-15\modul15\tests" "."
    php artisan test --filter=AksesBukuTest
    php artisan test
Hasil benar: semua tes PASS (screenshot terminal).
Catatan: tes memakai database terpisah/in-memory dari konfigurasi phpunit, jadi data & akunmu tidak terhapus.
`TambahanBukuTest.php` bersifat opsional (di luar modul); hapus jika tidak diperlukan.

## 2. UAT manual
Isi `UAT_MATRIKS.md` (kolom Aktual, Bukti, Lulus/Gagal) dengan hasil dan screenshot sendiri.

## 3. Uji CSRF manual
Login admin -> /buku/create -> F12 -> Elements -> hapus input hidden `_token` -> Simpan.
Catat respons ditolak (biasanya 419) tanpa mengasumsikan nomor status.

## 4. Satu siklus perbaikan
Catat satu temuan (mis. dari uji input tidak valid), perbaiki, jalankan ulang tes + UAT, commit.
    git add .
    git commit -m "UAT dan uji akses Modul 15"

## 5. Deployment
Ikuti `CHECKLIST_DEPLOYMENT.md`. Tanpa hosting: jalankan lokal dan tulis "belum dideploy".

## 6. Urutan demo
Login pembaca -> cari Laravel -> BK002 tanpa aksi -> coba /buku/create (403) -> logout -> login admin -> tambah/ubah/hapus BK003 -> tunjukkan hasil tes, commit (`git log --oneline`), dan lokasi aplikasi.
