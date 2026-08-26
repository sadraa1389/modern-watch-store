<?php
require_once 'config.php';
$pageTitle = 'زمانو | فروشگاه تخصصی ساعت';
$stmt = $pdo->query("SELECT id,name,brand,price,image,discount_percent FROM products WHERE bestseller=1 ORDER BY id DESC LIMIT 12");
$products = $stmt->fetchAll();
$discountStmt = $pdo->query("SELECT id,name,brand,price,image,discount_percent FROM products WHERE discount_percent > 0 ORDER BY discount_percent DESC, id DESC LIMIT 12");
$discountProducts = $discountStmt->fetchAll();
$reviews = $pdo->query("SELECT name,message,rating,created_at FROM reviews WHERE status='approved' AND (product_id IS NULL OR product_id=0) ORDER BY created_at DESC")->fetchAll();
require 'header.php';
?>
<section class="hero">
<div class="hero-slide active"><div class="container hero-content"><h1>زمان، بخشی از<br><strong>استایل شماست.</strong></h1><p>مجموعه‌ای منتخب از ساعت‌های مدرن و اصیل، برای هر سبک و هر لحظه.</p><a class="btn" href="#products">مشاهده محصولات</a></div></div>
<div class="hero-slide second"><div class="container hero-content"><h1>انتخابی که<br><strong>قدیمی نمی‌شود.</strong></h1><p>جزئیات دقیق، طراحی ماندگار و کیفیتی که می‌توانید روی آن حساب کنید.</p><a class="btn" href="#products">کشف مجموعه</a></div></div>
<button class="slider-btn prev" aria-label="اسلاید قبلی">‹</button><button class="slider-btn next" aria-label="اسلاید بعدی">›</button><div class="dots"><i class="active"></i><i></i></div>
</section>

<section class="trust container" data-aos="fade-up">
<div><b><i class="fa-solid fa-truck-fast"></i></b><span><strong>تحویل سریع</strong><small>ارسال سریع و مطمئن</small></span></div><div><b><i class="fa-solid fa-certificate"></i></b><span><strong>ضمانت اصالت</strong><small>تضمین اصالت کالا</small></span></div><div><b><i class="fa-solid fa-rotate-left"></i></b><span><strong>ضمانت بازگشت</strong><small>۷ روز ضمانت بازگشت</small></span></div><div><b><i class="fa-solid fa-shield-halved"></i></b><span><strong>پرداخت امن</strong><small>پرداخت امن و رمزگذاری‌شده</small></span></div>
</section>

<section class="container section special-sales" id="special-sales" data-aos="fade-up">
<div class="section-head"><div><h2>تخفیف‌های ویژه</h2></div><a href="products.php?discount=1" class="text-link">مشاهده همه ←</a></div>
<?php if ($discountProducts): ?>
<div class="discount-carousel"><button class="discount-slider-btn discount-prev" aria-label="تخفیف قبلی">‹</button><div class="discount-scroll">
<?php foreach ($discountProducts as $p): $discount=(float)$p['discount_percent']; $old=(float)$p['price']; $final=$old*(1-$discount/100); ?>
<a class="discount-card" href="product.php?id=<?= (int)$p['id'] ?>" aria-label="مشاهده <?= htmlspecialchars($p['name']) ?>">
<div class="discount-card-image"><span class="discount-badge">٪<?= rtrim(rtrim(number_format($discount, 0), '0'), '.') ?> تخفیف</span><img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"></div>
<div class="discount-card-body"><span class="brand"><?= htmlspecialchars($p['brand']) ?></span><h3><?= htmlspecialchars($p['name']) ?></h3><div class="discount-prices"><del><?= number_format($old) ?> تومان</del><strong><?= number_format($final) ?> تومان</strong></div></div>
</a>
<?php endforeach; ?>
</div><button class="discount-slider-btn discount-next" aria-label="تخفیف بعدی">›</button></div>
<?php else: ?><p class="empty-discount">فعلاً محصول تخفیف‌داری ثبت نشده است.</p><?php endif; ?>
</section>

