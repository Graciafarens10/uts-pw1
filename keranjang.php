<?php
include 'koneksi.php';

$keranjang = isset($_SESSION['keranjang']) ? $_SESSION['keranjang'] : [];
$porsi = isset($_SESSION['porsi']) ? $_SESSION['porsi'] : 1;
$total_bahan = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Jamuku</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 10px; border: 1px solid #ccc; }
        .total-box { background: #eee; padding: 20px; text-align: right; }
    </style>
</head>
<body>
    <h2>Keranjang Belanja</h2>
    <a href="index.php"><- Tambah Bahan Lagi</a>
    <br><br>

    <form action="aksi.php?action=update_porsi" method="POST">
        <label>Jumlah Porsi: </label>
        <input type="number" name="porsi" value="<?php echo $porsi; ?>" min="1">
        <button type="submit">Update Porsi</button>
    </form>
    <br>

    <table>
        <thead>
            <tr>
                <th>Bahan</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(!empty($keranjang)):
                foreach ($keranjang as $id): 
                    $stmt = $conn->prepare("SELECT * FROM bahan WHERE id = ?");
                    $stmt->execute([$id]);
                    $item = $stmt->fetch();
                    if($item):
                        $total_bahan += $item['harga'];
            ?>
            <tr>
                <td><?php echo $item['nama']; ?></td>
                <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                <td><a href="aksi.php?id=<?php echo $id; ?>&action=hapus">Hapus</a></td>
            </tr>
            <?php 
                    endif;
                endforeach; 
            else:
            ?>
            <tr><td colspan="3" align="center">Keranjang kosong</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="total-box">
        <?php $total_bayar = $total_bahan * $porsi; ?>
        <h3>Total Harga: Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></h3>
        <button onclick="alert('Terima kasih sudah memesan!')">Bayar Sekarang</button>
    </div>
</body>
</html>