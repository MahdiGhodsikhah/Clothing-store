<?php


$host = "localhost";
$user = "root";
$pass = "";
$db   = "clothing_store";

$conn = mysqli_connect($host, $user, $pass, $db);
mysqli_set_charset($conn, "utf8");

if (!$conn) {
    error_log("Connection failed: " . mysqli_connect_error());
    die("خطا در اتصال به دیتابیس . لطفاً بررسی کنید.");
}