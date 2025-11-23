<?php
function addfeedback()
{
  global $connection;
  $name=$_POST['fullname'];
  $email=$_POST['email'];
  $phone=$_POST['phone'];
  $feed_message=$_POST['message'];

  if(empty($feed_message))
  {
    echo '<script>window.alert("Please Enter Feedback")</script>';
  }
  else
  {
    $query="select * from feedback where name='$name'";
       $ch_query=mysqli_query($connection,$query);
       $count=mysqli_num_rows($ch_query);
         if($count>0)
         {
            echo"<script>window.alert('This is already exist')</script>";
         }
         else
         {
                        
            $query="insert into feedback(name,email,phone,message) values('$name','$email','$phone','$feed_message')";
            $go_query=mysqli_query($connection,$query);
            if(!$go_query)
                {
                    die("QUERY FAILED".mysqli_error());
                }
            
         }

  }
}
function create_accu()
{
    global $connection;
    $error=[];

    $username=$_POST['username'];
    $password=$_POST['password'];
    $confirm_password=$_POST['cpassword'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $address=$_POST['address'];

    if(empty($username))
        {
            $errors['username']='User Name must be entered';
        }
    elseif(strlen($username)<3)
        {
            $errors['username']='User Name needs to be longer';
        }

    //Password Validation
    if(empty($password))
        {
            $errors['password']='Enter Password';
        }
    elseif(strlen($password)<3)
        {
            $errors['password']='Password needs to be longer';
        }
    //Confirm Password Validation
    if(empty($confirm_password))
        {
            $errors['cpassword']='Confirm Password must be entered';
        }
    elseif($password != $confirm_password)
        {
            $errors['cpassword']='Password do not match';
        } 
    //Email Validation
    if(empty($email))
        {
            $errors['email']='Email must be entered';
        }
    //Phone Validation
    if(empty($phone))
        {
            $errors['phone']='Phone number  must be entered';
        }
    //Address Validation
    if(empty($address))
        {
            $errors['address']='Address must be entered';
        }
    //Check if there are no errors
    if(empty($errors))
  {
    $hpass=md5($password);
    $query="Select * from user where username='$username'";
    $user_query=mysqli_query($connection,$query);
    $count=mysqli_num_rows($user_query);

    if($count>0)
    {
      $errors['username']='This username is already taken';
    }
    else
    {
      $query="insert into user(username,password,email,phone,address,role)
      values('$username','$hpass','$email','$phone','$address','user')";
      $go_query=mysqli_query($connection,$query);

      if(!$go_query)
      {
        die("QUERY FAILED ".mysqli_error($connection));
      }
      header("location:login.php");
    }
  } 
  return $errors; 
}
?>