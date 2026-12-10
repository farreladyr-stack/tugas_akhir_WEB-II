# @zahranmarket — Marketplace UMKM Modern

**@zahranmarket** adalah website marketplace UMKM modern berbasis **Laravel**, **PHP**, **MySQL**, dan **Bootstrap 5** yang dirancang untuk menampilkan, memasarkan, dan menghubungkan produk karya pelaku Usaha Mikro, Kecil, dan Menengah (UMKM) langsung dengan masyarakat luas.

---

## Fitur Utama

### Halaman Publik
- **Beranda**: Hero section modern, kategori produk, produk unggulan, produk terbaru, dan keunggulan berbelanja di `@zahranmarket`.
- **Halaman Produk**: Katalog produk dari database MySQL dilengkapi fitur **pencarian** dan **filter kategori**.
- **Detail Produk**: Foto produk besar, harga, deskripsi lengkap, kategori, ketersediaan stok, produk terkait, serta tombol **Hubungi Penjual via WhatsApp** (`081272456943`).
- **Halaman Kategori**: Daftar kategori dengan ikon dan daftar produk per kategori.
- **Tentang Kami**: Profil usaha `@zahranmarket`, visi, misi, tujuan, serta manfaat bagi UMKM.
- **Kontak**: Informasi kontak resmi (Email `zahran_nibras_niri_azmi@teknokrat.ac.id`, WhatsApp `081272456943`, Alamat `Bandar Lampung`) dan formulir pesan dengan validasi server-side.

### Dashboard Admin (Terproteksi Autentikasi)
- **Login & Logout Admin** dengan middleware `auth` dan hashing password.
- **Statistik Dashboard**: Total produk, total kategori, total stok unit, dan pesan kontak.
- **CRUD Produk Lengkap**: Tambah, lihat, edit, hapus produk, serta tanda Produk Unggulan.
- **Upload Gambar Produk**: Mendukung format `JPG`, `JPEG`, `PNG`, `WEBP` (maks. 2 MB), tersimpan di `storage/app/public/products`, otomatis menghapus gambar lama saat diperbarui atau produk dihapus.
- **CRUD Kategori Lengkap**: Tambah, edit, dan hapus kategori produk.
- **Validasi Server-Side Bahasa Indonesia** & notifikasi flash berhasil/gagal.

---

## Teknologi yang Digunakan

- **Backend**: PHP 8.3+, Laravel Framework
- **Database**: MySQL 8+ (Eloquent ORM & Migrations)
- **Frontend**: Blade Templates, Bootstrap 5.3, Bootstrap Icons, Google Fonts (*Plus Jakarta Sans*), JavaScript
- **Dependency Manager**: Composer
- **Version Control**: Git & GitHub

---

## Identitas Warna Brand

- **Primary**: `#6C4AB6` (Ungu Modern)
- **Secondary**: `#FFFFFF` (Putih)
- **Accent**: `#FF9F43` (Orange)
- **Background**: `#F8F9FC` (Abu-abu Sangat Muda)
- **Text**: `#20243A` (Dark Navy)

---

## Cara Instalasi Project

1. **Clone repository**
   ```bash
   git clone https://github.com/USERNAME/difMarket.git
   cd difMarket
   ```

2. **Install dependensi Composer**
   ```bash
   composer install
   ```

3. **Salin file environment & generate application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database MySQL di `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=zahranmarket
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Pastikan database `zahranmarket` sudah dibuat di MySQL.

5. **Jalankan Migration, Seeder, dan Storage Link**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

6. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Akses website di `http://127.0.0.1:8000`.

### Akun Admin Default (Hasil Seeder)
- **URL Login**: `http://127.0.0.1:8000/admin/login`
- **Email**: `admin@zahranmarket.id`
- **Password**: `password123`

---

## Panduan Menghubungkan Repository Lokal ke GitHub (`difMarket`)

1. Buat repository baru di GitHub dengan nama **`difMarket`** (jangan centang *Initialize with README* agar tidak konflik).
2. Pastikan file `.env` tidak ikut terunggah (sudah tercantum di `.gitignore`).
3. Jalankan perintah berikut di terminal dari folder project:
   ```bash
   git branch -M main
   git remote add origin https://github.com/USERNAME/difMarket.git
   git push -u origin main
   ```
   *(Ganti `USERNAME` dengan username GitHub Anda.)*
