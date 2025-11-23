<?php
session_start();
include 'admin/conn.php';

/* Retrieve POST data for the orders table */
$userid       = $_POST['userid'];
$username     = $_POST['username'];//hwm
$email        = $_POST['email'];
$phone        = $_POST['phone'];
$address      = $_POST['address'];
$payment_type = $_POST['payment_type'];
$card_no      = $_POST['cardno'];

/* Insert into orders table */
$query  = "INSERT INTO orders(orderdate, customerid, deliveryname, deliveryphone, deliveryaddress, paymenttype, cardno, status) ";
$query .= "VALUES (NOW(), '$userid', '$username', '$phone', '$address','$payment_type','$card_no', 0)";
$go_query = mysqli_query($connection, $query);

if (!$go_query) {
    die("Error inserting order: " . mysqli_error($connection));
}

/* Get the newly inserted order ID */
$orderid = mysqli_insert_id($connection);//1

/* Process each item in the shopping cart */
foreach ($_SESSION['cart'] as $id => $qty) {

    /* Retrieve the product details (including price and current stock) */
    $getprice = mysqli_query($connection, "SELECT * FROM product WHERE productid='$id'");
    
    if (mysqli_num_rows($getprice) > 0) {
        $out = mysqli_fetch_array($getprice);
        $db_price    = $out['price'];  // Unit price
        $current_qty = $out['qty'];    // Available stock quantity
    } else {
        $_SESSION['error_message'] = "Product with ID $id not found.";
        header("location:cart.php");
        exit();
    }
    
    /* Calculate total amount for this product */
    $amount = $db_price * $qty;
    
    /* Insert order details into ordersdetail table */
    $detailQuery  = "INSERT INTO ordersdetail(orderid, productid, productqty, amount) ";
    $detailQuery .= "VALUES ('$orderid', '$id', '$qty', '$amount')";
    $detailResult = mysqli_query($connection, $detailQuery);
    
    if (!$detailResult) {
        $_SESSION['error_message'] = "Error inserting order detail: " . mysqli_error($connection);
        header("location:cart.php");
        exit();
    }
    
    /* Calculate new stock quantity and update the product table */
    $new_qty = $current_qty - $qty;
    if ($new_qty < 0) {
        $_SESSION['error_message'] = "Insufficient stock for product ID $id.";
        header("location:cart.php");
        exit();
    }
    
    $update_query = "UPDATE product SET qty = '$new_qty' WHERE productid = '$id'";
    $update_result = mysqli_query($connection, $update_query);
    
    if (!$update_result) {
        $_SESSION['error_message'] = "Error updating product quantity: " . mysqli_error($connection);
        header("location:cart.php");
        exit();
    }
}

/* Save the order ID in the session, clear the cart, and redirect to the success page */
$_SESSION['order_id'] = $orderid;//1
unset($_SESSION['cart']);
header("location:show_success.php");
exit();
?>
