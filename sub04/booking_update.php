<?php
include_once "../config/db.php";

/* ===============================
   결제 정보 수신
================================ */
$reserve_no = $_POST['reserve_no'] ?? '';
$pay_method = $_POST['pay_method'] ?? '';
$pay_status = (int)($_POST['pay_status'] ?? -1);

if (!$reserve_no || $pay_status < 0) {
    die('잘못된 접근');
}

/* 무통장 → HOLD */
$reserve_status = ($pay_method === 'bank') ? 'HOLD' : 'CONFIRM';

/* ===============================
   결제 상태 업데이트
================================ */
$sql = "
    UPDATE reservation
    SET 
        pay_method = ?,
        pay_status = ?,
		reserve_status = ?,
        pay_request_at = NOW()
    WHERE reserve_no = ?
";
$stmt = $con->prepare($sql);
$stmt->bind_param("siss", $pay_method, $pay_status, $reserve_status, $reserve_no);
$stmt->execute();
$stmt->close();

/* ===============================
   예약 정보 조회
================================ */
$sql2 = "
    SELECT r.*, z.zone_name, s.site_name
    FROM reservation r
    JOIN camp_zone z ON r.zone_idx = z.zone_idx
    JOIN camp_site s ON r.site_idx = s.site_idx
    WHERE r.reserve_no = ?
";

$stmt2 = $con->prepare($sql2);
$stmt2->bind_param("s", $reserve_no);
$stmt2->execute();
$row2 = $stmt2->get_result()->fetch_assoc();
$stmt2->close();

if (!$row2) {
    die('예약정보 조회 실패');
}


include "../Snoopy.class.php";
$snoopy = new Snoopy;

$img_source    = 'http://websvc.nesolution.com/sms/MMSAttachFiles/M050085/20180510145947.jpg';
$img = file_get_contents($img_source);
$Base64files = base64_encode($img);
$files = $Base64files .",".$Base64files .",".$Base64files ;


$tran_phone1 = $row2['reserve_phone'];
$tran_callback1 = "01025265027";
$tran_msg1 = "[예약번호: {$reserve_no}]
{$row2['zone_name']} / {$row2['site_name']}번
{$row2['checkin']}
예약신청되었습니다.";
$guest_no1 = "154484";
$guest_key1 = "18BCF9F029078C1717CD542A2B2300B1";
$type1 = "SMS";
$subject1 = "";
$files = "";

$cmd = "SendSms";
$tran_phone = urlencode(iconv('UTF-8', 'EUC-KR', $tran_phone1)); //받는사람 핸드폰 번호
$tran_callback = urlencode(iconv('UTF-8', 'EUC-KR', $tran_callback1)); //보내는사람 핸드폰 번호
$tran_msg = urlencode(iconv('UTF-8', 'EUC-KR',$tran_msg1)); //전송 메시지
$guest_no = urlencode(iconv('UTF-8', 'EUC-KR',$guest_no1)); //계정번호
$guest_key = urlencode(iconv('UTF-8', 'EUC-KR',$guest_key1)); //계정 인증키
$type = urlencode(iconv('UTF-8', 'EUC-KR',$type1)); //발송구분
$subject = urlencode(iconv('UTF-8', 'EUC-KR',$subject1)); //LMS / MMS 발송시 제목
$files = $files;//MMS 발송시 첨부파일


/*======================================================================*\
 // GET 으로 호출  
  이미지 첨부시 에러 발생함니다. post 로 전송하세요.  
\*======================================================================*/	
	$method = "GET";
	$url = "http://websvc.nesolution.com/SMS/SMS.aspx?cmd=$cmd&method=$method&";
	$url = $url . "guest_no=$guest_no&guest_key=$guest_key&tran_phone=$tran_phone&";
	$url = $url . "tran_callback=$tran_callback&tran_date=$tran_date&tran_msg=$tran_msg&";
	$url = $url . "type=$type&subject=$subject";	// LMS 또는 MMS 일경우 제목 필수

	$snoopy->fetchtext($url);
	// 출력 페이지가 euc-kr 일때
	//$send_result = $snoopy->results;
	// 출력 페이지가 utf-8 일때
	$send_result = iconv('EUC-KR', 'UTF-8', $snoopy->results);


$img_source    = 'http://websvc.nesolution.com/sms/MMSAttachFiles/M050085/20180510145947.jpg';
$img = file_get_contents($img_source);
$Base64files = base64_encode($img);
$files = $Base64files .",".$Base64files .",".$Base64files ;


$link = "https://buly.kr/Yftuk2";

$tran_phone1 = "01033002721";
$tran_callback1 = "01025265027";
$tran_msg1 = "{$row2['zone_name']} / {$row2['site_name']}번\n"
           . "{$row2['checkin']}\n"
           . "예약이 신청되었습니다.\n"
           . "{$link}";
$guest_no1 = "154484";
$guest_key1 = "18BCF9F029078C1717CD542A2B2300B1";
$type1 = "SMS";
$subject1 = "";
$files = "";

$cmd = "SendSms";
$tran_phone = urlencode(iconv('UTF-8', 'EUC-KR', $tran_phone1)); //받는사람 핸드폰 번호
$tran_callback = urlencode(iconv('UTF-8', 'EUC-KR', $tran_callback1)); //보내는사람 핸드폰 번호
$tran_msg = urlencode(iconv('UTF-8', 'EUC-KR',$tran_msg1)); //전송 메시지
$guest_no = urlencode(iconv('UTF-8', 'EUC-KR',$guest_no1)); //계정번호
$guest_key = urlencode(iconv('UTF-8', 'EUC-KR',$guest_key1)); //계정 인증키
$type = urlencode(iconv('UTF-8', 'EUC-KR',$type1)); //발송구분
$subject = urlencode(iconv('UTF-8', 'EUC-KR',$subject1)); //LMS / MMS 발송시 제목
$files = $files;//MMS 발송시 첨부파일


/*======================================================================*\
 // GET 으로 호출  
  이미지 첨부시 에러 발생함니다. post 로 전송하세요.  
\*======================================================================*/	
	$method = "GET";
	$url = "http://websvc.nesolution.com/SMS/SMS.aspx?cmd=$cmd&method=$method&";
	$url = $url . "guest_no=$guest_no&guest_key=$guest_key&tran_phone=$tran_phone&";
	$url = $url . "tran_callback=$tran_callback&tran_date=$tran_date&tran_msg=$tran_msg&";
	$url = $url . "type=$type&subject=$subject";	// LMS 또는 MMS 일경우 제목 필수

	$snoopy->fetchtext($url);
	// 출력 페이지가 euc-kr 일때
	//$send_result = $snoopy->results;
	// 출력 페이지가 utf-8 일때
	$send_result = iconv('EUC-KR', 'UTF-8', $snoopy->results);



header("Location: ../index.html?reserve_no=".$reserve_no."&msg=complete");
exit;
?>