<?php
include_once('../gb/common.php');
include_once('../gb/lib/outlogin.lib.php');
include_once "../config/db.php";

/* URL 파라미터 */
$date     = $_GET['date'] ?? '';
$zone_idx = (int)($_GET['zone_idx'] ?? 0);
$site_idx = (int)($_GET['site_idx'] ?? 0);

if (!$date || !$zone_idx || !$site_idx) {
    die('잘못된 접근입니다.');
}

$sql = "SELECT zone_name, min_nights FROM camp_zone WHERE zone_idx = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $zone_idx);
$stmt->execute();
$zone = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$zone) {
    die('존 정보 없음');
}

$min_nights = (int)$zone['min_nights'];

/* ===============================
   자리 정보 (인원 제한용)
================================ */
$sql = "
    SELECT site_name, site_min_people, site_max_people
    FROM camp_site
    WHERE site_idx = ?
      AND site_status = 1
";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $site_idx);
$stmt->execute();
$site = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$site) {
    die('자리 정보 없음');
}

/* ===============================
   🔒 해당 날짜에 이미 예약된 자리인지 재검증
================================ */
$sql = "
    SELECT COUNT(*) AS cnt
    FROM reservation
    WHERE site_idx = ?
      AND zone_idx = ?
      AND ? BETWEEN checkin AND DATE_SUB(checkout, INTERVAL 1 DAY)
      AND reserve_status IN ('CONFIRM','HOLD')
";
$stmt = $con->prepare($sql);

if (!$stmt) {
    die('SQL Prepare Error: ' . $con->error);
}

$stmt->bind_param("iis", $site_idx, $zone_idx, $date);
$stmt->execute();
$chk = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ((int)$chk['cnt'] > 0) {
    die('이미 예약된 자리입니다. 다른 자리를 선택해주세요.');
}


?>
<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Xicon -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/xeicon@2.3.3/xeicon.min.css">

    <link rel="stylesheet" href="../css/reset.css">
    <link rel="stylesheet" href="../css/font.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/footer.css">

    <link rel="stylesheet" href="../css/sub.css">
    <link rel="stylesheet" href="../css/sub03/sub03.css">
    <link rel="stylesheet" href="../css/sub04/reservation.css">
    <link rel="stylesheet" href="../css/sub04/booking.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css ">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer">

    <title>달빛고운 병곡 캠핑장</title>
</head>

<body>
    <!-- header -->
    <? include "../header.html" ?>
    <!-- //header -->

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
                    <p class="sub-nav-title">
                        예약안내
                    </p>
                    <ul>
                        <li><a href="reservation.html">예약안내<i class="xi-angle-right"></i></a></li>
                        <li><a href="booking.php" class="point">빙기실 온라인 예약하기<i class="xi-angle-right"></i></a></li>
                        <li><a href="mybooking.php">예약확인 및 취소<i class="xi-angle-right"></i></a></li>
                    </ul>
                </div>
                <a href="https://www.camfit.co.kr/camp/6327c8becf39e5001fe4a240" class="online" target="_blank">
                    <span>캠빗 플랫폼 <br> 온라인예약</span>
                    온라인 예약을<br>
                    하실 수 있습니다!
                    <i class="xi-angle-right"></i>
                </a>
            </div>

            <div class="sub_contents">
                <div class="title-text">
                    <h1>온라인 예약하기</h1>
                    <p class="pc">다양한 체험과 연계된 숙박시설, 빙기실치유마을에 오신 것을 환영합니다!</p>
                    <p class="mobile">다양한 체험과 연계된 숙박시설,<br> 빙기실치유마을에 오신 것을 환영합니다!</p>
                </div>

                <div class="sub-con">
                    <ul class="process">
                        <li class="active">1. 예약선택</li>
                        <li>2. 자리선택</li>
                        <li>3. 약관동의</li>
                        <li>4. 예약정보입력</li>
                        <li>5. 예약하기</li>
                        <li>6. 결제완료</li>
                    </ul>

                    <form action="booking_step2.php" method="post" class="reservation-select-box">
                        <input type="hidden" name="zone_idx" value="<?= $zone_idx ?>">
                        <input type="hidden" name="site_idx" value="<?= $site_idx ?>">

                        <div class="datezone-box">
                            <div class="datezone-date">
                                <span>날짜:</span>
                                <b>
                                    <?= htmlspecialchars($date) ?>
                                </b>
                            </div>
                            <div class="datezone-zone">
                                <span>캠핑존:</span>
                                <b>
                                    <?= htmlspecialchars($zone['zone_name']) ?>
                                </b>
                            </div>
                            <div class="datezone-zone">
                                <span>자리:</span>
                                <b>
                                    <?= htmlspecialchars($site['site_name']) ?>
                                </b>
                            </div>
                            <div class="datezone-zone">
                                <span>인원:</span>
                                <b>
                                    <?= $site['site_min_people'] ?>명 ~
                                    <?= $site['site_max_people'] ?>명
                                </b>
                            </div>
                        </div>
                        <!-- 숙박 정보 섹션 -->
                        <div class="info-section">
                            <h2 class="section-title">숙박 정보</h2>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="checkin">체크인 <span class="required">*</span></label>
                                    <input type="date" id="checkin" name="checkin" required
                                        value="<?= htmlspecialchars($date) ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="checkout">체크아웃 <span class="required">*</span></label>
                                    <select id="checkout" name="nights" required>
                                        <option value="">선택하세요</option>
										<?php
										for ($i = $min_nights; $i <= 7; $i++) {
											echo "<option value='{$i}'>{$i}박 " . ($i+1) . "일</option>";
										}
										?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">

                                <div class="form-group">
                                    <label for="guests">인원 <span class="required">*</span></label>
                                    <select id="guests" name="people" required>
                                        <option value="">선택하세요</option>
                                        <?php
										for ($i = $site['site_min_people']; $i <= $site['site_max_people']; $i++) {
										echo "<option value='{$i}'>{$i}명</option>";
										}
										?>
                                    </select>
                                </div>

                                <div class="form-group" style="justify-content: center;">
                                    <!-- <label for="">&nbsp;</label> -->
                                    최소
                                    <?= $site['site_min_people'] ?>명 /
                                    최대
                                    <?= $site['site_max_people'] ?>명
                                </div>
                            </div>

                        </div>
                        <!-- 다음페이지 이동 버튼 -->
                        <div class="shortcut-btns">
                            <input type="submit" class="btn-next" value="다음 단계">
                        </div>
                    </form>

                </div>

                <!-- 선택내역 확인 -->
                <!-- <div class="selected-info">
                    <h3>선택내역 확인</h3>
                    <p>체크인: <span id="selected-checkin">-</span></p>
                    <p>체크아웃: <span id="selected-checkout">-</span></p>
                    <p>숙소: <span id="selected-room">-</span></p>
                </div> -->
            </div>
        </div>
    </div>




    <!-- quick -->
    <? include "../quick.html"?>
    <!-- //quick -->
    <!-- footer -->
    <? include "../footer.html"?>
    <!-- //footer -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/jquery-migrate-3.4.0.min.js"></script>
    <script src="../js/nav.js"></script>
    <script src="../js/sub.js"></script>
</body>

</html>