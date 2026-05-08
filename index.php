<?php
require_once 'classes/produk.php';
require_once 'classes/transaksi.php';

$produkObj = new Produk();
$transaksiObj = new Transaksi();

$produk = $produkObj->semua();
$transaksi = $transaksiObj->semua();

// cek stok menipis (<5)
$stokMenipis = [];
foreach ($produk as $p) {
    if ($p['stock'] < 5) {
        $stokMenipis[] = $p;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang Elektonik</title>
</head>
<body>

<h1>Sistem Produk - Barang Elektonik</h1>

<!-- peringatan stok menipis -->
<?php if (count($stokMenipis) > 0): ?>
    <h3 style="color:red;">STOK SEDANG MENIPIS!</h3>
    <ul>
        <?php foreach ($stokMenipis as $p): ?>
            <li><?= $p['name'] ?> (<?= $p['type'] ?>) : Sisa stok = <?= $p['stock'] ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<hr>

<h2>Data Produk</h2>
<table border="1" cellpadding="8" cellspacing="0">
    <tr bgcolor="#cccccc">
        <th>ID</th><th>Nama</th><th>Tipe</th><th>Harga</th><th>Stok</th>
    </tr>
    <?php foreach ($produk as $p): ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= $p['name'] ?></td>
        <td><?= $p['type'] ?></td>
        <td>Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
        <td <?= $p['stock'] < 5 ? 'bgcolor="#ffcccc"' : '' ?>>
            <?= $p['stock'] ?>
            <?= $p['stock'] < 5 ? ' (Stok Menipis)' : '' ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<h2>Rekap Transaksi</h2>
<table border="1" cellpadding="8" cellspacing="0">
    <tr bgcolor="#cccccc">
        <th>ID</th><th>Produk</th><th>Tipe</th><th>Jumlah Kurang</th><th>Waktu</th>
    </tr>
    <?php if (count($transaksi) > 0): ?>
        <?php foreach ($transaksi as $t): ?>
        <tr>
            <td><?= $t['id'] ?></td>
            <td><?= $t['name'] ?></td>
            <td><?= $t['type'] ?></td>
            <td><?= $t['quantity'] ?></td>
            <td><?= $t['transaction_date'] ?></td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="5">Belum ada transaksi</td></tr>
    <?php endif; ?>
</table>

<hr>

<h3>Tambah Produk Baru</h3>
<form method="POST" action="tambahproduk.php">
    Nama Produk: <input type="text" name="nama" required><br><br>
    Tipe: 
    <select name="tipe">
        <option value="Laptop">Laptop</option>
        <option value="Smartphone">Smartphone</option>
    </select><br><br>
    Harga: <input type="number" name="harga" step="1" required><br><br>
    Stok: <input type="number" name="stok" required><br><br>
    <button type="submit">Simpan Produk</button>
</form>

<h3>Transaksi</h3>
<form method="POST" action="transaksiproduk.php">
    ID Produk: <input type="number" name="id_produk" required><br><br>
    Jumlah Dikurangi: <input type="number" name="jumlah" required><br><br>
    <button type="submit">Proses Transaksi</button>
</form>

</body>
</html>