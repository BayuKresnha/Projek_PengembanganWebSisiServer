<?php
require_once 'classes/produk.php';

$produk = new Produk();

$nama = $_POST['nama'];
$tipe = $_POST['tipe'];
$harga = (float)$_POST['harga'];
$stok = (int)$_POST['stok'];

// validasi stok negatif
if ($stok < 0) {
    echo "<script>alert('Error: Stok tidak boleh negatif!'); window.location='index.php';</script>";
    exit;
}

if ($produk->tambah($nama, $tipe, $harga, $stok)) {
    echo "<script>alert('Produk berhasil ditambahkan'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Gagal menambahkan produk'); window.location='index.php';</script>";
}
?>