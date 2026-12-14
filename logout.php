<?php
require_once 'bootstrap.php';
cekToken($_POST);
$_SESSION=[];
$cookie=session_get_cookie_params();
setcookie(session_name(), '', [
    'expires'=>time()-3600,
    'path'=>$cookie['path'],
    'domain'=>$cookie['domain'] ?? '',
    'secure'=>!empty($cookie['secure']),
    'httponly'=>!empty($cookie['httponly']),
    'samesite'=>$cookie['samesite'] ?? 'Lax',
]);
session_destroy();
header('location: ./');
exit;
