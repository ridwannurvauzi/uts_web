<!DOCTYPE html>
<html>
<head>
    <title>Produk</title>
    <?php require_once '../app/views/layout/style.php'; ?>
</head>
<body>

<?php require_once '../app/views/layout/navbar.php'; ?>

<div class="container">
    <div class="title"> Data Produk</div>

    <?php if(!empty($data['produk'])): ?>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Harga</th>
        </tr>

        <?php $no = 1; ?>
        <?php foreach($data['produk'] as $p): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $p['nama']; ?></td>
            <td>Rp <?= number_format($p['harga']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <?php else: ?>
        <div class="card">Data produk belum ada</div>
    <?php endif; ?>

</div>

</body>
</html>