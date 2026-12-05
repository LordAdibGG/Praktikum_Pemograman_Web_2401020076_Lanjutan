# Checklist Deployment Aman (Modul 15)

| Tahap | Tindakan | Selesai |
|---|---|---|
| Sebelum unggah | Commit kode, backup DB, catat versi PHP/Composer | [ ] |
| Konfigurasi | `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` sesuai; `.env` privat | [ ] |
| Server | Document root = `public`; `storage` dan `bootstrap/cache` bisa ditulis | [ ] |
| Rilis | `composer install --no-dev --optimize-autoloader`; `php artisan migrate --force` (setelah backup/izin); `php artisan optimize` | [ ] |
| Verifikasi | Buka /login dan /buku; uji admin/pembaca, filter, logout | [ ] |

Aturan:
- JANGAN membuat APP_KEY baru pada aplikasi produksi yang sudah dipakai.
- JANGAN migrasi di DB bersama tanpa backup + izin pengelola.
- JANGAN memasukkan .env / APP_KEY / password ke laporan atau repository.
- Tanpa hosting: demo lokal `php artisan serve`, tulis "belum dideploy" secara jujur.
  (`php artisan serve` hanya server development, bukan untuk produksi.)

Contoh bagian `.env` produksi (tanpa rahasia — isi sendiri di server):
    APP_ENV=production
    APP_DEBUG=false
    APP_URL=https://alamat-staging-anda
    # APP_KEY, DB_*, dll diisi privat di server, jangan dibagikan
