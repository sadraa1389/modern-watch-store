<?php
require_once 'config.php';
$pageTitle = 'محصولات | زمانو';

$q = trim($_GET['q'] ?? '');
$brand = trim($_GET['brand'] ?? '');
$gender = trim($_GET['gender'] ?? '');
$feature = trim($_GET['feature'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$minPrice = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? max(0, (float)$_GET['min_price']) : null;
$maxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? max(0, (float)$_GET['max_price']) : null;
$discount = isset($_GET['discount']) && (int)$_GET['discount'] === 1;
$sort = $_GET['sort'] ?? 'newest';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;

// فیلترهای مگامنو را به فیلترهای واقعی دیتابیس تبدیل می‌کنیم.
$requestedFeature = $feature !== '' ? $feature : $filter;
$featureMap = [
    'اتوماتیک' => 'automatic',
    'اسکلتون' => 'skeleton',
    'بند فلزی' => 'metal_band',
    'پرفروش' => 'bestseller',
    'پرفروش‌ترین‌ها' => 'bestseller',
    'کلاسیک' => 'classic',
    'کلاسیک مردانه' => 'classic_male',
    'کلاسیک زنانه' => 'classic_female',
    'بند فلزی مردانه' => 'metal_band_male',
    'بند فلزی زنانه' => 'metal_band_female',
    'اتوماتیک مردانه' => 'automatic_male',
    'اتوماتیک زنانه' => 'automatic_female',
    'اسکلتون مردانه' => 'skeleton_male',
    'اسکلتون زنانه' => 'skeleton_female',
    'اقتصادی' => 'budget',
    'ساخت سوئیس' => 'swiss',
    'ساخت ژاپن' => 'japan',
];

$where = ['1=1'];
$params = [];

if ($q !== '') {
    $where[] = '(name LIKE ? OR brand LIKE ? OR description LIKE ? OR color LIKE ? OR material LIKE ? OR movement LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like, $like, $like);
}
if ($brand !== '') { $where[] = 'brand = ?'; $params[] = $brand; }
if ($gender !== '' && in_array($gender, ['male','female','unisex'], true)) { $where[] = 'gender = ?'; $params[] = $gender; }
if ($minPrice !== null) { $where[] = 'price >= ?'; $params[] = $minPrice; }
if ($maxPrice !== null) { $where[] = 'price <= ?'; $params[] = $maxPrice; }
if ($discount) { $where[] = 'discount_percent > 0'; }

$featureKey = $featureMap[$requestedFeature] ?? null;
if ($featureKey === 'classic') {
    $where[] = '(classic_male = 1 OR classic_female = 1)';
} elseif ($featureKey === 'metal_band_male') {
    $where[] = 'metal_band = 1 AND gender IN (\'male\',\'unisex\')';
} elseif ($featureKey === 'metal_band_female') {
    $where[] = 'metal_band = 1 AND gender IN (\'female\',\'unisex\')';
} elseif ($featureKey === 'automatic_male') {
    $where[] = 'automatic = 1 AND gender IN (\'male\',\'unisex\')';
} elseif ($featureKey === 'automatic_female') {
    $where[] = 'automatic = 1 AND gender IN (\'female\',\'unisex\')';
} elseif ($featureKey === 'skeleton_male') {
    $where[] = 'skeleton = 1 AND gender IN (\'male\',\'unisex\')';
} elseif ($featureKey === 'skeleton_female') {
    $where[] = 'skeleton = 1 AND gender IN (\'female\',\'unisex\')';
} elseif ($featureKey === 'budget') {
    $where[] = 'price <= 10000000';
} elseif ($featureKey === 'swiss') {
    $where[] = '(category LIKE ? OR description LIKE ? OR brand IN (\'Tissot\'))';
    $params[] = '%سوئیس%'; $params[] = '%سوئیس%';
} elseif ($featureKey === 'japan') {
    $where[] = '(category LIKE ? OR description LIKE ? OR brand IN (\'Seiko\',\'Citizen\',\'Orient\'))';
    $params[] = '%ژاپن%'; $params[] = '%ژاپن%';
} elseif ($featureKey && in_array($featureKey, ['automatic','skeleton','metal_band','bestseller','classic_male','classic_female'], true)) {
    $where[] = "$featureKey = 1";
}

$orderMap = [
    'newest' => 'id DESC',
    'oldest' => 'id ASC',
    'cheap' => 'price ASC',
    'expensive' => 'price DESC',
    'bestseller' => 'bestseller DESC, id DESC',
];
$orderBy = $orderMap[$sort] ?? $orderMap['newest'];

$whereSql = implode(' AND ', $where);
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE $whereSql");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = "SELECT * FROM products WHERE $whereSql ORDER BY $orderBy LIMIT $perPage OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$brands = $pdo->query("SELECT brand, COUNT(*) total FROM products WHERE brand IS NOT NULL AND brand <> '' GROUP BY brand ORDER BY brand ASC")->fetchAll();

function productsUrl(array $changes = []): string {
    $query = $_GET;
    foreach ($changes as $key => $value) {
        if ($value === null || $value === '') unset($query[$key]);
        else $query[$key] = $value;
    }
    return 'products.php' . ($query ? '?' . http_build_query($query) : '');
}

$activeFilters = [];
if ($q !== '') $activeFilters[] = ['label' => 'جستجو: ' . $q, 'remove' => productsUrl(['q'=>null,'page'=>1])];
if ($brand !== '') $activeFilters[] = ['label' => 'برند: ' . $brand, 'remove' => productsUrl(['brand'=>null,'page'=>1])];
if ($gender !== '') $activeFilters[] = ['label' => $gender === 'male' ? 'مردانه' : ($gender === 'female' ? 'زنانه' : 'یونی‌سکس'), 'remove' => productsUrl(['gender'=>null,'page'=>1])];
if ($requestedFeature !== '') { $featureLabels = ['automatic'=>'اتوماتیک','skeleton'=>'اسکلتون','metal_band'=>'بند فلزی','classic'=>'کلاسیک','classic_male'=>'کلاسیک مردانه','classic_female'=>'کلاسیک زنانه','metal_band_male'=>'بند فلزی مردانه','metal_band_female'=>'بند فلزی زنانه','automatic_male'=>'اتوماتیک مردانه','automatic_female'=>'اتوماتیک زنانه','skeleton_male'=>'اسکلتون مردانه','skeleton_female'=>'اسکلتون زنانه','budget'=>'اقتصادی','bestseller'=>'پرفروش','swiss'=>'ساخت سوئیس','japan'=>'ساخت ژاپن']; $activeFilters[] = ['label' => $featureLabels[$featureKey] ?? $requestedFeature, 'remove' => productsUrl(['filter'=>null,'feature'=>null,'page'=>1])]; }
if ($discount) $activeFilters[] = ['label' => 'تخفیف‌دار', 'remove' => productsUrl(['discount'=>null,'page'=>1])];
if ($minPrice !== null) $activeFilters[] = ['label' => 'از ' . number_format($minPrice) . ' تومان', 'remove' => productsUrl(['min_price'=>null,'page'=>1])];
if ($maxPrice !== null) $activeFilters[] = ['label' => 'تا ' . number_format($maxPrice) . ' تومان', 'remove' => productsUrl(['max_price'=>null,'page'=>1])];

require 'header.php';
?>
<section class="container section products-page">
    <div class="products-page-head">
        <div>
            <span class="products-kicker">مجموعه زمانو</span>
            <h1><?= $q !== '' ? 'نتایج جستجو برای «' . htmlspecialchars($q) . '»' : 'همه ساعت‌ها' ?></h1>
            <p><?= number_format($total) ?> محصول پیدا شد</p>
        </div>
        <button class="filter-mobile-toggle" type="button" aria-expanded="false"><i class="fa-solid fa-sliders"></i> فیلترها</button>
    </div>

    <div class="products-layout">
        <aside class="product-filters" id="productFilters">
            <div class="filter-head"><strong>فیلتر محصولات</strong><a href="products.php">حذف همه</a></div>
            <form method="get" action="products.php" class="filter-form">
                <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= htmlspecialchars($q) ?>"><?php endif; ?>
                <?php if ($discount): ?><input type="hidden" name="discount" value="1"><?php endif; ?>
                <?php if ($requestedFeature !== '' && $feature === ''): ?><input type="hidden" name="feature" value="<?= htmlspecialchars($featureKey ?? '') ?>"><?php endif; ?>
                <div class="filter-group">
                    <label for="brand">برند</label>
                    <select id="brand" name="brand">
                        <option value="">همه برندها</option>
                        <?php foreach ($brands as $b): ?><option value="<?= htmlspecialchars($b['brand']) ?>" <?= $brand === $b['brand'] ? 'selected' : '' ?>><?= htmlspecialchars($b['brand']) ?> (<?= (int)$b['total'] ?>)</option><?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-group"><span>جنسیت</span><label class="check"><input type="radio" name="gender" value="" <?= $gender === '' ? 'checked' : '' ?>> همه</label><label class="check"><input type="radio" name="gender" value="male" <?= $gender === 'male' ? 'checked' : '' ?>> مردانه</label><label class="check"><input type="radio" name="gender" value="female" <?= $gender === 'female' ? 'checked' : '' ?>> زنانه</label><label class="check"><input type="radio" name="gender" value="unisex" <?= $gender === 'unisex' ? 'checked' : '' ?>> یونی‌سکس</label></div>
                <div class="filter-group"><span>ویژگی</span>
                    <?php foreach ([['automatic','اتوماتیک'],['skeleton','اسکلتون'],['metal_band','بند فلزی'],['classic_male','کلاسیک مردانه'],['classic_female','کلاسیک زنانه'],['bestseller','پرفروش']] as $f): ?>
                        <label class="check"><input type="radio" name="feature" value="<?= $f[0] ?>" <?= $feature === $f[0] ? 'checked' : '' ?>> <?= $f[1] ?></label>
                    <?php endforeach; ?>
                </div>
                <div class="filter-group"><span>محدوده قیمت</span><div class="price-inputs"><input type="number" name="min_price" value="<?= $minPrice !== null ? (int)$minPrice : '' ?>" placeholder="حداقل"><input type="number" name="max_price" value="<?= $maxPrice !== null ? (int)$maxPrice : '' ?>" placeholder="حداکثر"></div></div>
                <button class="btn filter-submit" type="submit">اعمال فیلتر</button>
            </form>
        </aside>

        <div class="products-results">
            <div class="results-toolbar">
                <div class="active-filters">
                    <?php foreach ($activeFilters as $af): ?><a href="<?= htmlspecialchars($af['remove']) ?>"><?= htmlspecialchars($af['label']) ?> <i class="fa-solid fa-xmark"></i></a><?php endforeach; ?>
                </div>
                <form method="get" action="products.php" class="sort-form">
                    <?php foreach ($_GET as $key => $value): if ($key !== 'sort' && $key !== 'page' && is_scalar($value)): ?><input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>"><?php endif; endforeach; ?>
                    <label for="sort">مرتب‌سازی</label><select id="sort" name="sort" onchange="this.form.submit()"><option value="newest" <?= $sort==='newest'?'selected':'' ?>>جدیدترین</option><option value="bestseller" <?= $sort==='bestseller'?'selected':'' ?>>پرفروش‌ترین</option><option value="cheap" <?= $sort==='cheap'?'selected':'' ?>>ارزان‌ترین</option><option value="expensive" <?= $sort==='expensive'?'selected':'' ?>>گران‌ترین</option></select>
                </form>
            </div>

            <?php if ($products): ?>
            <div class="products-grid">
                <?php foreach ($products as $p): ?>
                <a class="product-card" href="product.php?id=<?= (int)$p['id'] ?>">
                    <div class="product-image">
                        <?php if ((float)$p['discount_percent'] > 0): ?><span class="product-discount">٪<?= rtrim(rtrim(number_format((float)$p['discount_percent'], 2), '0'), '.') ?> تخفیف</span><?php endif; ?>
                        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                    </div>
                    <span class="brand"><?= htmlspecialchars($p['brand']) ?></span>
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <div class="product-meta"><span><?= $p['gender'] === 'male' ? 'مردانه' : ($p['gender'] === 'female' ? 'زنانه' : ($p['gender'] === 'unisex' ? 'یونی‌سکس' : '')) ?></span><?php if ((int)$p['bestseller']): ?><b>پرفروش</b><?php endif; ?></div>
                    <p class="price"><?= number_format((float)$p['price']) ?> تومان</p>
                </a>
                <?php endforeach; ?>
            </div>
            <?php else: ?><div class="products-empty"><i class="fa-regular fa-face-frown"></i><h2>محصولی پیدا نشد</h2><p>فیلترها را تغییر بده یا جستجوی دیگری امتحان کن.</p><a class="btn" href="products.php">مشاهده همه محصولات</a></div><?php endif; ?>

            <?php if ($totalPages > 1): ?><nav class="pagination" aria-label="صفحات محصولات">
                <?php if ($page > 1): ?><a href="<?= htmlspecialchars(productsUrl(['page'=>$page-1])) ?>" aria-label="صفحه قبل">‹</a><?php endif; ?>
                <?php for ($i=1; $i<=$totalPages; $i++): if ($i === 1 || $i === $totalPages || abs($i-$page) <= 1): ?><a class="<?= $i===$page?'active':'' ?>" href="<?= htmlspecialchars(productsUrl(['page'=>$i])) ?>"><?= $i ?></a><?php elseif ($i === 2 || $i === $totalPages-1): ?><span>…</span><?php endif; endfor; ?>
                <?php if ($page < $totalPages): ?><a href="<?= htmlspecialchars(productsUrl(['page'=>$page+1])) ?>" aria-label="صفحه بعد">›</a><?php endif; ?>
            </nav><?php endif; ?>
        </div>
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded',()=>{const b=document.querySelector('.filter-mobile-toggle'),f=document.getElementById('productFilters');if(b&&f){b.addEventListener('click',()=>{const open=f.classList.toggle('is-open');b.setAttribute('aria-expanded',open?'true':'false');});}});
</script>
<?php require 'footer.php'; ?>
