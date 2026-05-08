<?php
require_once 'Database.php';
require_once 'produk.php';

class Transaksi {
    private $conn;
    private $table = "transactions";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->conn;
    }

    // kurangi stok
    public function kurangiStok($produkId, $jumlah) {
        if ($jumlah <= 0) {
            return false;
        }

        $produkObj = new Produk();
        $produk = $produkObj->cari($produkId);

        if (!$produk) {
            return false;
        }

        $stokBaru = $produk['stock'] - $jumlah;
        if ($stokBaru < 0) {
            return false;
        }

        // update stok produk
        $produkObj->updateStok($produkId, $stokBaru);

        // catat transaksi
        $stmt = $this->conn->prepare("INSERT INTO $this->table (product_id, quantity) VALUES (?, ?)");
        $stmt->bind_param("ii", $produkId, $jumlah);
        return $stmt->execute();
    }

    // ambil semua transaksi
    public function semua() {
        $query = "SELECT t.*, p.name, p.type 
                  FROM $this->table t 
                  JOIN products p ON t.product_id = p.id 
                  ORDER BY t.transaction_date DESC";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>