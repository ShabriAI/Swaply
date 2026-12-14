<?php
if(!isset($akun) || $akun['role']!=='anggota'){ header('location: ../'); exit; }
$tcari=teks($_GET,'tcari');
$tkategori=nomor($_GET,'tkategori');
$tkondisi=teks($_GET,'tkondisi');
$syarat=['b.status IN (?,?)'];
$params=['tersedia','ditawar'];
if($tcari!==''){
    $syarat[]='(LOCATE(?,b.judul)>0 OR LOCATE(?,b.deskripsi)>0)';
    array_push($params,$tcari,$tcari);
}
if($tkategori){
    $syarat[]='b.kategoriid=?';
    $params[]=$tkategori;
}
if(isset(kondisiBarang()[$tkondisi])){
    $syarat[]='b.kondisi=?';
    $params[]=$tkondisi;
}
$sql="SELECT b.*, k.nama, u.nama AS pemilik
    FROM barang b
    JOIN kategori k ON k.id=b.kategoriid
    JOIN users u ON u.id=b.userid AND u.aktif=1
    WHERE ".implode(' AND ',$syarat)."
    ORDER BY b.id DESC";
$data=$db->sql($sql,$params);
halaman('Katalog barang');
?>
<form method="get" class="row g-2 align-items-end mb-3">
  <input type="hidden" name="page" value="katalog">
  <div class="col-md">
    <label for="tcari">Cari barang</label>
    <input class="form-control" id="tcari" name="tcari" value="<?=e($tcari)?>" maxlength="100" />
  </div>
  <div class="col-md">
    <label for="tkategori">Kategori</label>
    <select class="form-select" id="tkategori" name="tkategori">
      <option value="">Semua</option>
      <?php foreach($db->show('kategori') as $d){ ?>
      <option value="<?=e($d['id'])?>" <?=$d['id']==$tkategori?'selected':''?>><?=e($d['nama'])?></option>
      <?php } ?>
    </select>
  </div>
  <div class="col-md">
    <label for="tkondisi">Kondisi</label>
    <select class="form-select" id="tkondisi" name="tkondisi">
      <option value="">Semua</option>
      <?php foreach(kondisiBarang() as $key=>$d){ ?>
      <option value="<?=e($key)?>" <?=$key===$tkondisi?'selected':''?>><?=e($d)?></option>
      <?php } ?>
    </select>
  </div>
  <div class="col-md-auto">
    <button class="btn btn-success" name="ccari" value="1">Cari</button>
  </div>
</form>
<?php
tabel(
    $data,
    ['judul'=>'Barang','nama'=>'Kategori','kondisi'=>'Kondisi','estimasi'=>'Estimasi (Rp)','pemilik'=>'Pemilik','status'=>'Status'],
    function($d){
        ?>
        <a class="btn btn-primary" href="./?page=detail-barang&id=<?=e($d['id'])?>">Detail</a>
        <?php
    }
);
akhir();
