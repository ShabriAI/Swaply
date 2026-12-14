<?php
if(!isset($akun) || $akun['role']!=='anggota'){ header('location: ../'); exit; }
halaman('Tawaran masuk');
tabel(
    daftarTawaran($db,$userid,true),
    ['pengirim'=>'Pengirim','asal'=>'Ditawarkan','tujuan'=>'Diminta','pesan'=>'Pesan','status'=>'Status'],
    fn($d)=>opsiTawaran($d,true)
);
akhir();
