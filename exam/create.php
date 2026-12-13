<?php
require_once '../config/db.php';
include_once __DIR__ . "/store.php";
include_once dirname(__DIR__) . "/lesson/store.php";
include_once dirname(__DIR__) . "/student/store.php";

$item ??= null;
$pageTitle = $item ? "Sınav Sonucu Düzenle" : "Sınav Sonuçları";
$pagePath = "/exam/index.php";


$lessons = getLessons();
$students = getStudents();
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
                    <label for="lesson" class="form-label">Ders</label>
                    <select class="form-select" aria-label="Ders seçiniz" id="lesson" name="lesson" required>
                        <option value="">Ders seçiniz</option>
                        <?php foreach (array_unique(array_filter([$item['lesson'] ?? null, ...array_column($lessons, 'title')])) as $o): ?>
                            <option value="<?= htmlspecialchars($o) ?>" <?= $o == ($item['lesson'] ?? null) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($o) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <span class="col">
                    <label for="student" class="form-label">Öğrenci</label>
                    <select class="form-select" aria-label="Öğrenci seçiniz" id="student" name="student" required>
                        <option value="">Öğrenci seçiniz</option>
                        <?php foreach (array_unique(array_filter([$item['student'] ?? null, ...array_column($students, 'name')])) as $o): ?>
                            <option value="<?= htmlspecialchars($o) ?>" <?= $o == ($item['student'] ?? null) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($o) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </span>
            </div>
            <div class="row mt-4 gap-2">
                <span class="col">
                    <label for="viseNote" class="form-label">Vize</label>
                    <input type="number" class="form-control" id="viseNote" name="viseNote" value="<?= htmlspecialchars($item['viseNote'] ?? '') ?>" placeholder="Vize notu" min="0" max="100" required>
                </span>
                <span class="col">
                    <label for="finalNote" class="form-label">Final</label>
                    <input type="number" class="form-control" id="finalNote" name="finalNote" value="<?= htmlspecialchars($item['finalNote'] ?? '') ?>" placeholder="Final notu" min="0" max="100" required>
                </span>
                <span class="col">
                    <label for="reviewNote" class="form-label">Değerlendirme</label>
                    <input type="number" class="form-control" id="reviewNote" name="reviewNote" value="<?= htmlspecialchars($item['reviewNote'] ?? '') ?>" placeholder="Değerlendirme notu" min="0" max="100" required>
                </span>
            </div>
            <div class="row justify-content-end mt-4">
                <div class="col-auto">
                    <button type="submit" class="btn btn-success">Kaydet</button>
                </div>
            </div>
        </form>
    </div>
<?php include_once '../config/script_config.php' ?>
</body>

</html>