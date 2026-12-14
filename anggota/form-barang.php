<?php
if(!isset($akun) || $akun['role']!=='anggota'){ header('location: ../'); exit; }
$id=nomor($_GET,'id');
$data=$id ? $db->get('barang',['id'=>$id,'userid'=>$userid]) : [
    'judul'=>'',
    'deskripsi'=>'',
    'lokasi'=>'',
    'kategoriid'=>0,
    'estimasi'=>'',
    'kondisi'=>'bagus',
    'foto'=>null
];
if(!$data || in_array($data['status'] ?? '',['ditawar','sudah_ditukar'],true)){
    pindah('barang-saya','Barang tidak dapat diedit.');
    return;
}
$pesan='';
$kategori=$db->show('kategori');
if($_POST['csimpan'] ?? false){
    cekToken($_POST);
    $ubah=[
        'judul'=>teks($_POST,'tjudul'),
        'deskripsi'=>teks($_POST,'tisi'),
        'lokasi'=>teks($_POST,'tlokasi'),
        'kategoriid'=>nomor($_POST,'tkategori'),
        'estimasi'=>filter_var(teks($_POST,'testimasi'),FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>2147483647]]),
        'kondisi'=>teks($_POST,'tkondisi'),
        'status'=>'menunggu'
    ];
    $lama=$data['foto'];
    $data=array_replace($data,$ubah);
    $foto=null;
    $tersimpan=false;
    try {
        if(
            $ubah['judul']===''
            || panjang($ubah['judul'])>100
            || $ubah['deskripsi']===''
            || panjang($ubah['deskripsi'])>5000
            || $ubah['lokasi']===''
            || panjang($ubah['lokasi'])>100
            || $ubah['estimasi']===false
            || !isset(kondisiBarang()[$ubah['kondisi']])
            || !$db->get('kategori',['id'=>$ubah['kategoriid']])
        ){
            throw new DomainException('Periksa kembali isian barang.');
        }
        $berkas=$_FILES['tfoto'] ?? [];
        if(($berkas['error'] ?? UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE){
            $ext=strtolower(pathinfo($berkas['name'],PATHINFO_EXTENSION));
            $jenis=['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png'];
            if(
                $berkas['error']!==UPLOAD_ERR_OK
                || $berkas['size']>2097152
                || !isset($jenis[$ext])
                || (new finfo(FILEINFO_MIME_TYPE))->file($berkas['tmp_name'])!==$jenis[$ext]
                || !getimagesize($berkas['tmp_name'])
            ){
                throw new DomainException('Foto harus JPG/JPEG/PNG, maksimal 2 MB.');
            }
            $foto=bin2hex(random_bytes(16)).'.'.$ext;
            if(!move_uploaded_file($berkas['tmp_name'],__DIR__.'/../uploads/'.$foto)){
                throw new DomainException('Foto gagal disimpan.');
            }
            $ubah['foto']=$foto;
        }
        if($id){
            $db->transaksi(function() use ($db,$id,$userid,$ubah,&$lama){
                $sql="SELECT foto, status
                    FROM barang
                    WHERE id=? AND userid=?
                    FOR UPDATE";
                $d=$db->sql($sql,[$id,$userid])[0] ?? null;
                if(!$d || in_array($d['status'],['ditawar','sudah_ditukar'],true)){
                    throw new DomainException('Barang tidak dapat diedit.');
                }
                $lama=$d['foto'];
                $db->save('barang',$ubah,['id'=>$id,'userid'=>$userid]);
            });
        }else{
            $db->insert('barang',$ubah+['userid'=>$userid]);
        }
        $tersimpan=true;
    } catch(Throwable $e){
        buangFoto($foto);
        if($e instanceof DomainException) $pesan=$e->getMessage();
        elseif($e instanceof PDOException && ($e->errorInfo[1] ?? 0)===1452) $pesan='Kategori sudah tidak tersedia.';
        else throw $e;
    }
    if($tersimpan){
        if($foto) buangFoto($lama);
        pindah('barang-saya','Barang disimpan, menunggu moderasi.');
    }
    // Foto tidak disertakan: berkas harus dipilih ulang lewat browser.
    $isian=$ubah;
    unset($isian['status'],$isian['foto']);
    gagal('tambah-barang'.($id ? '&id='.$id : ''),$pesan,$isian);
}
// Isian sebelumnya (setelah POST gagal) menimpa nilai dari database.
$g=galat();
$data=array_replace($data,array_intersect_key($g['isian'] ?? [],$data));
$pesan=$g['pesan'] ?? '';
halaman($id ? 'Edit barang' : 'Tambah barang');
if($pesan){
    ?>
    <p class="alert alert-danger"><?=e($pesan)?></p>
    <?php
}
fotoBarang($data['foto']);
?>
<form method="post" enctype="multipart/form-data">
  <?php kolomToken(); ?>
  <label for="tjudul">Judul</label>
  <input
    class="form-control mb-2"
    id="tjudul"
    name="tjudul"
    required
    maxlength="100"
    value="<?=e($data['judul'])?>"
  />
  <label for="tisi">Deskripsi</label>
  <textarea class="form-control mb-2" id="tisi" name="tisi" required maxlength="5000"><?=e($data['deskripsi'])?></textarea>
  <label for="tlokasi">Lokasi</label>
  <input
    class="form-control mb-2"
    id="tlokasi"
    name="tlokasi"
    required
    maxlength="100"
    placeholder="contoh:kota Bekasi/Kabupaten Bekasi"
    value="<?=e($data['lokasi'] ?? '')?>"
  />
  <label for="tkategori">Kategori</label>
  <select class="form-select mb-2" id="tkategori" name="tkategori" required>
    <option value="">Pilih kategori</option>
    <?php foreach($kategori as $d){ ?>
    <option value="<?=e($d['id'])?>" <?=$d['id']==$data['kategoriid']?'selected':''?>><?=e($d['nama'])?></option>
    <?php } ?>
  </select>
  <label for="tkondisi">Kondisi</label>
  <select class="form-select mb-2" id="tkondisi" name="tkondisi">
    <?php foreach(kondisiBarang() as $key=>$d){ ?>
    <option value="<?=e($key)?>" <?=$key===$data['kondisi']?'selected':''?>><?=e($d)?></option>
    <?php } ?>
  </select>
  <label for="testimasi">Estimasi (Rp)</label>
  <input
    class="form-control mb-2"
    type="number"
    id="testimasi"
    name="testimasi"
    min="0"
    max="2147483647"
    required
    value="<?=e($data['estimasi'])?>"
  />
  <label for="tfoto">Foto (JPG/JPEG/PNG, maks. 2 MB)</label>
  <input class="form-control mb-3" type="file" id="tfoto" name="tfoto" accept=".jpg,.jpeg,.png" />
  <button class="btn btn-success" name="csimpan" value="1">Simpan</button>
</form>
<?php akhir(); ?>
