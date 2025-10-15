<?php

session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "attack_apparel";

$goodsID = $_POST['goodsID'];
$process = $_POST['process'];
if ($process == 1) {
    $gName = $_POST['goodsName'];
    $gStock = $_POST['goodsStock'];
    $gPrice = $_POST['goodsPrice'];
    $gDesc = $_POST['goodsDesc'];
}

if ($process == 1) {        //Update Goods
    try {

        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "update goods set name = ?, stock = ?, price = ?, description = ? where goods_id = ?";
        $params = array($gName, $gStock, $gPrice, $gDesc, $goodsID);
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
    } catch (Exception $ex) {
        echo "Error: " . $ex->getMessage();
    }
    
} else if ($process == 2) {   //Hide Goods
    
    try {

        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "UPDATE goods SET status = 'H' where goods_id = ?";
        $params = array($goodsID);
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
    } catch (Exception $ex) {
        echo "Error: " . $ex->getMessage();
    }
}
?>
