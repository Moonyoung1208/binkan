<?php
include_once "../config/db.php";

/* 주말 요일 */
$weekend_days = $_POST['weekend_days'] ?? [];

/* 전부 초기화 */
mysqli_query($con, "UPDATE camp_weekend_rule SET is_weekend=0");

/* 선택된 요일만 주말 */
$stmt = $con->prepare("
    UPDATE camp_weekend_rule
    SET is_weekend=1
    WHERE weekday=?
");
foreach ($weekend_days as $day) {
    $d = (int)$day;
    $stmt->bind_param("i", $d);
    $stmt->execute();
}
$stmt->close();

/* 공휴일 전일 정책 */
$holiday_eve = isset($_POST['holiday_eve_is_weekend']) ? 1 : 0;
mysqli_query(
    $con,
    "UPDATE camp_policy SET holiday_eve_is_weekend={$holiday_eve} WHERE policy_id=1"
);

header("Location: weekend_policy.html");
exit;
