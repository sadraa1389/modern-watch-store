<?php
require_once 'config.php';
$name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $message=trim($_POST['message']??''); $productId=filter_input(INPUT_POST,'product_id',FILTER_VALIDATE_INT); $rating=(int)($_POST['rating']??5); $rating=max(1,min(5,$rating));
if($name===''||$email===''||$message===''){header('Location: index.php');exit;}
$stmt=$pdo->prepare("INSERT INTO reviews (product_id,name,email,message,rating,status) VALUES (?,?,?,?,?,'pending')");
$stmt->execute([$productId ?: null,$name,$email,$message,$rating]);
header('Location: '.($productId ? 'product.php?id='.$productId.'&sent=1#product-reviews' : 'index.php?sent=1#reviews'));
