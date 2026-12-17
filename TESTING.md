Automated Testing

    Project menggunakan PHPUnit dan Laravel Feature Testing.

    Test suite dikonfigurasi pada:

    tests/
    ├── Feature/
    └── Unit/

    Konfigurasi PHPUnit menggunakan SQLite in-memory sehingga pengujian tidak memerlukan database MySQL terpisah.

    Run All Tests

    php artisan test

    Atau menggunakan Composer:

    composer test

    Run Feature Tests Only

    php artisan test --testsuite=Feature

    Run Equipment Feature Test

    php artisan test tests/Feature/EquipmentTest.php

    Run Unit Tests Only

    php artisan test --testsuite=Unit

    Test Coverage

    Feature test equipment mencakup beberapa skenario:

    Test Scenario

    Description

    Create Equipment

    Memastikan Admin dapat menambahkan equipment.

    Update Equipment

    Memastikan Admin dapat mengubah data equipment.

    Delete Equipment

    Memastikan Admin dapat menghapus equipment.

    Unknown Equipment ID

    Memastikan ID equipment yang tidak tersedia menghasilkan 404.

    Default Active Status

    Memastikan status equipment baru secara default aktif.

    Test menggunakan RefreshDatabase sehingga database pengujian di-refresh setiap test dijalankan.

Important Notes

    Jangan menggunakan akun demo untuk production.
    Jangan commit file .env ke repository.

    Gunakan APP_DEBUG=false pada production.
    Pastikan konfigurasi database sudah benar sebelum menjalankan migration.
    Untuk menjalankan pengujian, gunakan database testing yang terisolasi.
    Gunakan akun Admin dan Viewer untuk memverifikasi pembatasan hak akses.