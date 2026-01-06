<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
include_once('../gb/common.php');
include_once('../gb/lib/outlogin.lib.php');
include_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  die('잘못된 접근입니다.');
}

/* proc에서 넘어온 값 */
$reserve_no    = $_POST['reserve_no'] ?? '';
$reserve_name  = $_POST['reserve_name'] ?? '';
$reserve_phone = $_POST['reserve_phone'] ?? '';

$zone_name  = $_POST['zone_name']  ?? '';
$site_name  = $_POST['site_name']  ?? '';
$checkin    = $_POST['checkin']    ?? '';
$checkout   = $_POST['checkout']   ?? '';
$people     = (int)($_POST['people'] ?? 0);
$nights     = (int)($_POST['nights'] ?? 0);
$total_price= (int)($_POST['total_price'] ?? 0);

if ($reserve_no === '' || $reserve_name === '' || $reserve_phone === '') {
    die('필수 정보 누락');
}

/* 🔥 실제 예약 상태 조회 */
$sql = "
SELECT 
    pay_method,
    pay_status,
    reserve_status,
    pay_request_at
FROM reservation
WHERE reserve_no = ?
";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $reserve_no);
$stmt->execute();
$payInfo = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$payInfo) {
    die('예약 정보 조회 실패');
}

/* ===============================
   상태값은 DB 기준으로만 사용
================================ */
$pay_method     = $payInfo['pay_method'];
$pay_status     = (int)$payInfo['pay_status'];
$reserve_status = $payInfo['reserve_status'];

/* ===============================
   ⏱ 입금 기한 (HOLD → 24시간)
================================ */
$deadline    = '';
$remainText = '';
$cancelable = 0;

if ($reserve_status === 'HOLD' && $payInfo['pay_request_at']) {

    $deadlineTs = strtotime($payInfo['pay_request_at'] . ' +24 hours');
    $deadline   = date('Y-m-d H:i', $deadlineTs);

    $remainSec = $deadlineTs - time();

    if ($remainSec > 0) {
        $h = floor($remainSec / 3600);
        $m = floor(($remainSec % 3600) / 60);
        $remainText = "{$h}시간 {$m}분 남음";
        $cancelable = 1; // 🔥 이때만 취소 가능
    } else {
        $remainText = '입금 기한 초과';
        $cancelable = 0;
    }
}
?>

<!DOCTYPE html>
<html lang="ko">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/xeicon@2.3.3/xeicon.min.css">

  <link rel="stylesheet" href="../css/reset.css">
  <link rel="stylesheet" href="../css/font.css">
  <link rel="stylesheet" href="../css/header.css">
  <link rel="stylesheet" href="../css/footer.css">

  <link rel="stylesheet" href="../css/sub.css">
  <link rel="stylesheet" href="../css/sub03/sub03.css">
  <link rel="stylesheet" href="../css/sub04/reservation.css">
  <link rel="stylesheet" href="../css/sub04/mybooking.css">
  <link rel="stylesheet" href="../css/sub04/booking_result.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css ">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer">

  <title>예약 조회 결과</title>
</head>

