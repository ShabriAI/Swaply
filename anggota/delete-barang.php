<?php
if(!isset($akun) || $akun['role']!=='anggota'){ header('location: ../'); exit; }
$id=nomor($_GET,'id');
$data=$db->get('barang',['id'=>$id,'userid'=>$userid]);
if(!$data || in_array($data['status'],['ditawar','sudah_ditukar'],true)){
    pindah('barang-saya','Barang tidak dapat dihapus.');
    return;
}
if($_SERVER['REQUEST_METHOD']!=='POST'){
    konfirmasiHapus();
    return;
}
cekToken($_POST);
try {
    $foto=$db->transaksi(function() use ($db,$id,$userid){
        $sql="SELECT foto, status
            FROM barang
            WHERE id=? AND userid=?
            FOR UPDATE";
        $d=$db->sql($sql,[$id,$userid])[0] ?? null;
        if(!$d || in_array($d['status'],['ditawar','sudah_ditukar'],true)){
            throw new DomainException('Barang tidak dapat dihapus.');
        }
        // hapus tawaran lama yang tidak berhasil
        $sql="DELETE FROM penawaran
            WHERE (barangasal=? OR barangtujuan=?)
            AND status IN (?,?)";
        $db->sql($sql,[$id,$id,'ditolak','dibatalkan']);
        $db->del('barang',['id'=>$id,'userid'=>$userid]);
        return $d['foto'];
    });
    buangFoto($foto);
    pindah('barang-saya','Barang dihapus.');
} catch(DomainException $e){
    pindah('barang-saya',$e->getMessage());
}
