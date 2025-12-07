<?php
session_start();
require 'config.php';

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE username=?");
    $stmt->bind_param("s", $u);
    $stmt->execute();
    $stmt->bind_result($hash);

    if($stmt->fetch() && password_verify($p, $hash)){
        $_SESSION['user'] = $u;
        header("Location: dashboard.php"); // <-- เด้งหลังล็อกอิน
        exit;
    } else {
        $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Login</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ffffff, #e3e9ff);
  }
</style>
</head>

<body class="flex items-center justify-center min-h-screen">

<div cla
