<!DOCTYPE html>
<html>
<head>
    <title>Supplier</title>
    <?php require_once '../app/views/layout/style.php'; ?>
</head>
<body>

<?php require_once '../app/views/layout/navbar.php'; ?>

<div class="container">
    <div class="title">Data Supplier</div>

    <?php if(!empty($data['supplier'])): ?>

        <?php foreach($data['supplier'] as $s): ?>
            <div class="card">
                <div style="font-weight:bold; font-size:16px;">
                    <?= $s['nama']; ?>
                </div>
                <div style="color:#666; font-size:13px;">
                     <?= $s['kontak']; ?>
                </div>
            </div>
        <?php endforeach; ?>

    <?php else: ?>
        <div class="card">Data supplier belum ada</div>
    <?php endif; ?>

</div>

</body>
</html>