-- Skema database Swaply (tanpa data).
-- Hanya struktur: entity, atribut, primary key, foreign key, dan constraint.
-- Untuk menjalankan aplikasi dengan akun demo, pakai swaply-infinityfree.sql.

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user VARCHAR(32) NOT NULL UNIQUE,
  pass VARCHAR(255) NOT NULL,
  role ENUM('admin','anggota') NOT NULL DEFAULT 'anggota',
  nama VARCHAR(100) NOT NULL,
  kontak VARCHAR(100) NOT NULL,
  aktif BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB;

CREATE TABLE kategori (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE barang (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  userid INT UNSIGNED NOT NULL,
  kategoriid INT UNSIGNED NOT NULL,
  judul VARCHAR(100) NOT NULL,
  deskripsi TEXT NOT NULL,
  lokasi VARCHAR(100) NOT NULL DEFAULT '',
  kondisi ENUM('baru','seperti_baru','bagus','layak_pakai') NOT NULL,
  estimasi INT UNSIGNED NOT NULL,
  foto VARCHAR(80) DEFAULT NULL,
  status ENUM('menunggu','tersedia','ditawar','sudah_ditukar','ditolak') NOT NULL DEFAULT 'menunggu',
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (userid) REFERENCES users(id),
  FOREIGN KEY (kategoriid) REFERENCES kategori(id)
) ENGINE=InnoDB;

CREATE TABLE penawaran (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  barangasal INT UNSIGNED NOT NULL,
  barangtujuan INT UNSIGNED NOT NULL,
  pesan VARCHAR(500) NOT NULL DEFAULT '',
  status ENUM('menunggu','diterima','ditolak','dibatalkan') NOT NULL DEFAULT 'menunggu',
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (barangasal) REFERENCES barang(id),
  FOREIGN KEY (barangtujuan) REFERENCES barang(id),
  CHECK (barangasal <> barangtujuan)
) ENGINE=InnoDB;

CREATE TABLE riwayat (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  penawaranid INT UNSIGNED NOT NULL UNIQUE,
  pengirim INT UNSIGNED NOT NULL,
  penerima INT UNSIGNED NOT NULL,
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (penawaranid) REFERENCES penawaran(id),
  FOREIGN KEY (pengirim) REFERENCES users(id),
  FOREIGN KEY (penerima) REFERENCES users(id),
  CHECK (pengirim <> penerima)
) ENGINE=InnoDB;
