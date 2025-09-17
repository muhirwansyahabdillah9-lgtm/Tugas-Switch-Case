<?php
$output = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $aksi = $_POST["aksi"];

    switch ($aksi) {
        case "jual":
            $id = $_POST["id"];
            $nama = $_POST["nama"];
            $level = $_POST["level"];
            $harga = $_POST["harga"];

            $output = "
                <h3>✅ Data Akun Berhasil Didaftarkan untuk Dijual!</h3>
                <ul>
                    <li><strong>ID Akun:</strong> {$id}</li>
                    <li><strong>Nama Akun:</strong> {$nama}</li>
                    <li><strong>Level Akun:</strong> {$level}</li>
                    <li><strong>Harga Jual:</strong> Rp " . number_format($harga, 0, ',', '.') . "</li>
                </ul>
            ";
            break;

        case "beli":
            $id_beli = $_POST["id_beli"];
            $nama_pembeli = $_POST["nama_pembeli"];
            $metode = $_POST["metode"];

            $output = "
                <h3>✅ Transaksi Pembelian Berhasil!</h3>
                <ul>
                    <li><strong>ID Akun Dibeli:</strong> {$id_beli}</li>
                    <li><strong>Nama Pembeli:</strong> {$nama_pembeli}</li>
                    <li><strong>Metode Pembayaran:</strong> {$metode}</li>
                </ul>
            ";
            break;

        default:
            $output = "<p style='color:red;'>❌ Aksi tidak dikenali.</p>";
            break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jual Beli Akun Free Fire</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f3f3;
            margin: 30px;
        }
        h2 {
            color: #444;
        }
        form {
            background: white;
            padding: 20px;
            border: 1px solid #ccc;
            margin-bottom: 30px;
            width: 400px;
        }
        input, select {
            margin-bottom: 10px;
            padding: 8px;
            width: 100%;
        }
        input[type="submit"] {
            background: #007BFF;
            color: white;
            cursor: pointer;
        }
        .output {
            background: #e8ffe8;
            padding: 20px;
            border: 1px solid #b2d8b2;
            width: 400px;
        }
    </style>
</head>
<body>

    <h2>🛒 Jual Akun Free Fire</h2>
    <form method="post">
        <input type="hidden" name="aksi" value="jual">
        <label>ID Akun:</label>
        <input type="text" name="id" required>

        <label>Nama Akun:</label>
        <input type="text" name="nama" required>

        <label>Level Akun:</label>
        <input type="number" name="level" required>

        <label>Harga Jual (Rp):</label>
        <input type="number" name="harga" required>

        <input type="submit" value="Jual Akun">
    </form>

    <h2>💰 Beli Akun Free Fire</h2>
    <form method="post">
        <input type="hidden" name="aksi" value="beli">
        <label>ID Akun yang Ingin Dibeli:</label>
        <input type="text" name="id_beli" required>

        <label>Nama Pembeli:</label>
        <input type="text" name="nama_pembeli" required>

        <label>Metode Pembayaran:</label>
        <select name="metode" required>
            <option value="OVO">OVO</option>
            <option value="DANA">DANA</option>
            <option value="Gopay">Gopay</option>
            <option value="Bank Transfer">Bank Transfer</option>
        </select>

        <input type="submit" value="Beli Akun">
    </form>

    <?php if (!empty($output)): ?>
        <div class="output">
            <?= $output ?>
        </div>
    <?php endif; ?>

</body>
</html>
