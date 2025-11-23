<?php
session_start();
include 'conn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <div class="row mt-3">
            <div class="col-md-12">
                <h2>
                    Welcome admin, 
                    <span class="text-danger">
                        <?php
                        if(isset($_SESSION['admin']))
                        {
                            echo $_SESSION['admin'];
                        }
                        else
                        {
                            $_SESSION['admin']='';
                        }
                        ?>
                    </span>
                </h2>
            </div>
        </div>
    <div class="row mt-3">
        <div class="col-md-3">
            <div class="card">
                <div class="card-header bg-dark text-center text-white">
                    Car Category
                </div>
                <div class="card-body text-center">
                <a href="category.php"class="btn btn-warning">View Detail
                    <span class="badge bg-secondary">
                        <?php
                        $query="Select * from category";
                        $ch_query=mysqli_query($connection,$query);
                        $num=mysqli_num_rows($ch_query);
                        echo $num;
                        ?>    
                    </span>
                </a>
                </div>    
            </div>
         </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-header bg-dark text-center text-white">
                    Car Product
            </div>
            <div class="card-body text-center">
                <a href="productlist.php"class="btn btn-warning">View Detail
                    <span class="badge bg-secondary">
                        <?php
                        $query="Select * from product";
                        $ch_query=mysqli_query($connection,$query);
                        $num=mysqli_num_rows($ch_query);
                        echo $num;
                        ?>    
                    </span>
                </a>
            </div>    
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-header bg-dark text-center text-white">
                    Order
                </div>
            <div class="card-body text-center">
                <a href="order_mgmt.php"class="btn btn-warning">View Detail
                    <span class="badge bg-secondary">
                        <?php
                        $query="Select * from orders";
                        $ch_query=mysqli_query($connection,$query);
                        $num=mysqli_num_rows($ch_query);
                        echo $num;
                        ?>                          
                    </span>
                </a>
            </div>    
            </div>
         </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-header bg-dark text-center text-white">
                    User
            </div>
        <div class="card-body text-center">
            <a href="userlist.php"class="btn btn-warning">View Detail
                    <span class="badge bg-secondary">
                    <?php
                        $query="Select * from user";
                        $ch_query=mysqli_query($connection,$query);
                        $num=mysqli_num_rows($ch_query);
                        echo $num;
                        ?>  
                    </span>
                </a>
                </div>    
            </div>
        </div>       
    </div>
    <div class="row mt-5">
                       <div class="col-md-3">
            <div class="card">
                <div class="card-header bg-dark text-center text-white">
                    Feedback
                </div>
                <div class="card-body text-center">
                <a href="feedbacklist.php"class="btn btn-warning">View Detail
                    <span class="badge bg-secondary">
                        <?php
                        $query="Select * from feedback";
                        $ch_query=mysqli_query($connection,$query);
                        $num=mysqli_num_rows($ch_query);
                        echo $num;
                        ?>  
                    </span>
                </a>
                </div>    
            </div>
         </div>                          
        </div>    
        <div class="row mt-5 justify-content-end">
            <div class="col-md-3">
                <a href="addnewuser.php" class="btn btn-info">Add User</a>
                <a href="addproduct.php" class="btn btn-info">Add Product</a>
            </div>
        </div>
    </div> <!-- container end -->
    </body>
</html>