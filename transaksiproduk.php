<?php
require_once 'classes/transaksi.php';

$transaksi = new Transaksi();

$id_produk = (int)$_POST['id_produk'];
$jumlah = (int)$_POST['jumlah'];

if ($jumlah <= 0) {
    echo "<script>alert('Error: Jumlah harus lebih dari 0!'); window.location='index.php';</script>";
    exit;
}

if ($transaksi->kurangiStok($id_produk, $jumlah)) {
    echo "<script>alert('Transaksi berhasil!'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Error: Stok tidak cukup atau produk tidak ditemukan!'); window.location='index.php';</script>";
}
?>