<?php

// Cookie sesi: tidak bisa dibaca JavaScript, tidak ikut request lintas situs,
// dan hanya lewat HTTPS saat halaman dibuka dengan HTTPS.
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_set_cookie_params([
    'lifetime'=>0,
    'path'=>'/',
    'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off',
    'httponly'=>true,
    'samesite'=>'Lax',
]);
session_start();

require_once __DIR__.'/config.php';
