<?php
session_start();

// Daftar produk gamis
$produk = [
    "Gamis Polos" => 150000,
    "Gamis Syari" => 220000,
    "Gamis Brokat" => 280000,
    "Gamis Katun" => 180000,
    "Gamis Jersey" => 200000
];

// Tambah ke keranjang
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_produk'];
    $jumlah = (int)$_POST['jumlah'];

    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }

    if (isset($_SESSION['keranjang'][$nama])) {
        $_SESSION['keranjang'][$nama] += $jumlah;
    } else {
        $_SESSION['keranjang'][$nama] = $jumlah;
    }
}

// Hapus semua
if (isset($_POST['reset'])) {
    unset($_SESSION['keranjang']);
}

// Hitung total
$total = 0;
if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $nama => $jumlah) {
        $total += $produk[$nama] * $jumlah;
    }
}

// Proses pembayaran
$bayar = 0;
$kembalian = 0;
if (isset($_POST['bayar'])) {
    $bayar = (int)$_POST['uang_bayar'];
    $kembalian = $bayar - $total;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir Penjualan Gamis</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f7f7f7;
            text-align: center;
        }
        h2 {
            background-color: #8e44ad;
            color: white;
            padding: 15px;
            border-radius: 5px;
            display: inline-block;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        select, input, button {
            padding: 8px;
            margin: 8px;
        }
        table {
            border-collapse: collapse;
            margin: 20px auto;
            width: 80%;
            background: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
        }
        th {
            background-color: #8e44ad;
            color: white;
        }
        .total {
            background-color: #dcd6f7;
            font-weight: bold;
        }
        .btn-hapus {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 5px;
        }
        .btn-hapus:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

<h2>🧾 Kasir Penjualan Gamis</h2>

<form method="post">
    <label>Pilih Gamis:</label>
    <select name="nama_produk" required>
        <?php foreach ($produk as $nama => $harga): ?>
            <option value="<?= $nama; ?>"><?= $nama; ?> - Rp<?= number_format($harga, 0, ',', '.'); ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Jumlah:</label>
    <input type="number" name="jumlah" min="1" required>
    <br>

    <button type="submit" name="tambah">Tambah ke Keranjang</button>
    <button type="submit" name="reset" class="btn-hapus">Hapus Semua</button>
</form>

<?php if (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])): ?>
    <h3>👜 Daftar Belanja</h3>
    <table>
        <tr>
            <th>Nama Produk</th>
            <th>Harga Satuan</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($_SESSION['keranjang'] as $nama => $jumlah): ?>
            <tr>
                <td><?= $nama; ?></td>
                <td>Rp<?= number_format($produk[$nama], 0, ',', '.'); ?></td>
                <td><?= $jumlah; ?></td>
                <td>Rp<?= number_format($produk[$nama] * $jumlah, 0, ',', '.'); ?></td>
            </tr>
        <?php endforeach; ?>
        <tr class="total">
            <td colspan="3">Total Bayar</td>
            <td>Rp<?= number_format($total, 0, ',', '.'); ?></td>
        </tr>
    </table>

    <form method="post">
        <label>Uang Pembeli:</label>
        <input type="number" name="uang_bayar" required>
        <button type="submit" name="bayar">Bayar</button>
    </form>

    <?php if (isset($_POST['bayar'])): ?>
        <h3>💰 Kembalian: 
            <?php
            if ($kembalian < 0) {
                echo "<span style='color:red;'>Uang kurang Rp" . number_format(abs($kembalian), 0, ',', '.') . "</span>";
            } else {
                echo "Rp" . number_format($kembalian, 0, ',', '.');
            }
            ?>
        </h3>
    <?php endif; ?>
<?php endif; ?>

</body>
</html>