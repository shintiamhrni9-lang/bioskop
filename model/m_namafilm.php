<?php
include_once "m_koneksi.php";

class m_namafilm {
    var $conn;

    function __construct() {
       $db = new m_koneksi();
        $this->conn = $db->koneksi;
    }

    // === TAMPIL ===
    function tampil() {
          $query = mysqli_query($this->conn, "SELECT * FROM nama_film ORDER BY id_film ASC");
        $data = [];
        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }
        return $data;
        
    }

    // === GET BY ID ===
    function getById($id_film) {
        $query = "SELECT * FROM nama_film WHERE id_film = '$id_film'";
        $result = $this->conn->query($query);
        return $result->fetch_assoc();
    }

    // === TAMBAH ===
    function tambahFilm($nama_film, $genre, $durasi, $deskripsi) {
        $query = "INSERT INTO nama_film (nama_film, genre, durasi, deskripsi)
                  VALUES ('$nama_film', '$genre', '$durasi', '$deskripsi')";
        $this->conn->query($query);
    }

    // === UBAH ===
    function ubahFilm($id_film, $nama_film, $genre, $durasi, $deskripsi) {
        $query = "UPDATE nama_film SET 
                    nama_film = '$nama_film',
                    genre = '$genre',
                    durasi = '$durasi',
                    deskripsi = '$deskripsi'
                  WHERE id_film = '$id_film'";
        $this->conn->query($query);
    }

    // === HAPUS ===
    function hapusFilm($id_film) {
        $query = "DELETE FROM nama_film WHERE id_film = '$id_film'";
        $this->conn->query($query);
    }
}
?>