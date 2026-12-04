# Modul 13 — Perencanaan Praktik Aplikasi Terintegrasi
(Template rancangan. Modul ini TIDAK menambah kode. Edit/isi sesuai versi sendiri.)

## 1. Kasus, pengguna, dan masalah
Katalog buku laboratorium. Admin (petugas lab) mengelola buku; pembaca (mahasiswa) mencari buku tanpa mengubah data.

| Pengguna | Masalah | Kebutuhan terukur |
|---|---|---|
| Admin | Daftar buku sulit ditelusuri | Cari judul / filter kategori, tetap bisa tambah/ubah/hapus |
| Pembaca | Tidak cepat menemukan buku | Cari/filter tanpa akses fungsi tulis |

## 2. Matriks kebutuhan dan hak akses
| Fitur | Admin | Pembaca | Kriteria penerimaan |
|---|---|---|---|
| Login/logout | Ya | Ya | Akun ber-hash; keluar mengakhiri sesi |
| Daftar dan cari | Ya | Ya | cari=Laravel menghasilkan BK002 |
| Filter kategori | Ya | Ya | Pemrograman menampilkan BK001 dan BK002 |
| Tambah/ubah/hapus | Ya | Tidak | Pembaca mendapat 403 walau mengetik URL langsung |

Batasan: HTML biasa tanpa CSS; satu aplikasi/repository individu lanjutan Modul 12; tanpa fitur peminjaman atau tabel baru.

## 3. Skema data (3 tabel)
| Entitas | Atribut | Relasi / aturan |
|---|---|---|
| users | id, name, email, password, role | Email unik; role admin/pembaca |
| kategoris | id, nama | Nama unik; satu kategori punya banyak buku |
| bukus | id, kode, judul, kategori_id | Kode unik; kategori_id FK ke kategoris.id |

## 4. Alur MVC pencarian
1. Pembaca membuka `GET /buku?cari=Laravel` -> `BukuController@index` -> query tervalidasi
2. Model Buku (relasi Kategori) memfilter -> hanya BK002
3. `resources/views/buku/index.blade.php` -> tabel satu baris tanpa aksi
4. Pembaca coba `/buku/create` -> middleware auth + `can:kelola-buku` -> 403 sebelum controller

## 5. Wireframe (rencana, bukan hasil program)
```
Rancangan Daftar Buku
Masuk sebagai Pembaca Uji (pembaca)   [Keluar]
Cari judul [ Laravel        ]
Kategori   [ Semua        v ]   [Terapkan]
+-------+-----------------+-------------+
| Kode  | Judul           | Kategori    |
| BK002 | Belajar Laravel | Pemrograman |
+-------+-----------------+-------------+
```

## 6. Backlog praktik (untuk Modul 14)
| No | Langkah | Bukti selesai |
|---|---|---|
| 1 | Validasi cari (<=100 karakter) dan kategori_id yang ada | Input salah ditolak, benar diterima |
| 2 | BukuController@index memfilter dengan Eloquent | BK002 saja pada cari=Laravel |
| 3 | Blade daftar menampilkan filter dan membedakan peran | Admin lihat aksi, pembaca tidak |
| 4 | Uji CRUD admin, larangan pembaca, relasi kategori | Matriks uji terisi, issue ditutup |
| 5 | Commit dan susun laporan | Riwayat Git + bukti browser asli |

## 7. Kriteria penerimaan (minimal 5)
1. Diberikan akun pembaca dan BK001/BK002; ketika GET /buku?cari=Laravel; maka hanya BK002 tampil dan tidak ada kolom Aksi.
2. Diberikan akun admin; ketika GET /buku?cari=Laravel; maka BK002 tampil dengan kolom Aksi.
3. Diberikan akun apa pun; ketika GET /buku?kategori_id=1; maka BK001 dan BK002 tampil.
4. Diberikan cari=TidakAda; maka tampil pesan "Buku tidak ditemukan."
5. Diberikan akun pembaca; ketika GET /buku/create atau POST /buku; maka 403 dan data tidak berubah.

## 8. Konsultasi dan revisi (ISI SENDIRI)
- Hasil konsultasi dengan dosen: ...
- Satu revisi rancangan: sebelum ... sesudah ... alasan ...
- Tautan repository: ...
