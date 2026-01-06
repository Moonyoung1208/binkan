<?php
session_start();
include_once "../config/db.php";

/* 연박 할인 저장 */
foreach ($_POST['discount_value'] as $idx => $value) {
    $type = $_POST['discount_type'][$idx];
    $use  = isset($_POST['discount_use'][$idx]) ? 1 : 0;

    $sql = "
        UPDATE camp_stay_discount
        SET discount_type=?, discount_value=?, use_yn=?
        WHERE discount_idx=?
    ";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("siii", $type, $value, $use, $idx);
    $stmt->execute();
}

/* 취소 정책 저장 */
foreach ($_POST['refund_rate'] as $idx => $rate) {
    $use = isset($_POST['cancel_use'][$idx]) ? 1 : 0;

    $sql = "
        UPDATE camp_cancel_policy
        SET refund_rate=?, use_yn=?
        WHERE policy_idx=?
    ";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("iii", $rate, $use, $idx);
    $stmt->execute();
}

header("Location: discount.html");
exit;
