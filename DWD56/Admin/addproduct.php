<?php
session_start();
include 'conn.php';
include 'function.php';
if(isset($_POST['btnaddproduct']))
{
    //function call 
    addproduct();   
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
        <div class="row mt-3">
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
        <div class="row mt-5 justify-content-center">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header bg-info text-white text-center">Add New Product</div>
                    <div class="card-body">
                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="" class="form-label">Car Model</label>
                                <input type="text" name="productname" id="" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">Category Name</label>
                                <select name="catname" id="" class="form-control">
                            <?php
                                $query="Select * from category";
                                $go_query=mysqli_query($connection,$query);
                                //1 Desktop
                                while($row=mysqli_fetch_array($go_query))
                                {
                                    $catid=$row['catid'];
                                    $catname=$row['catname'];
                                    {
                                       echo "<option value={$catid}>{$catname}</option>"; 
                                    }
                                }
                                ?> 
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">Price</label>
                                <input type="text" name="price" id="" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">Quantity</label>
                                <input type="text" name="qty" id="" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">File Input</label>
                                <input type="file" name="photo" class="form-control">
                            </div>
                            <div class="d-grid">
                                <input type="submit" value="Add Product" class="btn btn-outline-info" name="btnaddproduct">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>