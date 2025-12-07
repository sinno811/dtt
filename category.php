<?php
include "data.php";
$id = $_GET["id"];
$items = $products[$id];
$catName = $categories[$id-1]["name"];
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title><?= $catName ?></title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-white to-indigo-100 min-h-screen">

<h1 class="text-center text-3xl font-bold mt-8 text-gray-800">
    🗂 หมวดหมู่: <?= $catName ?>
</h1>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-6 p-8 max-w-5xl mx-auto">

<?php foreach ($items as $item): ?>
    <a href="product.php?name=<?= urlencode($item['name']) ?>&image=<?= urlencode($item['image']) ?>&link=<?= urlencode($item['link']) ?>"
       class="bg-white rounded-2xl shadow-xl p-4 hover:scale-105 transition">

        <img src="<?= $item['image'] ?>" class="rounded-xl h-40 w-full object-cover">

        <h2 class="text-xl font-semibold text-gray-800 mt-3 text-center">
            <?= $item['name'] ?>
        </h2>

    </a>
<?php endforeach; ?>

</div>

</body>
</html>
