<?php
// admin/password_update.php
include 'auth.php';
include_once "../config/db.php";

$password_old = $_POST['password_old'] ?? '';
$pw_new       = $_POST['pw_new'] ?? '';
$pw_confirm   = $_POST['pw_confirm'] ?? '';

/* 기본 검증 */
if ($password_old === '' || $pw_new === '' || $pw_confirm === '') {
    die('필수값 누락');
}

if ($pw_new !== $pw_confirm) {
    echo "<script>alert('새 비밀번호가 일치하지 않습니다.');history.back();</script>";
    exit;
}

if (strlen($pw_new) < 4) {
    echo "<script>alert('비밀번호는 최소 4자리 이상이어야 합니다.');history.back();</script>";
    exit;
}

/* 기존 비밀번호 조회 */
$sql = "SELECT admin_password FROM admin LIMIT 1";
$result = mysqli_query($con, $sql);
$admin = mysqli_fetch_assoc($result);

if (!$admin) {
    die('관리자 계정 없음');
}

/* 기존 비밀번호 검증 */
if (!password_verify($password_old, $admin['admin_password'])) {
    echo "<script>alert('기존 비밀번호가 올바르지 않습니다.');history.back();</script>";
    exit;
}

/* 새 비밀번호 hash */
$new_hash = password_hash($pw_new, PASSWORD_DEFAULT);

/* 비밀번호 변경 */
$update = mysqli_query(
    $con,
    "UPDATE admin SET admin_password = '{$new_hash}'"
);

if (!$update) {
    die('비밀번호 변경 실패');
}

/* 🔐 보안: 변경 후 재로그인 */
session_destroy();

echo "<script>
    alert('비밀번호가 변경되었습니다. 다시 로그인해주세요.');
    location.href='index.html';
</script>";
exit;
