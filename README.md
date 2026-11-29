# Nexus Board Game Cafe

Aplikasi web reservasi meja dan katalog permainan untuk **Nexus Board Game Cafe**. Pelanggan dapat melihat daftar meja, memilih jadwal, menambahkan board game ke dalam reservasi, lalu membayar secara online. Pengelola kafe memiliki panel admin untuk mengelola seluruh data operasional.

## Daftar Isi

- [Deskripsi Aplikasi](#deskripsi-aplikasi)
- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Arsitektur dan Struktur Proyek](#arsitektur-dan-struktur-proyek)
- [Struktur Database](#struktur-database)
- [Instalasi](#instalasi)
- [Penggunaan](#penggunaan)
- [Kontribusi](#kontribusi)

## Deskripsi Aplikasi

Nexus Board Game Cafe dibuat untuk menggantikan proses reservasi manual di kafe board game. Selama ini pelanggan harus datang langsung atau menghubungi kasir untuk mengetahui meja yang kosong, jadwal yang tersedia, dan game yang bisa dimainkan. Aplikasi ini memindahkan seluruh alurnya ke web:

1. Pelanggan melihat daftar meja beserta kapasitas, lantai, harga, dan statusnya.
2. Pelanggan memilih meja, tanggal, dan jam bermain, lalu menambahkan game pilihan.
3. Sistem menghitung total biaya dan memastikan jadwal tidak bentrok dengan reservasi lain.
4. Pelanggan membayar melalui metode pembayaran yang tersedia.
5. Admin memantau dan mengelola semua data melalui dashboard.

Aplikasi terdiri dari dua bagian:

- **Sisi publik (`public/`)** untuk pelanggan: beranda, katalog game, detail meja, booking, dan pembayaran.
- **Sisi admin (`admin/`)** untuk pengelola: dashboard dan CRUD seluruh data.

## Fitur Utama

### Pelanggan

- **Registrasi dan login**: validasi nama, format email, minimal 6 karakter password, dan konfirmasi password. Password disimpan dalam bentuk hash.
- **Fitur "ingat saya"**: sesi login dapat bertahan hingga 30 hari.
- **Daftar meja di beranda**: menampilkan foto, nomor meja, lokasi, kapasitas, harga, dan status ketersediaan.
- **Filter meja**: berdasarkan kapasitas, lantai, dan status (tersedia atau tidak tersedia).
- **Katalog game**: pencarian berdasarkan nama serta filter berdasarkan *theme* dan *vibe*.
- **Detail meja**: foto meja, jadwal reservasi yang sudah terisi, dan game unggulan.
- **Booking meja**:
  - Pilih tanggal (tidak boleh sebelum hari ini) dan jam mulai serta selesai pada jam operasional 09:00 sampai 20:00.
  - Validasi jumlah tamu terhadap kapasitas maksimal meja.
  - Pengecekan bentrok jadwal otomatis pada meja dan waktu yang sama.
  - Tambah game ke reservasi dengan filter theme dan vibe secara langsung di halaman booking.
  - Total biaya dihitung dari harga meja dikali durasi, ditambah harga game yang dipilih.
- **Pembayaran**: pilihan metode pembayaran dikelompokkan (E-Wallet, E-Banking, dan Bayar di Tempat), disertai ringkasan reservasi.
- **Halaman sukses pembayaran**: menampilkan total transaksi serta detail meja, tanggal, dan jam.
- **Logout**: menghapus sesi dan cookie sesi.

### Admin

- **Akses khusus admin**: halaman admin hanya dapat dibuka oleh pengguna dengan role `admin`.
- **Dashboard**: ringkasan jumlah data pada setiap tabel.
- **CRUD lengkap** untuk sembilan data: Users, Tables, Games, Theme, Vibes, Reservations, Reservation Games, Payments, dan Payment Method.
- **Pencarian data** pada halaman daftar.
- **Proteksi keamanan**: token CSRF pada setiap form, query terparameter (prepared statement), escape output HTML, konfirmasi sebelum hapus, dan pencegahan admin menghapus akunnya sendiri.

## Teknologi

| Kategori | Teknologi |
| --- | --- |
| Bahasa | PHP (prosedural dengan pola repository) |
| Database | MySQL / MariaDB melalui ekstensi `mysqli` |
| Antarmuka | HTML, Tailwind CSS v4 (browser build via CDN), CSS kustom |
| Font | Poppins (Google Fonts) |
| Skrip klien | JavaScript native (filter game di halaman booking) |
| Server lokal | Laragon (Apache dan MySQL) |
| Version control | Git dan GitHub |

## Arsitektur dan Struktur Proyek

Aplikasi memisahkan tampilan, logika proses, dan akses data ke dalam folder yang berbeda:

```
boardgame_cafe/
├── public/          Halaman untuk pelanggan (tampilan)
├── admin/           Halaman dan CRUD untuk admin
├── actions/         Logika proses form: login, register, booking, payment
├── repositories/    Akses data ke database (query SQL)
├── components/      Potongan tampilan bersama (header, footer)
├── style/           File CSS per halaman
└── assets/          Gambar dan logo
```

Alur kerja satu permintaan:

```
Halaman (public/*.php)
      │  memanggil
      ▼
Action (actions/*.php)      validasi input dan aturan bisnis
      │  memanggil
      ▼
Repository (repositories/*.php)      query ke database
      │
      ▼
MySQL (boardgame_cafe)
```

Ringkasan peran tiap lapisan:

- **Pages**: menampilkan data dan form. File `auth.php` melindungi halaman yang memerlukan login.
- **Actions**: memproses form, memvalidasi input, dan menentukan aturan seperti jam operasional, kapasitas, serta bentrok jadwal.
- **Repositories**: satu class per tabel, misalnya `Tables`, `GamesRepository`, `ReservationsRepository`, `PaymentsRepository`, dan `UserRepository`.
- **Admin CRUD**: `admin/crud.php` adalah mesin CRUD generik. Setiap halaman `list-*.php` hanya berisi konfigurasi kolom dan field, sehingga penambahan data master baru cukup dengan satu file konfigurasi.

## Struktur Database

Nama database: `boardgame_cafe`.

| Tabel | Fungsi |
| --- | --- |
| `users` | Akun pelanggan dan admin (`names`, `email`, `passwords`, `roles`) |
| `tables` | Data meja (`table_number`, `location`, `max_capacity`, `price`, `status`, `img`) |
| `games` | Katalog board game, terhubung ke `theme` dan `vibes` |
| `theme` | Kategori tema game |
| `vibes` | Kategori suasana game |
| `reservations` | Reservasi meja (`user_id`, `table_id`, `reservation_date`, `start_time`, `end_time`, `guest_count`, `total`) |
| `reservation_games` | Game yang ditambahkan pada sebuah reservasi |
| `payments` | Catatan pembayaran reservasi |
| `payment_method` | Daftar metode pembayaran |

> File SQL belum disertakan dalam repositori. Buat database dan tabel sesuai struktur di atas, atau impor dari file dump milik tim.

## Instalasi

### Prasyarat

- [Laragon](https://laragon.org/) (atau XAMPP) dengan PHP 8 ke atas dan MySQL
- Git
- Koneksi internet untuk memuat Tailwind CSS dan Google Fonts dari CDN

### Langkah

1. **Clone repositori** ke folder web server. Untuk Laragon, gunakan `C:\laragon\www`:

   ```bash
   cd C:\laragon\www
   git clone <url-repositori> boardgame_cafe
   ```

2. **Jalankan Laragon** lalu klik *Start All* agar Apache dan MySQL aktif.

3. **Buat database** bernama `boardgame_cafe` melalui HeidiSQL, phpMyAdmin, atau terminal:

   ```bash
   mysql -u root -e "CREATE DATABASE boardgame_cafe"
   ```

4. **Impor struktur dan data** tabel ke database tersebut (lihat bagian [Struktur Database](#struktur-database)).

5. **Sesuaikan koneksi database** bila konfigurasi MySQL Anda berbeda. Edit kedua file berikut:

   - `public/database-connection.php`
   - `admin/database-connection.php`

   ```php
   $databaseHost = "localhost";
   $databaseUsername = "root";
   $databasePassword = "";
   $databaseName = "boardgame_cafe";
   ```

6. **Buka aplikasi** di browser:

   - Pelanggan: `http://localhost/boardgame_cafe/public/homepage.php`
   - Admin: `http://localhost/boardgame_cafe/admin/login.php`

## Penggunaan

### Sebagai pelanggan

1. Buka beranda, lalu daftar akun melalui halaman registrasi dan login.
2. Gunakan filter kapasitas, lantai, atau status untuk mencari meja yang sesuai.
3. Klik meja untuk melihat detail dan jadwal yang sudah terisi, lalu tekan **Book**.
4. Pada halaman booking, isi tanggal, jam mulai, jam selesai, dan jumlah tamu.
5. Pilih game tambahan (opsional) dengan bantuan filter theme dan vibe.
6. Kirim form, lalu pilih metode pembayaran pada halaman pembayaran.
7. Setelah berhasil, halaman konfirmasi menampilkan total dan detail reservasi.

Katalog game juga dapat dibuka sendiri melalui `public/games.php` untuk mencari game berdasarkan nama, theme, atau vibe.

### Sebagai admin

1. Pastikan akun memiliki nilai `roles` sama dengan `admin` pada tabel `users`.
2. Login melalui `admin/login.php`.
3. Dari dashboard, buka menu pada sidebar untuk mengelola data (tambah, ubah, hapus, dan cari).

## Kontribusi

Kontribusi sangat diterima. Berikut alurnya:

1. **Fork** repositori ini.
2. Buat branch baru untuk fitur atau perbaikan:

   ```bash
   git checkout -b fitur/nama-fitur
   ```

3. Lakukan perubahan dan commit dengan pesan yang jelas:

   ```bash
   git add .
   git commit -m "Tambah fitur nama-fitur"
   ```

4. Push branch ke repositori fork Anda:

   ```bash
   git push origin fitur/nama-fitur
   ```

5. Buka **Pull Request** dan jelaskan perubahan yang dibuat.

Panduan singkat:

- Letakkan query SQL di folder `repositories/` dan logika proses form di folder `actions/`.
- Gunakan prepared statement untuk setiap query yang menerima input pengguna.
- Gunakan fungsi escape HTML saat menampilkan data ke halaman.
- Untuk data master baru di admin, buat satu file `list-*.php` berisi konfigurasi lalu daftarkan di `admin/menu.php`.
- Jangan menyertakan kredensial database asli dalam commit.
