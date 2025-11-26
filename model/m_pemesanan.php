
<?php
include_once "koneksi.php";

class m_pemesanan {
    private $conn;

    function __construct() {
        $db = new Koneksi();
        $this->conn = $db->getKoneksi();
    }

    // === TAMPIL ===
    function tampil() {
        $query = "SELECT * FROM pemesanan ORDER BY id_pemesanan DESC";
        $result = $this->conn->query($query);
        return $result;
    }

    // === GET BY ID ===
    function getById($id_pemesanan) {
        $query = "SELECT * FROM pemesanan WHERE id_pemesanan = '$id_pemesanan'";
        $result = $this->conn->query($query);
        return $result->fetch_assoc();
    }

    // === TAMBAH PEMESANAN ===
    function tambahPemesanan($nama_pemesan, $tanggal, $jam, $jumlah_orang, $keterangan) {
        $query = "INSERT INTO pemesanan (nama_pemesan, tanggal, jam, jumlah_orang, keterangan)
                  VALUES ('$nama_pemesan', '$tanggal', '$jam', '$jumlah_orang', '$keterangan')";
        $this->conn->query($query);
    }

    // === UBAH PEMESANAN ===
    function ubahPemesanan($id_pemesanan, $nama_pemesan, $tanggal, $jam, $jumlah_orang, $keterangan) {
        $query = "UPDATE pemesanan SET 
                    nama_pemesan = '$nama_pemesan',
                    tanggal = '$tanggal',
                    jam = '$jam',
                    jumlah_orang = '$jumlah_orang',
                    keterangan = '$keterangan'
                  WHERE id_pemesanan = '$id_pemesanan'";
        $this->conn->query($query);
    }

    // === HAPUS PEMESANAN ===
    function hapusPemesanan($id_pemesanan) {
        $query = "DELETE FROM pemesanan WHERE id_pemesanan = '$id_pemesanan'";
        $this->conn->query($query);
    }
}
?>