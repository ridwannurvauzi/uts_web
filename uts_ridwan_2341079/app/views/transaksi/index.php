<!DOCTYPE html>
<html>
<head>
    <title>Transaksi</title>
    <?php require_once '../app/views/layout/style.php'; ?>
</head>
<body>

<?php require_once '../app/views/layout/navbar.php'; ?>

<div class="container">
    <div class="title"> Data Transaksi</div>

    <table>
        <tr>
            <th>No</th>
            <th>Produk ID</th>
            <th>Jumlah</th>
            <th>Total</th>
        </tr>

        <?php $no = 1; ?>
        <?php foreach($data['transaksi'] as $t): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $t['produk_id']; ?></td>
            <td><?= $t['jumlah']; ?></td>
            <td>Rp <?= number_format($t['total']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

</div>

</body>
</html>