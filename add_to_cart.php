<?php
session_start();
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
if($id) $_SESSION['cart'][$id]=($_SESSION['cart'][$id]??0)+1;
header('Location: cart.php'); exit;
