<?php
if(!isset($akun) || $akun['role']!=='anggota'){ header('location: ../'); exit; }
halaman('Dashboard anggota');
?>
<p>Selamat datang, <?=e($akun['nama'])?>.</p>
<p>Barang saya: <?=e($db->countWhere('barang',['userid'=>$userid]))?></p>
<a class="btn btn-primary" href="./?page=katalog">Buka katalog</a>
<ul class="mt-4">
  <li>Belum tahu aturan tukar barang? <a href="./?page=peraturan">Baca peraturan</a>.</li>
  <li>Belum tahu cara menambahkan barang yang mau di tukar? <a href="./?page=bantuan">Buka bantuan</a>.</li>
</ul>
<?php akhir(); ?>
