<!DOCTYPE html>
<html>
<head>
    <title>Kategori</title>
    <?php require_once '../app/views/layout/style.php'; ?>
</head>
<body>

<?php require_once '../app/views/layout/navbar.php'; ?>

<div class="container">
    <div class="title">Data Kategori</div>

    <?php $no = 1; ?>
    <?php foreach($data['kategori'] as $k): ?>
        <div class="card">
            <?= $no++; ?>. <?= $k['nama']; ?>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>