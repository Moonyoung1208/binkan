<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

var_dump(function_exists('curl_init'));

$ch = curl_init("http://www.google.com");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);

if ($result === false) {
    echo "CURL ERROR: ".curl_error($ch);
} else {
    echo "CURL OK (google 접속 성공)";
}

curl_close($ch);
?>