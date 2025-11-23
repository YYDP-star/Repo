<?php
session_start();
$id = $_GET['id'];//each product
unset($_SESSION['cart'][$id]);
header("location: cart.php");
?>