<body>

  <!-- header -->
  <?php include "../header.html"; ?>

  <div class="sub">
    <div class="sub-wrap">
      <div class="sub-text-box">
        <p>다양한 체험과 연계된 숙박시설!</p>
        <h1>빙기실치유마을</h1>
      </div>
    </div>
    <div class="sub-address">
      <ul class="address-wrap">
        <li><a href="http://binggisil.com/" class="home">
            홈
          </a>
        </li>
        <li><a href="javascript:void(0)" class="menu">예약안내</a>
          <ul class="address-wrap-sub">
            <li><a href="../sub01/intro.html">빙기실 치유마을 소개</a></li>
            <li><a href="../sub02/camping01.html">달빛고운 병곡 캠핑장 소개</a></li>
            <li><a href="../sub03/information.html">이용안내</a></li>
            <li><a href="../sub05/cure/cure.html">체험안내</a></li>
            <li><a href="../sub06/farm.html">농산물안내</a></li>
            <li><a href="/gb/bbs/board.php?bo_table=notice">커뮤니티</a></li>
          </ul>
        </li>
        <li><a href="javascript:void(0)" class="menu border-none">예약안내</a>
          <ul class="address-wrap-sub">
            <li><a href="reservation.html">예약안내</a></li>
            <li><a href="booking.php">온라인 예약하기</a></li>
            <li><a href="mybooking.php">예약확인 및 취소</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>

  <div class="sub-main">
    <div class="sub-main-wrap">
      <div class="sub-main-left">
        <div class="sub-main-nav">
          <p class="sub-nav-title">예약안내</p>
          <ul>
            <li><a href="reservation.html">예약안내</a></li>
            <li><a href="booking.php">온라인 예약하기</a></li>
            <li><a href="mybooking.php" class="point">예약확인 및 취소</a></li>
          </ul>
        </div>
        <a href="booking.php" class="online">
          <span>온라인예약</span>
          온라인예약을 <br>
          하실 수 있습니다!
        </a>
      </div>
      <div class="sub_contents">
        <div class="title-text">
          <h1>예약 조회 결과</h1>
          <p class="pc">다양한 체험과 연계된 숙박시설, 빙기실치유마을에 오신 것을 환영합니다!</p>
          <p class="mobile">다양한 체험과 연계된 숙박시설,<br> 빙기실치유마을에 오신 것을 환영합니다!</p>
        </div>
        <div class="result-container">
          <div class="person-info">
            <p><b>예약번호</b> : <?= htmlspecialchars($reserve_no) ?></p>
            <p><b>예약자명</b> : <?= htmlspecialchars($reserve_name) ?></p>
            <p><b>연락처</b> : <?= htmlspecialchars($reserve_phone) ?></p>
          </div>

          <div class="booking-info">
            <p><b>캠핑존</b> : <?= htmlspecialchars($zone_name) ?></p>
            <p><b>자리</b> : <?= htmlspecialchars($site_name) ?></p>
            <p><b>체크인</b> : <?= htmlspecialchars($checkin) ?></p>
            <p><b>체크아웃</b> : <?= htmlspecialchars($checkout) ?></p>
            <p><b>인원</b> : <?= $people ?>명</p>
            <p><b>숙박</b> : <?= $nights ?>박</p>
            <p><b>금액</b> : <?= number_format($total_price) ?>원</p>
          </div>

          <div class="status-info">
            <p><b>입금상태</b> :
              <?php
    if ($pay_status == 1) {
        echo "<span style='color:green'>입금 완료</span>";
    } else {
        echo "<span style='color:red'>입금 대기</span>";
    }
    ?>
	<?php if ($reserve_status === 'HOLD'): ?>
<p><b>입금 기한</b> : <?= $deadline ?></p>
<p><b>남은 시간</b> : <?= $remainText ?></p>
<?php endif; ?>
            </p>
          </div>

          <?php if ($reserve_status !== 'CANCEL'): ?>
            <form method="post" action="mybooking_cancel.php" onsubmit="return confirm('예약을 취소하시겠습니까?');">
              <input type="hidden" name="reserve_no" value="<?= htmlspecialchars($reserve_no) ?>">
              <input type="hidden" name="reserve_name" value="<?= htmlspecialchars($reserve_name) ?>">
              <input type="hidden" name="reserve_phone" value="<?= htmlspecialchars($reserve_phone) ?>">

              <div class="shortcut-btns">
                <button type="submit" class="btn btn-secondary">예약 취소</button>
                <a href="mybooking.php" class="btn btn-primary">다시 조회</a>
              </div>

			  <?php if ($pay_status == 1): ?>
            <p style="color:#c00; margin-top:10px;">
                ※ 이미 입금된 예약입니다.<br>
                환불은 관리자 확인 후 처리됩니다.
            </p>
        <?php endif; ?>
            </form>
          <?php else: ?>
            <p style="color:#888;">취소 가능한 예약이 아닙니다.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <?php include "../footer.html"; ?>

</body>

</html>