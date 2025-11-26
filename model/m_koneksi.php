<?php
class m_koneksi {
    public $koneksi;

    public function __construct() {
        $this->koneksi = mysqli_connect("127.0.0.1", "root", "", "bioskop");
        if (!$this->koneksi) {
            die("Koneksi database gagal: " . mysqli_connect_error());
        }
    }
}
?>