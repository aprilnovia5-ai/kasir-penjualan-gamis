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

// Hitung diskon
$diskon = 0;
if ($total >= 500000) {
    $diskon = $total * 0.10;
} elseif ($total >= 300000) {
    $diskon = $total * 0.05;
}

$total_bayar = $total - $diskon;

// Pembayaran
$bayar = 0;
$kembalian = 0;
if (isset($_POST['bayar'])) {
    $bayar = (int)$_POST['uang_bayar'];
    $kembalian = $bayar - $total_bayar;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir Penjualan Gamis</title>

    <!-- Font Cantik -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background: #ffe6f2 url('https://www.transparenttextures.com/patterns/cubes.png');
            text-align: center;
            padding-bottom: 50px;
        }

        h2 {
            background-color: #d63384;
            color: white;
            padding: 15px;
            border-radius: 10px;
            display: inline-block;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        form {
            background: #ffffffd9;
            padding: 20px;
            border-radius: 15px;
            display: inline-block;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-top: 20px;
            font-weight: 600;
        }

        select, input, button {
            padding: 10px;
            margin: 8px;
            border-radius: 6px;
            border: 1px solid #d63384;
            font-family: inherit;
        }

        button {
            background-color: #d63384;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: 700;
        }

        button:hover {
            background-color: #b82b6f;
        }

        .btn-hapus {
            background-color: #c0392b !important;
        }

        table {
            border-collapse: collapse;
            margin: 20px auto;
            width: 80%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        th {
            background-color: #d63384;
            color: white;
            padding: 12px;
            font-size: 17px;
        }

        td {
            border: 1px solid #f3c2d7;
            padding: 10px;
        }

        .total {
            background-color: #f8d7e9;
            font-weight: 700;
        }

        .diskon {
            color: #27ae60;
            font-weight: 700;
        }

        .aturan-diskon {
            background-color: #fff0f7;
            text-align: left;
            padding: 15px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<h2> 🧾 Kasir Penjualan Gamis </h2>

<form method="post">
    <label>Pilih Gamis:</label><br>
    <select name="nama_produk" required>
        <?php foreach ($produk as $nama => $harga): ?>
            <option value="<?= $nama; ?>"><?= $nama; ?> - Rp<?= number_format($harga, 0, ',', '.'); ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Jumlah:</label><br>
    <input type="number" name="jumlah" min="1" required><br>

    <button type="submit" name="tambah">Tambah ke Keranjang</button>
    <button type="submit" name="reset" class="btn-hapus">Hapus Semua</button>
</form>

<?php if (!empty($_SESSION['keranjang'])): ?>
    <h3 style="margin-top:20px;">👜 Daftar Belanja</h3>

    <table>
        <tr>
            <th>Nama Produk</th>
            <th>Harga</th>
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

        <tr class="total diskon">
            <td colspan="3">Diskon</td>
            <td>- Rp<?= number_format($diskon, 0, ',', '.'); ?></td>
        </tr>

        <tr class="total">
            <td colspan="3">Total Setelah Diskon</td>
            <td>Rp<?= number_format($total_bayar, 0, ',', '.'); ?></td>
        </tr>

        <tr class="aturan-diskon">
            <td colspan="4">
                <strong>🏷️ Aturan Diskon:</strong><br>
                • Belanja ≥ Rp500.000 → 10%<br>
                • Belanja ≥ Rp300.000 → 5%<br>
            </td>
        </tr>
    </table>

    <form method="post">
        <label>Uang Pembeli:</label><br>
        <input type="number" name="uang_bayar" required><br>
        <button type="submit" name="bayar">Bayar</button>
    </form>

    <?php if (isset($_POST['bayar'])): ?>
        <h3 style="margin-top:20px;">💰 Kembalian:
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
