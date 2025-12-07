<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-gray-800 to-slate-900 min-h-screen text-white">
  <div class="max-w-4xl mx-auto p-8">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">แดชบอร์ด</h1>
      <div>
        <span class="mr-4">สวัสดี, <strong class="text-indigo-300"><?= htmlspecialchars($_SESSION['user']) ?></strong></span>
        <a href="logout.php" class="px-3 py-2 bg-white/5 rounded hover:bg-white/10">ออกจากระบบ</a>
      </div>
    </div>

    <div class="grid grid-cols-3 gap-6">
      <div class="bg-white/5 p-6 rounded-lg">ส่วนที่ 1</div>
      <div class="bg-white/5 p-6 rounded-lg">ส่วนที่ 2</div>
      <div class="bg-white/5 p-6 rounded-lg">ส่วนที่ 3</div>
    </div>
  </div>
</body>
</html>
