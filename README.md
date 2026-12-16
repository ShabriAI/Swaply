# Swaply

**Swaply** adalah aplikasi web barter barang yang memungkinkan pengguna menawarkan barang miliknya dan mengajukan pertukaran dengan barang milik pengguna lain. Proyek ini dibuat menggunakan PHP native dan MySQL dengan tampilan berbasis AdminLTE.

Tujuan Swaply adalah menyediakan tempat bagi pengguna untuk menemukan barang yang dibutuhkan, menawarkan barang yang masih layak digunakan, dan mencatat proses barter melalui sistem penawaran.

**Link Website:** [swaply.free.nf](https://swaply.free.nf/)

> **Status proyek:** masih dalam tahap pengembangan dan pengujian lokal. Belum ditujukan untuk penggunaan produksi.

Landing Page: 


<img width="1348" height="670" alt="image" src="https://github.com/user-attachments/assets/3b95e3d4-48b5-4c0e-af36-5a3ad1850cd8" />

## Fitur

### Anggota
kjashdjkllkasdlkjas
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
- **MySQL** sebagai basis data.
- **AdminLTE 4** dan Bootstrap 5 untuk antarmuka.
- **HTML, CSS, dan JavaScript** untuk tampilan dan interaksi.

Beberapa aset tampilan menggunakan CDN, sehingga koneksi internet mungkin diperlukan agar font, ikon, atau pustaka eksternal dapat dimuat dengan sempurna.

## Struktur direktori

```text
Swaply/
├── admin/                    # Halaman & fitur admin (route.php = dispatcher)
├── anggota/                  # Halaman & fitur anggota (route.php = dispatcher)
├── assets/
│   ├── css/                  # adminlte.css, login.css
│   └── js/                   # adminlte.js
├── Database/
│   └── skema.sql             # Struktur tabel (satu-satunya file SQL di repo)
├── helpers/
│   ├── barter.php            # Fungsi pendukung proses barter
│   ├── database.php          # Class Database dan koneksi PDO
│   ├── layout.php            # Kerangka tampilan AdminLTE
│   ├── security.php          # Fungsi keamanan dan validasi umum
│   ├── tampilan.php          # Komponen tampilan
│   └── upload.php            # Pengelolaan foto barang
├── uploads/                  # File foto barang yang diunggah
│   └── .htaccess             # Tolak akses selain foto berformat aman
├── bootstrap.php             # Inisialisasi session
├── config.php                # Memuat helper aplikasi
├── config.local.example.php  # Contoh kredensial database hosting
├── index.php                 # Halaman login
├── register.php              # Pendaftaran anggota
├── logout.php                # Proses logout
├── panduan.php               # Contoh pemakaian class Database (khusus developer)
├── .htaccess                 # HTTPS, tolak listing, tolak akses .md/.sql
├── .gitignore
└── README.md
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

## Pengembang

**ShabriAI** — proyek aplikasi web Swaply.

---

Swaply dibuat sebagai proyek pengembangan aplikasi web untuk mempelajari penerapan PHP native, pengelolaan database relasional, autentikasi pengguna, serta alur transaksi barter barang.
