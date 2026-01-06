<?php
include_once "../config/db.php";
include_once('../gb/common.php');
include_once('../gb/lib/outlogin.lib.php');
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

    <title>달빛고운 병곡 캠핑장</title>
    <style>
        .fc .fc-toolbar-title {
            font-size: 1.25rem
        } 
        .fc .fc-button {
            border-radius: 0;
        }

        .fc .fc-button-primary {
            background-color: #009966;
            border-color: #009966;
        }

        .fc .fc-button-primary:not(:disabled).fc-button-active,
        .fc .fc-button-primary:not(:disabled):active {
            background-color: #007a52;
            border-color: #007a52;
        }

        .fc .fc-button-primary:hover {
            background-color: #007a52;
            border-color: #007a52;
        }

        .fc .fc-daygrid-day-number {
            font-size: 12px;
            width: 100%;
            display: block;
        }

        .camp-lines>.day-num {
            margin-bottom: 10px;
        }

        .camp-line {
            cursor: pointer;
            padding: 2px 8px;
            text-align: left;
        }

        .camp-line:hover {
            background: #a6ebd4ff;
        }

        @media screen and (max-width:480px) {
            .fc .fc-daygrid-day-number {
                padding: 1px;
            }

            .camp-line {
                padding: 0;
                font-size: 9px;
                margin-bottom: 4px;
            }
        }
    </style>
</head>

<body>
    <? include "../header.html" ?>
    <div class="sub">
        <div class="sub-wrap">
            <div class="sub-text-box">
                <p>다양한 체험과 연계된 숙박시설!</p>
                <h1>빙기실치유마을</h1>
            </div>
        </div>
        <div class="sub-address">
            <ul class="address-wrap">
                <li><a href="http://binggisil.com/" class="home">홈</a></li>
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
                        <li><a href="reservation.html">예약안내<i class="xi-angle-right"></i></a></li>
                        <li><a href="booking.php" class="point">빙기실 온라인 예약하기<i class="xi-angle-right"></i></a></li>
                        <li><a href="mybooking.php">예약확인 및 취소<i class="xi-angle-right"></i></a></li>
                    </ul>
                </div>
                <a href="https://www.camfit.co.kr/camp/6327c8becf39e5001fe4a240" class="online" target="_blank">
                    <span>캠빗 플랫폼 <br> 온라인예약</span>
                    온라인 예약을<br>하실 수 있습니다!
                    <i class="xi-angle-right"></i>
                </a>
            </div>

            <div class="sub_contents">
                <div class="title-text">
                    <h1>온라인 예약하기</h1>
                    <p class="pc">다양한 체험과 연계된 숙박시설, 빙기실치유마을에 오신 것을 환영합니다!</p>
                    <p class="mobile">다양한 체험과 연계된 숙박시설,<br> 빙기실치유마을에 오신 것을 환영합니다!</p>
                </div>

                <div id="calendar"></div>

                <script>
                    function formatDate(date) {
                        const y = date.getFullYear();
                        const m = String(date.getMonth() + 1).padStart(2, '0');
                        const d = String(date.getDate()).padStart(2, '0');
                        return `${y}-${m}-${d}`;
                    }

                    let calendar;
                    let overviewData = {};
                    const todayStr = "<?= date('Y-m-d') ?>";

                    function loadDataByRange(start, end) {
                        const params = new URLSearchParams({
                            start: formatDate(start),
                            end: formatDate(end)
                        });

                        fetch(`/api/calendar_overview.php?${params}`)
                            .then(res => res.json())
                            .then(json => {
                                overviewData = json || {};

                                calendar.render();
                            })
                            .catch(err => console.error("데이터 로드 오류:", err));
                    }

                    function renderCampCellHTML(arg) {
                        if (arg.isOther) return '';

                        const dateStr = formatDate(arg.date);
                        const isPast = dateStr < todayStr;

                        let html = `
        <div class="camp-lines">
            <div class="day-num">${arg.dayNumberText}</div>
    `;

                        if (overviewData[dateStr]) {
                            overviewData[dateStr].forEach(item => {
                                const open = item.remain > 0 && !isPast;
                                html += `
                <div class="camp-line ${open ? 'open' : 'close'}"
                     ${open ? `data-date="${dateStr}" data-zone="${item.zone_idx}"` : ''}>
                    ${item.name}${item.remain > 0 ? `(${item.remain})` : '(마감)'}
                </div>
            `;
                            });
                        }

                        html += `</div>`;
                        return html;
                    }
                    document.addEventListener('DOMContentLoaded', function () {
                        const calendarEl = document.getElementById('calendar');
                        if (!calendarEl) return;

                        calendar = new FullCalendar.Calendar(calendarEl, {
                            initialView: 'dayGridMonth',
                            locale: 'ko',
                            headerToolbar: {
                                left: 'prev,next today',
                                center: 'title',
                                right: 'dayGridMonth,dayGridWeek'
                            },
                            height: 'auto',

                            dayCellContent: function (arg) {
                                return { html: renderCampCellHTML(arg) };
                            },

                            datesSet: function (info) {
                                loadDataByRange(info.start, info.end);
                            }
                        });

                        calendar.render();
                    });

                    // 캠핑존 클릭
                    document.addEventListener('click', function (e) {
                        const target = e.target.closest('.camp-line.open');
                        if (!target) return;

                        location.href =
                            `/sub04/form.php?date=${target.dataset.date}&zone_idx=${target.dataset.zone}`;
                    });
                </script>

                <style>
                    #calendar {
                        max-width: 1100px;
                        margin: 40px auto;
                    }
                </style>

                <div class="shortcut-button">
                    <a href=""></a>
                </div>
            </div>
        </div>
    </div>

    <? include "../quick.html" ?>
    <? include "../footer.html" ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../js/nav.js"></script>
    <script src="../js/sub.js"></script>
</body>

</html>