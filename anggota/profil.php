<?php
if(!isset($akun) || $akun['role']!=='anggota'){ header('location: ../'); exit; }
if($_POST['csimpan'] ?? false){
    cekToken($_POST);
    $tnama=teks($_POST,'tnama');
    $tkontak=teks($_POST,'tkontak');
    if(
        $tnama===''
        || panjang($tnama)>100
        || !filter_var($tkontak,FILTER_VALIDATE_EMAIL)
        || panjang($tkontak)>100
    ){
        gagal('profil','Periksa nama dan email, maksimal 100 karakter. Email harus valid.',['nama'=>$tnama,'kontak'=>$tkontak]);
    }
    $db->save('users',['nama'=>$tnama,'kontak'=>$tkontak],['id'=>$userid,'role'=>'anggota']);
    $_SESSION['nama']=$tnama;
    pindah('profil','Profil disimpan.');
}
$sql="SELECT COUNT(*) AS jumlah
    FROM riwayat
    WHERE pengirim=? OR penerima=?";
$data=$db->sql($sql,[$userid,$userid])[0];
// Isian sebelumnya (setelah POST gagal) menimpa nilai dari akun.
$g=galat();
$akun=array_replace($akun,array_intersect_key($g['isian'] ?? [],$akun));
$pesan=$g['pesan'] ?? '';
halaman('Profil');
?>
<?php if($pesan){ ?>
<p class="alert alert-danger"><?=e($pesan)?></p>
<?php } ?>
<p>Nama pengguna: <?=e($akun['user'])?> · Tukar sukses: <?=e($data['jumlah'])?></p>
<form method="post">
  <?php kolomToken(); ?>
  <label for="tnama">Nama</label>
  <input
    class="form-control mb-2"
    id="tnama"
    name="tnama"
    required
    maxlength="100"
    value="<?=e($akun['nama'])?>"
  />
  <label for="tkontak">Email</label>
  <input
    type="email"
    class="form-control mb-3"
    id="tkontak"
    name="tkontak"
    required
    maxlength="100"
    placeholder="nama@contoh.com"
    value="<?=e($akun['kontak'])?>"
  />
  <button class="btn btn-success" name="csimpan" value="1">Simpan</button>
</form>
<ul class="mt-4">
  <li>Belum tahu aturan tukar barang? <a href="./?page=peraturan">Baca peraturan</a>.</li>
  <li>Belum tahu cara menambahkan barang yang mau di tukar? <a href="./?page=bantuan">Buka bantuan</a>.</li>
</ul>
<?php akhir(); ?>
