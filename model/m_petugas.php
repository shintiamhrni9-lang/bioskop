<?php
// model/m_petugas.php
require_once __DIR__ . '/m_koneksi.php';

class m_petugas {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Tampil semua / dengan search + pagination
    // $options = ['search' => '', 'limit' => 10, 'offset' => 0]
    public function tampil($options = []) {
        $search = $options['search'] ?? '';
        $limit = isset($options['limit']) ? (int)$options['limit'] : null;
        $offset = isset($options['offset']) ? (int)$options['offset'] : 0;

        $sql = "SELECT * FROM petugas";
        $params = [];

        if ($search !== '') {
            $sql .= " WHERE nama LIKE :s OR email LIKE :s OR jabatan LIKE :s OR no_hp LIKE :s";
            $params[':s'] = "%{$search}%";
        }

        $sql .= " ORDER BY id_petugas DESC";

        if ($limit !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($sql);
            // bind as integers
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            foreach ($params as $k => $v) $stmt->bindValue($k, $v);
            $stmt->execute();
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
        }

        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM petugas WHERE id_petugas = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function tambahPetugas($nama, $email, $no_hp, $jabatan) {
        $sql = "INSERT INTO petugas (nama, email, no_hp, jabatan, created_at) VALUES (:nama, :email, :no_hp, :jabatan, NOW())";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nama' => $nama,
            ':email' => $email,
            ':no_hp' => $no_hp,
            ':jabatan' => $jabatan
        ]);
    }

    public function ubahPetugas($id, $nama, $email, $no_hp, $jabatan) {
        $sql = "UPDATE petugas SET nama = :nama, email = :email, no_hp = :no_hp, jabatan = :jabatan, updated_at = NOW() WHERE id_petugas = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nama' => $nama,
            ':email' => $email,
            ':no_hp' => $no_hp,
            ':jabatan' => $jabatan,
            ':id' => $id
        ]);
    }

    public function hapusPetugas($id) {
        $stmt = $this->db->prepare("DELETE FROM petugas WHERE id_petugas = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function countAll($search = '') {
        $sql = "SELECT COUNT(*) as total FROM petugas";
        $params = [];
        if ($search !== '') {
            $sql .= " WHERE nama LIKE :s OR email LIKE :s OR jabatan LIKE :s OR no_hp LIKE :s";
            $params[':s'] = "%{$search}%";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return (int)$row['total'];
    }

    // Export seluruh data petugas ke CSV dan return string CSV
    public function exportCsv($search = '') {
        $data = $this->tampil(['search' => $search]);
        $fh = fopen('php://temp', 'rw');
        // header
        fputcsv($fh, ['ID', 'Nama', 'Email', 'No HP', 'Jabatan', 'Created At', 'Updated At']);
        foreach ($data as $r) {
            fputcsv($fh, [
                $r['id_petugas'] ?? '',
                $r['nama'] ?? '',
                $r['email'] ?? '',
                $r['no_hp'] ?? '',
                $r['jabatan'] ?? '',
                $r['created_at'] ?? '',
                $r['updated_at'] ?? ''
            ]);
        }
        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);
        return $csv;
    }
}