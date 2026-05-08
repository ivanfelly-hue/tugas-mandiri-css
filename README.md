# AuraVoices Landing Page

Landing page portfolio Voice Over Talent modern menggunakan HTML5, CSS3, dan PHP Native. Project ini memakai MVC sederhana dan OOP sederhana tanpa database, tanpa JavaScript, tanpa CRUD, tanpa login, dan tanpa framework.

## Struktur Folder

```text
/project-root
|-- /app
|   |-- /controllers
|   |   `-- HomeController.php
|   |-- /core
|   |   |-- Controller.php
|   |   `-- Router.php
|   `-- /views
|       |-- /layouts
|       |   |-- header.php
|       |   `-- footer.php
|       `-- /home
|           `-- index.php
|-- /public
|   |-- /assets
|   |   |-- /css
|   |   |   `-- style.css
|   |   `-- /images
|   |       |-- profile-voice.svg
|   |       |-- portfolio-commercial.svg
|   |       |-- portfolio-dubbing.svg
|   |       `-- portfolio-company.svg
|   `-- index.php
|-- .htaccess
`-- README.md
```

## Cara Menjalankan

### Laragon atau XAMPP

1. Simpan folder project di `C:\laragon\www\PORTOPOLIO`.
2. Jalankan Apache.
3. Buka `http://localhost/PORTOPOLIO/public`.

### PHP Built-in Server

```bash
php -S 127.0.0.1:8000 -t public
```

Lalu buka `http://127.0.0.1:8000`.

## Catatan Hosting

- Upload semua file ke hosting.
- Jika bisa mengatur document root, arahkan ke folder `public`.
- Jika tidak bisa mengatur document root, gunakan `.htaccess` root yang sudah tersedia.
- Tidak perlu database, phpMyAdmin, migration, table, atau konfigurasi MySQL.

## Teknologi

- HTML5
- CSS3
- PHP Native
- MVC sederhana
- OOP sederhana

## Batasan

Project ini tidak menggunakan JavaScript, jQuery, AJAX, API eksternal, database, MySQL, PDO, CRUD, login, Laravel, React, Vue, NodeJS, TypeScript, atau framework apapun.

