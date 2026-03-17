CREATE DATABASE pokemon_inventory;
USE pokemon_inventory;

CREATE TABLE kartu_pokemon (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_kartu VARCHAR(50) UNIQUE NOT NULL,
    nama_pokemon VARCHAR(100) NOT NULL,
    tipe VARCHAR(50) NOT NULL,
    kelangkaan VARCHAR(50) NOT NULL,
    hp INT NOT NULL,
    attack INT NOT NULL,
    harga DECIMAL(15,2) NOT NULL,
    tanggal_dapat DATE NOT NULL,
    keterangan TEXT,
    foto VARCHAR(255)
);