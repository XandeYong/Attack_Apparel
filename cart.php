<?php

session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "attack_apparel";

$accountID = $_SESSION['id'];
$goodsID = $_POST['goodsID'];
$process = $_POST['process'];
$num = 1;


if ($process == 1) {   //add to cart && increase quantity
    try {

        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT order_id from order_list where account_id = ? AND order_status = 'A'";
        $stmt = $conn->prepare($sql);
        $stmt->execute(array($accountID));
        $dataOL = $stmt->fetch(PDO::FETCH_ASSOC);


        $sql = "SELECT * from order_detail where goods_id=? AND order_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute(array($goodsID, $dataOL["order_id"]));
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data['goods_id'] == $goodsID && $data['quantity'] < 99) {
            $sql = "update order_detail set quantity = quantity + ? where goods_id = ? AND order_id = ?";
            $params = array($num, $goodsID, $dataOL["order_id"]);
        } else {
            $sql = "INSERT INTO order_detail (order_id, goods_id, quantity) values(?, ?, ?)";
            $params = array($dataOL["order_id"], $goodsID, $num);
        }
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->rowCount();
    } catch (Exception $ex) {
        echo "Error: " . $ex->getMessage();
    }

    if ($rows) {

        $response = array(
            'row' => $rows,
            'errno' => 0,
            'errmsg' => 'success',
            'data' => true,
            'productid1' => $goodsID
        );
    } else {
        $response = array(
            'row' => $rows,
            'errno' => 1,
            'errmsg' => 'failed',
            'data' => false,
        );
    }
    echo json_encode($response);
    
} else if ($process == 2) {   //minus
    
    try {

        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        //find my order
        $sql = "SELECT order_id from order_list where account_id = ? AND order_status = 'A'";
        $stmt = $conn->prepare($sql);
        $stmt->execute(array($accountID));
        $dataOL = $stmt->fetch(PDO::FETCH_ASSOC);

        //minus if > 0
        $sql = "SELECT * from order_detail where goods_id=? AND order_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute(array($goodsID, $dataOL["order_id"]));
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data['goods_id'] == $goodsID && $data['quantity'] > 1) {
            $sql = "update order_detail set quantity = quantity - ? where goods_id = ? AND order_id = ?";
            $params = array($num, $goodsID, $dataOL["order_id"]);
        } 
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->rowCount();
    } catch (Exception $ex) {
        echo "Error: " . $ex->getMessage();
    }
    
    if ($rows) {

        $response = array(
            'row' => $rows,
            'errno' => 0,
            'errmsg' => 'success',
            'data' => true,
            'productid1' => $goodsID
        );
    } else {
        $response = array(
            'row' => $rows,
            'errno' => 1,
            'errmsg' => 'failed',
            'data' => false,
        );
    }
} else if ($process == 3) {  //delete
    try {

        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        //find my order
        $sql = "SELECT order_id from order_list where account_id = ? AND order_status = 'A'";
        $stmt = $conn->prepare($sql);
        $stmt->execute(array($accountID));
        $dataOL = $stmt->fetch(PDO::FETCH_ASSOC);

        //delete
        $sql = "SELECT * from order_detail where goods_id=? AND order_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute(array($goodsID, $dataOL["order_id"]));
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data['goods_id'] == $goodsID) {
            $sql = "DELETE FROM order_detail WHERE goods_id = ? AND order_id = ?";
            $params = array($goodsID, $dataOL["order_id"]);
        } 
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->rowCount();
    } catch (Exception $ex) {
        echo "Error: " . $ex->getMessage();
    }
    if ($rows) {

        $response = array(
            'row' => $rows,
            'errno' => 0,
            'errmsg' => 'success',
            'data' => true,
            'productid1' => $goodsID
        );
    } else {
        $response = array(
            'row' => $rows,
            'errno' => 1,
            'errmsg' => 'failed',
            'data' => false,
        );
    }
}
?>