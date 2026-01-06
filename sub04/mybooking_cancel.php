<?php
session_start();
include_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('잘못된 접근입니다.');
}

$reserve_no    = trim($_POST['reserve_no'] ?? '');
$reserve_name  = trim($_POST['reserve_name'] ?? '');
$reserve_phone = trim($_POST['reserve_phone'] ?? '');

if ($reserve_no === '' || $reserve_name === '' || $reserve_phone === '') {
    die('필수 정보 누락');
}

/* ===============================
   예약 정보 확인
================================ */
$sql = "
SELECT *
FROM reservation
WHERE reserve_no = ?
  AND reserve_name = ?
  AND reserve_phone = ?
  AND reserve_status IN ('HOLD','CONFIRM')
LIMIT 1
";
$stmt = $con->prepare($sql);
if (!$stmt) die($con->error);

$stmt->bind_param("sss", $reserve_no, $reserve_name, $reserve_phone);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$res) {
    die('취소 가능한 예약이 없습니다.');
}

/* ===============================
   환불금 계산
================================ */

$refund_rate   = 0;
$refund_amount = 0;

/* 입금 완료된 경우만 환불 계산 */
if ((int)$res['pay_status'] === 1) {

    $checkin_date = date('Y-m-d', strtotime($res['checkin']));
	$today_date   = date('Y-m-d');

	$checkin_ts = strtotime($checkin_date);
	$today_ts   = strtotime($today_date);

	$days_before = (int)(($checkin_ts - $today_ts) / 86400);

    if ($days_before < 0) $days_before = 0;

    /* 취소 정책 조회 */
    $sql = "
        SELECT refund_rate
        FROM camp_cancel_policy
        WHERE use_yn = 1
          AND days_before <= ?
        ORDER BY days_before DESC
        LIMIT 1
    ";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $days_before);
    $stmt->execute();
    $policy = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $refund_rate   = $policy ? (int)$policy['refund_rate'] : 0;
    $refund_amount = floor($res['total_price'] * ($refund_rate / 100));
}

/* ===============================
   예약 취소 처리
================================ */
$cancel_at = date('Y-m-d H:i:s');

$sql = "
UPDATE reservation
SET
    reserve_status = 'CANCEL',
    cancel_at      = ?,
    refund_amount  = ?,
    pay_status     = CASE
        WHEN pay_status = 1 THEN 3   -- 환불요청
        ELSE pay_status
    END
WHERE reserve_no = ?
";
$stmt = $con->prepare($sql);
$stmt->bind_param("sis", $cancel_at, $refund_amount, $reserve_no);
$stmt->execute();
$stmt->close();

/* ===============================
   결과 페이지로 이동
================================ */
?>
<form id="goCancelResult" method="post" action="mybooking_cancel_result.php">
  <input type="hidden" name="reserve_no" value="<?= htmlspecialchars($reserve_no) ?>">
  <input type="hidden" name="reserve_name" value="<?= htmlspecialchars($reserve_name) ?>">
  <input type="hidden" name="checkin" value="<?= htmlspecialchars($res['checkin']) ?>">
  <input type="hidden" name="total_price" value="<?= (int)$res['total_price'] ?>">
  <input type="hidden" name="refund_rate" value="<?= $refund_rate ?>">
  <input type="hidden" name="refund_amount" value="<?= $refund_amount ?>">
  <input type="hidden" name="cancel_at" value="<?= $cancel_at ?>">
</form>

<script>
document.getElementById('goCancelResult').submit();
</script>
