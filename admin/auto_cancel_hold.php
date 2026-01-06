<?php
// admin/auto_cancel_hold.php

include_once "../config/db.php";

/*
자동 취소 조건
- 무통장 결제
- HOLD 상태
- 결제 요청 시점(pay_request_at) 기준 24시간 초과
*/

$sql = "
    UPDATE reservation
    SET
        reserve_status = 'CANCEL',
        cancel_date = NOW(),
        cancel_reason = 'AUTO_24H'
    WHERE reserve_status = 'HOLD'
      AND pay_method = 'bank'
      AND pay_request_at IS NOT NULL
      AND pay_request_at < DATE_SUB(NOW(), INTERVAL 24 HOUR)
";

mysqli_query($con, $sql);

$affected = mysqli_affected_rows($con);

/* 로그 남기기 (강력 추천) */
file_put_contents(
    __DIR__ . '/auto_cancel_log.txt',
    date('Y-m-d H:i:s') . " | auto_canceled={$affected}\n",
    FILE_APPEND
);
?>