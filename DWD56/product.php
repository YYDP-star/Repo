<?php
session_start();
include 'admin/conn.php';
$getquery = "SELECT * FROM product";
$perpage = 12; //1 pageတွင် iteam 12 ခုပြမည်။
$go_query = mysqli_query($connection, $getquery);
$num = mysqli_num_rows($go_query);//20 product
$num = ceil($num / $perpage);//4 page
//pagination
$page = isset($_GET['page']) ? $_GET['page'] : 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php include 'header.php' ?>
    <div class="container">
        <div class="row mt-3">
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
        <div class="row">
            <?php
                $start = ($page - 1) * $perpage;//2
                $query = "SELECT * FROM product LIMIT $start, $perpage";
                $go_query = mysqli_query($connection, $query);
                
                while ($out = mysqli_fetch_array($go_query)) {
                    $productid = $out['productid'];
                    $productname = $out['productname'];
                    $price = $out['price'];
                    $qty = $out['qty'];
                    $photo = $out['photo'];
            ?>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <img src="Photo/<?php echo $photo; ?>" class="card-img-top img-fluid" alt="<?php echo $productname; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $productname; ?></h5>
                        <p class="card-text"><strong>Price: </strong>MMK<?php echo $price; ?></p>
                        <p class="card-text"><strong>Stock: </strong>(<?php echo $qty; ?>)available</p>
                        
                        <?php if($qty==0){?>
                            <a href="product.php" class="btn btn-danger">Out of stock</a>
                        <?php } else { ?>
                            <a href="addtocart.php?id=<?php echo $productid; ?>" class="btn btn-primary">Add to Cart</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
        <nav>
            <ul class="pagination justify-content-center mt-4">
                <?php for ($i = 1; $i <= $num; $i++) { ?>
                    <li class="page-item <?php if ($page == $i) echo 'active'; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php } ?>
            </ul>
        </nav> 
    </div>
</body>
</html>