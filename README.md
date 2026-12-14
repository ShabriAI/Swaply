# Swaply

**Swaply** adalah aplikasi web barter barang yang memungkinkan pengguna menawarkan barang miliknya dan mengajukan pertukaran dengan barang milik pengguna lain. Proyek ini dibuat menggunakan PHP native dan MySQL/MariaDB, dengan tampilan berbasis AdminLTE.

Tujuan Swaply adalah menyediakan tempat bagi pengguna untuk menemukan barang yang dibutuhkan, menawarkan barang yang masih layak digunakan, dan mencatat proses barter melalui sistem penawaran.

> **Status proyek:** masih dalam tahap pengembangan dan pengujian lokal. Belum ditujukan untuk penggunaan produksi.

## Fitur

### Anggota

- Membuat akun dan masuk ke aplikasi.
- Melihat katalog barang yang tersedia.
- Mencari dan memfilter barang berdasarkan kata kunci, kategori, dan kondisi.
- Melihat detail barang dan informasi pemilik.
- Menambahkan, mengubah, dan menghapus barang milik sendiri sesuai status barang.
- Mengunggah foto barang berformat JPG, JPEG, atau PNG dengan ukuran maksimal 2 MB.
- Mengajukan tawaran barter menggunakan barang miliknya.
- Melihat tawaran masuk dan tawaran keluar.
- Menerima, menolak, atau membatalkan tawaran sesuai hak pengguna.
- Melihat dan mengubah informasi profil.
- Membaca peraturan dan panduan penggunaan.

### Admin

- Melihat ringkasan data pada dashboard.
- Memoderasi barang yang diajukan anggota dengan menyetujui atau menolaknya.
- Mengelola kategori barang.
- Mengaktifkan atau menonaktifkan akun anggota.
- Melihat laporan riwayat barter yang berhasil.

### Alur barter

1. Anggota mendaftarkan barang yang ingin ditukarkan.
2. Barang menunggu moderasi admin.
3. Setelah disetujui, barang dapat muncul di katalog.
4. Anggota lain memilih barang miliknya untuk diajukan sebagai tawaran.
5. Pemilik barang tujuan dapat menerima atau menolak tawaran.
6. Jika tawaran diterima, sistem memperbarui status barang, membatalkan tawaran lain yang terkait, dan menyimpan catatan pada riwayat barter.

**Catatan:** penerimaan tawaran dicatat oleh aplikasi sebagai barter berhasil. Proses penyerahan barang secara fisik dilakukan oleh pengguna dan tidak diverifikasi langsung oleh Swaply.

## Teknologi

- **PHP native** untuk logika aplikasi.
- **PDO** untuk koneksi dan operasi database dengan prepared statement.
- **MySQL/MariaDB** sebagai basis data.
- **AdminLTE 4** dan Bootstrap 5 untuk antarmuka.
- **HTML, CSS, dan JavaScript** untuk tampilan dan interaksi.

Aplikasi tidak menggunakan framework PHP seperti Laravel.

## Persyaratan

Sebelum menjalankan Swaply, siapkan:

- Web server Apache, misalnya melalui XAMPP.
- PHP 7.4 atau lebih baru.
- MySQL atau MariaDB.
- Ekstensi PHP `PDO`, `pdo_mysql`, `mbstring`, dan `fileinfo`.
- Browser modern.

Beberapa aset tampilan menggunakan CDN, sehingga koneksi internet mungkin diperlukan agar font, ikon, atau pustaka eksternal dapat dimuat dengan sempurna.

## Cara menjalankan di localhost

### 1. Unduh atau clone repository

```bash
git clone https://github.com/ShabriAI/swaply.git
```

Salin folder proyek ke direktori web server. Pada instalasi XAMPP Windows, direktori tersebut biasanya:

```text
C:\xampp\htdocs\Swaply
```

Pastikan nama folder proyek sesuai dengan alamat yang akan dibuka di browser.

### 2. Jalankan Apache dan MySQL

Buka XAMPP Control Panel, kemudian jalankan **Apache** dan **MySQL**.

### 3. Buat database

1. Buka `http://localhost/phpmyadmin/`.
2. Pilih menu **Import**.
3. Pilih file `Database/swaply.sql` dari folder proyek.
4. Jalankan proses import.

File SQL tersebut akan membuat database bernama `swaply`, tabel-tabel yang diperlukan, kategori awal, dan beberapa akun serta data contoh.

### 4. Periksa konfigurasi koneksi database

Pengaturan koneksi berada di:

```text
helpers/database.php
```

Konfigurasi bawaan untuk lingkungan XAMPP adalah:

