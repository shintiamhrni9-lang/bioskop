<?php
include_once "m_koneksi.php";

class m_user {
    var $conn;

    function __construct() {
        $db = new m_koneksi();
        $this->conn = $db->koneksi;
    }
    function tampil() {
        $query = mysqli_query($this->conn, "SELECT * FROM user ORDER BY id_user ASC");
        $data = [];
        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }
        return $data;
    }

    // AMBIL DATA BERDASARKAN ID
    function getById($id_user) {
        $result = mysqli_query($this->conn, "SELECT * FROM user WHERE id_user='$id_user'");
        return mysqli_fetch_assoc($result);
    }

    // TAMBAH DATA
    function tambahUser($username, $email, $password, $role) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO user (username, email, password, role)
                VALUES ('$username', '$email', '$hashedPassword', '$role')";
        return mysqli_query($this->conn, $sql);
    }

    // UBAH DATA
    function ubahUser($id_user, $username, $email, $password, $role) {
        if (!empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE user SET 
                        username='$username', 
                        email='$email', 
                        password='$hashedPassword', 
                        role='$role' 
                    WHERE id_user='$id_user'";
        } else {
            $sql = "UPDATE user SET 
                        username='$username', 
                        email='$email', 
                        role='$role' 
                    WHERE id_user='$id_user'";
        }
        return mysqli_query($this->conn, $sql);
    }

    // HAPUS DATA
    function hapusUser($id_user) {
        $sql = "DELETE FROM user WHERE id_user='$id_user'";
        return mysqli_query($this->conn, $sql);
    }
}
?>