<?php
// controller/c_petugas.php
include_once __DIR__ . '/../model/m_petugas.php';

class c_petugas {
    var $model;

    function __construct() {
        $this->model = new m_petugas();
    }

    function handleRequest() {
        $aksi = $_GET['aksi'] ?? '';
        $id_petugas = $_GET['id'] ?? null;

        if ($aksi == 'tambah') {
            $this->tambah();
        } elseif ($aksi == 'ubah' && $id_petugas) {
            $this->ubah($id_petugas);
        } elseif ($aksi == 'hapus' && $id_petugas) {
            $this->hapus($id_petugas);
        } elseif ($aksi == 'export') {
            $this->exportCsv();
        } else {
            $this->tampil();
        }
    }

    // Sanitize helper
    private function sanitize($value) {
        return trim(htmlspecialchars($value, ENT_QUOTES));
    }

    // === TAMPIL ===
    function tampil() {
        // support search & pagination
        $search = $_GET['search'] ?? '';
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = 10; // ganti sesuai kebutuhan
        $offset = ($page - 1) * $limit;

        $total = $this->model->countAll($search);
        $data = $this->model->tampil(['search' => $search, 'limit' => $limit, 'offset' => $offset]);

        include __DIR__ . "/../view/v_tampil_data_petugas.php";
    }

    // === TAMBAH ===
    function tambah() {
        if (isset($_POST['submit'])) {
            $nama = $this->sanitize($_POST['nama'] ?? '');
            $email = $this->sanitize($_POST['email'] ?? '');
            $no_hp = $this->sanitize($_POST['no_hp'] ?? '');
            $jabatan = $this->sanitize($_POST['jabatan'] ?? '');

            // Simple validation
            $errors = [];
            if ($nama === '') $errors[] = "Nama tidak boleh kosong.";
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";

            if (empty($errors)) {
                $ok = $this->model->tambahPetugas($nama, $email, $no_hp, $jabatan);
                if ($ok) {
                    header("Location: ../controller/c_petugas.php?status=berhasil_tambah");
                    exit;
                } else {
                    $errors[] = "Gagal menyimpan data ke database.";
                }
            }

            // Jika error, tampilkan kembali form dengan $errors (view bisa akses $errors)
            include __DIR__ . "/../view/v_tambah_data_petugas.php";
        } else {
            include __DIR__ . "/../view/v_tambah_data_petugas.php";
        }
    }

    // === UBAH ===
    function ubah($id_petugas) {
        $id_petugas = (int)$id_petugas;
        $existing = $this->model->getById($id_petugas);
        if (!$existing) {
            header("Location: ../controller/c_petugas.php?status=not_found");
            exit;
        }

        if (isset($_POST['submit'])) {
            $nama = $this->sanitize($_POST['nama'] ?? '');
            $email = $this->sanitize($_POST['email'] ?? '');
            $no_hp = $this->sanitize($_POST['no_hp'] ?? '');
            $jabatan = $this->sanitize($_POST['jabatan'] ?? '');

            $errors = [];
            if ($nama === '') $errors[] = "Nama tidak boleh kosong.";
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";

            if (empty($errors)) {
                $ok = $this->model->ubahPetugas($id_petugas, $nama, $email, $no_hp, $jabatan);
                if ($ok) {
                    header("Location: ../controller/c_petugas.php?status=berhasil_ubah");
                    exit;
                } else {
                    $errors[] = "Gagal mengubah data.";
                }
            }
            // jika ada error, $errors & $existing tetap tersedia untuk view
            $existing = array_merge($existing, ['nama' => $nama, 'email' => $email, 'no_hp' => $no_hp, 'jabatan' => $jabatan]);
            include __DIR__ . "/../view/v_ubah_data_petugas.php";
        } else {
            include __DIR__ . "/../view/v_ubah_data_petugas.php";
        }
    }

    // === HAPUS ===
    function hapus($id_petugas) {
        $id_petugas = (int)$id_petugas;
        // optional: could check foreign key constraints before delete
        $ok = $this->model->hapusPetugas($id_petugas);
        if ($ok) {
            header("Location: ../controller/c_petugas.php?status=berhasil_hapus");
        } else {
            header("Location: ../controller/c_petugas.php?status=gagal_hapus");
        }
        exit;
    }

    // Export CSV (download)
    function exportCsv() {
        $search = $_GET['search'] ?? '';
        $csv = $this->model->exportCsv($search);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=petugas_export_' . date('Ymd_His') . '.csv');
        echo $csv;
        exit;
    }
}

// Jika file ini diakses langsung
if (basename(__FILE__) == basename($_SERVER['PHP_SELF'])) {
    $ctrl = new c_petugas();
    $ctrl->handleRequest();
}