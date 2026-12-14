<?php
if(!isset($akun) || $akun['role']!=='anggota'){ header('location: ../'); exit; }
halaman('Tawaran keluar');
tabel(
    daftarTawaran($db,$userid,false),
    ['penerima'=>'Penerima','asal'=>'Ditawarkan','tujuan'=>'Diminta','pesan'=>'Pesan','status'=>'Status'],
    fn($d)=>opsiTawaran($d,false)
);
akhir();
