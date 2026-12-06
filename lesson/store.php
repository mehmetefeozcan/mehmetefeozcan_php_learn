<?php
require_once '../config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION['lessons'] = $pdo->query('SELECT id, code, title, link, academic_staff AS academicStaff, class_day AS classDay, class_time AS classTime, detail, credit FROM lesson')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    deleteLesson((int) $_POST['id'], $pdo);

    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $startTime = trim($_POST['classStartTime'] ?? '');
    $duration = (int) ($_POST['classDuration'] ?? 0);
    $endTime = $startTime ? date('H:i', strtotime($startTime) + $duration * 60) : '';

    $stmt = $pdo->prepare('INSERT INTO lesson (code, title, link, academic_staff, class_day, class_time, detail, credit) VALUES (?,?,?,?,?,?,?,?)');
    $stmt->execute([
        trim($_POST['lessonCode'] ?? ''),
        trim($_POST['lessonName'] ?? ''),
        trim($_POST['lessonDetailLink'] ?? ''),
        trim($_POST['lessonStaff'] ?? ''),
        trim($_POST['classDay'] ?? ''),
        $startTime ? "$startTime-$endTime" : '',
        trim($_POST['lessonDetail'] ?? ''),
        (int) ($_POST['lessonCredit'] ?? 0),
    ]);

    header("Location: index.php");
    exit;
}

function getLessons(): array
{
    return $_SESSION['lessons'] ?? [];
}

function deleteLesson(int $id, PDO $pdo): void
{
    $stmt = $pdo->prepare('DELETE FROM lesson WHERE id=?');
    $stmt->execute([$id]);
}
?>
