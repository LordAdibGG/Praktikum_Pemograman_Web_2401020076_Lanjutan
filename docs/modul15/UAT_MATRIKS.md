# Matriks UAT — Modul 15 (ISI kolom Aktual/Bukti dari hasil SENDIRI)

Kondisi awal: BK001 Dasar PHP, BK002 Belajar Laravel (Pemrograman); akun admin & pembaca.

| ID | Langkah | Peran | Hasil diharapkan | Aktual | Bukti (nama file SS) | Lulus/Gagal |
|---|---|---|---|---|---|---|
| U01 | Cari "Laravel" | Pembaca | Hanya BK002, tanpa Aksi | | | |
| U02 | Tambah BK003 "Pengantar SQL" (Basis Data) | Admin | Baris baru muncul | | | |
| U03 | Ubah judul lalu hapus BK003 | Admin | Perubahan lalu baris hilang | | | |
| U04 | GET /buku/create dan POST /buku | Pembaca | 403, data tetap | | | |
| U05 | Tambah kode BK001 duplikat | Admin | Validasi menolak | | | |
| U06 | Logout lalu buka /buku | - | Dialihkan ke /login | | | |
| K01 | POST tanpa token CSRF (hapus input _token via F12) | Admin | Ditolak (biasanya 419; catat apa adanya) | | | |
| K02 | Judul `<b>Uji</b>` | Admin | Tampil sebagai teks | | | |

## Catatan perbaikan (satu siklus)
| Issue | Penyebab | Perubahan | Retest | Commit |
|---|---|---|---|---|
| | | | | |

## Bukti lingkungan
- Status deployment: belum dideploy / staging di ... (tulis jujur)
- Dijalankan lokal dengan `php artisan serve`; PHP versi ... ; Laravel versi ...
