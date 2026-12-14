<?php
if(!isset($akun) || $akun['role']!=='anggota'){ header('location: ../'); exit; }
cekToken($_POST);
$id=nomor($_GET,'id');
$aksi=teks($_POST,'csimpan');
$p=$aksi==='dibatalkan' ? 'tawaran-keluar' : 'tawaran-masuk';
try {
    $db->transaksi(function() use ($db,$userid,$id,$aksi){
        $status=kunciBarang($db);
        $sql="SELECT
                p.*,
                a.userid AS pengirim,
                b.userid AS penerima,
                u.aktif AS aktifasal,
                v.aktif AS aktiftujuan
            FROM penawaran p
            JOIN barang a ON a.id=p.barangasal
            JOIN barang b ON b.id=p.barangtujuan
            JOIN users u ON u.id=a.userid
            JOIN users v ON v.id=b.userid
            WHERE p.id=?";
        $d=$db->sql($sql,[$id])[0] ?? null;
        if(
            !$d
            || $d['status']!=='menunggu'
            || !in_array($aksi,['diterima','ditolak','dibatalkan'],true)
            || ($aksi==='dibatalkan' ? $d['pengirim']!=$userid : $d['penerima']!=$userid)
        ){
            throw new DomainException('Tawaran tidak dapat diproses.');
        }
        $a=(int)$d['barangasal'];
        $b=(int)$d['barangtujuan'];
        if($aksi==='diterima' && (!$d['aktifasal'] || !$d['aktiftujuan'] || $status[$a]!=='ditawar' || $status[$b]!=='ditawar')){
            throw new DomainException('Barang atau akun tidak lagi tersedia.');
        }
        $db->save('penawaran',['status'=>$aksi],['id'=>$id]);
        $barang=[$a,$b];
        if($aksi==='diterima'){
            // batalkan tawaran silang dan lepaskan barang pasangan yang tersisa
            $sql="SELECT
                    barangasal,
                    barangtujuan
                FROM penawaran
                WHERE status=?
                AND (barangasal IN (?,?) OR barangtujuan IN (?,?))";
            $lain=$db->sql($sql,['menunggu',$a,$b,$a,$b]);
            foreach($lain as $data){
                $barang[]=$data['barangasal'];
                $barang[]=$data['barangtujuan'];
            }
            $sql="UPDATE penawaran
                SET status=?
                WHERE status=?
                AND (barangasal IN (?,?) OR barangtujuan IN (?,?))";
            $db->sql($sql,['dibatalkan','menunggu',$a,$b,$a,$b]);
            $db->sql('UPDATE barang SET status=? WHERE id IN (?,?)',['sudah_ditukar',$a,$b]);
            $db->insert('riwayat',['penawaranid'=>$id,'pengirim'=>$d['pengirim'],'penerima'=>$d['penerima']]);
        }
        foreach(array_unique($barang) as $idbarang){
            statusBarang($db,$idbarang);
        }
    });
    pindah($p,'Tawaran '.$aksi.'.');
} catch(DomainException $e){
    pindah($p,$e->getMessage());
}
