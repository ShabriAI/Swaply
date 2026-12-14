<?php
if(!isset($akun) || $akun['role']!=='anggota'){ header('location: ../'); exit; }
$id=nomor($_GET,'id');
$sql="SELECT b.*
    FROM barang b
    JOIN users u ON u.id=b.userid
    WHERE b.id=?
    AND b.userid<>?
    AND b.status IN (?,?)
    AND u.aktif=1";
$data=$db->sql($sql,[$id,$userid,'tersedia','ditawar'])[0] ?? null;
if(!$data){
    pindah('katalog','Barang tidak dapat ditawar.');
    return;
}
$sql="SELECT *
    FROM barang
    WHERE userid=?
    AND status IN (?,?)";
$barang=$db->sql($sql,[$userid,'tersedia','ditawar']);
// Isian sebelumnya (setelah POST gagal) dalam bentuk asli POST.
$g=galat();
$pesan=$g['pesan'] ?? '';
$tbarang=(int)($g['isian']['tbarang'] ?? 0);
$tpesan=$g['isian']['tpesan'] ?? '';
if($_POST['cajukan'] ?? false){
    cekToken($_POST);
    $tbarang=nomor($_POST,'tbarang');
    $tpesan=teks($_POST,'tpesan');
    try {
        $db->transaksi(function() use ($db,$id,$userid,$tbarang,$tpesan){
            $status=kunciBarang($db);
            $asal=$db->get('barang',['id'=>$tbarang,'userid'=>$userid]);
            $tujuan=$db->get('barang',['id'=>$id]);
            $boleh=['tersedia','ditawar'];
            if(
                !$asal
                || !$tujuan
                || $tujuan['userid']==$userid
                || !in_array($status[$tbarang] ?? '',$boleh,true)
                || !in_array($status[$id] ?? '',$boleh,true)
                || !$db->sql('SELECT id FROM users WHERE id=? AND aktif=1',[$tujuan['userid']])
                || panjang($tpesan)>500
            ){
                throw new DomainException('Periksa barang dan pesan tawaran.');
            }
            $sql="SELECT id
                FROM penawaran
                WHERE status=?
                AND (
                    (barangasal=? AND barangtujuan=?)
                    OR (barangasal=? AND barangtujuan=?)
                )";
            $ada=$db->sql($sql,['menunggu',$tbarang,$id,$id,$tbarang]);
            if($ada) throw new DomainException('Sudah ada tawaran aktif untuk pasangan barang ini.');
            $db->insert('penawaran',['barangasal'=>$tbarang,'barangtujuan'=>$id,'pesan'=>$tpesan]);
            statusBarang($db,$tbarang);
            statusBarang($db,$id);
        });
        pindah('tawaran-keluar','Tawaran dikirim.');
    } catch(DomainException $e){
        gagal('ajukan-tawaran&id='.$id,$e->getMessage(),['tbarang'=>$tbarang,'tpesan'=>$tpesan]);
    }
}
halaman('Ajukan tawaran');
?>
<p>
  Barang tujuan: <strong><?=e($data['judul'])?></strong> · Rp<?=e(number_format($data['estimasi'],0,',','.'))?>
</p>
<?php
if($pesan){
    ?>
    <p class="alert alert-danger"><?=e($pesan)?></p>
    <?php
}
if(!$barang){
    ?>
    <p>Belum ada barang milikmu yang bisa ditawarkan.</p>
    <a href="./?page=tambah-barang">Tambah barang</a>
    <?php
    akhir();
    return;
}
?>
<form method="post">
  <?php kolomToken(); ?>
  <label for="tbarang">Barang milik saya</label>
  <select class="form-select mb-2" name="tbarang" id="tbarang" required>
    <option value="">Pilih barang</option>
    <?php foreach($barang as $d){ ?>
    <option
      value="<?=e($d['id'])?>"
      data-beda="<?=e((int)peringatan($d['estimasi'],$data['estimasi']))?>"
      <?=$d['id']==$tbarang?'selected':''?>
    ><?=e($d['judul'])?> · Rp<?=e(number_format($d['estimasi'],0,',','.'))?></option>
    <?php } ?>
  </select>
  <p class="alert alert-warning" id="peringatan" role="status" hidden>Selisih estimasi lebih dari 50% dari nilai yang lebih rendah. Tawaran tetap bisa dikirim.</p>
  <label for="tpesan">Pesan</label>
  <textarea class="form-control mb-3" name="tpesan" id="tpesan" maxlength="500"><?=e($tpesan)?></textarea>
  <button class="btn btn-primary" name="cajukan" value="1">Kirim tawaran</button>
</form>
<script>
  const pilihan=document.getElementById('tbarang');
  function cekEstimasi(){document.getElementById('peringatan').hidden=pilihan.selectedOptions[0]?.dataset.beda!=='1';}
  pilihan.addEventListener('change',cekEstimasi);
  cekEstimasi();
</script>
<?php akhir(); ?>
