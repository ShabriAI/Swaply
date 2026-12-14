<?php

class Database
{
    private $db;

    public function __construct()
    {
        // Kredensial hosting dari config.local.php; tanpa file itu = MySQL lokal XAMPP.
        $cfg=is_file(__DIR__.'/../config.local.php') ? require __DIR__.'/../config.local.php' : [];
        $cfg+=['host'=>'localhost','port'=>3306,'dbname'=>'swaply','user'=>'root','pass'=>'SHABRI142007'];
        $dsn=sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $cfg['host'], $cfg['port'], $cfg['dbname']);
        try {
            $this->db=new PDO($dsn, $cfg['user'], $cfg['pass'], [
                PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES=>false
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            exit('Koneksi database gagal. Periksa MySQL dan kredensial database.');
        }
    }

    private function nama($nama)
    {
        if(!preg_match('/^[a-zA-Z0-9_]+$/D', $nama)){
            throw new InvalidArgumentException('Nama tabel atau kolom tidak valid.');
        }
        return "`$nama`";
    }

    private function kondisi($data, $pemisah=' AND ')
    {
        if(!$data){
            throw new InvalidArgumentException('Kolom kondisi atau perubahan wajib diisi.');
        }
        return implode($pemisah, array_map(fn($key)=>$this->nama($key).' = ?', array_keys($data)));
    }

    private function query($sql, $params=[])
    {
        $query=$this->db->prepare($sql);
        foreach(array_values($params) as $n=>$d){
            $query->bindValue($n+1, $d, is_int($d) ? PDO::PARAM_INT : ($d===null ? PDO::PARAM_NULL : PDO::PARAM_STR));
        }
        $query->execute();
        return $query;
    }

    public function show($tabel)
    {
        return $this->sql('SELECT * FROM '.$this->nama($tabel));
    }

    public function getWhere($tabel,$where)
    {
        return $this->sql('SELECT * FROM '.$this->nama($tabel).' WHERE '.$this->kondisi($where), $where);
    }

    public function get($tabel,$where)
    {
        return $this->query('SELECT * FROM '.$this->nama($tabel).' WHERE '.$this->kondisi($where).' LIMIT 1', $where)->fetch();
    }

    public function countWhere($tabel,$where)
    {
        $sql='SELECT COUNT(*) FROM '.$this->nama($tabel).($where ? ' WHERE '.$this->kondisi($where) : '');
        return (int)$this->query($sql, $where)->fetchColumn();
    }

    public function del($tabel,$where)
    {
        return $this->query('DELETE FROM '.$this->nama($tabel).' WHERE '.$this->kondisi($where), $where)->rowCount();
    }

    // Mengembalikan jumlah baris yang dimasukkan.
    public function insert($table,$data=[])
    {
        if(!$data){
            throw new InvalidArgumentException('Data baru wajib diisi.');
        }
        $kolom=implode(',', array_map([$this,'nama'], array_keys($data)));
        $nilai=implode(',', array_fill(0,count($data),'?'));
        return $this->query('INSERT INTO '.$this->nama($table)." ($kolom) VALUES ($nilai)", $data)->rowCount();
    }

    // ID baris terakhir yang dimasukkan, terpisah dari insert().
    public function lastId()
    {
        return (int)$this->db->lastInsertId();
    }

    public function save($tabel,$setvals=[],$condition=[])
    {
        $sql='UPDATE '.$this->nama($tabel).' SET '.$this->kondisi($setvals, ', ').' WHERE '.$this->kondisi($condition);
        $params=array_merge(array_values($setvals),array_values($condition));
        return $this->query($sql, $params)->rowCount();
    }

    public function sql($sql,$params=[])
    {
        $query=$this->query($sql,$params);
        return $query->columnCount() ? $query->fetchAll() : $query->rowCount();
    }

    public function transaksi($aksi)
    {
        $this->db->beginTransaction();
        try {
            $hasil=$aksi();
            $this->db->commit();
            return $hasil;
        } catch (Throwable $e) {
            if($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
}
