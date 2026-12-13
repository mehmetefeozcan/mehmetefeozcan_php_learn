<?php
require_once '../config/db.php';
include_once __DIR__ . "/store.php";

switch ($_GET['islem'] ?? 'listele') {
    case 'ekle':
        require __DIR__ . '/create.php';
        exit;

    case 'duzenle':
        $item = array_column(getExams(), null, 'id')[(int) ($_GET['id'] ?? 0)] ?? null;
        if ($item) {
            require __DIR__ . '/create.php';
            exit;
        }
        break;

    case 'sil':
        $item = array_column(getExams(), null, 'id')[(int) ($_GET['id'] ?? 0)] ?? null;
        if ($item) {
            $itemName = $item['student'] . ' - ' . $item['lesson'];
            require __DIR__ . '/../components/delete_page.php';
            exit;
        }
        break;
}

// listele (varsayılan)
$pageTitle = "Sınav Sonuçları";
$pagePath = "/exam/index.php";

$tableItems = getExams();
?>


<!DOCTYPE html>
<html lang="tr">

<head>

    <?php include_once '../config/head_config.php' ?>
</head>

<body>
    <?php include_once COMPONENTS_PATH . '/layout/header.php' ?>
    <div class="container p-4 bg-light mt-4 rounded-3">
        <div class="row justify-content-between">
            <span class="col-auto">
                <h3>
                    <?php echo $pageTitle ?>
                </h3>
            </span>
            <div class="col-auto">
                <a class="btn btn-primary btn-sm rounded-2" href="index.php?islem=ekle" role="button">Sınav sonucu ekle</a>
            </div>
        </div>
        <table class="table table-striped table-hover mt-4">
            <thead>
                <tr>
                    <th scope="col">#ID</th>
                    <th scope="col">Ders</th>
                    <th scope="col">Öğrenci</th>
                    <th scope="col">Vize</th>
                    <th scope="col">Final</th>
                    <th scope="col">Değerlendirme</th>
                    <th scope="col">Başarı Notu</th>
                    <th scope="col">Harf Notu</th>
                    <th scope="col">Durum</th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tableItems as $i): ?>
                    <tr>
                        <td scope="row" class="align-middle text-start">#
                            <?= htmlspecialchars($i['id']) ?>
                        </td>
                        <td scope="row" class="align-middle text-start">
                            <?= htmlspecialchars($i['lesson']) ?>
                        </td>
                        <td scope="row" class="align-middle text-start">
                            <?= htmlspecialchars($i['student']) ?>
                        </td>
                        <td scope="row" class="align-middle text-start">
                            <?= htmlspecialchars($i['viseNote']) ?>
                        </td>
                        <td scope="row" class="align-middle text-start">
                            <?= htmlspecialchars($i['finalNote']) ?>
                        </td>
                        <td scope="row" class="align-middle text-start">
                            <?= htmlspecialchars($i['reviewNote']) ?>
                        </td>
                        <td scope="row" class="align-middle text-start">
                            <?= htmlspecialchars($i['successNote']) ?>
                        </td>
                        <td scope="row" class="align-middle text-start">
                            <?= htmlspecialchars($i['letterNote']) ?>
                        </td>
                        <td scope="row" class="align-middle text-start">
                            <?= htmlspecialchars($i['status']) ?>
                        </td>
                        <td scope="row" class="align-middle text-start row gap-2">
                            <a class="btn btn-warning btn-sm col" href="index.php?islem=duzenle&id=<?= (int) $i['id'] ?>">Düzenle</a>
                            <a class="btn btn-danger btn-sm col" href="index.php?islem=sil&id=<?= (int) $i['id'] ?>">Sil</a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <?php include_once '../config/script_config.php' ?>
</body>

</html>