<?php
if(!isset($akun) || $akun['role']!=='anggota'){ header('location: ../'); exit; }
halaman('Barang saya');
?>
<a class="btn btn-primary mb-3" href="./?page=tambah-barang">Tambah</a>
<?php
tabel(
    $db->getWhere('barang',['userid'=>$userid]),
    ['judul'=>'Barang','kondisi'=>'Kondisi','estimasi'=>'Estimasi (Rp)','status'=>'Status'],
    function($d){
        ?>
        <a class="btn btn-outline-secondary" href="./?page=detail-barang&id=<?=e($d['id'])?>">Detail</a>
        <?php if(!in_array($d['status'],['ditawar','sudah_ditukar'],true)){ ?>
        <a class="btn btn-warning" href="./?page=tambah-barang&id=<?=e($d['id'])?>">Edit</a>
        <?php tombolHapus('barang',$d['id']); } ?>
        <?php
    }
);
akhir();
