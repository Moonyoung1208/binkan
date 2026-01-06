<?php
include_once('../gb/common.php');
include_once('../gb/lib/outlogin.lib.php');
include_once "../config/db.php";

$reserve_no = $_GET['reserve_no'] ?? '';
if (!$reserve_no) die('잘못된 접근');

$sql = "
SELECT 
    r.*,
    z.zone_name,
    s.site_name
FROM reservation r
JOIN camp_zone z ON r.zone_idx = z.zone_idx
JOIN camp_site s ON r.site_idx = s.site_idx
WHERE r.reserve_no = ?
";

$stmt = $con->prepare($sql);
$stmt->bind_param("s", $reserve_no);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc();

if (!$data) die('예약 정보 없음');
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
    <? include "../header.html"?>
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
                    <!-- 예약 프로세스 -->
                    <ul class="process">
                        <li>1. 예약선택</li>
                        <li>2. 자리선택</li>
                        <li>3. 약관동의</li>
                        <li>4. 예약정보입력</li>
                        <li class="active">5. 예약하기</li>
                        <li>6. 결제완료</li>
                    </ul>

                    <!-- 예약완료 화면 -->
                    <div class="completion-container">

                        <!-- 예약 정보 -->
                        <div class="completion-info">
                            <h3 class="info-title">예약 정보</h3>

                            <div class="info-box">
                                <h4 class="box-title">예약번호</h4>
                                <div class="reservation-number"><?= htmlspecialchars($data['reserve_no']) ?></div>
                                <p class="info-note">위 번호를 메모하여 예약 확인 및 취소 시 사용하세요.</p>
                            </div>

                            <div class="info-grid">
                                <div class="info-box">
                                    <h4 class="box-title">예약자명</h4>
                                    <p class="box-content"><?= htmlspecialchars($data['reserve_name']) ?></p>
                                </div>
                                <div class="info-box">
                                    <h4 class="box-title">연락처</h4>
                                    <p class="box-content"><?= htmlspecialchars($data['reserve_phone']) ?></p>
                                </div>
                            </div>

                            <div class="info-grid">

                                <div class="info-box">
                                    <h4 class="box-title">숙소 종류</h4>
                                    <p class="box-content"><?= htmlspecialchars($data['zone_name']) ?></p>
                                </div>
                                <div class="info-box">
                                    <h4 class="box-title">객실</h4>
                                    <p class="box-content"><?= htmlspecialchars($data['site_name']) ?></p>
                                </div>
                            </div>

                            <div class="info-grid">
                                <div class="info-box">
                                    <h4 class="box-title">체크인</h4>
                                    <p class="box-content"><?= date('Y.m.d', strtotime($data['checkin'])) ?></p>
                                </div>
                                <div class="info-box">
                                    <h4 class="box-title">체크아웃</h4>
                                    <p class="box-content"><?= date('Y.m.d', strtotime($data['checkout'])) ?></p>
                                </div>
                            </div>

                            <div class="info-grid">
                                <div class="info-box">
                                    <h4 class="box-title">인원</h4>
                                    <p class="box-content"><?= $data['people'] ?>명</p>
                                </div>
                                <div class="info-box">
                                    <h4 class="box-title">숙박 일수</h4>
                                    <p class="box-content"><?= $data['nights'] ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- 결제 정보 -->
                        <div class="payment-info">
                            <h3 class="info-title">결제 정보</h3>

                            <div class="payment-details">
                                <div class="payment-item">
                                    <span class="payment-label">숙박료</span>
                                    <span class="payment-value"></span>
                                </div>
                                <div class="payment-item total">
                                    <span class="payment-label">총 결제 금액</span>
                                    <span class="payment-value"><?= number_format($data['total_price']) ?>원</span>
                                </div>
                            </div>
							<?php
							$policies = $con->query("
    SELECT * FROM camp_cancel_policy
    WHERE use_yn = 1
    ORDER BY days_before DESC
");
?>
                            <div class="payment-notice">
                                <p><strong>취소 환불 규정</strong></p> <br>
                                <p>
                                    <strong>환불기준</strong> <br>
                                    시간기준: 입실 당일 - 입실일 00:00 이후 <br>
                                    입실 n일 전 - 입실일로부터 n일 전 자정까지 <br>
                                    <br>
									<?php while($p = $policies->fetch_assoc()): ?>

입실 <?= $p['days_before'] ?>일 전 :
총 예약 금액의 <?= $p['refund_rate'] ?>% 취소 수수료 부과
<br>
<?php endwhile; ?>
                                    <!--입실 당일: 총 예약 금액의 100% 취소 수수료 부과 <br>
                                    입실 1일 전: 총 예약 금액의 90% 취소 수수료 부과 <br>
                                    입실 2일 전: 총 예약 금액의 80% 취소 수수료 부과 <br>
                                    입실 3일 전: 총 예약 금액의 70% 취소 수수료 부과 <br>
                                    입실 4-5일 전: 총 예약 금액의 50% 취소 수수료 부과 <br>
                                    입실 6-7일 전: 총 예약 금액의 30% 취소 수수료 부과 <br>
                                    입실 8-10일 전: 총 예약 금액의 10% 취소 수수료 부과 <br>
                                    입실 11일 전: 총 예약 금액의 0% 취소 수수료 부과 <br>-->
                                    <br>
                                    <strong>산정 예시</strong> <br>
                                    5월 11일이 입실일인 경우 <br>
                                    입실 당일 5월 11일 / 입실 1일전 - 5월 10일 <br>
                                    입실 2일전 - 5월 9일로 계산됩니다. <br>
                                    <br>
                                    <strong>취소 불가 사항</strong> <br>
                                    입실(체크인) 시각 이후에는 예약 취소 및 환불이 불가능합니다. <br>
                                    <br>
                                    <strong>환불 규정 적용 예외 정책</strong> <br>
                                    결제 완료(예약 완료) 시각으로부터 60분 이내 취소 시 100% 환불 취소가 가능합니다. <br>
                                    단, 무통장입금 예약 건은 숙소 및 캠핑장 자체 환불 수수료가 공제 될 수 있습니다. <br>
                                </p>
                            </div>
                        </div>

                        <!-- 버튼 그룹 -->
                        <div class="shortcut-btns">
                            <a href="booking3.php" class="btn-view">이전으로</a>
                            <a href="booking5.php?reserve_no=<?= $data['reserve_no'] ?>" class="btn-payment">결제하기</a>
                        </div>
                    </div>
                </div>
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
    <script>
        $(document).ready(function () {
            // 예약번호 복사
            $('.reservation-number').on('click', function () {
                const reservationNumber = $(this).text();
                const $temp = $('<input>');
                $('body').append($temp);
                $temp.val(reservationNumber).select();
                document.execCommand('copy');
                $temp.remove();
                alert('예약번호가 복사되었습니다.');
            });
        });
    </script>
</body>

</html>