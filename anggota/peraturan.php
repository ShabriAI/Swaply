<?php
if(!isset($akun) || $akun['role']!=='anggota'){ header('location: ../'); exit; }
halaman('Peraturan anggota');
?>
<p>Dengan memakai Swaply, kamu setuju mematuhi peraturan berikut. Pelanggaran dapat membuat akun dinonaktifkan oleh admin.</p>

<h2 class="h5 mt-4">Barang yang boleh ditukar</h2>
<ul>
  <li>Barang bekas yang masih layak pakai dan jelas asal-usulnya.</li>
  <li>Kategori terbuka: elektronik, pakaian, buku, perabot, hobi, olahraga, dan lain-lain.</li>
  <li>Foto dan deskripsi wajib jujur, sesuai kondisi asli barang.</li>
</ul>

<h2 class="h5 mt-4">Barang yang dilarang</h2>
<ul>
  <li>Barang ilegal, curian, atau hasil kejahatan.</li>
  <li>Senjata, obat terlarang, hewan dilindungi, dan barang melanggar hukum.</li>
  <li>Barang rusak berat yang tidak dijelaskan kondisinya.</li>
  <li>Barang orang lain yang ditukar tanpa izin pemiliknya.</li>
</ul>

<h2 class="h5 mt-4">Aturan tawaran</h2>
<ul>
  <li>Satu barang hanya boleh ditawarkan memakai satu barang milik sendiri.</li>
  <li>Tidak boleh menawar barang milik sendiri.</li>
  <li>Barang berstatus sudah ditukar tidak dapat ditawar lagi.</li>
  <li>Saat tawaran diterima, tawaran lain untuk kedua barang dibatalkan otomatis.</li>
  <li>Tawaran yang masih menunggu boleh dibatalkan oleh pengirimnya.</li>
</ul>

<h2 class="h5 mt-4">Estimasi dan keadilan tukar</h2>
<ul>
  <li>Isi estimasi dengan nilai wajar dalam rupiah.</li>
  <li>bila selisih estimasi lebih dari 50% dari nilai yang lebih rendah, sistem menampilkan peringatan, bukan memblokir.</li>
  <li>Kedua pihak bertanggung jawab menyepakati nilai tukar secara wajar.</li>
</ul>

<h2 class="h5 mt-4">Serah terima dan keamanan</h2>
<ul>
  <li>Lakukan serah terima di tempat aman dan ramai.</li>
  <li>Periksa barang sebelum bertukar. Swaply tidak menjamin kualitas barang.</li>
  <li>Email hanya ditampilkan setelah tawaran diterima. Jangan menyebarkan email orang lain.</li>
  <li>Semua kesepakatan dan transaksi di luar Swaply (chat pribadi, transfer uang, pengiriman, atau pertemuan) sepenuhnya tanggung jawab masing-masing anggota. Admin Swaply tidak bertanggung jawab atas kerugian, penipuan, pencurian, atau sengketa yang terjadi di luar website.</li>
  <li>Swaply hanya memfasilitasi pertemuan penawaran. Jangan mengirim uang muka, jaminan, atau biaya apa pun kepada anggota lain.</li>
</ul>

<h2 class="h5 mt-4">Konten dan akun</h2>
<ul>
  <li>Satu orang cukup satu akun. Akun palsu atau ganda dapat dinonaktifkan.</li>
  <li>Unggah foto milik sendiri. Jangan unggah gambar yang melanggar hak cipta.</li>
  <li>Dilarang menulis pesan kasar, spam, atau menipu anggota lain.</li>
</ul>

<h2 class="h5 mt-4">Sanksi</h2>
<p>Admin berhak menolak barang, menghapus data yang melanggar, atau menonaktifkan akun tanpa pemberitahuan sebelumnya. Tukar sukses dihitung dari riwayat yang sah.</p>

<p class="mt-4">Belum paham langkah-langkahnya? Baca <a href="./?page=bantuan">Bantuan</a> untuk tata cara dan FAQ.</p>
<?php akhir(); ?>
