<?php

function e($nilai){
    return htmlspecialchars((string)$nilai, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function teks($sumber,$nama){
    return is_string($sumber[$nama] ?? null) ? trim($sumber[$nama]) : '';
}

function nomor($sumber,$nama){
    return filter_var(teks($sumber,$nama), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
}

function panjang($nilai){
    return mb_strlen((string)$nilai, 'UTF-8');
}

function token(){
    return $_SESSION['token'] ??= bin2hex(random_bytes(32));
}

function cekToken($sumber){
    $token=teks($sumber,'token');
    if($token==='' || !hash_equals(token(),$token)){
        http_response_code(403);
        exit('Token tidak valid. Muat ulang halaman.');
    }
}

// Token hanya dirotasi saat login/logout, bukan setiap redirect,
// agar form yang masih terbuka di tab lain tidak ikut batal.
function pindah($p,$pesan=''){
    $_SESSION['pesan']=$pesan;
    $tujuan='./?'.halamanQuery($p);
    if(!headers_sent()){
        header('Location: '.$tujuan);
        exit;
    }
    // Redirect dari halaman yang sudah mencetak layout: header tak bisa dikirim.
    ?><script>window.location.replace(<?=json_encode($tujuan, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)?>);</script><?php
    exit;
}

// Bangun query string halaman: setiap nilai di-rawurlencode().
function halamanQuery($p){
    $bagian=explode('&',$p);
    $query=[];
    foreach($bagian as $i=>$isi){
        if($i===0){
            $query[]='page='.rawurlencode($isi);
            continue;
        }
        [$kunci,$nilai]=array_pad(explode('=',$isi,2),2,'');
        $query[]=rawurlencode($kunci).'='.rawurlencode($nilai);
    }
    return implode('&',$query);
}

// Post/Redirect/Get: simpan pesan dan isian, lalu kembalikan form lewat GET.
function gagal($p,$pesan,$isian=[]){
    $_SESSION['gagal']=['pesan'=>$pesan,'isian'=>$isian];
    pindah($p);
}

// Ambil pesan gagal sekali pakai; isian berisi nilai form sebelumnya.
function galat(){
    $data=$_SESSION['gagal'] ?? null;
    unset($_SESSION['gagal']);
    return is_array($data) ? $data : null;
}

function kolomToken(){
    ?>
    <input type="hidden" name="token" value="<?=e(token())?>">
    <?php
}
