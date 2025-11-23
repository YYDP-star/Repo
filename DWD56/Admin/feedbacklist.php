<!DOCTYPE html>
<?php
session_start();
include 'conn.php';
include 'function.php';
if(isset($_GET['action'])&& $_GET['action']=='delete')
{
    delfeedback();
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php include 'header.php';  ?>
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
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-danger text-center text-white">Feedback List</div>
                    <div class="card-body">
                        <table class="table table-condensed">
                            <tr>
                                <td>ID</td>
                                <td>Name</td>
                                <td>Email</td>
                                <td>Phone</td>
                                <td>Message</td>
                                <td>Action</td>
                                
                            </tr>
                          <?php
                           $query="Select * from feedback order by feedbackid desc";
                           $go_query=mysqli_query($connection,$query);
                           
                           while($row=mysqli_fetch_array($go_query))
                           {
                            $fid=$row['feedbackid'];
                            $name=$row['name'];
                            $email=$row['email'];
                            $phone=$row['phone'];
                            $message=$row['message'];
                            echo "<tr>";
                            echo "<td>{$fid}</td>";
                            echo "<td>{$name}</td>";
                            echo "<td>{$email}</td>";
                            echo "<td>{$phone}</td>";
                            echo "<td>{$message}</td>";
                            echo "<td>
                            
                            <a href='feedbacklist.php?action=delete&fid={$fid}' class='btn btn-sm btn-outline-danger'>Del</a> 
                                    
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