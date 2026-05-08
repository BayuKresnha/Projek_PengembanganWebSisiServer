<?php
class Database {
    public $conn;  // ← ubah dari protected jadi public

    public function __construct() {
        $host = "localhost";
        $user = "root";
        $pass = "";
        $db = "barang_elektonik";

        $this->conn = new mysqli($host, $user, $pass, $db);

        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }
}
?>