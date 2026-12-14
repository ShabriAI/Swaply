<?php

function fotoBarang($foto){
    if($foto){
        ?>
        <img
          src="../uploads/<?=e(rawurlencode($foto))?>"
          class="img-fluid rounded mb-3"
          style="max-height:280px"
          alt="Foto barang"
        />
        <?php
    }
}

function buangFoto($foto){
    if($foto && preg_match('/^[a-f0-9]{32}\.(jpg|jpeg|png)$/D',$foto) && is_file(__DIR__.'/../uploads/'.$foto)) unlink(__DIR__.'/../uploads/'.$foto);
}
