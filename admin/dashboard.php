<?php
if(!isset($akun) || $akun['role']!=='admin'){ header('location: ../'); exit; }
halaman('Dashboard admin');
?>
<dl>
  <dt>Jumlah pengguna</dt>
  <dd><?=e($db->countWhere('users',[]))?></dd>
  <dt>Jumlah barang</dt>
  <dd><?=e($db->countWhere('barang',[]))?></dd>
  <dt>Tukar sukses</dt>
  <dd><?=e($db->countWhere('riwayat',[]))?></dd>
</dl>
<?php akhir(); ?>
