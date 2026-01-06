<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once "../config/db.php";

/* ===============================
   1️⃣ 파라미터 수신
================================ */
$reserve_no = $_GET['reserve_no'] ?? '';
if (!$reserve_no) {
    die('잘못된 접근');
}

/* ===============================
   2️⃣ 예약 정보 조회
================================ */
$sql = "
    SELECT 
        reserve_no,
        checkin,
        total_price,
        pay_status,
        reserve_status
    FROM reservation
    WHERE reserve_no = ?
";
$stmt = $con->prepare($sql);
if (!$stmt) {
    die('PREPARE ERROR: ' . $con->error);
}

$stmt->bind_param("s", $reserve_no);
$stmt->execute();
$reservation = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$reservation) {
    die('예약 정보 없음');
}

/* 이미 취소된 예약 방어 */
if ($reservation['reserve_status'] === 'CANCEL') {
    header("Location: bookings.html?msg=already_cancel");
    exit;
}

/* ===============================
   3️⃣ 환급금 계산 함수
   (camp_refund_policy 기준)
================================ */
function calculateRefundAmount($con, $checkin, $paidAmount)
{
    $today = new DateTime(date('Y-m-d'));
    $checkinDate = new DateTime($checkin);
    $daysBefore = (int)$today->diff($checkinDate)->format('%r%a');

    if ($daysBefore < 0) {
        $daysBefore = 0;
    }

    $sql = "
        SELECT refund_rate
        FROM camp_cancel_policy
        WHERE use_yn = 1
          AND days_before <= ?
        ORDER BY days_before DESC
        LIMIT 1
    ";
    $stmt = $con->prepare($sql);
    if (!$stmt) {
        die('POLICY SQL ERROR: ' . $con->error);
    }

    $stmt->bind_param("i", $daysBefore);
    $stmt->execute();
    $policy = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $rate = $policy ? ((int)$policy['refund_rate'] / 100) : 0;
    return (int)round($paidAmount * $rate);
}

/* ===============================
   4️⃣ 환급금 계산
================================ */
$paidAmount   = (int)$reservation['total_price']; // ✅ 컬럼명 수정
$refundAmount = calculateRefundAmount(
    $con,
    $reservation['checkin'],
    $paidAmount
);

/* ===============================
   5️⃣ 취소 + 환급금 반영
================================ */
$sql = "
    UPDATE reservation
    SET
        reserve_status = 'CANCEL',
        pay_status     = 2,
        refund_amount  = ?,
        cancel_at      = NOW()
    WHERE reserve_no = ?
";
$stmt = $con->prepare($sql);
if (!$stmt) {
    die('UPDATE ERROR: ' . $con->error);
}

$stmt->bind_param("is", $refundAmount, $reserve_no);
$stmt->execute();
$stmt->close();

/*
✔ reserve_status = CANCEL
✔ CONFIRM 기준에서 제외 → 자리 자동 해제
✔ 환급금 DB 기록
*/

/* ===============================
   6️⃣ 완료 후 이동
================================ */
header("Location: bookings.html?msg=cancel&refund={$refundAmount}");
exit;
?>