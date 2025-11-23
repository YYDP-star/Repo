<?php 
session_start();
include 'admin/conn.php';

$order_id = $_SESSION['order_id'];//1

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php' ?>
<div class="container ">
    <div class="row" style="margin-top:100px;">
            <div class="col-md-12">
                <h3>Welcome 
                    <span style="color:red;">
                        <?php echo $_SESSION['user']; ?>
                    </span>
                </h3>
            </div>
        </div>
    <div class="row mt-5">
        <div class="col-md-6">
            <?php
                $query = "select * from orders where orderid='$order_id'";
                $go_query = mysqli_query($connection, $query);
                while ($out = mysqli_fetch_array($go_query)) {
                    $db_name = $out['deliveryname'];
                    $db_phone = $out['deliveryphone'];
                    $db_address = $out['deliveryaddress'];
                }
            ?>
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title">Customer Information</h4>
                </div>
                <div class="card-body">
                    <p class="card-text"><strong>Customer Name:</strong> <?php echo $db_name; ?></p>
                    <p class="card-text"><strong>Customer Phone:</strong> <?php echo $db_phone; ?></p>
                    <p class="card-text"><strong>Customer Address:</strong> <?php echo $db_address ;?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th colspan="4" class="bg-success text-white"><h4>Order Information</h4></th>
                    </tr>
                    <tr>
                        <th>Product Name</th>
                        <th>Product Price</th>
                        <th>Product Qty</th>
                        <th>Unit Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    $query = "select ordersdetail.*,product.* from ordersdetail left join product on ordersdetail.productid=product.productid where ordersdetail.orderid='$order_id'";
                    $go_query = mysqli_query($connection, $query);
                    while ($out = mysqli_fetch_array($go_query)) {
                        $product_name = $out['productname'];//product table
                        $price = $out['price'];//product table
                        $qty = $out['productqty'];//ordersdetail
                        $unit_price = $qty * $price;
                        $total += $unit_price;
                        
                        echo "<tr>
                        <td>{$product_name}<br></td>
                        <td>{$price}<br></td>
                        <td>{$qty}<br></td>
                        <td>{$unit_price}</td>
                        </tr>";
                    }
                    ?>
                    <tr>
                        <td colspan="3" align="right"><strong>Total Amount:</strong></td>
                        <td><?php echo $total; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
