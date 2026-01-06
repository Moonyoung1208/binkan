<?php
	include_once('../gb/common.php');
    include_once('../gb/lib/outlogin.lib.php');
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
                        <li><a href="https://www.camfit.co.kr/camp/6327c8becf39e5001fe4a240" target="_blank">온라인
                                예약하기</a></li>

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
                        <li><a href="information.html" class="point">예약안내<i class="xi-angle-right"></i></a></li>
                        <li><a href="https://www.camfit.co.kr/camp/6327c8becf39e5001fe4a240" target="_blank">온라인 예약하기<i
                                    class="xi-angle-right"></i></a></li>
                        <li><a href="https://www.camfit.co.kr/mypage/non/reservation" target="_blank">예약확인 및 취소<i
                                    class="xi-angle-right"></i></a></li>
                    </ul>
                </div>
                <a href="https://www.camfit.co.kr/camp/6327c8becf39e5001fe4a240" class="online" target="_blank">
                    <span>온라인예약</span>
                    온라인 예약을<br>
                    하실 수 있습니다!
                    <i class="xi-angle-right"></i>
                </a>
            </div>

            <div class="sub_contents">
                <div class="title-text">
                    <h1>예약안내</h1>
                    <p class="pc">다양한 체험과 연계된 숙박시설, 빙기실치유마을에 오신 것을 환영합니다!</p>
                    <p class="mobile">다양한 체험과 연계된 숙박시설,<br> 빙기실치유마을에 오신 것을 환영합니다!</p>
                </div>

                <div class="sub-con">

                    <div class="step" style="margin-top: 50px;">
                        <p class="text-title"><img src="../img/icon/camp.png" alt="" class="camp-logo">예약절차안내</p>
                        <div class="step-img">
                            <img src="../img/sub/step01-1.png" alt="">
                            <img src="../img/sub/step02.png" alt="">
                            <img src="../img/sub/step03.png" alt="">
                            <img src="../img/sub/step04.png" alt="">
                            <img src="../img/sub/step05.png" alt="">
                        </div>
                    </div>

                    <div class="camp01-more-box" style="margin-top: 50px;"></div>
                    <p class="text-title"><img src="../img/icon/camp.png" alt="" class="camp-logo">예약시 주의사항</p>
                    <div class="camp01-more" style="border-color: #f00;">
                        <img src="../../img/icon/notice.png" alt="집 아이콘" style="width: 100px;">
                        <ul>
                            <li><i class="xi-angle-right-min" style="margin-right: 10px;"></i>
                                <p>입금시 예약자와 동일명으로 예약 금액과 동일 금액으로 입금<snap>(불일치 시, 자동취소됩니다.)</snap>
                                </p>
                            </li>
                            <li><i class="xi-angle-right-min" style="margin-right: 10px;"></i> 예약시 예약접수 문자 입금 시 예약완료 문자가
                                발신됩니다.</li>
                            <li><i class="xi-angle-right-min" style="margin-right: 10px;"></i>
                                <p>결제방식은 예약정보 내에서 <span>전자결제를 통한 카드결제, 계좌이체, 무통장입금(가상계좌)만 가능</span>합니다.</p>
                            </li>
                            <li>&nbsp;&nbsp;&nbsp;&nbsp;<i class="xi-minus-min" style="margin-right: 5px;"></i>
                                <p><span>추가 및 환불(현금결제)은 관리자와 상의해주세요.</span></p>
                            </li>
                            <li><i class="xi-angle-right-min" style="margin-right: 10px;"></i>
                                <p>예약시간으로부터 <span>24시간 이내 결제</span>하시지 않으면 <span>예약이 자동취소</span>됩니다. (단, 이용 전일과 이용당일 예약의
                                    경우 입금대기 시간은 1시간입니다.) </p>
                            </li>
                            <li><i class="xi-angle-right-min" style="margin-right: 10px;"></i> 준성수기, 성수기(7~8월)에는 할인 적용이
                                불가합니다.</li>
                            <li><i class="xi-angle-right-min" style="margin-right: 10px;"></i>
                                <p><span>예약일자 및 예약정보는 변경하실 수 없으며, 취소 후 재예약 하셔야 합니다.</span></p>
                            </li>
                            <li><i class="xi-angle-right-min" style="margin-right: 10px;"></i>
                                <p><span>예약 두달 전 매월 25일 오후 2시에 오픈됩니다.</span></p>
                            </li>
                            <li>&nbsp;&nbsp;&nbsp;&nbsp;<i class="xi-minus-min" style="margin-right: 5px;"></i> * 예 )
                                7월분 예약은 5월 25일 오후 2시에 오픈이 됩니다.</li>
                            <li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;7월30일 2박 4일을 예약을
                                하는 경우 7월30일, 7월31일, 8월1일 이렇게 3박 4일간 예약이 가능합니다.</li>
                            <li><i class="xi-angle-right-min" style="margin-right: 10px;"></i> 지나치게 넓은 공간을 차지하는 트레일러 등은
                                사전 문의 후 예약 바랍니다.</li>
                        </ul>
                    </div>
                </div>


                <div class="camp01-more-box" style="margin-top: 50px;">
                    <p class="text-title"><img src="../img/icon/camp.png" alt="" class="camp-logo">예약확인 및 취소</p>
                    <div class="camp01-more">
                        <img src="../../img/icon/web-icon.png" alt="집 아이콘" style="width: 100px;">
                        <ul>
                            <li><i class="xi-angle-right-min" style="margin-right: 10px;"></i> '캠핏' 플랫폼을 통해 예약한 내용을
                                확인하거나 취소할 수 있습니다.</li>
                            <li><i class="xi-angle-right-min" style="margin-right: 10px;"></i> 예약을 취소할 경우 환불 규정에 따라 시설
                                사용료가 자동으로 환불됩니다.</li>
                        </ul>
                    </div>
                </div>

                <div class="shortcut-button">
                    <a href="../sub02/stay/stay01.html" class="sub02-stay">시설소개 보러가기</a>
                    <a href="https://www.camfit.co.kr/mypage/non/reservation" target="_blank" class="sub04-online">온라인
                        예약하기</a>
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
</body>

</html>