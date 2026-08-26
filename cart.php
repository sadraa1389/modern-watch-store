<?php
require_once 'config.php'; if(session_status()===PHP_SESSION_NONE)session_start();
$cart=$_SESSION['cart']??[]; $items=[]; $total=0;
if($cart){$ids=array_keys($cart);$marks=implode(',',array_fill(0,count($ids),'?'));$stmt=$pdo->prepare("SELECT * FROM products WHERE id IN ($marks)");$stmt->execute($ids);foreach($stmt as $p){$p['qty']=$cart[$p['id']];$total+=$p['price']*$p['qty'];$items[]=$p;}}
$pageTitle='سبد خرید | زمانو'; require 'header.php';
?>
<section class="container section"><span class="eyebrow">YOUR CART</span><h1>سبد خرید</h1>
<?php if(!$items): ?><div class="empty-cart">سبد خرید شما خالی است.</div>
<?php else: ?><div class="cart-list"><?php foreach($items as $p): ?><div class="cart-row"><span><?=htmlspecialchars($p['name'])?></span><span><?=$p['qty']?> عدد</span><strong><?=number_format($p['price']*$p['qty'])?> تومان</strong></div><?php endforeach;?></div><div class="cart-total">مجموع: <strong><?=number_format($total)?> تومان</strong></div><a class="btn" href="#">ادامه فرایند خرید</a><?php endif;?>
</section>
<?php require 'footer.php'; ?>
