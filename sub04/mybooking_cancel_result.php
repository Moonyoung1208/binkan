<?php
include_once('../gb/common.php');
include_once('../gb/lib/outlogin.lib.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  die('잘못된 접근입니다.');
}

$reserve_no = $_POST['reserve_no'] ?? '';
$reserve_name = $_POST['reserve_name'] ?? '';
$checkin = $_POST['checkin'] ?? '';
$total_price = (int) ($_POST['total_price'] ?? 0);
$refund_rate = (int) ($_POST['refund_rate'] ?? 0);
$refund_amount = (int) ($_POST['refund_amount'] ?? 0);
$cancel_at = $_POST['cancel_at'] ?? '';
?>
<!DOCTYPE html>
<html lang="ko">

<head>
  <meta charset="UTF-8">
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
  <title>예약 취소 완료</title>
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
          <h1>예약 취소 완료</h1>
          <p class="pc">다양한 체험과 연계된 숙박시설, 빙기실치유마을에 오신 것을 환영합니다!</p>
          <p class="mobile">다양한 체험과 연계된 숙박시설,<br> 빙기실치유마을에 오신 것을 환영합니다!</p>
        </div>
        <div class="result-container">
          <div>
            <p><b>예약번호</b> : <?= htmlspecialchars($reserve_no) ?></p>
            <p><b>예약자명</b> : <?= htmlspecialchars($reserve_name) ?></p>
            <p><b>입실일</b> : <?= htmlspecialchars($checkin) ?></p>

            <div class="divider"></div>

            <p><b>취소 일시</b> : <?= htmlspecialchars($cancel_at) ?></p>

            <div class="divider"></div>

            <p><b>총 결제금액</b> : <?= number_format($total_price) ?>원</p>
            <p><b>환불률</b> : <?= $refund_rate ?>%</p>

            <div class="divider"></div>

            <p style="font-size:18px;">
              <b>환불 예정 금액</b> :
              <span style="color:#c00;">
                <?= number_format($refund_amount) ?>원
              </span>
            </p>

            <p style="color:#666; margin-top:10px;">
              ※ 실제 환불은 영업일 기준 처리됩니다.
            </p>
            <div class="divider"></div>
          </div>

          <div class="shortcut-btns">
            <a href="mybooking.php" class="btn btn-primary">예약 조회로 돌아가기</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include "../footer.html"; ?>

</body>

</html>