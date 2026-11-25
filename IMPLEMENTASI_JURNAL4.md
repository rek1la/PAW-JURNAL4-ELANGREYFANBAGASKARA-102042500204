# Implementasi Jurnal 4 - CeLOE LMS

Fitur yang dilengkapi pada starter project:

1. Migration kolom `nilai` dan `catatan_dosen` pada tabel `submissions`.
2. Fillable dan accessor status nilai pada model `Submission`.
3. Pengelompokan route menggunakan middleware `auth` dan `role:dosen` / `role:mahasiswa`.
4. Filter semester dan sorting nama/SKS pada katalog mata kuliah.
5. Validasi dan penyimpanan penilaian dosen serta ekspor rekap ke CSV.
6. Dropdown semester dan sorting pada halaman katalog.
7. Ringkasan jumlah mahasiswa, pengumpulan, rata-rata nilai, form grading, dan tombol ekspor CSV.
8. Seeder berisi akun dosen, dua mahasiswa, tiga mata kuliah lintas semester, dua tugas, dan contoh submission.

## Akun demo

| Role | Email | Password |
|---|---|---|
| Dosen | dosen@celoe.test | dosen123 |
| Mahasiswa 1 | mahasiswa@celoe.test | mahasiswa123 |
| Mahasiswa 2 | siti@celoe.test | mahasiswa123 |

## Menjalankan project

1. Salin `.env.example` menjadi `.env`.
2. Atur koneksi database pada `.env` (contoh MySQL Laragon):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=celoe_lms
DB_USERNAME=root
DB_PASSWORD=
```

3. Buat database `celoe_lms` di phpMyAdmin.
4. Jalankan:

```bash
composer install
php artisan key:generate
php artisan config:clear
php artisan migrate:fresh --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

**Peringatan:** `migrate:fresh` menghapus seluruh tabel pada database yang dikonfigurasi. Gunakan database khusus CeLOE LMS, bukan database project lain.

## Validasi yang dilakukan

Semua file PHP di folder `app`, `bootstrap`, `config`, `database`, `routes`, dan `tests` telah diperiksa menggunakan `php -l` dan lolos pemeriksaan sintaks. Pengujian runtime Laravel belum dijalankan pada lingkungan pembuatan ZIP karena Composer/dependensi vendor tidak tersedia di lingkungan tersebut. Jalankan langkah instalasi dan pengujian di komputer lokal.
