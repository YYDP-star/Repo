<?php
session_start();
include 'conn.php';
$orders=mysqli_query($connection,"Select * from orders order by orderid desc");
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
                <h3>
                    Welcome to 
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
                </h3>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-md-12">
                <table class="table table-striped">
                    <tr>
                        <td>ID</td>
                        <td>Customer Name</td>
                        <td>Phone</td>
                        <td>Delivery Address</td>
                        <td>Item(s)</td>
                        <td>Order_Date</td>
                        <td>Sended_Date</td>
                        <td>Action</td>
                    </tr>
                    <?php
                            while($out=mysqli_fetch_array($orders)) 
                            {
                                $check=$out['status'];//0 or 1
                                if($check>0) // 0 > 0
                                {
                                    $show='<tr class="mark">';
                                }
                                else
                                {
                                    $show='<tr>';
                                }
                                    $show.='<td>'.$out['orderid'].'</td>';//3
                                    $show.='<td>'.$out['deliveryname'].'</td>';//asdfgnm
                                    $show.='<td>'.$out['deliveryphone'].'</td>';//0987654321
                                    $show.='<td>'.$out['deliveryaddress'].'</td>';//Yangon
                                    $show.='<td>';

                                    $orderid=$out['orderid'];// orders table id =3
                                    $order=mysqli_query($connection,"Select ordersdetail.* ,product.* from ordersdetail left join product on ordersdetail.productid=product.productid where ordersdetail.orderid='$orderid'");
                                        while($row=mysqli_fetch_assoc($order))
                                    {
                                    $show.='<ul><li>'.$row['productname'].'<span style="color:red;">['.$row['productqty'].']</span></li></ul>';

                                    }
                                    $show.='</td>';
                                    $show.='<td>'.$out['orderdate'].'</td>';

                                $chesec=$out['status'];// 0 or 1
                                if($chesec>0)//$chesec=1 (or) $chesec=0
                                {
                                    $show.='<td>'.$out['senddate'].'</td>'; //status = 1
                                }
                                else
                                {
                                    $show.='<td>----/--/--</td>';// Status = 0
                                }
                                //show undo button
                                if($out['status'])//0 or 1
                                {
                                   $show.='<td><a href="#?id='.$out['orderid'].'&status=0" class="btn btn-outline-danger">Delivered</a></td>';
                                    
                                }
                                else // 1 (show Make us deliver button)
                                {
                                    $show.='<td><a href="status.php?id='.$out['orderid'].'&status=1" class="btn btn-outline-info">Mark as Delivered</a></td>';
                                }

                                $show.='</tr>';
                                echo $show;


                            }
                            ?>
                </table>
            </div>
            
        </div>
    </div>
</body>
</html>