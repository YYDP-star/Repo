<?php
session_start();
include 'admin/conn.php';
if(!empty($_SESSION['user']))
    {
        $username=$_SESSION['user'];//Kyaw  Kyaw (or) Tun Tun
        $query="Select * from user where username='$username'";
        $go_query=mysqli_query($connection,$query);
        while($out=mysqli_fetch_array($go_query))
        {
            $userid=$out['userid'];//1
            $username=$out['username'];//hwm
            $email=$out['email'];
            $phone=$out['phone'];
            $addresss=$out['address'];//"Bahan"
            
        }        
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
        <div class="row justify-content-center">
            <div class="col-md-8">                
                    <div class="card">
                        <div class="card-header text-center bg-info text-white"><h3>Submit Form</h3></div>
                        <div class="card-body">
                            <form action="submit.php" method="post">    
                                <div class="mb-3">
                                    <label for="" class="form-label">User Name</label>
                                    <input type="text" name="username" id="" class="form-control" 
                                    value="<?php if(isset($username)) { echo $username; }  ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-lable">Email</label>
                                    <input type="text" name="email" id="" class="form-control" 
                                    value="<?php if(isset($email)) { echo $email; }  ?>" required>
                                </div>                                
                                <div class="mb-3">
                                    <label for="" class="form-lable">Phone</label>
                                    <input type="text" name="phone" id="" class="form-control" 
                                    value="<?php if(isset($phone)) { echo $phone; }  ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-lable">Address</label>
                                    <input type="text" name="address" id="" class="form-control" 
                                    value="<?php if(isset($addresss)) { echo $addresss; }  ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Payment Type</label>
                                    <select name="payment_type" id="" class="form-control">
                                        <option value="K Pay">K Pay</option>
                                        <option value="Wave Pay">Wave Pay</option>
                                        <option value="AYA Pay">AYA Pay</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-lable">Account No:</label>
                                    <input type="text" name="cardno" id="" class="form-control" required>
                                </div>
                                <div class="mb-3 d-grid gap-2">
                                    <input type="hidden" name="userid" value="<?php echo $userid ?>"><!-- 6 -->
                                    <input type="submit" value="Submit" name="submit" class="btn btn-outline-info">
                                </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>