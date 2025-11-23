<?php 
session_start();
include 'admin/conn.php'; // Database connection

$id = $_GET['id'];

if (isset($_GET['action'])) {
    // Product stock quantity ကို database ထဲက ယူမယ်
    $id = mysqli_real_escape_string($connection, $id);
    $result = mysqli_query($connection, "SELECT qty FROM product WHERE productid='$id'");

    if ($result && $row = mysqli_fetch_assoc($result)) {
        $stock = $row['qty']; // Available stock

        if ($_GET['action'] == 'increase') {
            // Cart ထဲမှာရှိတဲ့ quantity ကို stock နဲ့ နှိုင်းပြီး စစ်မယ်
            if ($_SESSION['cart'][$id] < $stock) {
                $_SESSION['cart'][$id]++;
            } else {
                $_SESSION['error'] = "⚠️ Error: Not enough stock available for this product!";
            }
        } elseif ($_GET['action'] == 'decrease') {
            if ($_SESSION['cart'][$id] > 1) {
                $_SESSION['cart'][$id]--;
            } else {
                unset($_SESSION['cart'][$id]);
            }
        }
    } else {
        $_SESSION['error'] = "⚠️ Error: Product not found!";
    }
}

// Cart page ကို ပြန်ပို့မယ်
header("location: cart.php");
exit();
?>
