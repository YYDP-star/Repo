<?php
include 'admin/conn.php';
include 'function.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.0.0/mdb.min.css" rel="stylesheet">
<body>
    <?php
    $errors=[];
    $username=$password=$cpassword=$email=$phone=$address='';
    
    if(isset($_POST['register']))
    {
        $username=$_POST['username'];//username
        $password=$_POST['password'];//password
        $cpassword=$_POST['cpassword'];//confirmpassword
        $email=$_POST['email'];//email
        $phone=$_POST['phone'];//phone
        $address=$_POST['address'];//address

        $errors=create_accu();     

    }
    ?>
    <?php include'header.php'; ?>
    <div class="container-fluid d-flex justify-content-center align-items-center min-vh-100">
      <div class="row w-100 mt-5">
          
          <div id="loginForm" class="col-md-6 col-lg-5 mx-auto form-container">
              <h2 class="text-center mb-4 text-primary">Registration Form</h2>
                <form method="post">
                    <div class="mb-3">
                        <label for="registerName" class="form-label">User Name</label>
                        <input type="text" class="form-control glow" id="registerName" name="username" value="<?php echo htmlspecialchars($username) ?>" >
                         <span class="text-danger"><?php echo isset($errors['username'])? $errors['username']:'' ?></span>
                    </div>
                  <div class="mb-3">
                      <label for="registerPassword" class="form-label">Password</label>
                      <input type="password" class="form-control glow" name="password" id="registerPassword" value="<?php echo htmlspecialchars($password) ?>" >
                      <span class="text-danger"><?php echo isset($errors['password'])? $errors['password']:'' ?></span>
                  </div>
                  <div class="mb-3">
                      <label for="registerConfirmPassword" class="form-label">Confirm Password</label>
                      <input type="password" class="form-control glow" name="cpassword" id="registerConfirmPassword" value="<?php echo htmlspecialchars($cpassword) ?>">
                      <span class="text-danger"><?php echo isset($errors['cpassword'])? $errors['cpassword']:'' ?></span>
                  </div>
                  <div class="mb-3">
                      <label for="registerEmail" class="form-label">Email address</label>
                      <input type="email" class="form-control glow" name="email" id="registerEmail" value="<?php echo htmlspecialchars($email) ?>">
                      <span class="text-danger"><?php echo isset($errors['email'])? $errors['email']:'' ?></span>
                  </div>
                  <div class="mb-3">
                      <label for="registerPhone" class="form-label">Phone</label>
                      <input type="text" class="form-control glow" name="phone" id="registerPhone" value="<?php echo htmlspecialchars($phone) ?>">
                      <span class="text-danger"><?php echo isset($errors['phone'])? $errors['phone']:'' ?></span>
                  </div>
                  <div class="mb-3">
                      <label for="registerAddress" class="form-label">Address</label>
                      <input type="text" class="form-control glow" name="address" id="registerAddress" value="<?php echo htmlspecialchars($address) ?>">
                      <span class="text-danger"><?php echo isset($errors['address'])? $errors['address']:'' ?></span>
                  </div>
                  <button type="submit" class="btn btn-primary w-100" name="register">Register</button>
                  <p class="text-center mt-1">
                      Already have an account? 
                      <a href="login.php" id="showLoginForm">Login here</a>
                  </p>
                </form>
          </div>
      </div>
    </div>
</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.0.0/mdb.min.js"></script>
</html>