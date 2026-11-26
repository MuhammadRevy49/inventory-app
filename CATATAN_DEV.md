# Catatan Pengembang (`inventory-app`)

Dokumentasi ringkas daftar endpoint utama dan panduan menjalankan proyek **inventory-app** (CodeIgniter 4 + Tailwind CSS v4) di lingkungan **Laragon**.

---

## 1. Daftar Endpoint Utama

Semua rute didefinisikan di [`app/Config/Routes.php`](app/Config/Routes.php) dan diproteksi oleh [`App\Filters\RoleFilter`](app/Filters/RoleFilter.php) (alias `role` pada [`app/Config/Filters.php`](app/Config/Filters.php)).

### Autentikasi (Publik)

| Method | Endpoint | Controller / Method | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `AuthController::login` | Halaman login (redirect ke `/dashboard` jika sudah login) |
| `GET` | `/login` | `AuthController::login` | Halaman form login |
| `POST` | `/auth/login` | `AuthController::loginProcess` | Proses validasi email, password (`password_verify`), & pembuatan session |
| `GET` | `/logout` | `AuthController::logout` | Hapus session dan redirect ke `/login` |

### Dashboard & Data Master (Akses Baca: `Super Admin`, `Gudang`, `Teknisi`)

| Method | Endpoint | Controller / Method | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/dashboard` | `DashboardController::index` | Ringkasan dashboard inventori |
| `GET` | `/products` | `ProductController::index` | Daftar produk/barang |
| `GET` | `/suppliers` | `SupplierController::index` | Daftar supplier |
| `GET` | `/categories` | `CategoriesController::index` | Daftar kategori |

### Manajemen Produk, Supplier, & Kategori (`Super Admin`, `Gudang`)

| Grup | Method | Endpoint | Controller / Method | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| **Products** | `GET` | `/products/create` | `ProductController::create` | Form tambah barang |
| | `POST` | `/products` | `ProductController::store` | Simpan barang baru |
| | `GET` | `/products/edit/(:num)` | `ProductController::edit/$1` | Form edit barang |
| | `POST` | `/products/update/(:num)` | `ProductController::update/$1` | Update data barang |
| | `DELETE` | `/products/delete/(:num)` | `ProductController::delete/$1` | Hapus barang |
| **Suppliers** | `GET` | `/suppliers/create` | `SupplierController::create` | Form tambah supplier |
| | `POST` | `/suppliers` | `SupplierController::store` | Simpan supplier baru |
| | `GET` | `/suppliers/edit/(:num)` | `SupplierController::edit/$1` | Form edit supplier |
| | `POST` | `/suppliers/update/(:num)` | `SupplierController::update/$1` | Update data supplier |
| | `DELETE` | `/suppliers/delete/(:num)` | `SupplierController::delete/$1` | Hapus supplier |
| **Categories** | `GET` | `/categories/create` | `CategoriesController::create` | Form tambah kategori |
| | `POST` | `/categories` | `CategoriesController::store` | Simpan kategori baru |
| | `GET` | `/categories/edit/(:num)` | `CategoriesController::edit/$1` | Form edit kategori |
| | `POST` | `/categories/update/(:num)` | `CategoriesController::update/$1` | Update data kategori |
| | `DELETE` | `/categories/delete/(:num)` | `CategoriesController::delete/$1` | Hapus kategori |

### Transaksi Pergerakan Stok (`Super Admin`, `Gudang`)

| Method | Endpoint | Controller / Method | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/movements/in` | `MovementController::in` | Halaman form barang masuk |
| `POST` | `/movements/process-in` | `MovementController::processIn` | Proses stok masuk (`IN`) |
| `GET` | `/movements/out` | `MovementController::out` | Halaman form barang keluar |
| `POST` | `/movements/process-out` | `MovementController::processOut` | Proses stok keluar (`OUT`) |
| `GET` | `/movements/logs` | `MovementController::logs` | Riwayat pergerakan stok (`stock_movements`) |

### Manajemen Pengguna (`Super Admin`)

