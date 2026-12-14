<?php

function halaman($judul){
    ?>
    <main class="app-main">
      <!--begin::App Content Header-->
      <div class="app-content-header">
        <div class="container-fluid d-flex flex-wrap justify-content-between">
          <h1 class="fs-3"><?=e($judul)?></h1>
          <nav aria-label="Breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Beranda</a></li>
              <li class="breadcrumb-item active" aria-current="page"><?=e($judul)?></li>
            </ol>
          </nav>
        </div>
      </div>
      <!--end::App Content Header-->
      <!--begin::App Content-->
      <div class="app-content">
        <div class="container-fluid">
          <div class="card">
            <div class="card-header">
              <h2 class="card-title"><?=e($judul)?></h2>
            </div>
            <div class="card-body">
              <?php if(!empty($_SESSION['pesan'])){ ?>
              <div class="alert alert-info" role="status"><?=e($_SESSION['pesan'])?></div>
              <?php unset($_SESSION['pesan']); } ?>
    <?php
}

function akhir(){
    ?>
            </div>
          </div>
        </div>
      </div>
      <!--end::App Content-->
    </main>
    <?php
}

function tabel($data,$kolom,$opsi=null){
    ?>
    <div class="table-responsive">
      <table class="table table-hover table-striped">
        <thead>
          <tr>
            <th scope="col">No</th>
            <?php foreach($kolom as $judul){ ?>
            <th scope="col"><?=e($judul)?></th>
            <?php } ?>
            <?php if($opsi){ ?>
            <th scope="col">Opsi</th>
            <?php } ?>
          </tr>
        </thead>
        <tbody>
          <?php $n=0; foreach($data as $d){ $n++; ?>
          <tr>
            <td><?=e($n)?></td>
            <?php foreach($kolom as $key=>$judul){ ?>
            <td><?=e($d[$key] ?? '—')?></td>
            <?php } ?>
            <?php if($opsi){ ?>
            <td><?php $opsi($d); ?></td>
            <?php } ?>
          </tr>
          <?php } if(!$n){ ?>
          <tr>
            <td colspan="<?=e(1+count($kolom)+(bool)$opsi)?>">Tidak ada data.</td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
    <?php
}

function opsiTawaran($d,$masuk){
    if(peringatan($d['nilaiasal'],$d['nilaitujuan'])){
        ?>
        <p class="text-danger">Selisih estimasi lebih dari 50% dari nilai yang lebih rendah.</p>
        <?php
    }
    if($d['status']==='diterima'){
        ?>
        <p>Silakan saling menghubungi (email pengirim/penerima) untuk melanjutkan proses barter.</p>
        <p>
          Email pengirim: <?=e($d['kontakpengirim'])?><br>
          Email penerima: <?=e($d['kontakpenerima'])?>
        </p>
        <?php
    }
    if($d['status']!=='menunggu') return;
    ?>
    <form method="post" action="./?page=proses-tawaran&id=<?=e($d['id'])?>">
      <?php kolomToken(); ?>
      <?php if($masuk){ ?>
      <button class="btn btn-primary" name="csimpan" value="diterima">Terima</button>
      <button class="btn btn-danger" name="csimpan" value="ditolak">Tolak</button>
      <?php } else { ?>
      <button class="btn btn-danger" name="csimpan" value="dibatalkan">Batalkan</button>
      <?php } ?>
    </form>
    <?php
}

// Tombol hapus hanya berpindah ke halaman konfirmasi; penghapusan terjadi setelah token POST divalidasi.
function tombolHapus($entitas,$id){
    ?>
    <a class="btn btn-danger" href="./?page=hapus-<?=e($entitas)?>&id=<?=e((int)$id)?>">Hapus</a>
    <?php
}

function modalFoto(){
    ?>
    <dialog
      id="dialogFoto"
      class="border-0 rounded shadow p-0"
      style="max-width:min(90vw,900px)"
      onclick="if(event.target===this)this.close()"
    >
      <div class="p-2">
        <img id="gambarFoto" class="img-fluid rounded" style="max-height:85vh" alt="Foto barang">
        <button
          type="button"
          class="btn-close position-absolute top-0 end-0 m-3 bg-white"
          aria-label="Tutup"
          onclick="dialogFoto.close()"
        ></button>
      </div>
    </dialog>
    <script>
      function lihatFoto(src){ gambarFoto.src=src; dialogFoto.showModal(); }
      document.addEventListener('keydown',function(e){ if(e.key==='Escape'&&dialogFoto.open) dialogFoto.close(); });
    </script>
    <?php
}

function konfirmasiHapus(){
    // GET hanya menampilkan halaman konfirmasi; penghapusan terjadi lewat POST bertoken.
    halaman('Konfirmasi hapus');
    ?>
    <p>Data akan dihapus setelah tombol di bawah ditekan.</p>
    <form method="post">
      <?php kolomToken(); ?>
      <button class="btn btn-danger">Hapus</button>
      <a href="./">Batal</a>
    </form>
    <?php
    akhir();
    return false;
}
