<?php

function peringatan($a,$b){
    return min($a,$b)*1.5 < max($a,$b);
}

function kunciBarang($db){
    // Mengunci seluruh baris barang selama transaksi agar status barter tidak
    // berubah di tengah proses, lalu mengembalikan peta id => status.
    $sql="SELECT id, userid, status
        FROM barang
        ORDER BY id
        FOR UPDATE";
    return array_column($db->sql($sql),'status','id');
}

function statusBarang($db,$id){
    $sql="SELECT COUNT(*) AS jumlah
        FROM penawaran
        WHERE status=?
        AND (barangasal=? OR barangtujuan=?)";
    $data=$db->sql($sql,['menunggu',$id,$id]);
    $db->sql('UPDATE barang SET status=? WHERE id=? AND status IN (?,?)',[$data[0]['jumlah'] ? 'ditawar' : 'tersedia',$id,'tersedia','ditawar']);
}

function daftarTawaran($db,$userid,$masuk){
    // Tawaran masuk dicocokkan ke pemilik barang tujuan, tawaran keluar ke pemilik barang asal.
    $kolom=$masuk ? 'b.userid' : 'a.userid';
    $sql="SELECT
            p.*,
            a.judul AS asal,
            b.judul AS tujuan,
            a.estimasi AS nilaiasal,
            b.estimasi AS nilaitujuan,
            u.nama AS pengirim,
            v.nama AS penerima,
            IF(p.status=?,u.kontak,NULL) AS kontakpengirim,
            IF(p.status=?,v.kontak,NULL) AS kontakpenerima
        FROM penawaran p
        JOIN barang a ON a.id=p.barangasal
        JOIN barang b ON b.id=p.barangtujuan
        JOIN users u ON u.id=a.userid
        JOIN users v ON v.id=b.userid
        WHERE $kolom=?
        ORDER BY p.id DESC";
    return $db->sql($sql,['diterima','diterima',$userid]);
}

function kondisiBarang(){
    return ['baru'=>'Baru','seperti_baru'=>'Seperti baru','bagus'=>'Bagus','layak_pakai'=>'Layak pakai'];
}
