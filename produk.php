<?php
require_once 'Database.php';

class Produk {
    private $conn;
    private $table = "products";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->conn;
    }

    // tambah produk
    public function tambah($nama, $tipe, $harga, $stok) {
        if ($stok < 0) {
            return false;
        }
        $stmt = $this->conn->prepare("INSERT INTO $this->table (name, type, price, stock) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssdi", $nama, $tipe, $harga, $stok);
        return $stmt->execute();
    }

    // ambil semua produk
    public function semua() {
        $result = $this->conn->query("SELECT * FROM $this->table ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ambil produk by id
    public function cari($id) {
        $stmt = $this->conn->prepare("SELECT * FROM $this->table WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // update stok
    public function updateStok($id, $stokBaru) {
        if ($stokBaru < 0) {
            return false;
        }
        $stmt = $this->conn->prepare("UPDATE $this->table SET stock = ? WHERE id = ?");
        $stmt->bind_param("ii", $stokBaru, $id);
        return $stmt->execute();
    }
}
?>