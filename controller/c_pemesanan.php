<?php
include_once "../model/m_pemesanan.php";

class c_pemesanan {
    var $model;

    function __construct() {
        $this->model = new m_pemesanan();
    }

    function handleRequest() {
        $aksi = $_GET['aksi'] ?? '';
        $id_pemesanan = $_GET['id'] ?? null;

        if ($aksi == 'tambah') {
            $this->tambah();
        } elseif ($aksi == 'ubah' && $id_pemesanan) {
            $this->ubah($id_pemesanan);
        } elseif ($aksi == 'hapus' && $id_pemesanan) {
            $this->hapus($id_pemesanan);
        } else {
            $this->tampil();
        }
    }

    // === TAMPIL ===
    function tampil() {
        $data = $this->model->tampil();
        include "../view/v_tampil_data_pemesanan.php";
    }

    // === TAMBAH ===
    function tambah() {
        if (isset($_POST['submit'])) {
            $nama_pemesan = $_POST['nama_pemesan'];
            $tanggal = $_POST['tanggal'];
            $jam = $_POST['jam'];
            $jumlah_orang = $_POST['jumlah_orang'];
            $keterangan = $_POST['keterangan'];

            $this->model->tambahPemesanan($nama_pemesan, $tanggal, $jam, $jumlah_orang, $keterangan);

            header("Location: ../controller/c_pemesanan.php?status=berhasil_tambah");
            exit;
        } else {
            include "../view/v_tambah_data_pemesanan.php";
        }
    }

    // === UBAH ===
    function ubah($id_pemesanan) {
        if (isset($_POST['submit'])) {
            $nama_pemesan = $_POST['nama_pemesan'];
            $tanggal = $_POST['tanggal'];
            $jam = $_POST['jam'];
            $jumlah_orang = $_POST['jumlah_orang'];
            $keterangan = $_POST['keterangan'];

            $this->model->ubahPemesanan($id_pemesanan, $nama_pemesan, $tanggal, $jam, $jumlah_orang, $keterangan);

            header("Location: ../controller/c_pemesanan.php?status=berhasil_ubah");
            exit;
        } else {
            $data = $this->model->getById($id_pemesanan);
            include "../view/v_ubah_data_pemesanan.php";
        }
    }

    // === HAPUS ===
    function hapus($id_pemesanan) {
        $this->model->hapusPemesanan($id_pemesanan);
        header("Location: ../controller/c_pemesanan.php?status=berhasil_hapus");
        exit;
    }
}
?>