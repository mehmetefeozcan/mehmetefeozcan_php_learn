<?php
require_once '../config/db.php';
$item ??= null;
$pageTitle = $item ? "Öğrenci Düzenle" : "Öğrenci Ekle";
$pagePath = "/student/index.php";


$departmentList = [
    "Bilgisayar ve Öğretim Teknolohileri Öğretmenliği",
    "İlköğretim Matematik Öğretmenliği",
    "Sınıf Öğretmenliği",
    "Fen Bilgisi Öğretmenliği",
];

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
            <span class="col-auto">
                <a href="index.php" class="btn btn-sm btn-light">Geri Dön</a>
            </span>
        </div>
        <form action="store.php" method="post">
            <?php if ($item): ?>
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
            <?php endif ?>
            <div class="row mt-4 gap-2">
                <div class="col">
                    <label for="schoolNo" class="form-label">Okul No</label>
                    <input type="text" inputmode="numeric" class="form-control" id="schoolNo" name="schoolNo" value="<?= htmlspecialchars($item['schoolNo'] ?? '') ?>"
                        placeholder="Okul no giriniz" required>
                </div>
                <div class="col">
                    <label for="departmant" class="form-label">Bölüm</label>
                    <select name="departmant" id="departmant" aria-label="Bölüm seçiniz" class="form-select" required>
                        <option value="">Bölüm seçiniz</option>
                        <?php foreach (array_unique(array_filter([$item['departmant'] ?? null, ...$departmentList])) as $o): ?>
                            <option value="<?= htmlspecialchars($o) ?>" <?= $o == ($item['departmant'] ?? null) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($o) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>
            <div class="row mt-4 gap-2">
                <span class="col">
                    <label for="name" class="form-label">Ad</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($item['name'] ?? '') ?>" placeholder="Ad giriniz" required>
                </span>
                <span class="col">
                    <label for="surname" class="form-label">Soyad</label>
                    <input type="text" class="form-control" id="surname" name="surname" value="<?= htmlspecialchars($item['surname'] ?? '') ?>" placeholder="Soyad giriniz"
                        required>
                </span>
            </div>
            <div class="row mt-4 gap-2">
                <span class="col">
                    <label for="email" class="form-label">E-Posta</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($item['email'] ?? '') ?>" placeholder="E-Posta giriniz"
                        required>
                </span>
                <span class="col">
                    <label for="phone" class="form-label">Telefon</label>
                    <input type="tel" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($item['phone'] ?? '') ?>" placeholder="Telefon giriniz"
                        required>
                </span>
            </div>
            <div class="row justify-content-end mt-4">
                <div class="col-auto">
                    <button type="submit" class="btn btn-success">Kaydet</button>
                </div>
            </div>
        </form>

    </div>
<?php include_once "../config/script_config.php" ?>
</body>

</html>