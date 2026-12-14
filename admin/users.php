<?php
if(!isset($akun) || $akun['role']!=='admin'){ header('location: ../'); exit; }
if($_POST['csimpan'] ?? false){
    cekToken($_POST);
    $id=nomor($_POST,'id');
    $aktif=teks($_POST,'csimpan');
    if(in_array($aktif,['aktif','nonaktif'],true)){
        $db->save('users',['aktif'=>(int)($aktif==='aktif')],['id'=>$id,'role'=>'anggota']);
    }
    pindah('users','Daftar pengguna diperbarui.');
    return;
}
halaman('Kelola pengguna');
$sql="SELECT
        id,
        user,
        nama,
        role,
        aktif,
        IF(aktif,'Aktif','Nonaktif') AS status
    FROM users
    ORDER BY id";
$data=$db->sql($sql);
tabel(
    $data,
    ['user'=>'Pengguna','nama'=>'Nama','role'=>'Role','status'=>'Status'],
    function($d){
        if($d['role']!=='anggota') return;
        ?>
        <form method="post">
          <?php kolomToken(); ?>
          <input type="hidden" name="id" value="<?=e($d['id'])?>" />
          <button class="btn btn-warning" name="csimpan" value="<?=e($d['aktif']?'nonaktif':'aktif')?>"><?=e($d['aktif']?'Nonaktifkan':'Aktifkan')?></button>
        </form>
        <?php
    }
);
akhir();