| Method | Endpoint | Controller / Method | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/users` | `UsersController::index` | Daftar pengguna |
| `GET` | `/users/create` | `UsersController::create` | Form tambah pengguna |
| `POST` | `/users/store` | `UsersController::store` | Simpan pengguna baru |
| `GET` | `/users/edit/(:num)` | `UsersController::edit/$1` | Form edit pengguna |
| `POST` | `/users/update/(:num)` | `UsersController::update/$1` | Update data pengguna |
| `DELETE` | `/users/delete/(:num)` | `UsersController::delete/$1` | Hapus pengguna |

---

## 2. Cara Menjalankan Proyek di Laragon

### Prasyarat
- **Laragon** dengan **PHP >= 8.2** (sesuai `composer.json`) dan **MySQL** aktif.
- **Composer** (sudah tersedia di terminal Laragon).
- **Node.js & npm** (opsional, hanya diperlukan jika ingin mengubah dan mengompilasi ulang Tailwind CSS).

### Langkah Setup & Menjalankan

1. **Buka Terminal Laragon** dan masuk ke direktori proyek:
   ```powershell
   cd C:\laragon\www\inventory-app
   ```

2. **Install dependensi PHP** (jika folder `vendor/` belum ada atau perlu pembaruan):
   ```powershell
   composer install
   ```

3. **Periksa konfigurasi environment (`.env`)**  
   Pastikan file `.env` sudah sesuai dengan konfigurasi MySQL di Laragon (saat ini terkonfigurasi sebagai berikut):
   ```ini
   CI_ENVIRONMENT = development

   database.default.hostname = localhost
   database.default.database = db_inventory2
   database.default.username = root
   database.default.password = 
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

4. **Buat database dan jalankan migrasi**
   - Jalankan **Start All** di Laragon agar MySQL aktif.
   - Buat database bernama `db_inventory2` (via HeidiSQL, phpMyAdmin, atau CLI MySQL).
   - Jalankan migrasi CodeIgniter 4 untuk membuat tabel (`categories`, `suppliers`, `products`, `stock_movements`, `users`):
     ```powershell
     php spark migrate
     ```

5. **Siapkan akun login awal**  
   Saat ini `app/Database/Seeds/` belum memiliki file seeder. Jika tabel `users` masih kosong, tambahkan minimal satu akun `Super Admin` langsung ke tabel `users` dengan password yang di-hash menggunakan `password_hash('password_anda', PASSWORD_DEFAULT)` (misalnya lewat `php -r` atau insert SQL).

6. **Pilih cara menjalankan server di Laragon**

   - **Cara A — Menggunakan `php spark serve` (paling cepat, sesuai `baseURL` default)**  
     Pada `app/Config/App.php`, `$baseURL` saat ini bernilai `http://localhost:8080/`. Jalankan:
     ```powershell
     php spark serve
     ```
     Lalu buka `http://localhost:8080/` di browser.

   - **Cara B — Menggunakan Virtual Host Laragon (`inventory-app.test`)**  
     - Pastikan Document Root virtual host Laragon diarahkan ke folder `C:\laragon\www\inventory-app\public` (bukan ke root proyek, karena entry point CodeIgniter 4 berada di `public/index.php` dan aturan rewrite ada di `public/.htaccess`).
     - Sesuaikan `app.baseURL` di `.env` (atau `$baseURL` di `app/Config/App.php`) menjadi URL virtual host Anda, misalnya:
       ```ini
       app.baseURL = 'http://inventory-app.test/'
       ```
     - Jika tidak ingin menampilkan `index.php` pada URL, Anda juga dapat mengatur `app.indexPage = ''` (atau `$indexPage = ''` di `app/Config/App.php`) saat memakai Apache/Nginx Laragon dengan `mod_rewrite` aktif.

7. **Mengompilasi ulang Tailwind CSS (opsional saat mengedit view)**  
   Aset CSS hasil kompilasi sudah ada di `public/css/output.css`. Jika mengubah class Tailwind di `app/Views/**/*.php`, install dependensi Node lalu jalankan watcher:
   ```powershell
   npm install
   npx @tailwindcss/cli -i ./public/css/input.css -o ./public/css/output.css --watch
   ```
