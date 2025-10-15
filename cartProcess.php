<?php   //delete inc 

session_start();

$con = mysqli_connect('localhost', 'root', '');
mysqli_select_db($con, 'attack_apparel');



//$select = "select order_id from order_list";
//$result = mysqli_query($con, $select);
//$newOrder = mysqli_num_rows($result);
//$insert = "insert into order_list values('$newOrder','total price','A','')";
//mysqli_query($con, $insert);
?>
