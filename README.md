# Litera — Sistem Informasi Perpustakaan Digital

> Proyek Akhir Mata Kuliah: **Pemrograman Web Framework (SYS61645)**  
> Program Studi S1 Sistem Informasi — **Universitas Singaperbangsa Karawang**

---

## 📖 Deskripsi Aplikasi

**Litera** adalah sistem informasi perpustakaan digital berbasis web yang dirancang untuk mengelola sirkulasi peminjaman, pengembalian, inventaris koleksi buku (fisik & digital), serta keanggotaan perpustakaan kampus secara modern, aman, dan efisien.

Aplikasi ini dibangun menggunakan arsitektur **Model-View-Controller (MVC)** dengan framework **Laravel 12**, dilengkapi kontrol keamanan otorisasi di sisi server (*Server-side Authorization*), validasi input yang ketat, pencegahan *race conditions* pada stok buku dengan transaksi atomik, serta antarmuka responsif bertema **Forest Green & Ivory (Modern Botanical Library)**.

---

## 🚀 Fitur Utama Aplikasi

1. **Autentikasi & Otorisasi Pengguna (Multi-Role)**:
   - Login, Registrasi Anggota, dan Logout.
   - Proteksi *Brute-Force Rate Limiting* pada formulir login.
   - Pembatasan hak akses berbasis peran (*Role-Based Access Control* via Laravel Gates & Policies) untuk **Admin**, **Petugas**, dan **Anggota**.
2. **Dashboard Operasional**:
   - Ringkasan statistik eksemplar buku, judul, sirkulasi aktif, dan anggota terdaftar.
   - Pelacakan rasio ketersediaan koleksi berdasarkan kategori.
3. **Pengelolaan Kategori (CRUD)**:
   - Tambah, edit, tampilkan, dan hapus kategori koleksi dengan validasi nama unik.
4. **Pengelolaan Koleksi Buku (CRUD & Multi-Format)**:
   - Pendataan buku fisik & digital (Novel, E-book Keilmuan).
   - Pengelolaan stok total dan stok tersedia secara real-time.
   - Tautan unduh novel/koleksi digital dan pratinjau baca online.
   - Fitur arsip/soft-delete untuk menjaga integritas data riwayat transaksi lama.
5. **Pengelolaan Anggota (CRUD)**:
   - Penomoran kode anggota otomatis (`AGT-xxxxx`).
   - Pencarian data anggota berdasarkan nama, kode, atau email.
6. **Proses Bisnis Peminjaman & Pengembalian**:
   - Peminjaman buku dengan pengecekan ketersediaan stok buku secara atomik.
   - Penolakan otomatis jika stok tidak mencukupi atau kuota peminjaman anggota telah mencapai batas.
   - Pengembalian buku dengan pembaruan status transaksi (`returned`), pencatatan tanggal kembali, serta pemulihan stok buku otomatis.
   - Proteksi transaksi: transaksi yang sudah berstatus dikembalikan tidak dapat diproses ulang.
7. **Pencarian, Filter, dan Koleksi Anggota**:
   - Katalog pencarian buku interaktif berdasarkan judul, penulis, ISBN, atau kategori.
   - Koleksi Saya (buku favorit & daftar bacaan anggota).

---

## 🛠️ Teknologi yang Digunakan

- **Bahasa Pemrograman**: PHP 8.2 / 8.3+
- **Framework Web**: Laravel 12.x
- **Basis Data**: MySQL 8.0+ / MariaDB (XAMPP)
- **Dependency Manager**: Composer 2.x & NPM
- **Frontend & Styling**: Blade Templating, Tailwind CSS v4, JavaScript (ES6+), Vite Bundler
- **Testing Engine**: PHPUnit (74 automated unit & feature test suites, 886 assertions)

---

## 📋 Persyaratan Sistem

