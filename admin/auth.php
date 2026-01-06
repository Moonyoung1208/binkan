<?php
session_start();

if (!isset($_SESSION['admin_login'])) {
    echo "<script>alert('관리자 로그인 필요');location.href='index.html';</script>";
    exit;
}
