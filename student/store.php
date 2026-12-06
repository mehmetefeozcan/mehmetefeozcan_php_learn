<?php
require_once '../config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION['students'] = $pdo->query('SELECT id, school_no AS schoolNo, name, surname, departmant, phone, email FROM student')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    deleteStudent((int) $_POST['id'], $pdo);

    header("Location: index.php");
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO student (school_no, name, surname, departmant, phone, email) VALUES (?,?,?,?,?,?)');
    $stmt->execute([
        trim($_POST['schoolNo'] ?? ''),
        trim($_POST['name'] ?? ''),
        trim($_POST['surname'] ?? ''),
        trim($_POST['departmant'] ?? ''),
        trim($_POST['phone'] ?? ''),
        trim($_POST['email'] ?? ''),
    ]);

    header("Location: index.php");
    exit;
}


function getStudents(): array
{
    return $_SESSION["students"] ?? [];
}
function deleteStudent(int $id, PDO $pdo): void
{
    $stmt = $pdo->prepare('DELETE FROM student WHERE id=?');
    $stmt->execute([$id]);
}
?>
