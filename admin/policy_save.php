<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

include_once "../config/db.php";

/* ===============================
   기본 체크
================================ */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('잘못된 접근입니다.');
}

/* ==================================================
   공통 함수: 시즌별 캠핑존 가격 자동 보정
================================================== */
function ensureZonePrices($con, $season_id, $season_name) {

    // 기본 요금 정책 (원 단위)
    $defaultPrices = [
        '비수기'   => 50000,
        '준성수기' => 60000,
        '성수기'   => 80000
    ];

    $defaultPrice = $defaultPrices[$season_name] ?? 0;

    // 사용 중인 캠핑존 조회
    $zones = [];
    $res = mysqli_query($con, "SELECT zone_idx FROM camp_zone WHERE zone_status = 1");
    while ($row = mysqli_fetch_assoc($res)) {
        $zones[] = (int)$row['zone_idx'];
    }

    // 누락된 가격만 생성
    $stmt = $con->prepare("
        INSERT IGNORE INTO camp_zone_price (zone_idx, season_id, price)
        VALUES (?, ?, ?)
    ");

    foreach ($zones as $zone_idx) {
        $stmt->bind_param("iii", $zone_idx, $season_id, $defaultPrice);
        $stmt->execute();
    }
    $stmt->close();
}

/* ==================================================
   1️⃣ 시즌 저장
================================================== */
$season_ids   = $_POST['season_id']   ?? [];
$season_names = $_POST['season_name'] ?? [];
$start_dates  = $_POST['start_date']  ?? [];
$end_dates    = $_POST['end_date']    ?? [];
$price_rates  = $_POST['price_rate']  ?? [];
$season_uses  = $_POST['season_use']  ?? [];

foreach ($season_names as $i => $season_name) {

    $season_id   = isset($season_ids[$i]) ? (int)$season_ids[$i] : 0;
    $season_name = trim($season_name);
    $start_date  = $start_dates[$i] ?? null;
    $end_date    = $end_dates[$i] ?? null;
    $price_rate  = (float)($price_rates[$i] ?? 0);
    $use_yn      = (int)($season_uses[$i] ?? 1);

    // 기존 시즌 → UPDATE
    if ($season_id > 0) {

        $stmt = $con->prepare("
            UPDATE camp_season
            SET season_name=?, start_date=?, end_date=?, price_rate=?, use_yn=?
            WHERE season_id=?
        ");
        if (!$stmt) die('Season SQL Error: ' . $con->error);

        $stmt->bind_param(
            "sssdii",
            $season_name,
            $start_date,
            $end_date,
            $price_rate,
            $use_yn,
            $season_id
        );
        $stmt->execute();
        $stmt->close();

        // 🔥 캠핑존 가격 보정
        ensureZonePrices($con, $season_id, $season_name);
    }
    // 신규 시즌 → INSERT
    else {

        $stmt = $con->prepare("
            INSERT INTO camp_season (season_name, start_date, end_date, price_rate, use_yn)
            VALUES (?,?,?,?,?)
        ");
        if (!$stmt) die('Season Insert Error: ' . $con->error);

        $stmt->bind_param(
            "sssdi",
            $season_name,
            $start_date,
            $end_date,
            $price_rate,
            $use_yn
        );
        $stmt->execute();

        $new_season_id = $stmt->insert_id;
        $stmt->close();

        // 🔥 신규 시즌 → 모든 캠핑존 가격 자동 생성
        ensureZonePrices($con, $new_season_id, $season_name);
    }
}

/* ==================================================
   2️⃣ 연박 할인 저장 (배열 길이 안전)
================================================== */
$discount_ids   = $_POST['discount_id']   ?? [];
$zone_idxs      = $_POST['zone_idx']      ?? [];
$nights_arr     = $_POST['nights']        ?? [];
$types_arr      = $_POST['discount_type'] ?? [];
$values_arr     = $_POST['discount_value']?? [];
$use_arr        = $_POST['discount_use']  ?? [];

foreach ($zone_idxs as $i => $zone_idx) {

    if (
        !isset(
            $discount_ids[$i],
            $nights_arr[$i],
            $types_arr[$i],
            $values_arr[$i],
            $use_arr[$i]
        )
    ) continue;

    $discount_id    = (int)$discount_ids[$i];
    $zone_idx       = (int)$zone_idx;
    $nights         = (int)$nights_arr[$i];
    $discount_type  = $types_arr[$i];
    $discount_value = (int)$values_arr[$i];
    $use_yn         = (int)$use_arr[$i];

    $stmt = $con->prepare("
        UPDATE camp_stay_discount
        SET zone_idx=?, nights=?, discount_type=?, discount_value=?, use_yn=?
        WHERE discount_id=?
    ");
    if (!$stmt) die('Discount SQL Error: ' . $con->error);

    $stmt->bind_param(
        "iisiii",
        $zone_idx,
        $nights,
        $discount_type,
        $discount_value,
        $use_yn,
        $discount_id
    );
    $stmt->execute();
    $stmt->close();
}

/* ==================================================
   3️⃣ 취소 환불 정책 저장
================================================== */
$cancel_ids   = $_POST['cancel_id']   ?? [];
$days_arr     = $_POST['days_before'] ?? [];
$refund_arr   = $_POST['refund_rate'] ?? [];
$cancel_uses  = $_POST['cancel_use']  ?? [];

foreach ($cancel_ids as $i => $cancel_id) {

    if (
        !isset(
            $days_arr[$i],
            $refund_arr[$i],
            $cancel_uses[$i]
        )
    ) continue;

    $cancel_id   = (int)$cancel_id;
    $days_before = (int)$days_arr[$i];
    $refund_rate = (int)$refund_arr[$i];
    $use_yn      = (int)$cancel_uses[$i];

    $stmt = $con->prepare("
        UPDATE camp_cancel_policy
        SET days_before=?, refund_rate=?, use_yn=?
        WHERE cancel_id=?
    ");
    if (!$stmt) die('Cancel SQL Error: ' . $con->error);

    $stmt->bind_param(
        "iiii",
        $days_before,
        $refund_rate,
        $use_yn,
        $cancel_id
    );
    $stmt->execute();
    $stmt->close();
}

/* ===============================
   저장 완료
================================ */
header("Location: discount.html?save=success");
exit;
?>