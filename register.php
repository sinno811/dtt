<?php
require 'config.php';

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $u = $_POST['username'];
    $p = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO users(username,password) VALUES(?,?)");
    $stmt->bind_param("ss", $u, $p);

    if($stmt->execute()){
        header("Location: index.php"); // <-- เด้งไปหน้าหลัก
        exit;
    } else {
        $error = "Username นี้ถูกใช้แล้ว";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Register</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ffffff, #e3e9ff);
  }
</style>
</head>

<body class="flex items-center justify-center min-h-screen">

<div class="backdrop-blur-xl bg-white/40 p-8 rounded-2xl shadow-2xl border border-white/60 max-w-sm w-full">

    <h2 class="text-center text-3xl font-bold text-gray-800 mb-6">
        📝 Register
    </h2>

    <?php if(isset($error)): ?>
        <p class="text-center text-red-600 mb-3"><?= $error ?></p>
    <?php endif; ?>

    <form method="post" class="flex flex-col space-y-4">

        <input
            type="text"
            name="username"
            placeholder="Username"
            class="w-full p-3 rounded-xl bg-white/70 border border-gray-300 text-gray-800
                   focus:outline-none focus:ring-2 focus:ring-indigo-400"
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            class="w-full p-3 rounded-xl bg-white/70 border border-gray-300 text-gray-800
                   focus:outline-none focus:ring-2 focus:ring-indigo-400"
        >

        <button
            type="submit"
            class="w-full p-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow-lg transition">
            สมัครสมาชิก
        </button>

    </form>

    <p class="text-center text-gray-700 mt-4">
        มีบัญชีแล้ว? <a href="login.php" class="text-indigo-600 font-semibold hover:underline">เข้าสู่ระบบ</a>
    </p>

</div>

</body>
</html>
