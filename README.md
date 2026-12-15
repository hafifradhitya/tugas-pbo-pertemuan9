# Inventaris Lab UCIC

Aplikasi Manajemen Inventaris Laboratorium untuk Tugas Pertemuan 9 mata kuliah Pemrograman Berorientasi Objek (TI033015). Proyek ini melanjutkan proyek Pertemuan 8 (CRUD dasar dengan tabel `categories` dan `equipments`) dengan menambahkan validasi Form Request, search, filter, pagination, dan error handling.

Radhitya Hafif, NIM 20251020004, Teknik Informatika, Universitas Catur Insan Cendekia.

## Fitur

1. Form Request terpisah untuk tambah (`StoreEquipmentRequest`) dan ubah (`UpdateEquipmentRequest`), termasuk `prepareForValidation()` yang menyeragamkan kode alat menjadi huruf kapital.
2. Pesan kesalahan berbahasa Indonesia di bawah setiap kolom lewat `@error` dan isian lama tetap bertahan lewat `old()`.
3. Pencarian kode, nama, dan merek dengan `when()` dan closure grouping `where(function ($sub) { ... })`, filter kategori, filter kondisi.
4. Pagination 10 baris per halaman dengan `withQueryString()` sehingga filter tidak hilang saat pindah halaman.
5. Halaman 404 kustom untuk ID yang tidak ada.
6. Penanganan `QueryException` saat menghapus kategori yang masih dipakai peralatan, dengan `report()` tetap mencatat detailnya ke `laravel.log`.

## Kebutuhan

1. PHP 8.5 (atau 8.3+) dengan ekstensi `pdo_mysql`.
2. Composer 2.x.
3. MySQL atau MariaDB, database `pbo_inventaris`.

## Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Lalu buka `http://127.0.0.1:8000/equipments`.

## Route

| Method | URI | Nama | Aksi |
| --- | --- | --- | --- |
| GET | `/equipments` | `equipments.index` | daftar, search, filter, pagination |
| GET | `/equipments/create` | `equipments.create` | form tambah |
| POST | `/equipments` | `equipments.store` | simpan data |
| GET | `/equipments/{equipment}/edit` | `equipments.edit` | form ubah |
| PUT/PATCH | `/equipments/{equipment}` | `equipments.update` | perbarui data |
| DELETE | `/equipments/{equipment}` | `equipments.destroy` | hapus data |
| GET | `/categories` | `categories.index` | daftar kategori |
| DELETE | `/categories/{category}` | `categories.destroy` | hapus kategori |

## Berkas utama

1. `app/Http/Requests/StoreEquipmentRequest.php`
2. `app/Http/Requests/UpdateEquipmentRequest.php`
3. `app/Http/Controllers/EquipmentController.php`
4. `app/Http/Controllers/CategoryController.php`
5. `resources/views/equipments/index.blade.php`
6. `resources/views/equipments/_form.blade.php`
7. `resources/views/errors/404.blade.php`
8. `app/Providers/AppServiceProvider.php`

## Hasil pengujian delapan skenario

| No | Skenario | Status |
| --- | --- | --- |
| 1 | Submit form kosong | Lulus, muncul pesan error bahasa Indonesia di bawah kolom wajib |
| 2 | Kode alat duplikat (`lab-001`) | Lulus, ditolak `unique`, nama dan merek tetap terisi via `old()` |
| 3 | Edit tanpa mengubah kode | Lulus, tersimpan berkat `ignore($equipmentId)` |
| 4 | Tambah data valid `LAB-016` | Lulus, banner hijau dan baris tampil paling atas |
| 5 | Search `Laptop` + kategori `Jaringan` | Lulus, daftar kosong tanpa membocorkan data kategori lain |
| 6 | Pagination dengan query string | Lulus, `?condition=baik&page=2` tetap terjaga |
| 7 | Akses `/equipments/99999/edit` | Lulus, halaman 404 kustom tampil |
| 8 | Hapus kategori `Komputer` | Lulus, alert merah dan error tercatat di `laravel.log` |

## Tangkapan layar

### Daftar Peralatan & Pagination
![Daftar Peralatan](docs/screenshots/01-index.png)

### Validasi Input Kosong
![Validasi Input Kosong](docs/screenshots/02-validasi-kosong.png)

### Validasi Kode Alat Duplikat & `old()`
![Validasi Kode Duplikat](docs/screenshots/03-validasi-duplikat.png)

### Edit Tanpa Ubah Kode
![Edit Sukses](docs/screenshots/04-edit-sukses.png)

### Tambah Data Valid (`LAB-016`)
![Tambah Data Valid](docs/screenshots/05-tambah-sukses.png)

### Search & Filter Lintas Kategori
![Search dan Filter](docs/screenshots/06-search-filter.png)

### Pagination Halaman 2 dengan Query String
![Pagination Query String](docs/screenshots/07-pagination-query.png)

### Halaman Error 404 Kustom
![Halaman 404 Kustom](docs/screenshots/08-halaman-404.png)

### Penanganan `QueryException` Hapus Kategori Berelasi
![Hapus Kategori Error](docs/screenshots/09-hapus-kategori-error.png)
