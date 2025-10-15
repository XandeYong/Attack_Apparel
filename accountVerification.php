<?php

session_start();

if (!isset($_SESSION['acc'])) {
    $_SESSION['acc'] = FALSE;
    
    $con = mysqli_connect('localhost', 'root', '');
    mysqli_select_db($con, 'attack_apparel');
    
    //SET GUEST ACCOUNT
    $select = "select account_id from account";
    $result = mysqli_query($con, $select);
    $newID = mysqli_num_rows($result);
    $insert = "insert into account values('G$newID','Guest#$newID',NULL,'G')";
    mysqli_query($con, $insert);


    //SET GUEST CART
    $select2 = "select order_id from order_list";
    $result2 = mysqli_query($con, $select2);
    $newOrder = mysqli_num_rows($result2);
    $insert2 = "insert into order_list(total_price, order_status, address, account_id) values('0','A', NULL,'G$newID')";
    mysqli_query($con, $insert2);

    
    //SET GUEST SESSION
    $select3 = "select * from account where account_id = 'G$newID'";
    $result3 = mysqli_query($con, $select3);
    
    $data = mysqli_fetch_assoc($result3);
    $_SESSION['id'] = $data['account_id'];
    $_SESSION['username'] = $data['name'];
    $_SESSION['authority'] = $data['privilege'];
}
header('location: home.php');
?>