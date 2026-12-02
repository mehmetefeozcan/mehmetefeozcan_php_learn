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


if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    deleteAcademicStaff((int) $_POST['id'], $pdo);

    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ids = array_column($_SESSION['academicStaffs'] ?? [], 'id');
    $maxId = $ids ? max($ids) + 1 : 1;


    $registirationNoList = $_POST['registirationNo'];
    $nameList = $_POST['name'];
    $surnameList = $_POST['surname'];
    $emailList = $_POST['email'];

    $count = count($registirationNoList);

    for ($i = 0; $i < $count; $i++) {
        $registirationNo = trim($registirationNoList[$i] ?? "0000");
        $name = trim($nameList[$i] ?? "");
        $surname = trim($surnameList[$i] ?? "");
        $email = trim($emailList[$i] ?? "");

        $_SESSION['academicStaffs'][] = [
            "id" => $maxId,
            "registirationNo" => $registirationNo,
            "name" => $name,
            "surname" => $surname,
            "email" => $email,
        ];

        $stmt = $pdo->prepare('INSERT INTO academic_staff (registiration_no, email, name, surname) VALUES (?,?,?,?)');
        $stmt->execute([$registirationNo, $email, $name, $surname]);

        $maxId++;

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