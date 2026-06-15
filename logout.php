<?php
// بدء الجلسة
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

// تفريغ بيانات الجلسة
$_SESSION = [];

// حذف الجلسة بالكامل
session_unset();
session_destroy();

// منع الرجوع بالـ cache (اختياري لكن احترافي)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// الرجوع لصفحة الدخول
header("Location: index.php");
exit;
?>