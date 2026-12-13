<?php
$pageTitle = "Kaydı Sil";
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <?php include_once __DIR__ . "/../config/head_config.php" ?>
</head>

<body>
    <?php include_once COMPONENTS_PATH . "/layout/header.php" ?>
    <div class="container p-4 bg-light mt-4 rounded-3">
        <h3><?= $pageTitle ?></h3>
        <p><strong><?= htmlspecialchars($itemName) ?></strong> kaydını silmek istediğinize emin misiniz?</p>
        <form action="store.php" method="post" class="d-flex gap-2">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
            <button type="submit" class="btn btn-danger">Evet, sil</button>
            <a href="index.php" class="btn btn-secondary">Vazgeç</a>
        </form>
    </div>
    <?php include_once __DIR__ . "/../config/script_config.php" ?>
</body>

</html>
