<?php
if(!isset($akun) || $akun['role']!=='anggota'){ header('location: ../'); exit; }
$id=nomor($_GET,'id');
$sql="SELECT b.*, k.nama, u.nama AS pemilik, u.aktif
    FROM barang b
    JOIN kategori k ON k.id=b.kategoriid
    JOIN users u ON u.id=b.userid
    WHERE b.id=?";
$data=$db->sql($sql,[$id])[0] ?? null;
if(
    !$data
    || ($data['userid']!=$userid && (!$data['aktif'] || !in_array($data['status'],['tersedia','ditawar'],true)))
){
    pindah('katalog','Barang tidak ditemukan.');
    return;
}
halaman($data['judul']);
fotoBarang($data['foto']);
?>
<p><?=nl2br(e($data['deskripsi']))?></p>
<dl>
  <dt>Pemilik</dt>
  <dd><?=e($data['pemilik'])?></dd>
  <dt>Kategori</dt>
  <dd><?=e($data['nama'])?></dd>
  <dt>Lokasi</dt>
  <dd><?=e($data['lokasi'] !== '' ? $data['lokasi'] : '—')?></dd>
  <dt>Kondisi</dt>
  <dd><?=e(kondisiBarang()[$data['kondisi']])?></dd>
  <dt>Estimasi</dt>
  <dd>Rp<?=e(number_format($data['estimasi'],0,',','.'))?></dd>
  <dt>Status</dt>
  <dd><?=e($data['status'])?></dd>
</dl>
<?php if($data['userid']!=$userid){ ?>
<a class="btn btn-primary" href="./?page=ajukan-tawaran&id=<?=e($id)?>">Ajukan tawaran</a>
<?php } akhir(); ?>
