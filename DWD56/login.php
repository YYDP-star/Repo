<?php
session_start();
include 'admin/conn.php';

if(isset($_POST['btnlogin']))
{
  $username=$_POST['username'];//yydp
  $password=$_POST['password'];//123456 
  $errors=array('username'=>'','password'=>'');
  if($username=="")
  {
    $errors['username']="This field could not be empty";
  }
  if($password=="")
  {
    $errors['password']="This field could not be empty";
  }
  $hpass=md5($password);//e10...

  $query="Select * from user";//username,password,email,phone,address
  $go_query=mysqli_query($connection,$query);
  while($out=mysqli_fetch_array($go_query))
  {
    $db_username=$out['username'];// yydp
    $db_password=$out['password'];// hashpw1 (or) hashpw2
    $db_user_role=$out['role'];// user

    if($db_username==$username & $db_password==$hpass & $db_user_role=='admin' )
    {
      $_SESSION['admin']=$username;
      header('location:admin/dashboard.php');
    }
    elseif($db_username==$username & $db_password==$hpass & $db_user_role=='user')
    {
      $_SESSION['user']=$username;//hwm
      header('location:product.php');
    }
    else // wrong password
    {
      header('location:signup.php');  
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'header.php' ?>
    <!-- Login 13 - Bootstrap Brain Component -->
<section class="bg-light py-3 py-md-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
        <div class="card border border-light-subtle rounded-3 shadow-sm">
          <div class="card-body p-3 p-md-4 p-xl-5">
            <div class="text-center mb-3">
              <h1>Login Here!</h1>
            </div>
            <h2 class="fs-6 fw-normal text-center text-secondary mb-4">Sign in to your account</h2>
            <form action="" method="post">
              <div class="row gy-2 overflow-hidden">
                <div class="col-12">
                  <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="username"  placeholder="John Doe" required>
                    <label for="username" class="form-label">User Name</label>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="password" id="password" value="" placeholder="Password" required>
                    <label for="password" class="form-label">Password</label>
                  </div>
                </div>
                <div class="col-12">
                  <div class="d-flex gap-2 justify-content-between">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="" name="rememberMe" id="rememberMe">
                      <label class="form-check-label text-secondary" for="rememberMe">
                        Keep me logged in
                      </label>
                    </div>
                    <a href="#!" class="link-primary text-decoration-none">Forgot password?</a>
                  </div>
                </div>
                <div class="col-12">
                  <div class="d-grid my-3">
                    <button class="btn btn-primary btn-lg" type="submit" name="btnlogin">Log in</button>
                  </div>
                </div>
                <div class="col-12">
                  <p class="m-0 text-secondary text-center">Don't have an account? <a href="signup.php" class="link-primary text-decoration-none">Sign up</a></p>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</body>
</html>