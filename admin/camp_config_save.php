<?php
// camp_config_save.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once "../config/db.php"; // DB 연결 ($con)

// ===== POST 값 정리 =====
$camp_name = trim($_POST['camp_name'] ?? '');
if ($camp_name === '') {
    echo "<script>alert('캠핑장 이름은 필수입니다.'); history.back();</script>";
    exit;
}

$camp_sub_name = trim($_POST['camp_sub_name'] ?? '');
$camp_category = trim($_POST['camp_category'] ?? '');
$camp_type = trim($_POST['camp_type'] ?? '');

$camp_phone = trim($_POST['camp_phone'] ?? '');
$camp_addr  = trim($_POST['camp_addr'] ?? '');

$camp_desc   = trim($_POST['camp_desc'] ?? '');
$camp_notice = trim($_POST['camp_notice'] ?? '');

$checkin_time  = $_POST['checkin_time'] ?? '14:00';
$checkout_time = $_POST['checkout_time'] ?? '11:00';

$reserve_month_limit = (int)($_POST['reserve_month_limit'] ?? 2);

$reserve_open_type = $_POST['reserve_open_type'] ?? 'always';
$reserve_open_day  = (int)($_POST['reserve_open_day'] ?? 1);
$reserve_open_time = $_POST['reserve_open_time'] ?? '10:00';

$reserve_open = (int)($_POST['reserve_open'] ?? 1);
$camp_status  = (int)($_POST['camp_status'] ?? 1);

$bank_name = trim($_POST['bank_name'] ?? '');
$bank_owner  = trim($_POST['bank_owner'] ?? '');
$bank_account  = trim($_POST['bank_account'] ?? '');



// ===== 기존 데이터 존재 여부 확인 =====
$checkSql = "SELECT camp_idx FROM camp_config LIMIT 1";
$result = mysqli_query($con, $checkSql);

if (mysqli_num_rows($result) > 0) {

    // ======================
    // UPDATE
    // ======================
    $sql = "
        UPDATE camp_config SET
            bank_name = ?,
            bank_owner = ?,
            bank_account = ?,
			camp_name = ?,
            camp_sub_name = ?,
            camp_category = ?,
            camp_type = ?,
            camp_phone = ?,
            camp_addr = ?,
            camp_desc = ?,
            camp_notice = ?,
            checkin_time = ?,
            checkout_time = ?,
            reserve_month_limit = ?,
            reserve_open_type = ?,
            reserve_open_day = ?,
            reserve_open_time = ?,
			
            reserve_open = ?,
            camp_status = ?
        WHERE camp_idx = 1
    ";

    $stmt = $con->prepare($sql);
    $stmt->bind_param(
        "sssssssssssssisiisi",
        $bank_name,
        $bank_owner,
        $bank_account,
		$camp_name,
        $camp_sub_name,
        $camp_category,
        $camp_type,
        $camp_phone,
        $camp_addr,
        $camp_desc,
        $camp_notice,
        $checkin_time,
        $checkout_time,
        $reserve_month_limit,
        $reserve_open_type,
        $reserve_open_day,
        $reserve_open_time,
        $reserve_open,
        $camp_status
    );

    $stmt->execute();
    $stmt->close();

} else {

    // ======================
    // INSERT (최초 1회)
    // ======================
    $sql = "
        INSERT INTO camp_config (
            camp_name,
            camp_sub_name,
            camp_category,
            camp_type,
            camp_phone,
            camp_addr,
            camp_desc,
            camp_notice,
            checkin_time,
            checkout_time,
            reserve_month_limit,
            reserve_open_type,
            reserve_open_day,
            reserve_open_time,
            reserve_open,
            camp_status
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ";

    $stmt = $con->prepare($sql);
    $stmt->bind_param(
        "ssssssssssisiisi",
        $camp_name,
        $camp_sub_name,
        $camp_category,
        $camp_type,
        $camp_phone,
        $camp_addr,
        $camp_desc,
        $camp_notice,
        $checkin_time,
        $checkout_time,
        $reserve_month_limit,
        $reserve_open_type,
        $reserve_open_day,
        $reserve_open_time,
        $reserve_open,
        $camp_status
    );

    $stmt->execute();
    $stmt->close();
}

// ===== 완료 처리 =====
echo "<script>
    alert('기본 설정이 저장되었습니다.');
    location.href='setting.html';
</script>";
