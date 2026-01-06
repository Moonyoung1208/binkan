<?php
include_once "../config/db.php";
/* =========================
   기본 검증
========================= */
$zone_name = trim($_POST['zone_name'] ?? '');
if ($zone_name === '') {
    echo "<script>alert('캠핑존 이름은 필수입니다.'); history.back();</script>";
    exit;
}

$zone_desc   = trim($_POST['zone_desc'] ?? '');
$min_nights  = (int)($_POST['min_nights'] ?? 1);
$zone_sort   = (int)($_POST['zone_sort'] ?? 0);
$zone_status = (int)($_POST['zone_status'] ?? 1);

/* 시즌별 요금 */
$season_prices = $_POST['season_price'] ?? [];
if (empty($season_prices)) {
    echo "<script>alert('시즌별 요금을 입력해주세요.'); history.back();</script>";
    exit;
}

/* =========================
   트랜잭션 시작
========================= */
$con->begin_transaction();

try {

    /* =========================
       캠핑존 저장
    ========================= */
    if (!empty($_POST['zone_idx'])) {
        // 수정
        $zone_idx = (int)$_POST['zone_idx'];

        $stmt = $con->prepare("
            UPDATE camp_zone SET
                zone_name=?,
                zone_desc=?,
                min_nights=?,
                zone_sort=?,
                zone_status=?
            WHERE zone_idx=?
        ");
        $stmt->bind_param(
            "ssiiii",
            $zone_name,
            $zone_desc,
            $min_nights,
            $zone_sort,
            $zone_status,
            $zone_idx
        );
        $stmt->execute();
        $stmt->close();

    } else {
        // 신규 등록
        $stmt = $con->prepare("
            INSERT INTO camp_zone
            (zone_name, zone_desc, min_nights, zone_sort, zone_status)
            VALUES (?,?,?,?,?)
        ");
        $stmt->bind_param(
            "ssiii",
            $zone_name,
            $zone_desc,
            $min_nights,
            $zone_sort,
            $zone_status
        );
        $stmt->execute();

        /* 🔥 여기 핵심 */
        $zone_idx = $stmt->insert_id;

        $stmt->close();
    }

    /* =========================
       시즌별 가격 저장
    ========================= */
    $stmtPrice = $con->prepare("
        INSERT INTO camp_zone_price
        (zone_idx, season_id, day_type, price, use_yn)
    VALUES (?, ?, ?, ?, 1)
    ON DUPLICATE KEY UPDATE
        price = VALUES(price),
        use_yn = 1
    ");

    foreach ($season_prices as $season_id => $days) {

    $season_id = (int)$season_id;

    foreach (['weekday', 'weekend'] as $dayType) {

        if (!isset($days[$dayType])) continue;

        $price = (int)$days[$dayType];

        if ($price < 0) {
            throw new Exception('요금은 0원 이상이어야 합니다.');
        }

        $stmtPrice->bind_param(
            "iisi",
            $zone_idx,
            $season_id,
            $dayType,
            $price
        );
        $stmtPrice->execute();
    }
}
$stmtPrice->close();


    /* =========================
       커밋
    ========================= */
    $con->commit();

    echo "<script>
        alert('캠핑존 정보가 저장되었습니다.');
        location.href='camp.html';
    </script>";

} catch (Exception $e) {

    $con->rollback();

    echo "<script>
        alert('저장 중 오류 발생: {$e->getMessage()}');
        history.back();
    </script>";
}
?>