<section class="container section" id="products">
<div class="section-head"><div><h2>پرفروش‌ترین‌ها</h2></div><a href="products.php?filter=پرفروش‌ترین‌ها" class="text-link">مشاهده همه ←</a></div>
<div class="product-carousel"><button class="product-slider-btn product-prev" aria-label="محصولات قبلی">‹</button><div class="product-scroll">
<?php foreach ($products as $p): ?>
<a class="product-card" data-aos="fade-up" href="product.php?id=<?= (int)$p['id'] ?>" aria-label="مشاهده <?= htmlspecialchars($p['name']) ?>">
<div class="product-image"><img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"></div>
<span class="brand"><?= htmlspecialchars($p['brand']) ?></span><h3><?= htmlspecialchars($p['name']) ?></h3>
<p class="price"><?= number_format($p['price']) ?> تومان</p>
</a>
<?php endforeach; ?>
</div><button class="product-slider-btn product-next" aria-label="محصولات بعدی">›</button></div>
</section>

<section class="quick-links container" data-aos="fade-up">
<?php foreach (['پرفروش‌ترین‌ها','اقتصادی','ساعت کلاسیک','ساعت اسپرت','ساخت سوئیس','ساخت ژاپن'] as $x): ?>
<a href="products.php?filter=<?= urlencode($x) ?>"><?= $x ?><span>←</span></a>
<?php endforeach; ?>
</section>

<section class="container section"><div class="promo-grid">
<div class="promo sale"><h2>حراج تابستانه</h2><p>فرصتی محدود برای انتخاب مدل‌های منتخب.</p><a href="#products">مشاهده پیشنهادها</a></div>
<div class="promo luxury"><h2>انتخاب لوکس</h2><p>برای لحظه‌هایی که جزئیات اهمیت بیشتری دارند.</p><a href="#products">مشاهده مجموعه</a></div>
</div></section>

<section class="container section videos" id="videos">
<div class="section-head"><div><h2>ویدیوها</h2></div></div>
<div class="video-grid"><div class="video-box">ویدیو ۱<br><small>محل قرارگیری ویدیو</small></div><div class="video-box">ویدیو ۲<br><small>محل قرارگیری ویدیو</small></div><div class="video-box">ویدیو ۳<br><small>محل قرارگیری ویدیو</small></div></div>
</section>

<section class="container section about" id="about">
<div class="about-image">محل قرارگیری عکس شما</div>
<div class="about-text"><h2>درباره زمانو</h2><p>ما در زمانو تلاش می‌کنیم انتخاب ساعت را از یک خرید ساده به تجربه‌ای دقیق و لذت‌بخش تبدیل کنیم. هر محصول با توجه به طراحی، کیفیت و ارزش خرید انتخاب شده تا بتوانید با اطمینان بیشتری تصمیم بگیرید.</p><p>برای ما، یک ساعت فقط وسیله‌ای برای نمایش زمان نیست؛ بخشی از شخصیت و سبک شماست.</p><a class="about-link" href="#contact">بیشتر درباره زمانو بدانید <i class="fa-solid fa-arrow-left"></i></a></div>
</section>

<section class="container section reviews" id="reviews">
<div class="section-head"><div><h2>نظر مشتریان</h2></div></div>
<?php if ($reviews): ?>
<div class="reviews-slider"><button class="review-btn review-next" aria-label="نظر بعدی">‹</button><div class="review-viewport"><div class="review-track">
<?php foreach ($reviews as $r): ?><article class="review-card"><i class="fa-solid fa-quote-right"></i><p><?= nl2br(htmlspecialchars($r['message'])) ?></p><div class="review-stars"><?php for($s=0;$s<(int)($r['rating']??5);$s++): ?><i class="fa-solid fa-star"></i><?php endfor; ?></div><strong><?= htmlspecialchars($r['name']) ?></strong></article><?php endforeach; ?>
</div></div><button class="review-btn review-prev" aria-label="نظر قبلی">›</button></div>
<div class="review-dots"><?php for($i=0;$i<max(1,ceil(count($reviews)/3));$i++): ?><i class="<?= $i===0?'active':'' ?>"></i><?php endfor; ?></div>
<?php else: ?><p>هنوز نظری ثبت نشده است. اولین نفر باشید!</p><?php endif; ?>
<div class="review-form"><form action="save_message.php" method="post"><input name="name" required placeholder="نام و نام خانوادگی"><input name="email" type="email" required placeholder="ایمیل"><textarea name="message" required placeholder="نظر شما"></textarea><button class="btn" type="submit">ارسال نظر</button></form></div>
</section>
<?php require 'footer.php'; ?>
