<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$msg = "API 연결 테스트";

$data = [
    'cmd'           => 'SendSms',
    'method'        => 'GET',
    'guest_no'      => '115290',
    'guest_key'     => '8E6B6B643475E67F7B95E839F4D0BD9C28',
    'tran_phone'    => iconv('UTF-8','EUC-KR','01025265027'),
    'tran_callback' => iconv('UTF-8','EUC-KR','01025265027'),
    'tran_msg'      => iconv('UTF-8','EUC-KR',$msg),
    'type'          => 'SMS',
    'subject'       => ''
];

$ch = curl_init("http://websvc.nesolution.com/SMS/SMS.aspx");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$result = curl_exec($ch);

if ($result === false) {
    echo "CURL ERROR: ".curl_error($ch);
} else {
    echo "RAW RESULT ↓↓↓<br><pre>";
    echo htmlspecialchars($result);
    echo "</pre>";
}

curl_close($ch);

?>