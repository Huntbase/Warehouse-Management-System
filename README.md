<div id="top">
<h1 align="center">🏭 Warehouse Management System</h1>
<p align="center">
  <em>Sistem manajemen gudang dengan manajemen produk, user, role, dan audit log.</em>
</p>

<p align="center">
  <a href="https://github.com/Huntbase/Warehouse-Management-System">
    <img src="https://img.shields.io/github/repo-size/Huntbase/Warehouse-Management-System?label=Repo%20Size&color=green&logo=github" alt="Repo Size">
  </a>
  <a href="https://github.com/Huntbase/Warehouse-Management-System/commits/main">
    <img src="https://img.shields.io/github/last-commit/Huntbase/Warehouse-Management-System?label=Last%20Commit&color=blueviolet&logo=git" alt="Last Commit">
  </a>
  <br />
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-database-4479A1?logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white" alt="Bootstrap">
</p>
</div>

🔗 **Live Demo:** _[belum di-deploy — dalam proses]_
📦 **Repo:** [github.com/Huntbase/Warehouse-Management-System](https://github.com/Huntbase/Warehouse-Management-System)

---

## ✨ Fitur Utama

- **Role-Based Access Control (RBAC)** — tiga role (Admin, Supervisor, Staff) dengan hak akses berbeda, ditegakkan lewat middleware role
- **Manajemen Produk & User** — CRUD produk dan data user
- **Audit Log** — perubahan data pada model produk dan user (create/update/delete) dicatat ke log audit
- **Dark/Light Mode** — toggle tema pada UI (CSS kustom di atas Bootstrap 5.3, pilihan disimpan di `localStorage`)

---

## 📌 Status

Skema tabel Warehouse dan Stock Transfer (`warehouses`, `warehouses_stocks`, `transfers`, `barang_dipindah`, `perpindahan_stock`) sudah ada di migrasi, tetapi logika aplikasinya (controller, alur persetujuan, tampilan) belum dikerjakan.

---

## 🔧 Teknologi yang Digunakan

- **Backend:** Laravel 12 (PHP 8.2+)
- **Database:** MySQL
- **Frontend:** Bootstrap 5.3

---

## 🚀 Cara Menjalankan Lokal

```bash
git clone https://github.com/Huntbase/Warehouse-Management-System.git
cd Warehouse-Management-System
composer install
cp .env.example .env
php artisan key:generate
# buat database MySQL "warehouse", sesuaikan DB_* di .env
php artisan migrate --seed
php artisan serve
```

Seed membuat user `Admin`, `Supervisor`, dan `Staff`. `SEED_ADMIN_PASSWORD` di `.env` bersifat opsional: bila diisi dipakai sebagai password Admin; bila kosong, password diacak dan ditampilkan sekali saat seeding. Supervisor dan Staff selalu mendapat password acak sendiri, yang ditampilkan sekali. Seed ulang tidak mengubah password akun yang sudah ada.

`.env.example` memakai `APP_DEBUG=false`; untuk pengembangan lokal ubah ke `true`.

Zona waktu aplikasi adalah `Asia/Jakarta` (WIB, `config/app.php`): `created_at`/`updated_at` dan filter tanggal di Audit Log memakai zona waktu ini. Data yang tersimpan sebelum perubahan ini masih tercatat dalam UTC.

---

<p align="center"><em>Dibuat oleh Benediktus Mikael Auwdinata</em></p>
