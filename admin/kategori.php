<?php
if(!isset($akun) || $akun['role']!=='admin'){ header('location: ../'); exit; }
halaman('Kategori');
?>
<a class="btn btn-primary mb-3" href="./?page=tambah-kategori">Tambah</a>
<?php
tabel(
    $db->show('kategori'),
    ['nama'=>'Nama kategori'],
    function($d){
        ?>
        <a href="./?page=tambah-kategori&id=<?=e($d['id'])?>" class="btn btn-warning">Edit</a>
        <?php tombolHapus('kategori',$d['id']);
    }
);
akhir();
