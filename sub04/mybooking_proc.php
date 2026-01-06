<?php
session_start();
include_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('잘못된 접근입니다.');
}

$reserve_name  = trim($_POST['reserve_name'] ?? '');
$reserve_no    = trim($_POST['reserve_no'] ?? '');
$reserve_phone = trim($_POST['reserve_phone'] ?? '');

if ($reserve_name === '' || $reserve_no === '' || $reserve_phone === '') {
    die('필수 정보 누락');
}

/*
  ✅ 아래 테이블/컬럼명은 너 DB에 맞게 조정 필요
  - camp_reservation (예시)
  - reserve_no, reserve_name, reserve_phone, zone_idx, site_idx, checkin, checkout, people, nights, total_price, pay_status, reserve_status
*/
$sql = "
SELECT
  r.reserve_no,
  r.reserve_name,
  r.reserve_phone,
  r.zone_idx,
  r.site_idx,
  r.checkin,
  r.checkout,
  r.people,
  r.nights,
  r.total_price,
  r.pay_status,
  r.reserve_status,
  z.zone_name,
  s.site_name
FROM reservation r
JOIN camp_zone z ON r.zone_idx = z.zone_idx
JOIN camp_site s ON r.site_idx = s.site_idx
WHERE r.reserve_no = ?
  AND r.reserve_name = ?
  AND r.reserve_phone = ?
LIMIT 1
";

$stmt = $con->prepare($sql);
if (!$stmt) {
    die("SQL Prepare Error: " . $con->error);
}

$stmt->bind_param("sss", $reserve_no, $reserve_name, $reserve_phone);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$res) {
    echo "<script>alert('예약 정보를 찾을 수 없습니다.'); history.back();</script>";
    exit;
}

/* ✅ 취소 가능 여부(서버에서 판정해서 결과페이지로 전달) */
$now = time();
$checkin_ts = strtotime($res['checkin']);
$isCanceled = ((int)$res['reserve_status'] === 9); // 예: 9 = 취소
$res['cancelable'] = (!$isCanceled && $checkin_ts > $now) ? 1 : 0;

/* ✅ 결과 페이지로 POST 전달 */
?>
<form id="goResult" method="post" action="mybooking_result.php">
  <?php foreach ($res as $k => $v): ?>
    <input type="hidden" name="<?= htmlspecialchars($k) ?>" value="<?= htmlspecialchars((string)$v) ?>">
  <?php endforeach; ?>
</form>

<script>
document.getElementById('goResult').submit();
</script>
