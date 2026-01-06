<?php
include_once "../config/db.php";

$reserve_no = $_GET['reserve_no'] ?? '';
if (!$reserve_no) die('잘못된 접근');

$sql = "
UPDATE reservation
SET
    pay_status = 1,
    reserve_status = 'CONFIRM'
WHERE reserve_no = ?
";

$stmt = $con->prepare($sql);
$stmt->bind_param("s", $reserve_no);
$stmt->execute();
$stmt->close();

header("Location: bookings.html");
exit;
