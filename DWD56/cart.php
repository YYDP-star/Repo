<?php
session_start();
include 'admin/conn.php';//connect database
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container mt-3">
    <div class="row">
            <div class="col-sm-12">
                <div class="alert alert-primary">
                    <h3>Welcome 
                        <span class="text-danger">
                            <?php echo !empty($_SESSION['user']) ? $_SESSION['user'] : 'Guest'; ?>
                        </span>
                    </h3>
                </div>
            </div>
        </div>

        <div class="row" style="margin-top:100px;">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h2>Shopping Cart</h2>
                    </div>
                    <?php if (!empty($_SESSION['cart'])) : ?>
                    <div class="card-body">
                        <table class="table table-condensed">
                            <thead>
                                <tr>
                                    <th>Photo</th>
                                    <th>Name</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Price</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $total = 0;
                            foreach ($_SESSION['cart'] as $id => $qty) {
                                $id = mysqli_real_escape_string($connection, $id);
                                $result = mysqli_query($connection, "SELECT * FROM product WHERE productid='$id'");

                                if ($result && $row = mysqli_fetch_assoc($result)) {
                                    $stock = $row['qty']; // Database ထဲမှာရှိတဲ့ stock quantity

                                    // Stock မလုံလောက်ရင် error message ပြမယ်
                                    if ($qty > $stock) {
                                        echo "<tr><td colspan='6' class='text-danger text-center'><b>⚠️ Error:</b> " . $row['productname'] . " stock မလုံလောက်ပါ!</td></tr>";
                                        $qty = $stock; // Qty ကို stock limit ထဲသို့ထားပေးမယ်
                                    }
                            ?>
                                    <tr>
                                        <td><img src="Photo/<?php echo $row['photo'] ?>" width="100" height="100" class="img img-thumbnail" /></td>
                                        <td><?php echo $row['productname'] ?></td>
                                        <td>
                                            <?php echo $qty ?>
                                            <span>
                                               <a href="changeqty.php?id=<?php echo $id; ?>&action=increase" class="btn btn-outline-primary btn-sm">+</a>
                                               <a href="changeqty.php?id=<?php echo $id; ?>&action=decrease" class="btn btn-outline-secondary btn-sm">-</a>
                                            </span>
                                        </td>
                                        <td>MMK-<?php echo $row['price'] ?></td>
                                        <td>MMK-<?php echo $row['price'] * $qty ?></td>
                                        <td>
                                            <a href="remove.php?id=<?php echo $id ?>" class="btn btn-outline-danger btn-sm">Remove</a>
                                        </td>
                                    </tr>
                            <?php
                                    $total += $row['price'] * $qty;
                                } else {
                                    echo "Error in query: " . mysqli_error($connection);
                                }
                            }
                            ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" align="right"><b>Total:</b></td>
                                    <td>MMK-<?php echo $total; ?></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="card-footer">
                        <a href="clear.php" class="btn btn-danger">Clear Cart</a>
                        <a href="product.php" class="btn btn-secondary">Back</a>
                        <a href="submitorder.php" class="btn btn-primary">Submit Order</a>
                    </div>
                    <?php else: ?>
                        <div class="card-body">
                            <h3 class="text-danger lead text-center">You have not selected any products yet!</h3>
                            <p class="text-center"><a href="product.php" class="btn btn-info">Shop Now</a></p>
                        </div>
                    <?php endif; ?>
                </div>    
            </div>
        </div>
    </div>
</body>
</html>
