<?php
require_once '../bootstrap.php';
if(($_SESSION['admin'] ?? false)!==true){ header('location: ../'); exit; }
$db=new Database();
$sql="SELECT id, nama, role
    FROM users
    WHERE id=? AND role='admin' AND aktif=1";
$akun=$db->sql($sql,[$_SESSION['id']])[0] ?? null;
if(!$akun){ $_SESSION=[]; header('location: ../'); exit; }
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
$menu=[
    'dashboard'=>'Dashboard',
    'barang'=>'Moderasi barang',
    'kategori'=>'Kategori',
    'users'=>'Pengguna',
    'laporan'=>'Laporan'
];
$p=$_GET['page'] ?? '';
// Semua aksi POST diproses sebelum layout tercetak agar redirect header selalu valid.
$aksiPost=[
    'hapus-kategori'=>'delete-kategori.php',
    'tambah-kategori'=>'form-kategori.php',
    'setujui-barang'=>'setujui-barang.php',
    'users'=>'users.php'
];
if($_SERVER['REQUEST_METHOD']==='POST' && isset($aksiPost[$p])){
    require_once $aksiPost[$p];
    exit;
}
layoutAtas('Swaply | Admin','Admin',$menu,$akun);
require_once 'route.php';
layoutBawah('Admin');
