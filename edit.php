
<?php
include 'koneksi.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("ID tidak valid.");
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($conn,
    "SELECT * FROM alat_camping WHERE id = ?");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan.");
}

if (isset($_POST['update'])) {
    $nama_alat = trim($_POST['nama_alat']);
    $kategori = trim($_POST['kategori']);
    $harga_sewa = (int) $_POST['harga_sewa'];
    $stok = (int) $_POST['stok'];
    $kondisi = trim($_POST['kondisi']);

    $stmt = mysqli_prepare($conn,
        "UPDATE alat_camping
         SET nama_alat = ?, kategori = ?,
             harga_sewa = ?, stok = ?, kondisi = ?
         WHERE id = ?");

    mysqli_stmt_bind_param(
        $stmt, "ssiisi",
        $nama_alat, $kategori, $harga_sewa,
        $stok, $kondisi, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal memperbarui data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Alat - CampRent</title>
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

<h2>Edit Alat Camping</h2>

<form method="POST">

    <label>Nama Alat</label>
    <input type="text" name="nama_alat"
        value="<?= htmlspecialchars($data['nama_alat']); ?>"
        required>

    <label>Kategori</label>
    <input type="text" name="kategori"
        value="<?= htmlspecialchars($data['kategori']); ?>"
        required>

    <label>Harga Sewa per Hari (Rp)</label>
    <input type="number" name="harga_sewa"
        value="<?= $data['harga_sewa']; ?>"
        min="0" required>

    <label>Stok</label>
    <input type="number" name="stok"
        value="<?= $data['stok']; ?>"
        min="0" required>

    <label>Kondisi</label>
    <select name="kondisi" required>
        <?php
        $kondisiList = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
        foreach ($kondisiList as $kondisi) {
            $selected = ($data['kondisi'] == $kondisi)
                ? 'selected' : '';
            echo '<option value="' . htmlspecialchars($kondisi) . '" '
                . $selected . '>'
                . htmlspecialchars($kondisi) . '</option>';
        }
        ?>
    </select>

    <button type="submit" name="update">Update Data</button>

    <p><a href="index.php">Kembali</a></p>

</form>

<?php if (isset($error)) echo htmlspecialchars($error); ?>

</body>
</html>
