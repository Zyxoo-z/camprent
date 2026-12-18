
<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama_alat = trim($_POST['nama_alat']);
    $kategori = trim($_POST['kategori']);
    $harga_sewa = (int) $_POST['harga_sewa'];
    $stok = (int) $_POST['stok'];
    $kondisi = trim($_POST['kondisi']);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO alat_camping
        (nama_alat, kategori, harga_sewa, stok, kondisi)
        VALUES (?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt, "ssiis",
        $nama_alat, $kategori, $harga_sewa, $stok, $kondisi
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menambahkan data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Alat - CampRent</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
            margin: 40px;
        }
        form {
            background: white;
            padding: 25px;
            max-width: 500px;
            border-radius: 8px;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }
        button {
            background: #263b2c;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
        a { color: #263b2c; }
    </style>
</head>
<body>

<h2>Tambah Alat Camping</h2>

<form method="POST">
    <label>Nama Alat</label>
    <input type="text" name="nama_alat" required>

    <label>Kategori</label>
    <input type="text" name="kategori" required>

    <label>Harga Sewa per Hari (Rp)</label>
    <input type="number" name="harga_sewa" min="0" required>

    <label>Stok</label>
    <input type="number" name="stok" min="0" required>

    <label>Kondisi</label>
    <select name="kondisi" required>
        <option value="Baik">Baik</option>
        <option value="Rusak Ringan">Rusak Ringan</option>
        <option value="Rusak Berat">Rusak Berat</option>
    </select>

    <button type="submit" name="simpan">Simpan Data</button>

    <p><a href="index.php">Kembali</a></p>
</form>

<?php if (isset($error)) echo htmlspecialchars($error); ?>

</body>
</html>
