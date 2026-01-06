<?php
include_once "../config/db.php";

$date = $_POST['holiday_date'] ?? '';
$name = trim($_POST['holiday_name'] ?? '');
$is_sub = isset($_POST['is_substitute']) ? 1 : 0;
$use_yn = (int)($_POST['use_yn'] ?? 1);

if ($date === '' || $name === '') {
    die('필수값 누락');
}

if (!empty($_POST['holiday_id'])) {
    $id = (int)$_POST['holiday_id'];
    $stmt = $con->prepare("
        UPDATE camp_holiday
        SET holiday_date=?, holiday_name=?, is_substitute=?, use_yn=?
        WHERE holiday_id=?
    ");
    $stmt->bind_param("ssiii", $date, $name, $is_sub, $use_yn, $id);
} else {
    $stmt = $con->prepare("
        INSERT INTO camp_holiday
        (holiday_date, holiday_name, is_substitute, use_yn)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("ssii", $date, $name, $is_sub, $use_yn);
}

$stmt->execute();
$stmt->close();

header("Location: holiday.html");
exit;
?>