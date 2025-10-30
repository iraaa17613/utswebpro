Panduan singkat - user_management (XAMPP)
1. Ekstrak folder 'user_management' ke C:\xampp\htdocs\
2. Import file SQL: sql/user_management.sql melalui phpMyAdmin (http://localhost/phpmyadmin)
3. Pastikan Apache & MySQL aktif di XAMPP
4. Buka http://localhost/user_management/register.php untuk mendaftar
5. Sistem menggunakan fungsi mail() bawaan PHP. Di lingkungan lokal, mail() mungkin tidak mengirim email kecuali dikonfigurasi sendmail.
6. Login: setelah aktivasi, buka http://localhost/user_management/login.php
Default sample admin: admin@example.com (password: 12345)
