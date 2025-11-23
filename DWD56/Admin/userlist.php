<!DOCTYPE html>
<?php
session_start();
include 'conn.php';
include 'function.php';
if(isset($_GET['action'])&& $_GET['action']=='delete')
{
    deluser();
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
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-danger text-center text-white">User List</div>
                    <div class="card-body">
                        <table class="table table-condensed">
                            <tr>
                                <td>User ID</td>
                                <td>User Name</td>
                                <td>User Role</td>
                                <td>Action</td>
                                
                            </tr>
                          <?php
                           $query="Select * from user order by userid desc";
                           $go_query=mysqli_query($connection,$query);
                           
                           while($row=mysqli_fetch_array($go_query))
                           {
                            $userid=$row['userid'];
                            $username=$row['username'];
                            $userrole=$row['role'];
                            echo "<tr>";
                            echo "<td>{$userid}</td>";
                            echo "<td>{$username}</td>";
                            echo "<td>{$userrole}</td>";
                            echo "<td>
                            
                            <a href='userlist.php?action=delete&uid={$userid}' class='btn btn-sm btn-outline-danger'>X</a> 
                                    
                                </td>";
                            echo "</tr>";
                           }
                           ?>
                            
                            <?php
                            if(isset($_GET['action'])&& $_GET['action']=='delete')
                            {
                                deluser();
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