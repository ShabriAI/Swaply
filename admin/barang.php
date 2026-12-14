<?php
if(!isset($akun) || $akun['role']!=='admin'){ header('location: ../'); exit; }
$sql="SELECT b.*, u.nama
    FROM barang b
    JOIN users u ON u.id=b.userid
    ORDER BY b.tanggal DESC, b.id DESC";
$data=$db->sql($sql);
halaman('Moderasi barang');
tabel(
    $data,
    ['judul'=>'Barang','deskripsi'=>'Deskripsi','nama'=>'Pemilik','status'=>'Status'],
    function($d){
        if($d['foto']){
            ?>
            <a href="../uploads/<?=e(rawurlencode($d['foto']))?>" target="_blank" onclick="lihatFoto(this.href);return false">Foto</a>
            <?php
        }
        if($d['status']!=='menunggu') return;
        ?>
        <form method="post" action="./?page=setujui-barang&id=<?=e($d['id'])?>">
          <?php kolomToken(); ?>
          <button class="btn btn-success" name="csimpan" value="tersedia">Setujui</button>
          <button class="btn btn-danger" name="csimpan" value="ditolak">Tolak</button>
        </form>
        <?php
    }
);
modalFoto();
akhir();
