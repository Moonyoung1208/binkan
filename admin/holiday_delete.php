<?php
include_once "../config/db.php";

$id = (int)($_GET['holiday_id'] ?? 0);
if ($id > 0) {
    $stmt = $con->prepare("DELETE FROM camp_holiday WHERE holiday_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: holiday.html");
exit;
?>