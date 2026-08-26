<?php
require_once 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(404); die('محصول پیدا نشد.'); }

$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) { http_response_code(404); die('محصول پیدا نشد.'); }

$pageTitle = $product['name'].' | زمانو';
$discount = max(0, min(100, (float)($product['discount_percent'] ?? 0)));
$price = (float)$product['price'];
$finalPrice = $discount > 0 ? $price * (1 - $discount / 100) : $price;

$reviewStmt = $pdo->prepare("SELECT name,message,rating,created_at FROM reviews WHERE product_id=? AND status='approved' ORDER BY created_at DESC");
$reviewStmt->execute([$id]);
$productReviews = $reviewStmt->fetchAll();
$avgStmt = $pdo->prepare("SELECT COALESCE(AVG(rating),0) avg_rating,COUNT(*) total_reviews FROM reviews WHERE product_id=? AND status='approved'");
$avgStmt->execute([$id]);
$rating = $avgStmt->fetch();
$avgRating = (float)$rating['avg_rating'];
$totalReviews = (int)$rating['total_reviews'];

$relatedStmt = $pdo->prepare('SELECT id,name,brand,price,image,discount_percent,bestseller FROM products WHERE id<>? AND (category=? OR brand=?) ORDER BY bestseller DESC, created_at DESC LIMIT 8');
$relatedStmt->execute([$id, $product['category'], $product['brand']]);
$related = $relatedStmt->fetchAll();

function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function stars($rating) {
    $rating = (int)round($rating);
    $html = '';
    for ($i=1; $i<=5; $i++) $html .= '<i class="fa-'.($i <= $rating ? 'solid' : 'regular').' fa-star"></i>';
    return $html;
}

require 'header.php';
?>

<div class="product-page">
<section class="container product-hero-section">
    <div class="product-gallery" data-aos="fade-up">
        <div class="product-gallery-main">
            <?php if ($discount > 0): ?><span class="product-sale-badge">٪<?= e($discount) ?> تخفیف</span><?php endif; ?>
            <button class="gallery-zoom" type="button" aria-label="بزرگنمایی تصویر"><i class="fa-solid fa-magnifying-glass-plus"></i></button>
            <img id="productMainImage" src="<?= e($product['image'] ?: 'assets/images/watch-placeholder.svg') ?>" alt="<?= e($product['name']) ?>">
        </div>
        <div class="product-thumbs">
            <button class="product-thumb active" type="button"><img src="<?= e($product['image'] ?: 'assets/images/watch-placeholder.svg') ?>" alt="<?= e($product['name']) ?>"></button>
        </div>
    </div>

    <div class="product-purchase-panel" data-aos="fade-up" data-aos-delay="100">
        <div class="product-brand-row"><span><?= e($product['brand']) ?></span><span><?= e($product['category'] ?: 'ساعت مچی') ?></span></div>
        <h1><?= e($product['name']) ?></h1>
        <div class="product-rating-line">
            <div class="stars"><?= stars($avgRating) ?></div>
            <strong><?= number_format($avgRating,1) ?></strong>
            <a href="#product-reviews"><?= $totalReviews ?> نظر کاربران</a>
        </div>
        <p class="product-short-description"><?= nl2br(e($product['description'] ?: 'طراحی دقیق، کیفیت ساخت مناسب و انتخابی ماندگار برای استایل روزمره و رسمی.')) ?></p>

        <div class="product-price-box">
            <?php if ($discount > 0): ?><div><del><?= number_format($price) ?> تومان</del><span class="price-discount">٪<?= e($discount) ?></span></div><?php endif; ?>
            <strong><?= number_format($finalPrice) ?> <small>تومان</small></strong>
        </div>

        <div class="availability"><i class="fa-solid fa-circle-check"></i><span>موجود در انبار</span><small>آماده ارسال</small></div>
        <form method="post" action="add_to_cart.php" class="add-cart-form">
            <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
            <button class="btn add-cart-btn product-add-btn" type="submit"><i class="fa-solid fa-bag-shopping"></i> افزودن به سبد خرید</button>
        </form>

        <div class="product-service-list">
            <div><i class="fa-solid fa-shield-halved"></i><span><b>ضمانت اصالت</b><small>تضمین اصالت و سلامت کالا</small></span></div>
            <div><i class="fa-solid fa-rotate-left"></i><span><b>۷ روز ضمانت بازگشت</b><small>در صورت رعایت شرایط بازگشت</small></span></div>
            <div><i class="fa-solid fa-truck-fast"></i><span><b>ارسال سریع</b><small>بسته‌بندی امن و ارسال سریع</small></span></div>
        </div>
    </div>
