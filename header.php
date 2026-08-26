<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!doctype html><html lang="fa" dir="rtl"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="زمانو؛ فروشگاه تخصصی ساعت."><title><?= htmlspecialchars($pageTitle ?? 'زمانو | فروشگاه تخصصی ساعت') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Vazirmatn:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"><link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css"><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header class="site-header" id="siteHeader"><div class="container nav-wrap">
<a class="logo logo-image" href="index.php" aria-label="زمانو"><img src="assets/images/logo.png" alt="لوگوی زمانو" onerror="this.style.display='none';this.parentNode.classList.add('logo-fallback')"><span>ز</span><em>زمانو</em></a>
<button class="menu-toggle" aria-label="باز کردن منو" aria-expanded="false"><i class="fa-solid fa-bars"></i></button>
<div class="mobile-menu-overlay"></div>
<nav class="main-nav">
<div class="nav-item mega-parent"><button class="nav-trigger">ساعت مچی <i class="fa-solid fa-chevron-down"></i></button><div class="mega-menu"><div><h4>مردانه</h4><a href="products.php?filter=کلاسیک مردانه">کلاسیک مردانه</a><a href="products.php?filter=بند فلزی مردانه">بند فلزی مردانه</a><a href="products.php?filter=اتوماتیک مردانه">اتوماتیک مردانه</a><a href="products.php?filter=اسکلتون مردانه">اسکلتون مردانه</a></div><div><h4>زنانه</h4><a href="products.php?filter=کلاسیک زنانه">کلاسیک زنانه</a><a href="products.php?filter=بند فلزی زنانه">بند فلزی زنانه</a><a href="products.php?filter=اتوماتیک زنانه">اتوماتیک زنانه</a><a href="products.php?filter=اسکلتون زنانه">اسکلتون زنانه</a></div></div></div>
<div class="nav-item mega-parent"><button class="nav-trigger">برندها <i class="fa-solid fa-chevron-down"></i></button><div class="mega-menu brands"><a href="products.php?brand=Casio">Casio</a><a href="products.php?brand=Seiko">Seiko</a><a href="products.php?brand=Orient">Orient</a><a href="products.php?brand=Tissot">Tissot</a><a href="products.php?brand=Citizen">Citizen</a><a href="products.php?brand=Fossil">Fossil</a></div></div>
<div class="nav-item mega-parent"><button class="nav-trigger">براساس ویژگی <i class="fa-solid fa-chevron-down"></i></button><div class="mega-menu features"><a href="products.php?filter=اتوماتیک">اتوماتیک</a><a href="products.php?filter=کلاسیک">کلاسیک</a><a href="products.php?filter=اسکلتون">اسکلتون</a><a href="products.php?filter=بند فلزی">بند فلزی</a><a href="products.php?filter=اقتصادی">اقتصادی</a><a href="products.php?filter=پرفروش‌ترین‌ها">پرفروش‌ترین‌ها</a></div></div>
<a href="#videos">مقالات و ویدیوها</a>
</nav>
<form class="header-search" action="products.php" method="get" role="search"><input type="search" name="q" placeholder="جستجوی ساعت، برند..." aria-label="جستجو"><button type="submit" aria-label="جستجو"><i class="fa-solid fa-magnifying-glass"></i></button></form>
<a class="cart-icon" href="cart.php" aria-label="سبد خرید"><i class="fa-solid fa-bag-shopping"></i><b><?= $cartCount ?></b></a>
</div></header><main>
