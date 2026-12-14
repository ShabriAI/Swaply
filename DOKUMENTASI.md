# Dokumentasi Struktur Proyek Swaply

Swaply adalah aplikasi web barter barang berbasis **PHP native + MySQL (PDO)** dengan tampilan **Bootstrap 5 / AdminLTE** (file CSS-JS lokal di `assets/`). Tidak memakai framework, Composer, atau build tool.

Dokumen ini hanya catatan. Tidak dipanggil oleh aplikasi dan tidak memengaruhi jalannya program. Boleh dihapus kapan saja.

---

## Gambaran alur

```
index.php (login)  →  admin/  atau  anggota/  →  route.php memilih halaman sesuai ?page=
```

- Login memeriksa tabel `users`, lalu menyimpan `role` + `id` di session dan mengarahkan ke folder sesuai peran.
- Setiap halaman di `admin/` dan `anggota/` diawali pemeriksaan session (`$akun['role']`), jadi tidak bisa dibuka langsung tanpa login.
- Semua form memakai token CSRF (`token()` / `cekToken()` di `helpers/security.php`).
- Aksi POST dijalankan **sebelum** kerangka halaman dicetak, memakai peta `$aksiPost` di `admin/index.php` dan `anggota/index.php`. Ini pola **Post/Redirect/Get**: proses dulu, redirect, baru tampil. Jika validasi gagal, pesan dan isian disimpan di session lalu halaman form ditampilkan kembali lewat GET.

---

## Struktur file inti

```
bootstrap.php          sesi + pemuat konfigurasi
config.php             pemuat helper
helpers/
  database.php         class Database (PDO)
  security.php         escape, input, panjang, CSRF, redirect, PRG
  barter.php           aturan & status barter
  upload.php           tampil & hapus foto barang
  tampilan.php         potongan HTML halaman (main, tabel, konfirmasi)
  layout.php           kerangka AdminLTE (header, sidebar, footer)
admin/  anggota/       portal per peran + route.php masing-masing
assets/                CSS-JS AdminLTE lokal
uploads/               foto barang yang diunggah
Database/swaply.sql    skema + data contoh
```

### `bootstrap.php`

Satu-satunya tempat `session_start()` dipanggil. Semua entry point memuat file ini lebih dulu.

- `session.use_strict_mode=1` — ID sesi yang tidak dikenal server ditolak.
- `session.use_only_cookies=1` — ID sesi tidak diterima lewat URL.
- Cookie sesi: `HttpOnly`, `SameSite=Lax`, `Secure` otomatis bila halaman dibuka lewat HTTPS, `path=/`, tanpa masa berlaku (sesi berakhir saat browser ditutup).
- Terakhir memuat `config.php`.

### `config.php`

Sekarang **hanya pemuat**. Tidak berisi fungsi apa pun. Tugasnya `require_once` keenam file di `helpers/`:

```php
require_once __DIR__.'/helpers/database.php';
require_once __DIR__.'/helpers/security.php';
require_once __DIR__.'/helpers/barter.php';
require_once __DIR__.'/helpers/upload.php';
require_once __DIR__.'/helpers/tampilan.php';
require_once __DIR__.'/helpers/layout.php';
```

### `helpers/database.php`

