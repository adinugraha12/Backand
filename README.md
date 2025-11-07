# Task Management App

## Deskripsi Singkat
Aplikasi ini merupakan **Task Management** sederhana berbasis **Next.js (frontend)** dan **Laravel (backend API)**.  
Fitur utama:
- fitur regiter bagi user baru,login, Menambahkan, mengedit, dan menghapus task.
- Filter task berdasarkan status (`To Do`, `In Progress`, `Done`).
- Login dengan token-based authentication (JWT).
- Responsive UI dengan Tailwind CSS.

Teknologi yang di gunakan

-Laravel Sanctum = Token-based authentication untuk API/SPA. Mengamankan endpoint agar hanya user dengan token valid yang dapat mengakses resource.              
-tymon/jwt-auth = JWT authentication untuk API (login, logout, refresh token). Memungkinkan autentikasi stateless dan scalable lintas platform.
-FakerPHP/Faker = Generate data dummy untuk seeder/testing, mempercepat pengembangan dan pengisian database.               


## Langkah-Langkah Install Laravel untuk Backand
1.Clone repository backand(https://github.com/adinugraha12/Backand.git)
2. composer install
3.Copy file .env.example menjadi .env dan sesuaikan konfigurasi database
  cp .env.example .env
4.Generate key Laravel:
  php artisan key:generate
5.Jalankan migrasi database:
  php artisan migrate
6.Jalankan server:
  php artisan serve
7.API akan berjalan di:
  http://127.0.0.1:8000
