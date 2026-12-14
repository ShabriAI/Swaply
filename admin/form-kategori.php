<?php
if(!isset($akun) || $akun['role']!=='admin'){ header('location: ../'); exit; }
$id=nomor($_GET,'id');
$data=$id ? $db->get('kategori',['id'=>$id]) : ['nama'=>''];
if(!$data){
    pindah('kategori','Kategori tidak ditemukan.');
    return;
}
// Isian sebelumnya (setelah POST gagal) menimpa nilai dari database.
$g=galat();
$data=array_replace($data,$g['isian'] ?? []);
$tnama=$data['nama'];
$pesan=$g['pesan'] ?? '';
if($_POST['csimpan'] ?? false){
    cekToken($_POST);
    $tnama=teks($_POST,'tnama');
    $isian=['nama'=>$tnama];
    if($tnama==='' || panjang($tnama)>60){
        gagal('tambah-kategori'.($id ? '&id='.$id : ''),'Isi nama kategori, maksimal 60 karakter.',$isian);
    }
    try {
        if($id) $db->save('kategori',['nama'=>$tnama],['id'=>$id]);
        else $db->insert('kategori',['nama'=>$tnama]);
        pindah('kategori','Kategori disimpan.');
    } catch(PDOException $e){
        if(($e->errorInfo[1] ?? 0)!==1062) throw $e;
        gagal('tambah-kategori'.($id ? '&id='.$id : ''),'Kategori sudah ada.',$isian);
    }
}
halaman($id ? 'Edit kategori' : 'Tambah kategori');
?>
<?php if($pesan){ ?>
<p class="alert alert-danger"><?=e($pesan)?></p>
<?php } ?>
<form method="post">
  <?php kolomToken(); ?>
  <label for="tnama">Nama kategori</label>
  <input
    class="form-control mb-3"
    id="tnama"
    name="tnama"
    value="<?=e($tnama)?>"
    required
    maxlength="60"
  />
  <button class="btn btn-success" name="csimpan" value="1">Simpan</button>
</form>
<?php akhir(); ?>
