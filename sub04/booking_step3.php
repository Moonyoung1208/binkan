<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
include_once "../config/db.php";
include_once "../lib/price_calculator.php";

/* ===============================
   POST 검증
================================ */
$required = [
    'zone_idx','site_idx','checkin','checkout',
    'nights','people','total_price',
    'reserve_name','reserve_phone','reserve_email'
];

foreach ($required as $k) {
    if (empty($_POST[$k])) {
        die('필수 정보 누락: ' . $k);
    }
}

$zone_idx   = (int)$_POST['zone_idx'];
$site_idx   = (int)$_POST['site_idx'];
$checkin    = $_POST['checkin'];
$checkout   = $_POST['checkout'];
$nights     = (int)$_POST['nights'];
$people     = (int)$_POST['people'];

$reserve_name  = trim($_POST['reserve_name']);
$reserve_phone = trim($_POST['reserve_phone']);
$reserve_email = trim($_POST['reserve_email']);
$reserve_memo  = trim($_POST['reserve_memo'] ?? '');

/* ===============================
   2️⃣ 트랜잭션 시작
================================ */
$con->begin_transaction();

try {

    /* ===============================
       3️⃣ 중복 예약 최종 차단
    ================================ */
    $stmt = $con->prepare("
        SELECT COUNT(*) AS cnt
        FROM reservation
        WHERE site_idx = ?
          AND zone_idx = ?
          AND reserve_status IN ('HOLD','CONFIRM')
          AND ? < checkout
          AND ? >= checkin
    ");
    $stmt->bind_param("iiss", $site_idx, $zone_idx, $checkin, $checkout);
    $stmt->execute();
    $chk = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ((int)$chk['cnt'] > 0) {
        throw new Exception('이미 예약된 자리입니다.');
    }

    /* ===============================
       4️⃣ 요금 재계산 (🔥 조작 방지 핵심)
    ================================ */
    $price = calculateReservationPrice($con, [
        'zone_idx' => $zone_idx,
        'checkin'  => $checkin,
        'nights'   => $nights
    ]);

    $total_price = (int)$price['total_price'];
    if ($total_price <= 0) {
        throw new Exception('요금 계산 오류');
    }


/* ===============================
   예약번호 생성
================================ */
function generateReserveNo() {
    return 'B' . date('Ymd') . '-' . mt_rand(1000, 9999);
}

$reserve_no = generateReserveNo();

/* ===============================
       6️⃣ 예약 INSERT (HOLD)
    ================================ */
    $stmt = $con->prepare("
        INSERT INTO reservation (
            reserve_no,
            zone_idx,
            site_idx,
            reserve_name,
            reserve_phone,
            reserve_email,
            checkin,
            checkout,
            nights,
            people,
            total_price,
            reserve_memo,
            reserve_status,
            reg_date
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?, 'HOLD', NOW())
    ");

    $stmt->bind_param(
        "siisssssiiis",
        $reserve_no,
        $zone_idx,
        $site_idx,
        $reserve_name,
        $reserve_phone,
        $reserve_email,
        $checkin,
        $checkout,
        $nights,
        $people,
        $total_price,
        $reserve_memo
    );

    $stmt->execute();
    $stmt->close();

    /* ===============================
       7️⃣ 커밋
    ================================ */
    $con->commit();

    /* ===============================
       8️⃣ 완료 페이지 이동
    ================================ */
    header("Location: booking4.php?reserve_no={$reserve_no}");
    exit;

} catch (Exception $e) {

    $con->rollback();
    die('예약 처리 오류: ' . $e->getMessage());
}
?>

