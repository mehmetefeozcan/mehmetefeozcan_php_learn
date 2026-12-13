<?php
require_once '../config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION['students'] = $pdo->query('SELECT id, school_no AS schoolNo, name, surname, departmant, phone, email FROM student')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    $values = [
        trim($_POST['schoolNo'] ?? ''),
        trim($_POST['name'] ?? ''),
        trim($_POST['surname'] ?? ''),
        trim($_POST['departmant'] ?? ''),
        trim($_POST['phone'] ?? ''),
        trim($_POST['email'] ?? ''),
    ];

    switch ($_POST['action'] ?? 'add') {
        case 'add':
            $stmt = $pdo->prepare('INSERT INTO student (school_no, name, surname, departmant, phone, email) VALUES (?,?,?,?,?,?)');
            $stmt->execute($values);
            break;

        case 'update':
            $stmt = $pdo->prepare('UPDATE student SET school_no=?, name=?, surname=?, departmant=?, phone=?, email=? WHERE id=?');
            $stmt->execute([...$values, $id]);
            break;

        case 'delete':
            deleteStudent($id, $pdo);
            break;
    }

    header('Location: index.php');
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
