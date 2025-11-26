<?php
include_once "../model/m_user.php";

class c_user {
    var $model;

    function __construct() {
        $this->model = new m_user();
    }
    function handleRequest() {
        $aksi = $_GET['aksi'] ?? '';
        $id_user = $_GET['id'] ?? null;

        if ($aksi == 'tambah') {
            $this->tambah();
        } elseif ($aksi == 'ubah' && $id_user) {
            
            $this->ubah($id_user);
        } elseif ($aksi == 'hapus' && $id_user) {
            $this->hapus($id_user);
        } else {
            $this->tampil();
        }
    }

    // === TAMPIL ===
    function tampil() {
        $data = $this->model->tampil();
        include "../view/v_tampilan_data_user.php";
    }

    // === TAMBAH ===
    function tambah() {
        if (isset($_POST['submit'])) {
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $role = $_POST['role'];

            $this->model->tambahUser($username, $email, $password, $role);
            header("Location: c_user.php?status=berhasil_ubah");
            exit;
        } else {
            include "../view/v_tambah_data.php";
        }
    }

    // === UBAH ===
    function ubah($id_user) {
        if (isset($_POST['submit'])) {
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password']; // bisa dikosongkan
            $role = $_POST['role'];

            $getdata= $this->model->ubahUser($id_user, $username, $email, $password, $role);
            
            header("Location: c_user.php?status=berhasil_ubah");
            exit;
        } else {
            $data = $this->model->getById($id_user);
            
            include "../view/v_ubah_data_user.php"; 
            header("Location: controller/c_user.php?aksi=ubah");
        }
    }

    // === HAPUS ===
    function hapus($id_user) {
        $this->model->hapusUser($id_user);
            header("Location: c_user.php?status=berhasil_ubah");
        exit;
    }
}

// Jalankan controller
$ctrl = new c_user();
$ctrl->handleRequest();
?>