<?php
if(!isset($akun) || $akun['role']!=='admin'){ header('location: ../'); exit; }
cekToken($_POST);
$id=nomor($_GET,'id');
$status=teks($_POST,'csimpan');
$ada=0;
if(in_array($status,['tersedia','ditolak'],true)){
    $sql="UPDATE barang
        SET status=?
        WHERE id=? AND status=?";
    $ada=$db->sql($sql,[$status,$id,'menunggu']);
}
pindah('barang',$ada ? 'Moderasi disimpan.' : 'Barang tidak lagi menunggu moderasi.');
