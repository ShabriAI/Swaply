<?php
if(!isset($akun) || $akun['role']!=='anggota'){ header('location: ../'); exit; }
halaman('Bantuan');
?>
<h2 class="h5">Tata cara menggunakan Swaply</h2>
<ol>
  <li>
    <strong>Pasang barang.</strong>
    Buka <a href="./?page=barang-saya">Barang saya</a>, klik Tambah, lalu isi data barang.
    Foto opsional: JPG, JPEG, atau PNG, maksimal 2 MB.
    Barang masuk katalog setelah disetujui admin.
  </li>
  <li>
    <strong>Ajukan tawaran.</strong>
    Cari barang milik anggota lain di <a href="./?page=katalog">Katalog</a>.
    Buka Detail, klik Ajukan tawaran, pilih barang milikmu, lalu kirim.
  </li>
  <li>
    <strong>Kelola tawaran.</strong>
    Buka <a href="./?page=tawaran-masuk">Tawaran masuk</a> untuk menerima atau menolak.
    Buka <a href="./?page=tawaran-keluar">Tawaran keluar</a> untuk membatalkan tawaran yang masih menunggu.
  </li>
  <li>
    <strong>Atur serah terima.</strong>
    Setelah tawaran diterima, lihat email di halaman tawaran.
    Hubungi pasangan barter secara langsung untuk menyepakati serah terima.
  </li>
</ol>

<h2 class="h5 mt-4">Pertanyaan umum (FAQ)</h2>
<details class="border rounded p-3 mb-2">
  <summary class="fw-semibold">Apakah pesan tawaran dikirim ke Gmail?</summary>
  <p class="mt-2 mb-0">Tidak. Pesan hanya muncul di halaman tawaran Swaply. Alamat email yang ditampilkan setelah tawaran diterima adalah kontak yang bisa kamu hubungi secara manual.</p>
</details>
<details class="border rounded p-3 mb-2">
  <summary class="fw-semibold">Kenapa barang saya belum muncul di katalog?</summary>
  <p class="mt-2 mb-0">Barang baru atau yang baru diedit perlu disetujui admin. Cek statusnya di Barang saya.</p>
</details>
<details class="border rounded p-3 mb-2">
  <summary class="fw-semibold">Apakah selisih estimasi lebih dari 50% memblokir tawaran?</summary>
  <p class="mt-2 mb-0">Tidak. Angka itu dihitung dari estimasi yang lebih rendah dan hanya menjadi peringatan. Kedua pihak tetap bisa menyepakati barter.</p>
</details>
<details class="border rounded p-3 mb-2">
  <summary class="fw-semibold">Apa yang terjadi setelah tawaran diterima?</summary>
  <p class="mt-2 mb-0">Kedua barang berstatus sudah ditukar. Tawaran lain yang masih menunggu untuk kedua barang dibatalkan otomatis. Jumlah tukar sukses bertambah di Profil.</p>
</details>
<?php akhir(); ?>
