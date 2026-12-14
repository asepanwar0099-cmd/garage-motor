# Garage Motor

Sistem informasi penjualan, stok, booking, tukar tambah, dan operasional showroom motor trail.

## Instalasi lokal (XAMPP/Laragon)

1. Letakkan folder ini pada `htdocs/garage-motor` atau folder Laragon `www/garage-motor`.
2. Buat database dengan mengimpor `database_garage_motor.sql` melalui phpMyAdmin atau MySQL CLI.
3. Sesuaikan kredensial database di `config/database.php` bila perlu.
4. Jalankan melalui `http://localhost/garage-motor/`.

## Akun demo

- Owner: `owner` / `owner123`
- Admin Penjualan: `sales` / `admin123`
- Admin Gudang: `gudang` / `gudang123`

Pastikan folder `assets/uploads/unit` dapat ditulis oleh web server.

## Hosting GitHub Pages

File [index.html](index.html) adalah situs statis yang siap dipublikasikan melalui GitHub Pages:

1. Push seluruh repository ke branch `main`.
2. Buka repository di GitHub, pilih **Settings > Pages**.
3. Pada **Build and deployment**, pilih **Source: Deploy from a branch**.
4. Pilih branch `main` dan folder `/ (root)`, lalu simpan.
5. GitHub Pages hanya menjalankan bagian statis. Modul PHP/MySQL harus tetap dijalankan pada hosting PHP yang mendukung MySQL.

Gunakan halaman PHP pada hosting terpisah untuk login, database, transaksi, upload unit, dan cetak dokumen.

## Sumber gambar produk

- Foto CRF150L: Wikimedia Commons — [Honda CRF150L left side at Krafton booth](https://commons.wikimedia.org/wiki/File:Honda_CRF150L_left_side_at_Krafton_booth_20230716.jpg)
- Foto KLX: Wikimedia Commons — [Kawasaki KLX 125](https://commons.wikimedia.org/wiki/File:Kawasaki_KLX_125.jpg)
- Foto WR155R: aset publik resmi Yamaha Motor Indonesia

## Jalankan lengkap dengan Docker

Docker menyediakan PHP/Apache dan MariaDB beserta import database otomatis:

```bash
docker compose up --build
```

Buka:

- Situs: `http://localhost:8080/index.html`
- Versi PHP: `http://localhost:8080/pages/public/index.php`
- Login staff: `http://localhost:8080/auth/login.php`

Akun demo telah tersedia dalam file SQL. Untuk produksi, ubah password demo dan kredensial database pada `docker-compose.yml`.