</section>

<section class="container product-highlights">
    <div><i class="fa-regular fa-gem"></i><span><b>کیفیت ساخت</b><small>انتخاب‌شده با دقت</small></span></div>
    <div><i class="fa-regular fa-clock"></i><span><b>جزئیات دقیق</b><small>مشخصات کامل محصول</small></span></div>
    <div><i class="fa-solid fa-box-open"></i><span><b>بسته‌بندی امن</b><small>محافظت تا زمان تحویل</small></span></div>
    <div><i class="fa-solid fa-headset"></i><span><b>پشتیبانی</b><small>همراه شما در انتخاب</small></span></div>
</section>

<section class="container product-content-section">
    <div class="product-tabs">
        <button class="product-tab active" data-tab="description" type="button">توضیحات</button>
        <button class="product-tab" data-tab="specifications" type="button">مشخصات فنی</button>
        <button class="product-tab" data-tab="reviews" type="button">نظرات (<?= $totalReviews ?>)</button>
    </div>

    <div class="product-tab-panel active" id="tab-description">
        <h2>درباره این ساعت</h2>
        <p><?= nl2br(e($product['description'] ?: 'این محصول با تمرکز بر طراحی، خوانایی و استفاده روزمره انتخاب شده است.')) ?></p>
        <p>ترکیب طراحی متعادل و جزئیات کاربردی باعث شده این مدل انتخابی مناسب برای استایل‌های روزمره و رسمی باشد.</p>
    </div>

    <div class="product-tab-panel" id="tab-specifications">
        <div class="spec-table">
            <div><span>برند</span><strong><?= e($product['brand']) ?></strong></div>
            <div><span>رنگ</span><strong><?= e($product['color'] ?: '—') ?></strong></div>
            <div><span>جنس بدنه</span><strong><?= e($product['material'] ?: '—') ?></strong></div>
            <div><span>نوع موتور</span><strong><?= e($product['movement'] ?: ($product['automatic'] ? 'اتوماتیک' : '—')) ?></strong></div>
            <div><span>دسته‌بندی</span><strong><?= e($product['category'] ?: '—') ?></strong></div>
            <div><span>اسکلتون</span><strong><?= !empty($product['skeleton']) ? 'دارد' : 'ندارد' ?></strong></div>
            <div><span>کلاسیک مردانه</span><strong><?= !empty($product['classic_male']) ? 'بله' : 'خیر' ?></strong></div>
            <div><span>کلاسیک زنانه</span><strong><?= !empty($product['classic_female']) ? 'بله' : 'خیر' ?></strong></div>
            <div><span>بند فلزی</span><strong><?= !empty($product['metal_band']) ? 'دارد' : 'ندارد' ?></strong></div>
        </div>
    </div>

    <div class="product-tab-panel" id="tab-reviews">
        <div id="product-reviews" class="review-summary">
            <div class="review-score"><strong><?= number_format($avgRating,1) ?></strong><div class="stars"><?= stars($avgRating) ?></div><small>از <?= $totalReviews ?> نظر تأییدشده</small></div>
            <div class="review-summary-text"><h2>امتیاز کاربران</h2><p>نظرهای ثبت‌شده پس از تأیید نمایش داده می‌شوند.</p></div>
        </div>
        <?php if ($productReviews): ?>
            <div class="product-review-grid">
            <?php foreach ($productReviews as $r): ?>
                <article class="review-card">
                    <div class="review-card-top"><strong><?= e($r['name']) ?></strong><div class="stars"><?= stars($r['rating']) ?></div></div>
                    <p><?= nl2br(e($r['message'])) ?></p>
                    <small><?= e(date('Y/m/d', strtotime($r['created_at']))) ?></small>
                </article>
            <?php endforeach; ?>
            </div>
        <?php else: ?><div class="empty-reviews"><i class="fa-regular fa-comment-dots"></i><h3>هنوز نظری ثبت نشده</h3><p>اولین نفری باشید که تجربه خود را درباره این محصول می‌نویسد.</p></div><?php endif; ?>
    </div>
</section>

