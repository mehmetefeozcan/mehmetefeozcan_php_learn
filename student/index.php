<?php
require_once '../config/db.php';
require_once __DIR__ . "/store.php";

switch ($_GET['islem'] ?? 'listele') {
    case 'ekle':
        require __DIR__ . '/create.php';
        exit;

    case 'duzenle':
        $item = array_column(getStudents(), null, 'id')[(int) ($_GET['id'] ?? 0)] ?? null;
        if ($item) {
            require __DIR__ . '/create.php';
            exit;
        }
        break;

    case 'sil':
        $item = array_column(getStudents(), null, 'id')[(int) ($_GET['id'] ?? 0)] ?? null;
        if ($item) {
            $itemName = $item['name'] . ' ' . $item['surname'];
            require __DIR__ . '/../components/delete_page.php';
            exit;
        }
        break;
}

// listele (varsayılan)
$pageTitle = "Öğrenciler";
$pagePath = "/student/index.php";


$tableItems = getStudents();
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <?php include_once "../config/head_config.php" ?>
</head>

<body>
    <?php include_once COMPONENTS_PATH . "/layout/header.php" ?>
    <div class="container p-4 bg-light mt-4 rounded-3">
        <div class="row justify-content-between">
            <span class="col-auto">
                <h3>
                    <?php echo $pageTitle ?>
                </h3>
            </span>
            <div class="col-auto">
                <a class="btn btn-primary btn-sm rounded-2" href="index.php?islem=ekle" role="button">Yeni Öğrenci Oluştur</a>
            </div>
        </div>

        <table class="table table-striped table-hover mt-4">
            <thead>
                <tr>
                    <th scope="col">#ID</th>
                    <th scope="col">Okul NO</th>
                    <th scope="col">Ad</th>
                    <th scope="col">Soyad</th>
                    <th scope="col">Bölüm </th>
                    <th scope="col">Telefon</th>
                    <th scope="col">Email</th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tableItems as $i): ?>
                    <tr>
                        <td scope="row" class="align-middle text-start">#<?= htmlspecialchars($i['id']) ?></td>
                        <td scope="row" class="align-middle text-start"><?= htmlspecialchars($i['schoolNo']) ?></td>
                        <td scope="row" class="align-middle text-start"><?= htmlspecialchars($i['name']) ?></td>
                        <td scope="row" class="align-middle text-start"><?= htmlspecialchars($i['surname']) ?></td>
                        <td scope="row" class="align-middle text-start"><?= htmlspecialchars($i['departmant']) ?></td>
                        <td scope="row" class="align-middle text-start">
                            <?= htmlspecialchars($i['phone']) ?>
                        </td>
                        <td scope="row" class="align-middle text-start"><?= htmlspecialchars($i['email']) ?></td>
                        <td scope="row" class="align-middle text-start row gap-2">
                            <a class="btn btn-warning btn-sm col" href="index.php?islem=duzenle&id=<?= (int) $i['id'] ?>">Düzenle</a>
                            <a class="btn btn-danger btn-sm col" href="index.php?islem=sil&id=<?= (int) $i['id'] ?>">Sil</a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php include_once "../config/script_config.php" ?>
</body>

</html>