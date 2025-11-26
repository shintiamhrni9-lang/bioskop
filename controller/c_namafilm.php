<?php
include_once "../model/m_namafilm.php";

class c_namafilm {



    var $model;

    function __construct() {
        $this->model = new m_namafilm();
    }

    function handleRequest() {
        $aksi = $_GET['aksi'] ?? '';
        $id_film = $_GET['id'] ?? null;

        if ($aksi == 'tambah') {
            $this->tambah();
        } elseif ($aksi == 'ubah' && $id_film) {
            $this->ubah($id_film);
        } elseif ($aksi == 'hapus' && $id_film) {
            $this->hapus($id_film);
        } else {
            $this->tampil();
        }
    }

 
        // === TAMPIL ===
    function tampil() {
        $data = $this->model->tampil();
 var_dump($data);
        include "../view/v_tampil_namafilm.php";
    }

    // === TAMBAH ===
    function tambah() {
        if (isset($_POST['submit'])) {
            $nama_film = $_POST['nama_film'];
            $genre = $_POST['genre'];
            $durasi = $_POST['durasi'];
            $deskripsi = $_POST['deskripsi'];

            $this->model->tambahFilm($nama_film, $genre, $durasi, $deskripsi);

            header("Location: ../controller/c_namafilm.php?status=berhasil_tambah");
            exit;
        } else {
            include "../view/v_tambah_namafilm.php";
        }
    }

    // === UBAH ===
    function ubah($id_film) {
        if (isset($_POST['submit'])) {
            $nama_film = $_POST['nama_film'];
            $genre = $_POST['genre'];
            $durasi = $_POST['durasi'];
            $deskripsi = $_POST['deskripsi'];

            $this->model->ubahFilm($id_film, $nama_film, $genre, $durasi, $deskripsi);

            header("Location: ../controller/c_namafilm.php?status=berhasil_ubah");
            exit;
        } else {
            $data = $this->model->getById($id_film);
            include "../view/v_ubah_namafilm.php";
        }
    }

    // === HAPUS ===
    function hapus($id_film) {
        $this->model->hapusFilm($id_film);

        header("Location: ../controller/c_namafilm.php?status=berhasil_hapus");
        exit;
    }
}
// Jalankan controller
$ctrl = new c_namafilm();
$ctrl->handleRequest();
?>