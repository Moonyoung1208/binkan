<?php
session_start();
include_once "../config/db.php";
include_once 'auto_cancel_hold.php';

$password = $_POST['password'] ?? '';

if ($password === '') {
    die('비밀번호 누락');
}

/* 관리자 비밀번호 조회 */
$sql = "SELECT admin_idx, admin_password FROM admin LIMIT 1";
$result = mysqli_query($con, $sql);
$admin = mysqli_fetch_assoc($result);

if (!$admin) {
    die('관리자 계정이 없습니다.');
}

/* 비밀번호 검증 */
if (!password_verify($password, $admin['admin_password'])) {
    echo "<script>alert('비밀번호가 올바르지 않습니다.');history.back();</script>";
    exit;
}

/* 로그인 성공 */
$_SESSION['admin_login'] = true;
$_SESSION['admin_idx'] = $admin['admin_idx'];

/* 마지막 로그인 시간 업데이트 */
mysqli_query(
    $con,
    "UPDATE admin SET admin_last_login = NOW() WHERE admin_idx = {$admin['admin_idx']}"
);

/* 👉 로그인 성공 후 처리 (다음 단계에서 여기 연결) */
header("Location: dashboard.html");
exit;
