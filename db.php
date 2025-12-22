<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "password";        // XAMPP/AppServ ส่วนใหญ่เป็นค่าว่าง
$dbname = "simple_login";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("เชื่อมต่อฐานข้อมูลไม่ได้: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

function client_ip()
{
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}
