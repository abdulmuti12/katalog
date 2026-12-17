Equipment Catalog Application

Aplikasi katalog peralatan kantor berbasis Laravel 12 untuk mengelola data equipment berdasarkan kategori dan hak akses pengguna (Admin dan Viewer).

1. Tech Stack

    Backend: Laravel 12
    Language: PHP 8.2+
    Database: MySQL / MariaDB
    Frontend: Laravel Blade, CSS, JavaScript

    Asset Bundler: Vite
    Testing: PHPUnit

2. Requirements

    Pastikan perangkat sudah memiliki:
    PHP >= 8.2

    Composer

    MySQL atau MariaDB

    Node.js dan NPM

    Git

    Pastikan ekstensi PHP pdo_mysql, mbstring, openssl, dan fileinfo tersedia.

3. Installation

    Step 1. Clone Repository

        git clone https://github.com/abdulmuti12/katalog.git
        cd katalog

    Step 2. Install Dependencies

        Install dependency PHP:

        composer install

        Install dependency frontend:

        npm install

    Step 3. Environment Configuration

        Salin file environment:

        cp .env.example .env

        Generate application key:

        php artisan key:generate

    Step 4. Database Configuration

        Buat database baru melalui MySQL:

        CREATE DATABASE katalog
        CHARACTER SET utf8mb4
        COLLATE utf8mb4_unicode_ci;

        Kemudian sesuaikan konfigurasi database pada file .env:

        APP_NAME="Equipment Catalog"
        APP_ENV=local
        APP_DEBUG=true
        APP_URL=http://127.0.0.1:8000

        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=katalog
        DB_USERNAME=root
        DB_PASSWORD=

        Sesuaikan username dan password dengan konfigurasi MySQL lokal.

    Step 5. Run Database Migration and Seeder

        Jalankan migration:

        php artisan migrate

        Isi database dengan akun pengujian dan data equipment:

        php artisan db:seed

        Seeder menyediakan:

        Akun Admin.

        Akun Viewer.

        Kategori equipment.
        Data equipment contoh.
        Catatan implementasi: Pastikan skema tabel users sudah memiliki kolom role sebelum menjalankan seeder. Seeder membutuhkan kolom tersebut untuk menyimpan hak akses Admin dan Viewer.
4. Running the Application

    Jalankan Laravel development server:
    php artisan serve
    Akses aplikasi melalui:

    http://127.0.0.1:8000

    Halaman login:

    http://127.0.0.1:8000/login


5. Informasi Akun

    Setelah database seeder berhasil dijalankan, gunakan akun berikut untuk mencoba aplikasi.

    Role:Admin
    Email:admin@example.com
    Password:password

    Role:Viewer
    Email:viewer@example.com
    Password:password



    Informasi Role Admin
    -Admin memiliki hak akses:
    -Melihat daftar equipment.
    -Menambahkan equipment.
    -Mengubah data equipment.
    -Menghapus equipment.
    -Mengelola data melalui halaman aplikasi.

    Informasi Role Viewer
    -Viewer memiliki hak akses:
    -Login ke aplikasi.
    -Melihat daftar equipment.
    -Mengakses data equipment.
    -Tidak dapat menambahkan, mengubah, atau menghapus equipment.


    Aplikasi menyediakan endpoint JSON untuk mengambil data equipment.
    Get Equipment List

    Endpoint:
    GET /api/equipment

    Full URL:

    http://127.0.0.1:8000/api/equipment

    Authentication:

    Endpoint membutuhkan autentikasi session pengguna yang sudah login.
    Headers:

    Accept: application/json
    Example Response

        {
        "data": [
            {
            "id": 1,
            "code": "ELK-001",
            "name": "Laptop Lenovo ThinkPad",
            "category": {
                "id": 1,
                "name": "Elektronik"
            },
            "is_active": true
            }
        ]
        }

        Response di atas merupakan ilustrasi struktur data. Nilai ID dan isi data mengikuti database.

        How to Test API Using Postman

        Jalankan aplikasi Laravel.

        Login melalui http://127.0.0.1:8000/login menggunakan akun Admin atau Viewer.

        Pastikan Postman menggunakan session cookie hasil autentikasi tersebut.

        Buat request baru dengan konfigurasi:

        GET http://127.0.0.1:8000/api/equipment

        Tambahkan header:

        Accept: application/json

        Kirim request.

        Jika berhasil, aplikasi mengembalikan response JSON berisi daftar equipment.

        Authentication note: Endpoint ini menggunakan session authentication dari middleware Laravel auth, bukan API token Bearer. Login melalui browser saja tidak otomatis membagikan session cookie ke Postman.

6. Unit Testing

    unit informasi detailnya di TESTING.md