<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include_once "../config/db.php";

/* 필수값 */
$zone_idx = (int)($_POST['zone_idx'] ?? 0);
$site_name = trim($_POST['site_name'] ?? '');

if ($zone_idx <= 0 || $site_name === '') {
    echo "<script>alert('캠핑존과 자리명은 필수입니다.'); history.back();</script>";
    exit;
}

$site_min_people = (int)($_POST['site_min_people'] ?? 1);
$site_max_people = (int)($_POST['site_max_people'] ?? 1);
$site_price      = (int)($_POST['site_price'] ?? 0);
$site_sort       = (int)($_POST['site_sort'] ?? 0);
$site_status     = (int)($_POST['site_status'] ?? 1);

/* 최소/최대 인원 검증 */
if ($site_min_people > $site_max_people) {
    echo "<script>alert('최소 인원이 최대 인원보다 클 수 없습니다.'); history.back();</script>";
    exit;
}

/* 수정 */
if (!empty($_POST['site_idx'])) {

    $site_idx = (int)$_POST['site_idx'];

    $sql = "
        UPDATE camp_site SET
            zone_idx=?,
            site_name=?,
            site_min_people=?,
            site_max_people=?,
            site_price=?,
            site_sort=?,
            site_status=?
        WHERE site_idx=?
    ";

    $stmt = $con->prepare($sql);
    $stmt->bind_param(
        "isiiiiii",
        $zone_idx,
        $site_name,
        $site_min_people,
        $site_max_people,
        $site_price,
        $site_sort,
        $site_status,
        $site_idx
    );
    $stmt->execute();
    $stmt->close();

} else {

    /* 등록 */
    $sql = "
        INSERT INTO camp_site (
            zone_idx,
            site_name,
            site_min_people,
            site_max_people,
            site_price,
            site_sort,
            site_status
        ) VALUES (?,?,?,?,?,?,?)
    ";

    $stmt = $con->prepare($sql);
    $stmt->bind_param(
        "isiiiii",
        $zone_idx,
        $site_name,
        $site_min_people,
        $site_max_people,
        $site_price,
        $site_sort,
        $site_status
    );
    $stmt->execute();
    $stmt->close();
}

/* 완료 */
echo "<script>
    alert('자리가 저장되었습니다.');
    location.href='site.html';
</script>";
?>