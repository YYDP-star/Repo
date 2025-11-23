<?php
session_start();
include 'conn.php';
include 'function.php';
if(isset($_POST['btnadduser']))
{
    //function
    adduser();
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
        <div class="row mt-5 justify-content-center">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header bg-danger text-white text-center">Add New User</div>
                    <div class="card-body">
                        <form action="" method="post">
												   
                        <div class="mb-3">
                            <label for="" class="form-label">User Name</label>
                            <input type="text" name="username" id="" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Password</label>
                            <input type="password" name="password" id="" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Confirm Password</label>
                            <input type="password" name="cpassword" id="" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">User Type</label>
                            <select name="usertype" id="" class="form-control text-center">
                                <option value="">-----Choose One-----</option>
                                <option value="admin">-----Admin-----</option>
                                <option value="user">-----User-----</option>
                            </select>
                        </div>
                        <div class="d-grid">
                            <input type="submit" value="Add User" class="btn btn-outline-danger" name="btnadduser">
                        </div>
                        </form>
                    </div>
						   
                </div>
            </div>
        </div>
    </div>
</body>
</html>