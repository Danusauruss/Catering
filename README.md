# Aflah Catering — Landing Page PHP + MySQL

Project ini adalah redesign landing page modern untuk Aflah Catering dengan database MySQL dan panel admin CRUD sederhana.

## Fitur

- Landing page modern, premium, clean, responsive
- Bootstrap 5
- PHP Native + PDO
- MySQL database
- Admin login
- CRUD layanan
- CRUD paket populer
- CRUD galeri
- CRUD testimoni
- CRUD artikel
- Setting kontak, WhatsApp, headline, alamat, dan Google Maps
- Floating WhatsApp button
- Placeholder gambar SVG bawaan, bisa diganti dengan foto asli

## Struktur Folder

```text
aflah-catering-mysql/
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── services.php
│   ├── packages.php
│   ├── gallery.php
│   ├── testimonials.php
│   ├── articles.php
│   └── settings.php
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── img/
├── config/
│   ├── database.php
│   └── helpers.php
├── database/
│   └── aflah_catering.sql
├── uploads/
└── index.php
```

## Cara Install di XAMPP

1. Extract folder `aflah-catering-mysql` ke:

```text
C:/xampp/htdocs/
```

2. Jalankan Apache dan MySQL dari XAMPP.

3. Buka phpMyAdmin:

```text
http://localhost/phpmyadmin
```

4. Import file SQL:

```text
database/aflah_catering.sql
```

Database akan otomatis dibuat dengan nama:

```text
aflah_catering
```

5. Cek konfigurasi database di:

```text
config/database.php
```

Default XAMPP:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'aflah_catering');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', 'http://localhost/aflah-catering-mysql/');
```

6. Buka website:

```text
http://localhost/aflah-catering-mysql/
```

7. Buka admin:

```text
http://localhost/aflah-catering-mysql/admin/login.php
```

Login admin default:

```text
Email    : admin@aflahcatering.test
Password : admin123
```

## Bagian yang Perlu Diganti

- Nomor WhatsApp di menu `Setting`
- Alamat lengkap di menu `Setting`
- Google Maps embed URL di menu `Setting`
- Foto asli makanan/event pada menu `Galeri`
- Paket harga asli pada menu `Paket`
- Artikel SEO sesuai kebutuhan brand

## Catatan Keamanan

Project ini dibuat sebagai starter project yang mudah dipakai untuk tugas, demo, atau pengembangan awal. Untuk production, lakukan beberapa peningkatan:

- Ganti password admin default
- Batasi ukuran file upload
- Tambahkan CSRF token
- Tambahkan validasi MIME lanjutan
- Gunakan HTTPS
- Jangan tampilkan error database ke publik
- Gunakan domain dan konfigurasi server yang aman
