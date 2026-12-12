SUARA HATI BENGKULU - CARA MENJALANKAN

Project ini tidak membutuhkan Node.js atau Vite.

1. Pastikan PHP 8.3+ dan Composer tersedia.
2. Buat database MySQL bernama suara_hati.
3. Jika .env belum ada: copy .env.example .env
4. Isi DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env.
5. Jalankan: composer install
6. Jalankan: php artisan key:generate
7. Jalankan: php artisan migrate
8. Jalankan: php artisan storage:link
9. Jalankan: php artisan optimize:clear
10. Jalankan: php artisan serve
11. Buka http://127.0.0.1:8000

Folder storage/framework/views sudah disiapkan dan config view tidak lagi bergantung pada realpath() saat folder belum ada.

PERBAIKAN DATA TIPE TIKET
==========================
Jika form pendaftaran menampilkan "The selected ticket type id is invalid", jalankan:

php artisan migrate
php artisan db:seed

Seeder sekarang aman dijalankan berulang kali dan akan memastikan event Suara Hati Bengkulu serta tiket Regular (Rp195.000) tersedia.
