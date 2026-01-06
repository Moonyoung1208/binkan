<?php
include_once "../config/db.php";
include_once "../lib/price_calculator.php";

/* ===============================
   POST 수신
================================ */
$zone_idx = (int)($_POST['zone_idx'] ?? 0);
$site_idx = (int)($_POST['site_idx'] ?? 0);
$checkin  = $_POST['checkin'] ?? '';
$nights   = (int)($_POST['nights'] ?? 0);
$people   = (int)($_POST['people'] ?? 0);

if (!$zone_idx || !$site_idx || !$checkin || !$nights || !$people) {
    die('잘못된 접근입니다.');
}

/* ===============================
   최소 숙박일수 검증
================================ */
$sql = "SELECT min_nights FROM camp_zone WHERE zone_idx = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $zone_idx);
$stmt->execute();
$zone = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$zone) {
    die('존 정보 오류');
}

$min_nights = (int)$zone['min_nights'];
if ($nights < $min_nights) {
    die("최소 {$min_nights}박 이상 예약 가능합니다.");
}

/* ===============================
   날짜 계산
================================ */
$checkin_ts = strtotime($checkin);
if (!$checkin_ts) die('날짜 오류');

$checkout = date('Y-m-d', strtotime("+{$nights} days", $checkin_ts));

/* ===============================
   자리 + 존 정보 (가격 포함)
================================ */
$sql = "
    SELECT 
        z.zone_name,
        s.site_name,
        s.site_min_people,
        s.site_max_people,
        s.site_price
    FROM camp_site s
    JOIN camp_zone z ON s.zone_idx = z.zone_idx
    WHERE s.site_idx = ?
      AND s.site_status = 1
";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $site_idx);
$stmt->execute();
$info = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$info) {
    die('자리 정보 없음');
}

/* ===============================
   인원 검증
================================ */
if ($people < $info['site_min_people'] || $people > $info['site_max_people']) {
    die('선택 가능한 인원을 초과했습니다.');
}

/* ===============================
   🔥 요금 계산 (핵심)
================================ */
try {
    $price = calculateReservationPrice($con, [
        'zone_idx'   => $zone_idx,
        'site_idx'   => $site_idx,
        'checkin'    => $checkin,
        'nights'     => $nights,
        'site_price'=> (int)$info['site_price'], // 🔥 안전장치
    ]);
} catch (Exception $e) {
    die('요금 계산 오류: ' . $e->getMessage());
}

/*
$price 예시:
[
  base_price        => 80000,
  base_total        => 160000,
  season_name       => '성수기',
  season_rate       => 1.2,
  discount_amount   => 20000,
  discount_desc     => '2박 연박 할인',
  final_price       => 140000
]
*/

/* ===============================
   다음 단계 전달
================================ */
?>
<form id="nextForm" method="post" action="booking2.php">
    <input type="hidden" name="zone_idx" value="<?= $zone_idx ?>">
    <input type="hidden" name="site_idx" value="<?= $site_idx ?>">
    <input type="hidden" name="zone_name" value="<?= htmlspecialchars($info['zone_name']) ?>">
    <input type="hidden" name="site_name" value="<?= htmlspecialchars($info['site_name']) ?>">

    <input type="hidden" name="checkin" value="<?= $checkin ?>">
    <input type="hidden" name="checkout" value="<?= $checkout ?>">
    <input type="hidden" name="nights" value="<?= $nights ?>">
    <input type="hidden" name="people" value="<?= $people ?>">

    <!-- 🔥 할인 적용된 최종 금액 -->
    <input type="hidden" name="total_price" value="<?= (int)$price['total_price'] ?>">

    <!-- 🔎 요금 상세 (약관/확인용) -->
    <input type="hidden" name="price_detail" value="<?= htmlspecialchars(json_encode($price, JSON_UNESCAPED_UNICODE)) ?>">
</form>

<script>
document.getElementById('nextForm').submit();
</script>