Pastikan perangkat Anda telah memenuhi prasyarat berikut:
- **PHP** versi `>= 8.2` (ekstensi aktif: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`).
- **Composer** versi `>= 2.2`.
- **Node.js** versi `>= 18.x` & **NPM**.
- **MySQL / XAMPP**.
- **Git**.

---

## 💻 Instalasi dan Konfigurasi

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi pada lingkungan lokal:

### 1. Kloning Repository
```bash
git clone https://github.com/username/digitalLibrary-pwf.git
cd digitalLibrary-pwf
```

### 2. Instalasi Dependensi PHP & Frontend
```bash
composer install
npm install
```

### 3. Konfigurasi Lingkungan (.env)
Salin berkas `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` dan sesuaikan koneksi database MySQL Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan_baru
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key & Symlink Storage
```bash
php artisan key:generate
php artisan storage:link
```

### 5. Migrasi dan Seeding Database
Jalankan migrasi tabel beserta akun demo awal:
```bash
php artisan migrate --seed
```

### 6. Kompilasi Aset Frontend
```bash
npm run build
```

### 7. Jalankan Server Lokal
```bash
php artisan serve
```
Aplikasi kini dapat diakses di browser melalui: **`http://127.0.0.1:8000`**

---

## 🔐 Kredensial Akun Demonstrasi (Demo Accounts)

Untuk kebutuhan demonstrasi, pengujian fitur, dan penilaian UAS, telah disediakan akun berikut:

| Peran (Role) | Nama | Email Login | Kata Sandi | Akses Utama |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Administrator | `admin@perpustakaan.local` | `password123` | Akses penuh (Pengguna, Buku, Kategori, Anggota, Peminjaman) |
| **Petugas** | Petugas Perpustakaan | `petugas@perpustakaan.local` | `password123` | Operasional (Katalog Buku, Anggota, Peminjaman, Pengembalian) |
| **Anggota** | Fatur | `fatur@gmail.com` | `password123` | Akses publik, Peminjaman Mandiri, Koleksi Saya, Unduh Novel |

*(Akun alternatif: Petugas `fatur.petugas@gmail.com` & Anggota `genbi@gmail.com`, kata sandi: `password123`)*

---

## 🧪 Matriks Pengujian Fungsional (Test Cases)

Semua skenario pengujian fungsional pada aplikasi telah diuji dan memenuhi kriteria:

| ID Pengujian | Modul | Skenario Pengujian | Hasil yang Diharapkan | Status |
| :--- | :--- | :--- | :--- | :---: |
| **TC-AUTH-001** | Autentikasi | Login dengan email & kata sandi benar | Pengguna berhasil masuk ke dashboard | **PASS** |
| **TC-AUTH-002** | Autentikasi | Login dengan kata sandi salah | Login ditolak, pesan error ditampilkan | **PASS** |
| **TC-AUTH-003** | Autentikasi | Pengguna belum login mengakses halaman internal | Diarahkan otomatis ke halaman login | **PASS** |
| **TC-AUTH-004** | Autentikasi | Pengguna menekan tombol logout | Sesi dibersihkan dan dialihkan ke login | **PASS** |
| **TC-GATE-001** | Otorisasi | Petugas membuka halaman manajemen pengguna | Akses ditolak di sisi server (HTTP 403) | **PASS** |
| **TC-GATE-002** | Otorisasi | Petugas mencoba URL khusus admin secara langsung | Permintaan diblokir middleware otorisasi | **PASS** |
| **TC-CAT-001** | Kategori | Menambahkan kategori dengan input valid | Data kategori berhasil tersimpan | **PASS** |
| **TC-CAT-002** | Kategori | Validasi: Nama kategori dikosongkan | Data ditolak, pesan validasi muncul | **PASS** |
| **TC-BOOK-001** | Buku | Menambahkan buku baru dengan data lengkap | Data buku tersimpan ke katalog | **PASS** |
| **TC-BOOK-002** | Buku | Validasi: Judul kosong atau stok bernilai negatif | Data ditolak dengan pesan validasi | **PASS** |
| **TC-BOOK-003** | Buku | Memperbarui data buku | Data berhasil diperbarui di katalog | **PASS** |
| **TC-BOOK-004** | Buku | Mengarsipkan buku | Buku berstatus arsip tanpa merusak riwayat pinjam | **PASS** |
| **TC-MEM-001** | Anggota | Mendaftarkan anggota baru dengan kode otomatis | Anggota tersimpan dengan format `AGT-xxxxx` | **PASS** |
| **TC-MEM-002** | Anggota | Validasi: Nama anggota dikosongkan | Pendaftaran ditolak oleh validator | **PASS** |
| **TC-BOR-001** | Peminjaman | Meminjam buku saat stok buku mencukupi | Transaksi tercatat, stok buku berkurang | **PASS** |
| **TC-BOR-002** | Peminjaman | Meminjam buku saat stok buku tidak mencukupi | Transaksi ditolak, stok tidak berubah | **PASS** |
| **TC-RET-001** | Pengembalian | Mengembalikan buku berstatus `borrowed` | Status transaksi berubah jadi `returned`, stok pulih | **PASS** |
| **TC-RET-002** | Pengembalian | Memproses pengembalian pada buku yang sudah kembali | Sistem menolak proses ganda (*anti double-return*) | **PASS** |

### Menjalankan Unit & Feature Test Otomatis
```bash
php artisan test
```
*Hasil pengujian otomatis saat ini: **74 passed, 886 assertions, 0 failed**.*

---

## 📂 Struktur Direktori Utama

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Controller MVC (Auth, Book, Borrowing, Member, dll.)
│   │   ├── Middleware/        # Proteksi otorisasi internal & status user
│   │   └── Requests/          # Form Request Validation (Validasi input form)
│   ├── Models/                # Eloquent Models (User, Book, Category, Member, Borrowing)
│   ├── Policies/              # Otorisasi hak akses Admin vs Petugas vs Anggota
│   └── Services/              # Logika bisnis atomik (Stock, Sirkulasi, Lisensi Digital)
├── database/
│   ├── migrations/            # Skema tabel database perpustakaan
│   └── seeders/               # Data awal kategori, buku, dan kredensial demo
├── resources/
│   ├── css/app.css            # Styling tema Forest Green & Ivory (Tailwind CSS v4)
│   └── views/                 # Template Blade (Landing, Dashboard, Katalog, Form, Riwayat)
├── routes/web.php             # Routing terproteksi & pengelompokan hak akses
└── tests/                     # Unit & Feature Test Suite
```

---

## 👥 Kontributor

Proyek ini dikembangkan oleh mahasiswa Program Studi S1 Sistem Informasi, Fakultas Ilmu Komputer, Universitas Singaperbangsa Karawang.

---
*Terakhir diperbarui: 29 November 2026 (Finalisasi Project UAS PWF).*
