# Projek Santunan Anak Yatim (Backend)
Backend REST API untuk **Aplikasi Donasi & Santunan Anak Yatim**.  
Dibangun menggunakan **Laravel 12** dan **MariaDB/MySQL**, sistem ini mendukung **multiuser (Admin, Relawan, Donatur)** dengan autentikasi **JWT (JSON Web Token)**.  
Tujuannya untuk mempermudah pengelolaan data donasi, anak yatim, penyaluran santunan, serta laporan keuangan secara transparan.

---

## Fitur Utama
- **Autentikasi & Multiuser**
  - Login & Register dengan JWT.
  - Role-based access (Admin, Relawan, Donatur).
- **Manajemen Anak Yatim**
  - CRUD data anak yatim (identitas, sekolah, kebutuhan).
  - Upload dokumen & foto profil.
- **Manajemen Donasi**
  - Catat donasi masuk (tunai/transfer).
  - Histori donasi per donatur.
- **Penyaluran Santunan**
  - CRUD data penyaluran.
  - Rekap berdasarkan periode / anak.
- **Manajemen Relawan & Admin**
  - CRUD data relawan & admin.
- **Laporan**
  - Rekap donasi & santunan.
  - Statistik & grafik real-time.

---

## Teknologi
- **Framework** : Laravel 12
- **Database** : MySQL
- **Autentikasi** : JSON Web Token (JWT)
- **Storage** : Local storage untuk dokumen/foto
- **Version Control** : Git & GitHub

---

## Instalasi

1. **Clone Repository**
   git clone https://github.com/benis6168-ux/Projek_Santunan_Anak_Yatim.git
   cd Projek_Santunan_Anak_Yatim

2. **Install Dependencies**
   composer install

3. **Konfigurasi File .env**
   * Salin file `.env.example` → `.env`
   * Atur database sesuai kebutuhan:

     env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=db_santunan
     DB_USERNAME=root
     DB_PASSWORD=

4. **Generate Key**
   php artisan key:generate

5. **Migrasi & Seeder**
   php artisan migrate --seed

6. **Jalankan Server Lokal**
   php artisan serve
   Default URL: `http://127.0.0.1:8000`

---

## 📂 Struktur Project (Backend)
Projek_Santunan_Anak_Yatim/
├── app/                 # Business logic & Models
├── database/            # Migrations & Seeders
├── routes/
│   ├── api.php          # API Routes
│   └── web.php
├── storage/             # Storage dokumen/foto
├── .env                 # Environment config
├── composer.json        # Dependencies
└── README.md            # Dokumentasi

---

## 📖 Cara Menggunakan API

1. **Setup Project**
   Ikuti langkah instalasi di atas (composer install, konfigurasi `.env`, migrasi database, dll).

2. **Jalankan Server**
   php artisan serve
   Default URL: `http://127.0.0.1:8000`

3. **Gunakan API Endpoint**
   Semua endpoint bisa diakses via URL:
   http://127.0.0.1:8000/api/{endpoint}

4. **Autentikasi JWT**
   * Register / Login → dapatkan token.
   * Gunakan token pada setiap request API (kecuali register/login).
   Header:
   Authorization: Bearer {token}

5. **Contoh Request dengan cURL**

   **Login**
   curl -X POST http://127.0.0.1:8000/api/login \
   -H "Content-Type: application/json" \
   -d '{"username":"admin1","email":"admin1@example.com","password":"password123"}'

   **Ambil Data Anak Yatim (butuh token)**
   curl -X GET http://127.0.0.1:8000/api/anak-yatim \
   -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc..."

---

## Dokumentasi API

### Autentikasi
* **POST** `/api/register` → Register user baru
* **POST** `/api/login` → Login & dapatkan token
* **POST** `/api/logout` → Logout

### Anak Yatim
* **GET** `/api/anak-yatim` → List anak yatim
* **POST** `/api/anak-yatim` → Tambah anak yatim
* **GET** `/api/anak-yatim/{id}` → Detail anak yatim
* **PUT** `/api/anak-yatim/{id}` → Update data
* **DELETE** `/api/anak-yatim/{id}` → Hapus data

### Donasi
* **GET** `/api/donasi` → List donasi
* **POST** `/api/donasi` → Tambah donasi
* **GET** `/api/donasi/{id}` → Detail donasi
* **PUT** `/api/donasi/{id}` → Update donasi
* **DELETE** `/api/donasi/{id}` → Hapus donasi

### Penyaluran Santunan
* **GET** `/api/penyaluran` → List penyaluran
* **POST** `/api/penyaluran` → Tambah penyaluran
* **GET** `/api/penyaluran/{id}` → Detail penyaluran
* **PUT** `/api/penyaluran/{id}` → Update penyaluran
* **DELETE** `/api/penyaluran/{id}` → Hapus penyaluran

### Relawan
* **GET** `/api/relawan` → List relawan
* **POST** `/api/relawan` → Tambah relawan
* **PUT** `/api/relawan/{id}` → Update relawan
* **DELETE** `/api/relawan/{id}` → Hapus relawan

### Laporan
* **GET** `/api/laporan/donasi` → Laporan donasi masuk
* **GET** `/api/laporan/penyalur` → Laporan penyaluran
* **GET** `/api/laporan/statistik` → Statistik donasi & penyaluran

---

## Kontribusi
1. Fork repository ini.
2. Buat branch fitur baru:
   git checkout -b fitur-baru
3. Commit perubahan:
   git commit -m "Menambahkan fitur baru"
4. Push branch:
   git push origin fitur-baru
5. Ajukan **Pull Request**.

---

## Lisensi

Projek ini menggunakan lisensi **MIT License** – silakan gunakan, ubah, dan kembangkan sesuai kebutuhan.
