<?php
// تنظیمات اتصال به دیتابیس
$host = 'localhost';
$dbname = 'watch_store';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

    // مهاجرت سبک: فقط فیلدهای لازم را به جداول فعلی اضافه می‌کنیم؛ دیتابیس از نو ساخته نمی‌شود.
    $columns = [
        'products' => [
            'gender' => "ALTER TABLE products ADD COLUMN gender ENUM('male','female','unisex') NULL AFTER category",
            'skeleton' => "ALTER TABLE products ADD COLUMN skeleton TINYINT(1) NOT NULL DEFAULT 0 AFTER gender",
            'classic_male' => "ALTER TABLE products ADD COLUMN classic_male TINYINT(1) NOT NULL DEFAULT 0 AFTER skeleton",
            'classic_female' => "ALTER TABLE products ADD COLUMN classic_female TINYINT(1) NOT NULL DEFAULT 0 AFTER classic_male",
            'metal_band' => "ALTER TABLE products ADD COLUMN metal_band TINYINT(1) NOT NULL DEFAULT 0 AFTER classic_female",
            'automatic' => "ALTER TABLE products ADD COLUMN automatic TINYINT(1) NOT NULL DEFAULT 0 AFTER metal_band",
            'bestseller' => "ALTER TABLE products ADD COLUMN bestseller TINYINT(1) NOT NULL DEFAULT 0 AFTER automatic",
            'discount_percent' => "ALTER TABLE products ADD COLUMN discount_percent DECIMAL(5,2) NOT NULL DEFAULT 0 AFTER bestseller",
            'color' => "ALTER TABLE products ADD COLUMN color VARCHAR(80) NULL AFTER image",
            'material' => "ALTER TABLE products ADD COLUMN material VARCHAR(120) NULL AFTER color",
            'movement' => "ALTER TABLE products ADD COLUMN movement VARCHAR(120) NULL AFTER material"
        ],
        'reviews' => [
            'product_id' => "ALTER TABLE reviews ADD COLUMN product_id INT UNSIGNED NULL AFTER id",
            'rating' => "ALTER TABLE reviews ADD COLUMN rating TINYINT UNSIGNED NOT NULL DEFAULT 5 AFTER message",
            'status' => "ALTER TABLE reviews ADD COLUMN status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending' AFTER rating"
        ]
    ];
    foreach ($columns as $table => $defs) {
        $exists = $pdo->query("SHOW TABLES LIKE '$table'")->fetchColumn();
        if (!$exists) {
            if ($table === 'reviews') {
                $pdo->exec("CREATE TABLE reviews (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, product_id INT UNSIGNED NULL, name VARCHAR(100) NOT NULL, email VARCHAR(190) NOT NULL, message TEXT NOT NULL, rating TINYINT UNSIGNED NOT NULL DEFAULT 5, status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            }
            continue;
        }
        foreach ($defs as $column => $ddl) {
            $has = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?");
            $has->execute([$table,$column]);
            if (!(int)$has->fetchColumn()) { try { $pdo->exec($ddl); } catch (PDOException $ignore) {} }
        }
    }

    // طبقه‌بندی نمونه‌های اولیه پروژه؛ روی محصولات دیگر اثری ندارد.
    try {
        $pdo->exec("UPDATE products SET gender='male', classic_male=1 WHERE name='کلاسیک نقره‌ای' AND (gender IS NULL OR gender='')");
        $pdo->exec("UPDATE products SET gender='male', metal_band=1 WHERE name='مشکی اسپرت' AND (gender IS NULL OR gender='')");
        $pdo->exec("UPDATE products SET gender='female', classic_female=1, metal_band=1 WHERE name='طلایی ظریف' AND (gender IS NULL OR gender='')");
        $pdo->exec("UPDATE products SET gender='male', automatic=1, classic_male=1 WHERE name='اتوماتیک کلاسیک' AND (gender IS NULL OR gender='')");
        $pdo->exec("UPDATE products SET gender='male', metal_band=1 WHERE name='کرنوگراف مشکی' AND (gender IS NULL OR gender='')");
        $pdo->exec("UPDATE products SET gender='unisex', classic_male=1, classic_female=1, bestseller=1, discount_percent=10 WHERE name='لوکس طلایی' AND (gender IS NULL OR gender='')");
    } catch (PDOException $ignore) {}
} catch (PDOException $e) {
    die('خطا در اتصال به پایگاه داده.');
}
