<?php
session_start();

$produk = [
    "Gamis Polos" => 150000,
    "Gamis Syari" => 220000,
    "Gamis Brokat" => 280000,
    "Gamis Katun" => 180000,
    "Gamis Jersey" => 200000
];

if (!isset($_SESSION['keranjang'])) $_SESSION['keranjang'] = [];

// Tambah barang
if (isset($_POST['tambah'])) {
    $n = $_POST['nama_produk'];
    $j = $_POST['jumlah'];
    $_SESSION['keranjang'][$n] = ($_SESSION['keranjang'][$n] ?? 0) + $j;
}

// Reset keranjang
if (isset($_POST['reset'])) $_SESSION['keranjang'] = [];

$total = 0;
foreach ($_SESSION['keranjang'] as $n => $j) $total += $produk[$n] * $j;

// Pembayaran
$kembalian = 0;
$metode = "";
$rekening = "";
$qr_msg = "";

if (isset($_POST['bayar'])) {
    $metode   = $_POST['metode'];
    $rekening = $_POST['rekening'] ?? "";
    $uang     = $_POST['uang_bayar'] ?? 0;

    if ($metode == "Cash") {
        $kembalian = $uang - $total;
    } elseif ($metode == "Transfer") {
        $qr_msg = "Silakan transfer ke No Rekening: $rekening";
    } elseif ($metode == "QRIS") {
        $qr_msg = "Silakan Scan QR untuk melakukan pembayaran.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kasir Gamis</title>
<style>
body{font-family:Poppins;background:#f7f7f7;text-align:center}
form,table{background:#fff;padding:15px;border-radius:10px;margin:15px auto;width:80%;box-shadow:0 0 8px #0002}
th{background:#8e44ad;color:#fff;padding:10px}
td{border:1px solid #ddd;padding:8px}
button{padding:8px 12px;margin:5px}
.btn-hapus{background:#e74c3c;color:#fff;border:none}
.total{background:#dcd6f7;font-weight:bold}
</style>
<script>
function tampilkanPembayaran() {
    let m = document.getElementById("metode").value;
    document.getElementById("cash_field").style.display = m === "Cash" ? "block" : "none";
    document.getElementById("rek_field").style.display = m === "Transfer" ? "block" : "none";
}
</script>
</head>
<body>

<h2>🧾 Kasir Gamis</h2>

<form method="post">
<select name="nama_produk">
<?php foreach($produk as $n=>$h) echo "<option value='$n'>$n - Rp".number_format($h,0,',','.')."</option>"; ?>
</select>
<br>
<input type="number" name="jumlah" min="1" required>
<br>
<button name="tambah">Tambah</button>
<button name="reset" class="btn-hapus">Hapus Semua</button>
</form>

<?php if ($_SESSION['keranjang']): ?>
<table>
<tr><th>Nama Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>
<?php foreach($_SESSION['keranjang'] as $n=>$j): ?>
<tr>
<td><?= $n ?></td>
<td>Rp<?= number_format($produk[$n],0,',','.') ?></td>
<td><?= $j ?></td>
<td>Rp<?= number_format($produk[$n]*$j,0,',','.') ?></td>
</tr>
<?php endforeach; ?>
<tr class="total"><td colspan="3">Total</td><td>Rp<?= number_format($total,0,',','.') ?></td></tr>
</table>

<form method="post">
<label>Metode Pembayaran:</label><br>
<select name="metode" id="metode" onchange="tampilkanPembayaran()" required>
    <option value="">-- Pilih --</option>
    <option value="Cash">Cash</option>
    <option value="Transfer">Transfer</option>
    <option value="QRIS">QRIS</option>
</select>
<br>

<div id="cash_field" style="display:none">
    <label>Uang Pembeli:</label><br>
    <input type="number" name="uang_bayar">
</div>

<div id="rek_field" style="display:none">
    <label>No Rekening:</label><br>
    <input type="text" name="rekening" placeholder="Contoh: 1234567890">
</div>

<button name="bayar">Bayar</button>
</form>

<?php if (isset($_POST['bayar'])): ?>
<h3>💳 Hasil Pembayaran:</h3>

<?php if ($metode == "Cash"): ?>
    <h3>Kembalian: 
    <?= $kembalian < 0 ? "<span style='color:red'>Uang kurang Rp".number_format(abs($kembalian),0,',','.')."</span>" 
                       : "Rp".number_format($kembalian,0,',','.') ?>
    </h3>
<?php else: ?>
    <h3><?= $qr_msg ?></h3>
<?php endif; ?>

<?php endif; ?>

<?php endif; ?>

</body>
</html>
