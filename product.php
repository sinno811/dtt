<?php
$name = $_GET["name"];
$image = $_GET["image"];
$link = $_GET["link"];
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title><?= $name ?></title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-white to-indigo-100 min-h-screen flex justify-center items-center p-6">

<div class="bg-white/70 backdrop-blur-xl p-8 rounded-3xl shadow-2xl max-w-md w-full border border-white">

    <img src="<?= $image ?>" class="rounded-xl w-full h-56 object-cover">

    <h2 class="text-2xl font-bold text-gray-800 mt-4 text-center"><?= $name ?></h2>

    <a href="<?= $link ?>" target="_blank"
       class="block mt-6 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-center p-3 rounded-xl shadow-lg">
       ไปยังสินค้านี้
    </a>

    <a href="index.php"
       class="block mt-2 text-center text-indigo-600 font-semibold hover:underline">
       กลับหน้าหลัก
    </a>

</div>

</body>
</html>
