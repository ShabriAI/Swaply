<?php
if(!isset($db,$akun) || $akun['role']!=='anggota'){ header('location: ../'); exit; }
$p=$_GET['page'] ?? '';

switch ($p) {
    case 'katalog':
        require_once 'katalog.php';
        break;
    case 'detail-barang':
        require_once 'detail-barang.php';
        break;
    case 'barang-saya':
        require_once 'barang-saya.php';
        break;
    case 'tambah-barang':
        require_once 'form-barang.php';
        break;
    case 'hapus-barang':
        require_once 'delete-barang.php';
        break;
    case 'tawaran-masuk':
        require_once 'tawaran-masuk.php';
        break;
    case 'tawaran-keluar':
        require_once 'tawaran-keluar.php';
        break;
    case 'ajukan-tawaran':
        require_once 'form-penawaran.php';
        break;
    case 'proses-tawaran':
        require_once 'proses-tawaran.php';
        break;
    case 'profil':
        require_once 'profil.php';
        break;
    case 'peraturan':
        require_once 'peraturan.php';
        break;
    case 'bantuan':
        require_once 'bantuan.php';
        break;
    default:
        require_once 'dashboard.php';
        break;
}
