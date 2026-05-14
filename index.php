<?php
include 'koneksi.php';

$query = $conn->query("SELECT * FROM bahan");
$daftar_bahan = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jamuku - Personalisasi Jamu</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f7f6; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .btn { padding: 5px 10px; background: #27ae60; color: white; text-decoration: none; border-radius: 3px; }
    </style>
</head>
<body>

    <h2>🌿 Jamuku: Pilih Racikan Jamumu</h2>
    <p>Silakan pilih bahan-bahan dasar dan tambahan untuk jamu Anda.</p>
    
    <a href="keranjang.php" style="font-weight:bold; color: #2980b9;">🛒 Lihat Keranjang Belanja</a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>Nama Bahan</th>
                <th>Jenis</th>
                <th>Khasiat</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftar_bahan as $row): ?>
            <tr>
                <td><strong><?php echo $row['nama']; ?></strong></td>
                <td><?php echo $row['jenis']; ?></td>
                <td><?php echo $row['deskripsi']; ?></td>
                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                <td>
                    <a class="btn" href="aksi.php?id=<?php echo $row['id']; ?>&action=tambah">Tambah</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>