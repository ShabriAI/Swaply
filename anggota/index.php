<?php
require_once '../bootstrap.php';
if(($_SESSION['anggota'] ?? false)!==true){ header('location: ../'); exit; }
$db=new Database();
$sql="SELECT id, nama, role, user, kontak
    FROM users
    WHERE id=? AND role='anggota' AND aktif=1";
$akun=$db->sql($sql,[$_SESSION['id']])[0] ?? null;
if(!$akun){ $_SESSION=[]; header('location: ../'); exit; }
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
$userid=(int)$akun['id'];
$menu=[
    'dashboard'=>'Dashboard',
    'katalog'=>'Katalog',
    'barang-saya'=>'Barang saya',
    'tawaran-masuk'=>'Tawaran masuk',
    'tawaran-keluar'=>'Tawaran keluar',
    'profil'=>'Profil',
    'peraturan'=>'Peraturan',
    'bantuan'=>'Bantuan'
];
$p=$_GET['page'] ?? '';
// Semua aksi POST diproses sebelum layout tercetak agar redirect header selalu valid.
$aksiPost=[
    'hapus-barang'=>'delete-barang.php',
    'tambah-barang'=>'form-barang.php',
    'ajukan-tawaran'=>'form-penawaran.php',
    'proses-tawaran'=>'proses-tawaran.php',
    'profil'=>'profil.php'
];
if($_SERVER['REQUEST_METHOD']==='POST' && isset($aksiPost[$p])){
    require_once $aksiPost[$p];
    exit;
}
layoutAtas('Swaply | Anggota','Anggota',$menu,$akun);
require_once 'route.php';
layoutBawah('Anggota');