Class `Database` sebagai pembungkus PDO. Koneksi dibuat di konstruktor dengan `charset=utf8mb4`, `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, dan `EMULATE_PREPARES=false` (prepared statement asli dari MySQL).

| Metode | Guna |
|---|---|
| `show($tabel)` | Semua baris satu tabel. |
| `get($tabel,$where)` | Satu baris pertama sesuai kondisi. |
| `getWhere($tabel,$where)` | Semua baris sesuai kondisi. |
| `countWhere($tabel,$where)` | Jumlah baris sesuai kondisi. |
| `del($tabel,$where)` | Hapus, mengembalikan jumlah baris terhapus. |
| `insert($tabel,$data)` | Insert, mengembalikan jumlah baris masuk (`rowCount()`). |
| `lastId()` | ID baris terakhir yang baru dimasukkan. Terpisah dari `insert()` agar nilai kembalian tidak ambigu. |
| `save($tabel,$set,$where)` | Update, mengembalikan jumlah baris berubah. |
| `sql($sql,$params)` | Query bebas dengan parameter; hasil `fetchAll()` atau `rowCount()`. |
| `transaksi($callable)` | Bungkus `beginTransaction`/`commit`/`rollBack`. |

Nama tabel dan kolom yang masuk ke SQL dinamis divalidasi dengan `preg_match('/^[a-zA-Z0-9_]+$/D')`. Nilai selalu dikirim sebagai parameter, bukan disisipkan ke string SQL.

### `helpers/security.php`

| Fungsi | Guna |
|---|---|
| `e($nilai)` | Escape HTML (`htmlspecialchars`, `ENT_QUOTES`, UTF-8). |
| `teks($sumber,$nama)` | Ambil input string dan `trim()`. |
| `nomor($sumber,$nama)` | Ambil input bilangan bulat ≥ 1, selain itu `0`. |
| `panjang($nilai)` | `mb_strlen()` — hitung karakter UTF-8, bukan byte. |
| `token()` | Token CSRF per sesi (dibuat sekali, lalu dipakai ulang). |
| `cekToken($sumber)` | Bandingkan token dengan `hash_equals()`; gagal → HTTP 403. |
| `kolomToken()` | Cetak `<input type="hidden" name="token" …>`. |
| `pindah($p,$pesan)` | Simpan pesan flash, kirim `Location` (setiap parameter di-`rawurlencode()`), lalu `exit`. |
| `halamanQuery($p)` | Susun query string `?page=…` dengan nilai ter-encode. |
| `gagal($p,$pesan,$isian)` | Pola PRG: simpan pesan + isian ke session, redirect ke form. |
| `galat()` | Ambil pesan + isian tadi sekali pakai (lalu dihapus dari session). |

Token CSRF **tidak** dirotasi pada setiap redirect, supaya form yang masih terbuka di tab lain tidak batal. Token lama hilang saat login/daftar (sesi diganti total), sehingga token baru terbentuk untuk sesi baru.

`pindah()` memakai header `Location`. Jika kerangka halaman sudah terlanjur tercetak (redirect dari dalam `route.php`), header tidak bisa dikirim, jadi fungsi ini jatuh ke `location.replace()` di browser — halaman tetap berpindah, bukan berhenti setengah jadi.

### `helpers/barter.php`

| Fungsi | Guna |
|---|---|
| `peringatan($a,$b)` | `true` bila selisih estimasi lebih dari 50% dari nilai terkecil. |
| `kunciBarang($db)` | `SELECT … FOR UPDATE` seluruh baris `barang`, mengembalikan peta `id => status`. Dipakai di dalam transaksi agar status tidak berubah di tengah proses. |
| `statusBarang($db,$id)` | Hitung tawaran `menunggu` terkait satu barang, lalu set `ditawar` atau `tersedia`. |
| `daftarTawaran($db,$userid,$masuk)` | Query tawaran masuk/keluar beserta judul barang dan identitas kedua pihak. Email lawan hanya dibuka setelah tawaran `diterima`. |
| `kondisiBarang()` | Daftar kondisi: `baru`, `seperti_baru`, `bagus`, `layak_pakai`. |

### `helpers/upload.php`

| Fungsi | Guna |
|---|---|
| `fotoBarang($foto)` | Cetak `<img>` dari `uploads/` bila nama file ada. |
| `buangFoto($foto)` | Hapus file foto, hanya jika namanya cocok pola `32 hex + .jpg/.jpeg/.png`. Mencegah penghapusan file sembarangan. |

Validasi unggahan sendiri ada di `anggota/form-barang.php`: batas 2 MB, ekstensi `jpg/jpeg/png`, tipe MIME asli diperiksa dengan `finfo`, dan gambar dipastikan valid lewat `getimagesize()`. Nama file dibuat acak (`bin2hex(random_bytes(16))`) sehingga tidak bisa ditebak.

### `helpers/tampilan.php`

| Fungsi | Guna |
|---|---|
| `halaman($judul)` | Buka `<main>` + judul + breadcrumb + kartu + pesan flash. |
| `akhir()` | Tutup struktur yang dibuka `halaman()`. |
| `tabel($data,$kolom,$opsi)` | Tabel data dengan kolom No, isi, dan kolom Opsi opsional. |
| `opsiTawaran($d,$masuk)` | Peringatan selisih, kontak setelah diterima, tombol terima/tolak/batal. |
| `tombolHapus($entitas,$id)` | Tautan GET ke halaman konfirmasi hapus. |
| `modalFoto()` | Dialog pratinjau foto (tutup lewat tombol, klik luar, atau Esc). |
| `konfirmasiHapus()` | Halaman konfirmasi + form POST bertoken (satu-satunya titik konfirmasi). |

### `helpers/layout.php`

| Fungsi | Guna |
|---|---|
| `layoutAtas($judul,$label,$menu,$akun)` | Cetak `<head>`, header AdminLTE, sidebar dari `$menu`, dan nama akun. |
| `layoutBawah($label)` | Tutup `<main>`, footer, muat JS AdminLTE. |

Dipakai bersama oleh `admin/index.php` dan `anggota/index.php`, sehingga HTML kerangka tidak lagi diduplikasi. Isi halaman tetap dimuat lewat `route.php` di antara keduanya.

---

## File di root

| File | Fungsi |
|---|---|
| `bootstrap.php` | Konfigurasi sesi + `session_start()` + pemuat `config.php`. |
| `config.php` | Pemuat keenam helper. |
| `index.php` | Halaman **login**. Memverifikasi user + password (`password_verify`), regenerasi ID sesi, arahkan ke dashboard sesuai role. |
| `register.php` | Halaman **daftar anggota baru**. Validasi username, nama, email, kata sandi, lalu simpan dengan `password_hash`. |
| `logout.php` | Validasi token, kosongkan session, hapus cookie, kembali ke login. |
| `panduan.php` | Catatan contoh pemakaian class `Database` (sebagian besar baris dikomentari). Bukan halaman aktif. |

---

## Folder `admin/`

| File | Fungsi |
|---|---|
| `index.php` | Entry point admin: cek session, ambil akun (`id, nama, role`), jalankan `$aksiPost` bila POST, lalu `layoutAtas()` → `route.php` → `layoutBawah()`. |
| `route.php` | Router admin (switch-case). `barang`, `setujui-barang`, `kategori`, `tambah-kategori`, `hapus-kategori`, `users`, `laporan`; default `dashboard`. |
| `dashboard.php` | Ringkasan angka: jumlah pengguna, jumlah barang, jumlah tukar sukses. |
| `barang.php` | **Moderasi barang.** Semua barang; yang `menunggu` punya tombol Setujui/Tolak. Link "Foto" membuka modal pratinjau. |
| `setujui-barang.php` | Ubah status `menunggu` → `tersedia` atau `ditolak`. |
| `kategori.php` | Daftar kategori dengan tombol Tambah/Edit/Hapus. |
| `form-kategori.php` | Form tambah/edit kategori (maksimal 60 karakter, unik). Validasi gagal → PRG kembali ke form. |
| `delete-kategori.php` | GET menampilkan konfirmasi; POST bertoken menjalankan hapus. Ditolak bila kategori masih dipakai barang (foreign key). |
| `users.php` | Kelola pengguna: daftar akun dan tombol Aktifkan/Nonaktifkan untuk akun anggota. |
| `laporan.php` | Laporan tukar sukses: gabungan `riwayat`, `penawaran`, `barang`, `users`. |

---

## Folder `anggota/`

| File | Fungsi |
|---|---|
| `index.php` | Entry point anggota: cek session, ambil akun (`id, nama, role, user, kontak`), jalankan `$aksiPost` bila POST, lalu `layoutAtas()` → `route.php` → `layoutBawah()`. |
| `route.php` | Router anggota (switch-case). `katalog`, `detail-barang`, `barang-saya`, `tambah-barang`, `hapus-barang`, `tawaran-masuk`, `tawaran-keluar`, `ajukan-tawaran`, `proses-tawaran`, `profil`, `peraturan`, `bantuan`; default `dashboard`. |
| `dashboard.php` | Sambutan + jumlah barang milik user + tautan ke katalog, peraturan, bantuan. |
| `katalog.php` | Katalog barang `tersedia`/`ditawar` milik akun aktif. Filter kata kunci, kategori, kondisi. |
| `detail-barang.php` | Detail barang: foto, deskripsi, pemilik, kategori, kondisi, estimasi, status. Tombol "Ajukan tawaran" bila bukan barang sendiri. |
| `barang-saya.php` | Barang milik user dengan tombol Detail, Edit, Hapus (Edit/Hapus disembunyikan saat `ditawar` atau `sudah_ditukar`). |
| `form-barang.php` | Tambah/edit barang: judul, deskripsi, kategori, kondisi, estimasi, foto (JPG/JPEG/PNG, maks 2 MB, MIME asli + `getimagesize`). Setelah disimpan status kembali `menunggu`. Foto lama dihapus bila diganti. |
| `delete-barang.php` | GET konfirmasi, POST bertoken menghapus barang milik sendiri bila belum ditawar/ditukar, membersihkan tawaran gagal dan file foto. |
| `form-penawaran.php` | Ajukan tukar: pilih barang sendiri untuk ditukar dengan barang tujuan. Menolak tawaran ke diri sendiri dan tawaran ganda; memperingatkan selisih estimasi > 50%. |
| `proses-tawaran.php` | **Terima** / **Tolak** (penerima) atau **Batalkan** (pengirim). Bila diterima: barang jadi `sudah_ditukar`, tawaran terkait dibatalkan otomatis, catatan masuk `riwayat`. |
| `tawaran-masuk.php` | Tawaran yang masuk ke barang milik user. |
| `tawaran-keluar.php` | Tawaran yang dikirim user. |
| `profil.php` | Lihat/ubah nama + email (`kontak`) dan statistik tukar sukses. |
| `peraturan.php` | Halaman statis aturan pemakaian. |
| `bantuan.php` | Halaman statis tata cara + FAQ. |

---

## Folder lain

| Folder | Fungsi |
|---|---|
| `assets/` | `css/adminlte.css` (Bootstrap + AdminLTE digabung), `js/adminlte.js` (sidebar/menu). File `.map` hanya untuk debugging. |
| `Database/` | `swaply.sql`: pembuat database, tabel, dan data contoh. |
| `uploads/` | Foto barang. `.htaccess` di dalamnya mematikan eksekusi skrip — jangan diubah. |
| `helpers/` | Enam file helper yang dirinci di atas. |

---

## Tabel database (`Database/swaply.sql`)

| Tabel | Isi |
|---|---|
| `users` | Akun: `user`, `pass` (hash), `role` (admin/anggota), `nama`, `kontak` (dipakai sebagai email), `aktif`. |
| `kategori` | Nama kategori barang (unik). |
| `barang` | Barang anggota: pemilik, kategori, judul, deskripsi, kondisi, estimasi, foto, status, tanggal. |
| `penawaran` | Tawaran barter: barang asal, barang tujuan, pesan, status, tanggal. |
| `riwayat` | Catatan tukar sukses: mengacu ke satu `penawaran`, pengirim, penerima, tanggal. |

### Arti status barang
`menunggu` (baru diedit, belum dimoderasi) → `tersedia` (tampil di katalog) → `ditawar` (ada tawaran aktif) → `sudah_ditukar`. Ada juga `ditolak` bila moderator menolak.

### Arti status tawaran
`menunggu` (belum dijawab) → `diterima` (barter selesai) / `ditolak` (ditolak penerima) / `dibatalkan` (ditarik pengirim atau batal otomatis).

---

## Akun demo (data seed)

| Username | Kata sandi | Role |
|---|---|---|
| `admin` | `password` | admin |
| `rani` | `password` | anggota |
| `bima` | `password` | anggota |

Akun tambahan seperti `test1`, `test2`, `test3`, `admin1` hanya ada bila ditambahkan sendiri saat pengujian lokal — bukan bagian skema seed.

Hanya untuk penggunaan lokal. Ganti sebelum dipakai di server sungguhan.

---

## Persiapan sebelum deployment

1. **Kredensial database.** Saat ini `helpers/database.php` memakai `root` tanpa kata sandi untuk MySQL lokal XAMPP. Sebelum online, buat user MySQL khusus dengan hak minimal (SELECT/INSERT/UPDATE/DELETE pada database `swaply` saja), beri kata sandi kuat, lalu ubah host, nama database, user, dan sandi di konstruktor `Database`.
2. **Akun demo.** Ganti kata sandi `admin`, hapus akun contoh yang tidak dipakai, dan pastikan tidak ada akun uji (`test*`) yang masih aktif.
3. **HTTPS.** Cookie sesi sudah otomatis memakai `Secure` bila `$_SERVER['HTTPS']` terisi, jadi pasang sertifikat TLS di server. Tanpa HTTPS, cookie tetap terkirim lewat koneksi biasa.
4. **Error.** Matikan `display_errors` di `php.ini` produksi; arahkan `error_log` ke file yang tidak bisa diakses web.
5. **Hak tulis `uploads/`.** Folder harus dapat ditulis proses PHP, tetapi eksekusi skrip di dalamnya harus tetap mati (`.htaccess` sudah mengaturnya untuk Apache; di server lain atur setara).
6. **Koneksi database gagal.** Pesan galat hanya ditulis ke `error_log`, pengunjung melihat pesan umum. Cek log server, bukan halaman.
7. **Backup.** Simpan salinan `Database/swaply.sql` dan folder `uploads/` sebelum pemasangan atau migrasi.
8. **Cadangan kode lokal.** Ia memakai `localhost`, `root`, tanpa sandi, dan akun demo. Jangan membawa berkas itu apa adanya ke produksi.

---

## Catatan teknis singkat

- **Keamanan**: semua output teks lewat `e()`, query memakai prepared statement, form memakai token CSRF, upload dicek MIME + `getimagesize`, akses halaman dicek per role, nama file upload diacak.
- **Validasi panjang** memakai `mb_strlen()` (karakter), kecuali kata sandi yang tetap dihitung byte karena batas bcrypt 72 byte.
- **Tema**: `data-bs-theme="dark"` pada sidebar berasal dari Bootstrap 5.3 di dalam `adminlte.css`.
- **Source map** (`*.map`) tidak dibutuhkan saat runtime; aman dihapus untuk produksi.
