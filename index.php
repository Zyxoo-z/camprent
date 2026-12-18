
<?php
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM alat_camping");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CampRent - Data Alat Camping</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 40px;
        }
        h2 { color: #263b2c; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #263b2c;
            color: white;
        }
        a {
            text-decoration: none;
            padding: 7px 10px;
            border-radius: 4px;
            color: white;
        }
    button.hapus {
    background: #dc3545;
    color: white;
    padding: 7px 10px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    }
        .tambah { background: #263b2c; }
        .edit { background: #e6a23c; }
        .hapus { background: #dc3545; }
    </style>
</head>
<body>

<h2>CampRent - Data Alat Camping</h2>

<p>Sistem Informasi Penyewaan Alat Camping</p>

<a href="tambah.php" class="tambah">+ Tambah Alat</a>

<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Nama Alat</th>
        <th>Kategori</th>
        <th>Harga Sewa / Hari</th>
        <th>Stok</th>
        <th>Kondisi</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while ($data = mysqli_fetch_assoc($query)) {
    ?>

    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($data['nama_alat']); ?></td>
        <td><?= htmlspecialchars($data['kategori']); ?></td>
        <td>Rp <?= number_format($data['harga_sewa'], 0, ',', '.'); ?></td>
        <td><?= $data['stok']; ?></td>
        <td><?= htmlspecialchars($data['kondisi']); ?></td>
        <td>
            <a class="edit"
               href="edit.php?id=<?= $data['id']; ?>">Edit</a>

    <form action="hapus.php" method="POST"
        style="display:inline;"
        onsubmit="return confirm('Yakin ingin menghapus data ini?')">

        <input type="hidden" name="id"
            value="<?= $data['id']; ?>">

        <button type="submit" class="hapus">
            Hapus
        </button>
    </form>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>
