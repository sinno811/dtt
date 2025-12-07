<?php include "data.php"; ?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>หน้าหลัก</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-white to-indigo-100 min-h-screen">

<h1 class="text-center text-4xl font-bold mt-8 text-gray-800">
    🛒 ร้านเก
</h1>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-6 p-8 max-w-5xl mx-auto">

<?php foreach ($categories as $cat): ?>
    <a href="category.php?id=<?= $cat['id'] ?>"
       class="bg-white rounded-2xl shadow-xl p-4 hover:scale-105 transition">

        <img src="<?= $cat['image'] ?>" class="rounded-xl h-40 w-full object-cover">

        <h2 class="text-xl font-semibold text-gray-800 mt-3 text-center">
            <?= $cat['name'] ?>
        </h2>

    </a>
<?php endforeach; ?>

</div>

</body>
</html>
