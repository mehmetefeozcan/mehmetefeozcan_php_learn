<?php
require_once '../config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION['exams'] = $pdo->query('SELECT id, lesson, student, vise_note AS viseNote, final_note AS finalNote, review_note AS reviewNote, success_note AS successNote, letter_note AS letterNote, status FROM exam')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    $viseNote = (int) ($_POST['viseNote'] ?? 0);
    $finalNote = (int) ($_POST['finalNote'] ?? 0);
    $reviewNote = (int) ($_POST['reviewNote'] ?? 0);
    $successNote = $viseNote * 0.4 + $finalNote * 0.5 + $reviewNote * 0.1;

    $letterNote = 'AA';
    if ($successNote > 88) {
        $letterNote = 'AA';
    } elseif ($successNote > 80) {
        $letterNote = 'BA';
    } elseif ($successNote > 73) {
        $letterNote = 'BB';
    } elseif ($successNote > 66) {
        $letterNote = 'CB';
    } elseif ($successNote > 60) {
        $letterNote = 'CC';
    } elseif ($successNote > 55) {
        $letterNote = 'DC';
    } elseif ($successNote > 50) {
        $letterNote = 'DD';
    } elseif ($successNote > 0) {
        $letterNote = 'FF';
    } else {
        $letterNote = 'FD';
    }

    $values = [
        trim($_POST['lesson'] ?? ''),
        trim($_POST['student'] ?? ''),
        $viseNote,
        $finalNote,
        $reviewNote,
        $successNote,
        $letterNote,
        $finalNote > 50 && $successNote > 50 ? 'Geçti' : 'Kaldı',
    ];

    switch ($_POST['action'] ?? 'add') {
        case 'add':
            $stmt = $pdo->prepare('INSERT INTO exam (lesson, student, vise_note, final_note, review_note, success_note, letter_note, status) VALUES (?,?,?,?,?,?,?,?)');
            $stmt->execute($values);
            break;

        case 'update':
            $stmt = $pdo->prepare('UPDATE exam SET lesson=?, student=?, vise_note=?, final_note=?, review_note=?, success_note=?, letter_note=?, status=? WHERE id=?');
            $stmt->execute([...$values, $id]);
            break;

        case 'delete':
            deleteExam($id, $pdo);
            break;
    }

    header('Location: index.php');
    exit;
}

function getExams(): array
{
    return $_SESSION['exams'] ?? [];
}

function deleteExam(int $id, PDO $pdo): void
{
    $stmt = $pdo->prepare('DELETE FROM exam WHERE id=?');
    $stmt->execute([$id]);
}
?>
