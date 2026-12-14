<?php
if(!isset($akun) || $akun['role']!=='admin'){ header('location: ../'); exit; }
$id=nomor($_GET,'id');
if($_SERVER['REQUEST_METHOD']!=='POST'){
    konfirmasiHapus();
    return;
}
cekToken($_POST);
try {
    $ada=$db->del('kategori',['id'=>$id]);
    pindah('kategori',$ada ? 'Kategori dihapus.' : 'Kategori tidak ditemukan.');
} catch(PDOException $e){
    if(($e->errorInfo[1] ?? 0)!==1451) throw $e;
    pindah('kategori','Kategori masih dipakai barang.');
}
