<?php
include_once('../gb/common.php');
include_once('../gb/lib/outlogin.lib.php');
include_once "../config/db.php";

$reserve_no = $_GET['reserve_no'] ?? '';
if (!$reserve_no) die('잘못된 접근');

/* 예약 정보 */
$sql = "
SELECT 
    r.reserve_no,
    r.reserve_name,
    r.reserve_phone,
    r.nights,
    r.total_price,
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
$reservation = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$reservation) die('예약 정보 없음');

/* 무통장 계좌 정보 */
$config = $con->query("SELECT bank_name, bank_account, bank_owner FROM camp_config LIMIT 1")
               ->fetch_assoc();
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
                        <li>5. 예약하기</li>
                        <li class="active">6. 결제완료</li>
                    </ul>

                    <!-- 결제 페이지 -->
					<form method="post" action="booking_update.php">
	<input type="hidden" name="reserve_no" value="<?= $reservation['reserve_no'] ?>">
    <input type="hidden" name="pay_method" value="bank">
    <input type="hidden" name="pay_status" value="0">
                    <div class="payment-container">
                        <!-- 결제 정보 요약 -->
                        <div class="payment-summary-box">
                            <div class="reservation-detail">
                                <h2 class="detail-title">예약 정보</h2>
                                <div class="detail-grid">
                                    <div class="detail-item">
                                        <span class="detail-label">예약번호</span>
                                        <span class="detail-value"><?= htmlspecialchars($reservation['reserve_no']) ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">예약자명</span>
                                        <span class="detail-value"><?= htmlspecialchars($reservation['reserve_name']) ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="payment-breakdown">
                                <h2 class="detail-title">결제 내역</h2>
                                <div class="breakdown-item">
                                    <span class="breakdown-label">숙박료 (<?= $reservation['nights'] ?>박)</span>
                                    <span class="breakdown-value"><?= number_format($reservation['total_price']) ?>원</span>
                                </div>
                                <div class="breakdown-divider"></div>
                                <div class="breakdown-item total">
                                    <span class="breakdown-label">총 결제 금액</span>
                                    <span class="breakdown-value"><?= number_format($reservation['total_price']) ?>원</span>
                                </div>
                            </div>
                        </div>

                        <!-- 무통장 입금 안내 -->
                        <div class="payment-method-box">
                            <h2 class="payment-title">결제 방법</h2>

                            <div class="method-info">
                                <div class="method-icon">
                                    <i class="fa-solid fa-money-check-dollar"></i>
                                </div>
                                <div class="method-details">
                                    <h3 class="method-name">무통장 입금</h3>
                                    <p class="method-desc">아래 계좌로 입금하신 후 입금 확인 버튼을 클릭해주세요.</p>
                                </div>
                            </div>

                            <!-- 입금 계좌 정보 -->
                            <div class="account-info">
                                <div class="account-item">
                                    <span class="account-label">은행명</span>
                                    <span class="account-value"><?= htmlspecialchars($config['bank_name']) ?></span>
                                </div>
                                <div class="account-item">
                                    <span class="account-label">계좌번호</span>
                                    <div class="account-number-wrapper">
                                        <span class="account-value account-number"><?= htmlspecialchars($config['bank_account']) ?></span>
                                        <button type="button" class="copy-btn" onclick="copyAccountNumber()">
                                            <i class="xi-copy"></i> 복사
                                        </button>
                                    </div>
                                </div>
                                <div class="account-item">
                                    <span class="account-label">예금주</span>
                                    <span class="account-value"><?= htmlspecialchars($config['bank_owner']) ?></span>
                                </div>
                                <div class="account-item">
                                    <span class="account-label">입금 금액</span>
                                    <span class="account-value amount"><?= number_format($reservation['total_price']) ?>원</span>
                                </div>
                            </div>

                            <!-- 입금 유의사항 -->
                            <div class="account-notice">
                                <h3 class="notice-title">
                                    <i class="xi-info-o"></i> 입금 시 주의사항
                                </h3>
                                <ul class="notice-list">
                                    <li><i class="fa-solid fa-circle-exclamation"></i> 정확한 입금 금액으로 입금해주시기 바랍니다.</li>
                                    <li><i class="fa-solid fa-circle-exclamation"></i> 계좌 이체 수수료는 고객님 부담입니다.</li>
                                </ul>
                            </div>
                        </div>

                        <!-- 결제 버튼 -->
                        <div class="shortcut-btns">
                            <a href="./booking4.php" class="btn-prev">이전단계</a>
                              <button type="submit" class="btn-payment">
            예약완료
        </button>
                        </div>
                        </form>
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
            // 체크박스 상태에 따라 버튼 활성화
            $('#confirmCheckbox').on('change', function () {
                if ($(this).is(':checked')) {
                    $('#paymentBtn').prop('disabled', false).addClass('active');
                } else {
                    $('#paymentBtn').prop('disabled', true).removeClass('active');
                }
            });

            // FAQ 토글
            $('.faq-question').on('click', function () {
                $(this).toggleClass('active');
                $(this).next('.faq-answer').slideToggle(300);
            });

            // 계좌번호 복사
            window.copyAccountNumber = function () {
                const accountNumber = document.querySelector('.account-number').textContent;
                const $temp = $('<input>');
                $('body').append($temp);
                $temp.val(accountNumber).select();
                document.execCommand('copy');
                $temp.remove();

                const $btn = document.querySelector('.copy-btn');
                const originalText = $btn.innerHTML;
                $btn.innerHTML = '<i class="xi-check"></i> 복사완료!';
                $btn.classList.add('copied');

                setTimeout(function () {
                    $btn.innerHTML = originalText;
                    $btn.classList.remove('copied');
                }, 2000);
            };

            // 폼 제출 시 유효성 검사
            $('#paymentForm').on('submit', function (e) {
                if (!$('#confirmCheckbox').is(':checked')) {
                    e.preventDefault();
                    alert('입금 확인 동의 체크박스를 선택해주세요.');
                    return false;
                }
            });
        });
    </script>
</body>

</html>