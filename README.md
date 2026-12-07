<p align="center"><a href="https://github.com/HeavenlyProgrammer/CurhatinAja" target="_blank"><img src="public/img/logo/logo-gw.png" width="400"></a></p>


## Tentang CurhatinAja


CurhatinAja adalah platform berbagi cerita dan diskusi online berbasis web yang aman, nyaman, dan mudah digunakan untuk meningkatkan pengalaman berinteraksi kamu. Dengan CurhatinAja, kamu bisa menuangkan isi pikiran, berdiskusi tentang berbagai topik yang kamu sukai, dan saling terhubung dengan pengguna lain.

## Fitur Utama
- **Login/Register:** Mudah banget buat daftar atau login buat akses semua fitur di platform.
- **Bikin Curhatan & Diskusi:** Mulai ceritain apa aja yang lagi kamu rasakan atau ikutan nimbrung di berbagai topik yang udah ada.
- **Kelola Postingan:** Edit atau hapus postingan kamu sendiri biar ceritamu tetap rapi.
- **Sukai Postingan:** Tampilin apresiasi dan dukungan kamu buat cerita atau diskusi pengguna lain dengan menyukai.
- **Langganan Topik:** Terus update dengan cerita dan diskusi terbaru dari topik yang kamu ikuti.
- **Komentar:** Bagikan tanggapan, saran, dan opini kamu pada postingan pengguna lain.
- **Ikuti Pengguna:** Pantau cerita atau diskusi terbaru yang dibuat oleh pengguna yang kamu ikuti.
- **Cari Topik:** Temukan cerita atau diskusi yang relevan dengan mudah dan cepat.
- **Profil Pribadi:** Sesuaikan profil kamu buat menampilkan kepribadian dan minat kamu.
- **Fitur Admin:** Admin bisa akses fitur spesial seperti membuat kategori, melihat pengguna aktif, dan mengelola seluruh postingan pengguna.

### Dibuat Dengan


- [Laravel](https://laravel.com)
- [Tailwind CSS](https://tailwindcss.com)
- [AlpineJS](https://alpinejs.dev/)
- [Jetstream](https://jetstream.laravel.com/2.x/introduction.html)


<a href="https://laravel.com"><img src="https://cdn.cdnlogo.com/logos/l/23/laravel.svg" width="100" height="100"></a>
<a href="https://tailwindcss.com"><img src="https://cdn.cdnlogo.com/logos/t/58/tailwindcss.svg" width="100" height="100"></a>
<a href="https://jetstream.laravel.com"><img src="https://laravelnews.imgix.net/images/jetstream.png?ixlib=php-3.3.1" width="200" height="100"></a>



### Instalasi
1. Clone repo
   ```sh
   git clone [https://github.com/HeavenlyProgrammer/CurhatinAja.git](https://github.com/HeavenlyProgrammer/CurhatinAja.git)
Install dependensi Laravel

Bash
composer install
Copy file .env.example menjadi .env, lalu sesuaikan konfigurasi database:

Cuplikan kode
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=curhatinaja
DB_USERNAME=root
DB_PASSWORD=
Buka terminal lalu jalankan perintah ini untuk melakukan key generate:

Bash
php artisan key:generate
Jalankan migrasi dan seeder database:

Bash
php artisan migrate:fresh --seed
Jalankan server lokal:

Bash
php artisan serve

Klik tombol **Copy** di pojok kanan atas kotak kode di atas, lalu tempel langsung ke file `README.md` di VS Code atau editor GitHub.
