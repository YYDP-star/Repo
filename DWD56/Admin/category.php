<?php
    session_start();
    include 'conn.php';
    include 'function.php';
    if(isset($_POST['btnaddcategory']))
    {
        addCategory();
    }
    if(isset($_POST['btnupdatecategory']))
    {
        update_category();
    }
    if(isset($_GET['action']) && $_GET['action']=='delete')
    {
        delcategory();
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
        <div class="row mt-5">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-dark text-center text-white">Add Category</div>
                    <div class="card-body">
                        <form action="" method="post">
                            <div class="mb-3">
                                <label for="" class="form-label">Category Name</label>
                                <input type="text" name="catname" id="" class="form-control">
                            </div>
                            <div class="d-grid">
                                <input type="submit" value="Add Category" class="btn btn-outline-info" name="btnaddcategory">
                            </div>
                        </form>
                    </div>
                </div>
                <hr>
                <?php
                if(isset($_GET['action']) && $_GET['action']=='edit')
                {
                    $catid=$_GET['cid'];
                    $query="Select * from category where catid='$catid'";
                    $go_query=mysqli_query($connection,$query);
                    while($out=mysqli_fetch_array($go_query))
                    {
                       $catname=$out['catname'];
                
                ?>
                <div class="card">
                    <div class="card-header bg-dark text-center text-white">Update Category</div>
                    <div class="card-body">
                        <form action="" method="post">
                            <div class="mb-3">
                                <label for="" class="form-label">Category Name</label>
                                <input type="text" name="updatecatname" id="" class="form-control" value="<?php echo $catname ?>">
                            </div>
                            <div class="d-grid">
                                <input type="submit" value="Update Category" class="btn btn-outline-warning" name="btnupdatecategory">
                            </div>
                        </form>
                    </div>
                </div>
                <?php
                    }
                }
                ?>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-dark text-center text-white">Category List</div>
                    <div class="card-body">
                        <table class="table table-condensed">
                            <tr>
                                <td>ID</td>
                                <td>Name</td>
                                <td>Action</td>
                            </tr>
                            <?php
                                $query="Select * from category";// 1. VAN
                                $go_query=mysqli_query($connection,$query);
                                while($row=mysqli_fetch_array($go_query)) 
                                {
                                    $catid=$row['catid'];//1
                                    $catname=$row['catname'];//Mouse

                                    echo "<tr>";
                                    echo "<td>{$catid}</td>";
                                    echo "<td>{$catname}</td>";
                                    echo "<td>
                                    <a href='category.php?action=edit&cid={$catid}' class='btn-sm btn btn-primary'>Edit</a> ↔
                                    <a href='category.php?action=delete&cid={$catid}' class='btn-sm btn btn-danger'>Del</a>
                                    </td>";
                                    echo "</tr>";

                                }
                            ?>
                            
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>