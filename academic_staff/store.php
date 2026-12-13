<?php
require '../config/db.php';
include '../config/db.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


$_SESSION['academicStaffs'] = [];
$data = $pdo->query('SELECT * FROM academic_staff')->fetchAll(PDO::FETCH_ASSOC);
foreach ($data as $key => $value) {
    $val = ["id" => 0, "registirationNo" => 0, "name" => "", "surname" => "", "email" => "",];
    foreach ($value as $skey => $svalue) {
        if ($skey == "registiration_no") {
            $val["registirationNo"] = $svalue;
        } else {
            $val[$skey] = $svalue;
        }

    }
    $_SESSION['academicStaffs'][] = $val;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    switch ($_POST['action'] ?? 'add') {
        case 'add':
            foreach ($_POST['registirationNo'] as $i => $registirationNo) {
                $stmt = $pdo->prepare('INSERT INTO academic_staff (registiration_no, email, name, surname) VALUES (?,?,?,?)');
                $stmt->execute([
                    trim($registirationNo),
                    trim($_POST['email'][$i] ?? ''),
                    trim($_POST['name'][$i] ?? ''),
                    trim($_POST['surname'][$i] ?? ''),
                ]);
            }
            break;

        case 'update':
            $stmt = $pdo->prepare('UPDATE academic_staff SET registiration_no=?, email=?, name=?, surname=? WHERE id=?');
            $stmt->execute([
                trim($_POST['registirationNo'][0] ?? ''),
                trim($_POST['email'][0] ?? ''),
                trim($_POST['name'][0] ?? ''),
                trim($_POST['surname'][0] ?? ''),
                $id,
            ]);
            break;

        case 'delete':
            deleteAcademicStaff($id, $pdo);
            break;
    }

    header('Location: index.php');
    exit;
}

function getAcademicStaff(): array
{
    return $_SESSION['academicStaffs'] ?? [];
}
function deleteAcademicStaff(int $id, PDO $pdo): void
{
    $stmt = $pdo->prepare('DELETE FROM `academic_staff` WHERE id=?');
    $stmt->execute([$id]);

    $_SESSION['academicStaffs'] = array_values(array_filter(
        $_SESSION['academicStaffs'],
        fn($i) => $i['id'] !== $id
    ));
}
?>