```php
$this->db = new PDO(
    'mysql:host=localhost;port=3306;dbname=swaply;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]
);
```

Jika username, password, host, atau port MySQL di komputermu berbeda, sesuaikan nilai tersebut. Jangan gunakan konfigurasi akun root tanpa password untuk server produksi.

### 5. Siapkan folder upload

Swaply menyimpan foto barang di folder `uploads` pada root proyek. Buat folder tersebut apabila belum tersedia:

```text
Swaply/
└── uploads/
```

Pastikan Apache/PHP memiliki izin untuk menulis file ke folder tersebut. Pertahankan file `.htaccess` di dalam folder `uploads` apabila tersedia agar aturan pembatasan akses file tetap diterapkan pada server Apache.

Pengaturan PHP juga perlu mengizinkan unggahan setidaknya 2 MB (`upload_max_filesize`) dan ukuran POST yang lebih besar dari batas file tersebut (`post_max_size`).

### 6. Buka aplikasi

Akses alamat berikut melalui browser:

```text
http://localhost/Swaply/
```

## Akun demo

File `Database/swaply.sql` menyediakan akun contoh berikut untuk pengujian lokal:

| Peran | Username | Password |
|---|---|---|
| Admin | `admin` | `password` |
| Anggota | `rani` | `password` |
| Anggota | `bima` | `password` |

Akun tersebut hanya untuk demonstrasi lokal. Ganti atau hapus akun demo sebelum aplikasi digunakan pada server yang dapat diakses publik. Jangan menggunakan password yang sama dengan akun pribadi.

Pengguna juga dapat membuat akun anggota baru melalui halaman **Daftar anggota**.

## Struktur direktori

```text
Swaply/
├── admin/                 # Halaman dan fitur administrator
├── anggota/               # Halaman dan fitur anggota
├── assets/
│   ├── css/               # Stylesheet AdminLTE
│   └── js/                # JavaScript AdminLTE
├── Database/
│   └── swaply.sql         # Struktur database dan data contoh
├── helpers/
│   ├── barter.php         # Fungsi pendukung proses barter
│   ├── database.php       # Class Database dan koneksi PDO
│   ├── layout.php         # Kerangka tampilan AdminLTE
│   ├── security.php       # Fungsi keamanan dan validasi umum
│   ├── tampilan.php       # Komponen tampilan
│   └── upload.php         # Fungsi pengelolaan foto barang
├── uploads/               # File foto barang yang diunggah
├── bootstrap.php          # Inisialisasi session dan konfigurasi aplikasi
├── config.php             # Memuat helper aplikasi
├── index.php              # Halaman login
├── register.php           # Halaman pendaftaran anggota
├── logout.php             # Proses logout
└── README.md               # Dokumentasi proyek
```

## Struktur database

Swaply menggunakan lima tabel utama:

| Tabel | Keterangan |
|---|---|
| `users` | Menyimpan akun, peran, nama, kontak, dan status keaktifan pengguna. |
| `kategori` | Menyimpan kategori barang. |
| `barang` | Menyimpan informasi barang yang ditawarkan anggota. |
| `penawaran` | Menyimpan pengajuan dan status tawaran barter. |
| `riwayat` | Menyimpan catatan barter yang diterima. |

Status barang antara lain `menunggu`, `tersedia`, `ditawar`, `sudah_ditukar`, dan `ditolak`. Status tawaran antara lain `menunggu`, `diterima`, `ditolak`, dan `dibatalkan`.

## Keamanan dan catatan penggunaan

Beberapa mekanisme keamanan yang diterapkan dalam proyek ini meliputi:

- Password disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Operasi database menggunakan PDO prepared statement.
- Form menggunakan token CSRF.
- Output dinamis di-escape menggunakan `htmlspecialchars()` melalui helper `e()`.
- Halaman admin dan anggota memeriksa session serta peran pengguna.
- Foto barang diperiksa berdasarkan ekstensi, MIME, ukuran, dan data gambar sebelum disimpan.
- Proses penerimaan tawaran menggunakan transaksi database untuk menjaga konsistensi perubahan data.

Mekanisme tersebut bukan pengganti audit keamanan menyeluruh. Sebelum deployment, konfigurasi database, session HTTPS, izin folder upload, akun demo, penanganan error, dan konfigurasi web server harus ditinjau kembali.

## Pengembang

**ShabriAI** — proyek aplikasi web Swaply.

---

Swaply dibuat sebagai proyek pengembangan aplikasi web untuk mempelajari penerapan PHP native, pengelolaan database relasional, autentikasi pengguna, serta alur transaksi barter barang.
