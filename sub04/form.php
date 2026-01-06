<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include_once('../gb/common.php');
include_once('../gb/lib/outlogin.lib.php');
include_once "../config/db.php";

/* 파라미터 */
$date = $_GET['date'] ?? '';
$zone_idx = (int) ($_GET['zone_idx'] ?? 0);

if (!$date || !$zone_idx) {
    die('잘못된 접근입니다.');
}

/* 존 정보 */
$sql = "SELECT zone_name FROM camp_zone WHERE zone_idx = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $zone_idx);
$stmt->execute();
$zone = $stmt->get_result()->fetch_assoc();

if (!$zone) {
    die('존 정보 없음');
}

/* ⭐ 예약 확정(CONFIRM)된 자리는 비활성 처리 */
$sql = "
SELECT 
    s.site_idx,
    s.site_name,
    CASE 
        WHEN r.reserve_no IS NOT NULL THEN 1
        ELSE 0
    END AS is_reserved
FROM camp_site s
LEFT JOIN reservation r
    ON r.site_idx = s.site_idx
   AND r.zone_idx = s.zone_idx
   AND ? >= r.checkin
   AND ? <  r.checkout
   AND r.reserve_status IN ('CONFIRM','HOLD')
WHERE s.zone_idx = ?
  AND s.site_status = 1
ORDER BY s.site_sort ASC, s.site_name ASC
";

$stmt = $con->prepare($sql);
if (!$stmt) {
    die("SQL 준비 실패: " . $con->error);
}
$stmt->bind_param("ssi", $date, $date, $zone_idx);
$stmt->execute();
$sites = $stmt->get_result();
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
    <link rel="stylesheet" href="../css/sub04/form.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css ">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer">

    <title>달빛고운 병곡 캠핑장 자리 선택</title>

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
                        <li><a href="booking.html">온라인 예약하기</a></li>
                        <li><a href="mybooking.html">예약확인 및 취소</a></li>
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
                        <li><a href="booking.php" class="point">온라인 예약하기<i class="xi-angle-right"></i></a></li>
                        <li><a href="mybooking.php">예약확인 및 취소<i class="xi-angle-right"></i></a></li>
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
                    <h1>온라인 예약하기</h1>
                    <p class="pc">다양한 체험과 연계된 숙박시설, 빙기실치유마을에 오신 것을 환영합니다!</p>
                    <p class="mobile">다양한 체험과 연계된 숙박시설,<br> 빙기실치유마을에 오신 것을 환영합니다!</p>
                </div>

                <div class="sub-con">
                    <ul class="process">
                        <li>1. 예약선택</li>
                        <li class="active">2. 자리선택</li>
                        <li>3. 약관동의</li>
                        <li>4. 예약정보입력</li>
                        <li>5. 예약하기</li>
                        <li>6. 결제완료</li>
                    </ul>

                    <div class="wrap">
                        <h1 style="margin-bottom: 1rem;">자리 선택</h1>
                        <p class="datezone">
                            날짜: <b>
                                <?= htmlspecialchars($date) ?>
                            </b>
                            캠핑존: <b>
                                <?= htmlspecialchars($zone['zone_name']) ?>
                            </b>
                        </p>

                        <?php if ($sites->num_rows === 0): ?>
                            <p>등록된 자리가 없습니다.</p>
                        <?php else: ?>
                            <form method="get" action="booking1.php">
                                <input type="hidden" name="date" value="<?= $date ?>">
                                <input type="hidden" name="zone_idx" value="<?= $zone_idx ?>">

                                <div class="site-grid">
                                    <?php while ($row = $sites->fetch_assoc()): ?>
                                        <?php
                                        // 예약 확정(CONFIRM)된 자리면 비활성
                                        $isReserved = (int) $row['is_reserved'] === 1;
                                        ?>
                                        <label class="site-item <?= $isReserved ? 'disabled' : '' ?>">
                                            <input type="radio" name="site_idx" value="<?= $row['site_idx'] ?>" <?= $isReserved ? 'disabled' : '' ?>>
                                            <?= htmlspecialchars($row['site_name']) ?>
                                            <?php if ($isReserved): ?>
                                                <span class="reserved">(예약완료)</span>
                                            <?php endif; ?>
                                        </label>
                                    <?php endwhile; ?>
                                </div>

                                <div class="map-container" style="margin-top: 1rem; cursor: zoom-in;">
                                    <p style="font-size: 0.9rem; color: #666; margin-bottom: 5px;"><i class="xi-search"></i>
                                        지도를 클릭하면 크게 볼 수 있습니다.</p>
                                    <img src="../img/map.png" alt="지도" id="btn-map-zoom"
                                        style="max-width: 100%; border: 1px solid #ddd;">
                                </div>

                                <div id="map-modal"
                                    style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; overflow:auto; background-color: rgba(0,0,0,0.8); cursor: zoom-out;">
                                    <span
                                        style="position:absolute; top:20px; right:35px; color:#fff; font-size:40px; font-weight:bold; cursor:pointer;">&times;</span>
                                    <img id="modal-img"
                                        style="margin:auto; display:block; max-width: 96%; max-height: 96%; transform: translate(-50%, -50%); position: absolute; left: 50%; top: 50%;">
                                </div>

                                <button class="btn-next" disabled>다음 단계</button>
                            </form>
                        <?php endif; ?>
                    </div>

                </div>


            </div>
        </div>
    </div>




    <!-- quick -->
    <? include "../quick.html" ?>
    <!-- //quick -->
    <!-- footer -->
    <? include "../footer.html" ?>
    <!-- //footer -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/jquery-migrate-3.4.0.min.js"></script>
    <script src="../js/nav.js"></script>
    <script src="../js/sub.js"></script>
    <script>
        const items = document.querySelectorAll('.site-item');
        const btn = document.querySelector('.btn-next');

        items.forEach(item => {
            item.addEventListener('click', () => {

                // 🚫 예약완료(비활성) 자리는 무시
                if (item.classList.contains('disabled')) {
                    return;
                }

                // 기존 선택 해제
                items.forEach(i => i.classList.remove('active'));

                // 선택 처리
                item.classList.add('active');
                const radio = item.querySelector('input[type="radio"]');
                if (radio) {
                    radio.checked = true;
                }

                // 다음 단계 버튼 활성화
                btn.disabled = false;
            });
        });

        // 지도 확대
        const mapBtn = document.getElementById('btn-map-zoom');
        const mapModal = document.getElementById('map-modal');
        const modalImg = document.getElementById('modal-img');

        // 지도 이미지 클릭 시 팝업 열기
        mapBtn.addEventListener('click', () => {
            mapModal.style.display = "block";
            modalImg.src = mapBtn.src; // 현재 이미지 경로를 팝업 이미지에 복사
            document.body.style.overflow = "hidden"; // 배경 스크롤 방지
        });

        // 팝업 클릭 시 닫기
        mapModal.addEventListener('click', () => {
            mapModal.style.display = "none";
            document.body.style.overflow = "auto"; // 배경 스크롤 복구
        });
    </script>

</body>

</html>