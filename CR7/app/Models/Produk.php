<?php
class Produk {
    private $conn;
    private $table = "produk";

    public function __construct($conn) {
        // $conn = mysqli connection
        $this->conn = $conn;
    }

    public function getAll() {
        $sql = "SELECT p.*, k.nama_kategori
                FROM produk p
                LEFT JOIN kategori k ON k.kategori_id = p.kategori_id
                ORDER BY p.id DESC";
        return $this->conn->query($sql);
    }

    public function getById($id) {
        $sql = "SELECT p.*, k.nama_kategori
                FROM produk p
                LEFT JOIN kategori k ON k.kategori_id = p.kategori_id
                WHERE p.id = ? LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function insert($nama, $harga, $stok, $kategori_id) {
        $sql = "INSERT INTO produk (nama, harga, stok, kategori_id) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("siii", $nama, $harga, $stok, $kategori_id);
        return $stmt->execute();
    }

    public function update($id, $nama, $harga, $stok, $kategori_id) {
        $sql = "UPDATE produk SET nama = ?, harga = ?, stok = ?, kategori_id = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("siiii", $nama, $harga, $stok, $kategori_id, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM produk WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // tambahan yang sering dipanggil
    public function getHargaById($id) {
        $sql = "SELECT harga FROM produk WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        return $r['harga'] ?? 0;
    }
}
?>
