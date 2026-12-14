<?php
if(!isset($db,$akun) || $akun['role']!=='admin'){ header('location: ../'); exit; }
$p=$_GET['page'] ?? '';

switch ($p) {
    case 'barang':
        require_once 'barang.php';
        break;
    case 'setujui-barang':
        require_once 'setujui-barang.php';
        break;
    case 'kategori':
        require_once 'kategori.php';
        break;
    case 'tambah-kategori':
        require_once 'form-kategori.php';
        break;
    case 'hapus-kategori':
        require_once 'delete-kategori.php';
        break;
    case 'users':
        require_once 'users.php';
        break;
    case 'laporan':
        require_once 'laporan.php';
        break;
    default:
        require_once 'dashboard.php';
        break;
}
