# LAPORAN TUGAS PEMROGRAMAN BERORIENTASI OBJEK — PERTEMUAN 9: VALIDATION & QUERY
**Mata Kuliah:** Pemrograman Berorientasi Objek (TI033015) — Pertemuan 9  
**Dosen Pengampu:** Hilman Lesmana, S.T., M.S.F.  
**Program Studi:** S1 Teknik Informatika — Universitas Catur Insan Cendekia (UCIC)  

---

## 👨‍🎓 Identitas Mahasiswa
* **Nama Lengkap :** Radhitya Hafif  
* **NIM          :** 20251020004  
* **Kelas / Smt  :** TI Semester 3  
* **Project Laravel :** [`praktik-pbo/`](./)  
* **Repositori GitHub :** [https://github.com/hafifradhitya/tugas-pbo-pertemuan9](https://github.com/hafifradhitya/tugas-pbo-pertemuan9)  
* **Topik Domain :** Inventaris Lab UCIC — Manajemen Peralatan Laboratorium  

---

## 1. Latar Belakang Domain & Masalah

Pada pertemuan sebelumnya, aplikasi **Manajemen Inventaris Lab UCIC** (tabel `categories` dan `equipments`) sudah mampu menjalankan operasi CRUD dasar dengan Eloquent ORM. Namun aplikasi CRUD dasar masih memiliki beberapa kelemahan kritis:

1. **Tanpa Validasi Server-Side:** Form langsung menyimpan `$request->all()`, sehingga input kosong atau kode alat ganda memicu error mentah SQL dan berisiko celah *mass assignment*.
2. **Belum Ada Search, Filter, & Pagination:** `Equipment::all()` memuat seluruh data sekaligus dalam satu halaman tanpa pencarian nama/kode/merek maupun filter kategori dan kondisi.
3. **Error Handling Belum Ramah:** Mengakses ID yang tidak ada atau menghapus kategori yang masih dipakai peralatan memicu error mentah framework/SQL.

Pada **Pertemuan 9** ini, modul Inventaris Lab disempurnakan menggunakan **Form Request Validation**, **Dynamic Eloquent Query (`when()` & closure grouping)**, **Pagination (`paginate(10)->withQueryString()`)**, dan **Error Handling (`QueryException` & halaman 404 kustom)**.

---

## 2. Arsitektur Validation, Query & Alur Request

### Diagram Alur Request (Create / Update & Index Query)

```mermaid
flowchart TD
    A["🌐 Browser Request\n/equipments atau POST/PUT"] --> B["routes/web.php\n📋 Resource Route"]
    B --> C{Aksi?}
    C -->|GET /equipments| D["EquipmentController@index\n🔎 when() + closure grouping + paginate(10)"]
    C -->|POST / PUT| E["Store / UpdateEquipmentRequest\n🛡️ prepareForValidation() + rules() + messages()"]
    E -->|Gagal| F["↩️ Redirect Back\n@error & old() di Blade"]
    E -->|Lolos| G["EquipmentController@store / update\n💾 $request->validated()"]
    D --> H["equipments/index.blade.php\n📄 Tabel + Filter + Links"]
    G --> H
```

### Pemetaan Alur Penanganan Error

```mermaid
flowchart LR
    subgraph NotFound["Data Tidak Ditemukan"]
        N1["GET /equipments/99999/edit"] --> N2["findOrFail()"] --> N3["views/errors/404.blade.php"]
    end

    subgraph ForeignKey["Relasi Foreign Key"]
        F1["DELETE /categories/{id}"] --> F2["try { delete() }"] --> F3["catch QueryException"] --> F4["report($e) + Flash Alert Merah"]
    end
```

---

## 3. Struktur File Project

```
praktik-pbo/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── EquipmentController.php          ← CRUD + Search, Filter & Pagination
│   │   │   └── CategoryController.php           ← Daftar Kategori & Penanganan QueryException
│   │   └── Requests/
│   │       ├── StoreEquipmentRequest.php        ← Validasi & Normalisasi Tambah Data
│   │       └── UpdateEquipmentRequest.php       ← Validasi Ubah Data (unique ignore ID)
│   └── Providers/
│       └── AppServiceProvider.php               ← Paginator::useBootstrapFive()
├── database/
│   └── seeders/
│       └── EquipmentSeeder.php                  ← 15 data contoh (LAB-001 s.d. LAB-015)
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php                    ← Layout Bootstrap 5 + Navbar & Flash Alert
│       ├── equipments/
│       │   ├── index.blade.php                  ← Daftar, Search, Filter & Pagination
│       │   ├── _form.blade.php                  ← Partial Form dengan @error dan old()
│       │   ├── create.blade.php                 ← Form Tambah Peralatan
│       │   └── edit.blade.php                   ← Form Edit Peralatan
│       ├── categories/
│       │   └── index.blade.php                  ← Daftar Kategori & Tombol Hapus
│       └── errors/
│           └── 404.blade.php                    ← Halaman Error 404 Kustom
├── routes/
│   └── web.php                                  ← Route resource equipments & categories
└── tests/
    └── Feature/
        └── EquipmentValidationAndQueryTest.php  ← Pengujian otomatis 8 skenario
```

---

## 4. Penjelasan Implementasi Komponen Laravel

### A. Route (`routes/web.php`) — Entry Point Aplikasi

Route mendefinisikan URL aplikasi dan mengarahkannya ke method yang sesuai di Controller. Route utama `/` langsung mengarahkan ke `equipments.index`, `equipments` didaftarkan sebagai resource route (tanpa `show`), dan `categories` didaftarkan untuk `index` serta `destroy`.

<p align="center">
  <img src="docs/images-code/web.png" alt="routes/web.php" width="800">
</p>

| Method | URI | Controller Method | Nama Route |
|--------|-----|-------------------|------------|
| GET | `/equipments` | `EquipmentController@index` | `equipments.index` |
| GET | `/equipments/create` | `EquipmentController@create` | `equipments.create` |
| POST | `/equipments` | `EquipmentController@store` | `equipments.store` |
| GET | `/equipments/{equipment}/edit` | `EquipmentController@edit` | `equipments.edit` |
| PUT/PATCH | `/equipments/{equipment}` | `EquipmentController@update` | `equipments.update` |
| DELETE | `/equipments/{equipment}` | `EquipmentController@destroy` | `equipments.destroy` |
| GET | `/categories` | `CategoryController@index` | `categories.index` |
| DELETE | `/categories/{category}` | `CategoryController@destroy` | `categories.destroy` |

---

### B. Form Request (`StoreEquipmentRequest` & `UpdateEquipmentRequest`)

Logika validasi dipisahkan ke class Form Request agar Controller tetap ramping dan berorientasi objek:
- `authorize(): bool` mengembalikan `true`.
- `prepareForValidation()` menormalisasi `code` dengan `strtoupper(trim(...))` sebelum aturan `unique` diperiksa.
- `UpdateEquipmentRequest` memakai `Rule::unique('equipments', 'code')->ignore($equipmentId)` agar edit data tanpa mengubah kode tidak ditolak.
- `messages()` menyediakan pesan error berbahasa Indonesia yang jelas.

<p align="center">
  <img src="docs/images-code/StoreEquipmentRequest.png" alt="StoreEquipmentRequest.php" width="800">
</p>

<p align="center">
  <img src="docs/images-code/UpdateEquipmentRequest.png" alt="UpdateEquipmentRequest.php" width="800">
</p>

---

### C. Controller (`EquipmentController`, `CategoryController` & `AppServiceProvider`)

- `EquipmentController::index()` memakai `Equipment::with('category')` untuk mencegah *N+1 query*, `when()` untuk kondisi opsional, **closure grouping** `where(function ($sub) ...)` agar kondisi `OR` pencarian tidak membocorkan filter kategori, serta `paginate(10)->withQueryString()`.
- `store()` dan `update()` hanya menggunakan `$request->validated()` untuk mencegah celah *mass assignment*.
- `CategoryController::destroy()` membungkus `$category->delete()` dalam `try-catch (QueryException $e)`, mencatat log error lewat `report($e)`, dan mengirim pesan alert merah yang ramah.
- `AppServiceProvider::boot()` memanggil `Paginator::useBootstrapFive()` agar pagination selaras dengan Bootstrap 5.

<p align="center">
  <img src="docs/images-code/EquipmentController.png" alt="EquipmentController.php" width="800">
</p>

<p align="center">
  <img src="docs/images-code/CategoryController.png" alt="CategoryController.php" width="800">
</p>

<p align="center">
  <img src="docs/images-code/AppServiceProvider.png" alt="AppServiceProvider.php" width="800">
</p>

---

### D. Blade View (`index.blade.php`, `_form.blade.php`, & `404.blade.php`)

- `equipments/index.blade.php` menampilkan form search + filter `GET`, tabel peralatan dengan badge kondisi, tombol aksi, serta `{{ $equipments->links() }}`.
- Partial `equipments/_form.blade.php` menampilkan ringkasan `$errors->any()`, batas merah `is-invalid` per kolom, pesan `@error('field')`, dan mempertahankan ketikan pengguna melalui `old('field', $equipment->field ?? '')`.
- `resources/views/errors/404.blade.php` menampilkan halaman 404 yang rapi dengan tombol kembali ke daftar peralatan.

<p align="center">
  <img src="docs/images-code/index.blade.png" alt="resources/views/equipments/index.blade.php" width="800">
</p>

<p align="center">
  <img src="docs/images-code/_form.blade.png" alt="resources/views/equipments/_form.blade.php" width="800">
</p>

<p align="center">
  <img src="docs/images-code/404.blade.png" alt="resources/views/errors/404.blade.php" width="800">
</p>

---

## 5. Bukti Hasil Eksekusi Program (Terminal & Browser)

### A. Verifikasi Lingkungan, Migrasi & Route di Terminal

<p align="center">
  <img src="docs/screenshots/14-terminal-php-laravel-version.png" alt="Versi PHP 8.5.12 dan Laravel 13.45.0" width="800">
</p>

<p align="center">
  <img src="docs/screenshots/13-terminal-migrate-status.png" alt="Status Migrasi Database" width="800">
</p>

<p align="center">
  <img src="docs/screenshots/12-terminal-route-list.png" alt="Daftar Route Equipments" width="800">
</p>

---

### B. Tangkapan Layar Pengujian Aplikasi di Browser

#### 1. Halaman Utama Daftar Peralatan (`/equipments`)
<p align="center">
  <img src="docs/screenshots/01-index-equipments.png" alt="Daftar Peralatan Lab" width="800">
</p>

#### 2. Validasi Input Kosong (`/equipments/create`)
<p align="center">
  <img src="docs/screenshots/02-validasi-kosong.png" alt="Validasi Input Kosong" width="800">
</p>

#### 3. Validasi Kode Alat Duplikat & `old()`
<p align="center">
  <img src="docs/screenshots/03-validasi-duplikat.png" alt="Validasi Kode Alat Duplikat" width="800">
</p>

#### 4. Edit Data Berhasil Tanpa Error `unique`
<p align="center">
  <img src="docs/screenshots/04-edit-sukses.png" alt="Edit Peralatan Berhasil" width="800">
</p>

#### 5. Tambah Data Valid Berhasil
<p align="center">
  <img src="docs/screenshots/05-tambah-sukses.png" alt="Tambah Peralatan Berhasil" width="800">
</p>

#### 6. Search & Filter Kategori + Kondisi
<p align="center">
  <img src="docs/screenshots/06-search-filter.png" alt="Search dan Filter" width="800">
</p>

#### 7. Pagination Halaman 2 (`/equipments?page=2`)
<p align="center">
  <img src="docs/screenshots/07-pagination-hal2.png" alt="Pagination Halaman 2" width="800">
</p>

#### 8. Pagination dengan Query String Aktif (`?condition=baik&page=2`)
<p align="center">
  <img src="docs/screenshots/08-pagination-query-string.png" alt="Pagination dengan Query String" width="800">
</p>

#### 9. Halaman Error 404 Kustom
<p align="center">
  <img src="docs/screenshots/09-halaman-404.png" alt="Halaman 404 Kustom" width="800">
</p>

#### 10. Halaman Daftar Kategori (`/categories`)
<p align="center">
  <img src="docs/screenshots/10-daftar-kategori.png" alt="Daftar Kategori" width="800">
</p>

#### 11. Penanganan `QueryException` saat Menghapus Kategori Berelasi
<p align="center">
  <img src="docs/screenshots/11-hapus-kategori-error.png" alt="Error Hapus Kategori Berelasi" width="800">
</p>

---

## 6. Hasil Pengujian Delapan Skenario

| No | Skenario Pengujian | Input / Aksi yang Dilakukan | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| 1 | Submit form kosong | Klik Simpan tanpa mengisi field apa pun | Kembali ke form, muncul pesan error bahasa Indonesia di bawah field wajib | **Lulus** |
| 2 | Kode alat duplikat | Tambah alat baru dengan kode yang sudah terdaftar (case-insensitive) | Ditolak validasi `unique`, input lain tetap terisi via `old()` | **Lulus** |
| 3 | Edit tanpa ubah kode | Edit data yang ada, ubah kondisi tanpa mengganti kode | Berhasil disimpan tanpa error `unique` berkat `ignore($equipmentId)` | **Lulus** |
| 4 | Tambah data valid | Isi semua field dengan data valid dan kode baru | Redirect ke index dengan banner hijau dan baris baru tampil paling atas | **Lulus** |
| 5 | Search + filter kategori | Kombinasikan filter kategori dan kata kunci/kondisi | Hasil tersaring akurat tanpa membocorkan data kategori lain | **Lulus** |
| 6 | Pagination + query string | Filter kondisi `baik` lalu klik halaman 2 | Halaman 2 tampil rapi dan parameter `?condition=baik&page=2` tetap terjaga | **Lulus** |
| 7 | Akses ID tidak ada | Buka `/equipments/99999/edit` di address bar | Muncul halaman 404 kustom dengan tombol kembali ke daftar peralatan | **Lulus** |
| 8 | Hapus kategori berelasi | Hapus kategori yang masih dipakai peralatan | Tidak crash SQL; tampil alert merah dan error tercatat di `laravel.log` | **Lulus** |

---

## 7. Cara Menjalankan Project

```bash
# 1. Install dependency
composer install

# 2. Salin file environment dan sesuaikan koneksi MySQL (DB_DATABASE=pbo_inventaris)
cp .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Jalankan migrasi dan seeder (15 data peralatan)
php artisan migrate:fresh --seed

# 5. Jalankan server development
php artisan serve
```

Buka browser dan akses:
- **Daftar Peralatan:** `http://127.0.0.1:8000/equipments`
- **Daftar Kategori:** `http://127.0.0.1:8000/categories`
- **Pengujian Otomatis (Pest):** `php artisan test`

---

## 8. Refleksi Pembelajaran

1. **Form Request Menjaga Prinsip OOP & Single Responsibility:**  
   Memisahkan validasi ke `StoreEquipmentRequest` dan `UpdateEquipmentRequest` membuat `EquipmentController` tetap bersih dan fokus pada alur HTTP, sementara aturan validasi dan normalisasi input terpusat di satu tempat.
2. **Prioritas Operator SQL pada Dynamic Query:**  
   Membungkus kondisi `orWhere()` di dalam closure `where(function ($sub) { ... })` sangat penting agar filter kategori dan kondisi (`AND`) tidak bocor ketika digabungkan dengan pencarian kata kunci (`OR`).
3. **Keandalan UX & Keamanan Aplikasi:**  
   Kombinasi `@error`, `old()`, `withQueryString()`, halaman `404.blade.php`, dan `try-catch (QueryException)` memastikan pengguna mendapatkan umpan balik yang jelas tanpa pernah melihat stack trace mentah sistem.