<section class="container product-review-form-section">
    <div class="review-form-card">
        <div><span class="eyebrow">نظر شما</span><h2>تجربه‌تان را با ما به اشتراک بگذارید</h2><p>نظر شما پس از بررسی کوتاه، در صفحه محصول نمایش داده می‌شود.</p></div>
        <form action="save_message.php" method="post" class="product-review-form">
            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
            <div class="review-form-grid"><input name="name" required placeholder="نام و نام خانوادگی"><input name="email" type="email" required placeholder="ایمیل"><select name="rating" required><option value="5">★★★★★ ۵ ستاره</option><option value="4">★★★★☆ ۴ ستاره</option><option value="3">★★★☆☆ ۳ ستاره</option><option value="2">★★☆☆☆ ۲ ستاره</option><option value="1">★☆☆☆☆ ۱ ستاره</option></select></div>
            <textarea name="message" required placeholder="نظر شما درباره کیفیت، طراحی و تجربه استفاده از این ساعت..."></textarea>
            <button class="btn review-submit" type="submit">ارسال نظر</button>
        </form>
    </div>
</section>

<?php if ($related): ?>
<section class="container section related-products-section">
    <div class="section-head"><div><h2>محصولات پیشنهادی</h2><p>مدل‌هایی که شاید برای شما جذاب باشند.</p></div></div>
    <div class="product-carousel">
        <button class="product-slider-btn related-prev" type="button" aria-label="قبلی"><i class="fa-solid fa-chevron-right"></i></button>
        <div class="product-scroll related-scroll">
        <?php foreach ($related as $item): $itemDiscount=(float)$item['discount_percent']; $itemFinal=(float)$item['price']*(1-$itemDiscount/100); ?>
            <a class="product-card" href="product.php?id=<?= (int)$item['id'] ?>">
                <div class="product-image"><img src="<?= e($item['image'] ?: 'assets/images/watch-placeholder.svg') ?>" alt="<?= e($item['name']) ?>"><?php if($itemDiscount>0): ?><span class="product-discount">٪<?= e($itemDiscount) ?></span><?php endif; ?></div>
                <span class="brand"><?= e($item['brand']) ?></span><h3><?= e($item['name']) ?></h3>
                <?php if($itemDiscount>0): ?><del class="related-old-price"><?= number_format($item['price']) ?> تومان</del><?php endif; ?><div class="price"><?= number_format($itemFinal) ?> تومان</div>
            </a>
        <?php endforeach; ?>
        </div>
        <button class="product-slider-btn related-next" type="button" aria-label="بعدی"><i class="fa-solid fa-chevron-left"></i></button>
    </div>
</section>
<?php endif; ?>
</div>

<div class="image-lightbox" id="imageLightbox" aria-hidden="true"><button type="button" class="lightbox-close" aria-label="بستن"><i class="fa-solid fa-xmark"></i></button><img src="" alt=""></div>

<script>
document.addEventListener('DOMContentLoaded',()=>{
  const tabs=document.querySelectorAll('.product-tab'); const panels=document.querySelectorAll('.product-tab-panel');
  tabs.forEach(tab=>tab.addEventListener('click',()=>{tabs.forEach(t=>t.classList.remove('active'));panels.forEach(p=>p.classList.remove('active'));tab.classList.add('active');document.getElementById('tab-'+tab.dataset.tab)?.classList.add('active');}));
  const main=document.getElementById('productMainImage'); document.querySelectorAll('.product-thumb').forEach(btn=>btn.addEventListener('click',()=>{document.querySelectorAll('.product-thumb').forEach(x=>x.classList.remove('active'));btn.classList.add('active');main.src=btn.querySelector('img').src;}));
  const lightbox=document.getElementById('imageLightbox'); const lbImg=lightbox?.querySelector('img'); const open=()=>{lbImg.src=main.src;lightbox.classList.add('open');lightbox.setAttribute('aria-hidden','false');}; document.querySelector('.gallery-zoom')?.addEventListener('click',open); main?.addEventListener('click',open); lightbox?.addEventListener('click',e=>{if(e.target===lightbox||e.target.closest('.lightbox-close')){lightbox.classList.remove('open');lightbox.setAttribute('aria-hidden','true');}});
  const scroll=document.querySelector('.related-scroll'); document.querySelector('.related-prev')?.addEventListener('click',()=>scroll?.scrollBy({left:320,behavior:'smooth'})); document.querySelector('.related-next')?.addEventListener('click',()=>scroll?.scrollBy({left:-320,behavior:'smooth'}));
});
</script>
<?php require 'footer.php'; ?>
