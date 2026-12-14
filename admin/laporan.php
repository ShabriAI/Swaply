<?php
if(!isset($akun) || $akun['role']!=='admin'){ header('location: ../'); exit; }
halaman('Laporan tukar sukses');
$sql="SELECT
        r.tanggal,
        u.nama AS pengirim,
        v.nama AS penerima,
        a.judul AS asal,
        b.judul AS tujuan
    FROM riwayat r
    JOIN users u ON u.id=r.pengirim
    JOIN users v ON v.id=r.penerima
    JOIN penawaran p ON p.id=r.penawaranid
    JOIN barang a ON a.id=p.barangasal
    JOIN barang b ON b.id=p.barangtujuan
    ORDER BY r.id DESC";
$data=$db->sql($sql);
tabel(
    $data,
    ['pengirim'=>'Pengirim','asal'=>'Barang asal','penerima'=>'Penerima','tujuan'=>'Barang tujuan','tanggal'=>'Tanggal']
);
akhir();
