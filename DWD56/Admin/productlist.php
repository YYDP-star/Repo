<?php
session_start();
include 'conn.php';
include 'function.php';
if(isset($_GET['action'])&& $_GET['action']=='delete')
{
    delproduct();
}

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
        <div class="row mt-5">
            <div class="col-md-12">
                <h2>Welcome admin,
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
        <div class="row mt-5">
            <div class="card">
                <div class="card-header bg-info text-center text-white">Product List</div>
                <div class="card-body">
                    <table class="table table-hover">
                        <tr >
                            <td colspan="7" style="text-align:right;">
                                <a href="addproduct.php" class="btn btn-info text-white">+ Add Product</a>
                            </td>
                        </tr>
                        <tr>
                            <td>Photo</td>
                            <td>ID</td>
                            <td>Product Name</td>
                            <td>Category Name</td>
                            <td>Price$</td>
                            <td>Qty</td>
                            <td>Action</td>
                        </tr>
                        <?php
                        $query="Select product.*,category.* from product,category where product.catid=category.catid order by productid desc";
                        $go_query=mysqli_query($connection,$query);
                        while($row=mysqli_fetch_array($go_query))
                        {
                            $productid=$row['productid'];
                            $productname=$row['productname'];
                            $catname=$row['catname'];
                            $price=$row['price'];
                            $qty=$row['qty'];
                            $photo=$row['photo'];
                            
                            echo "<tr>";
                            echo "<td>
                                <img src='../Photo/{$photo}' style='max-width:100px; max-height:100px; width:auto; height:auto;'>
                            </td>";
                            echo "<td>{$productid}</td>";
                            echo "<td>{$productname}</td>";
                            echo "<td>{$catname}</td>";
                            echo "<td>{$price}</td>";
                            echo "<td>{$qty}</td>";
                            echo "<td>
                                <a href='edit.php?action=edit&pid={$productid}' class='btn btn-sm btn-info'>Edit</a> ↔ 
                                <a href='productlist.php?action=delete&pid={$productid}' class='btn-sm btn btn-danger'>Del</a>
                            </td>";
                            echo "</tr>";

                        }
                        ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>