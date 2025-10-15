<?php

session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "attack_apparel";

$orderID = $_POST['orderID'];
$status = $_POST['status'];


try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = "UPDATE order_list SET order_status = ? WHERE order_id = ?;";
    $params = array($status, $orderID);
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    
} catch (Exception $ex) {
    echo "Error: " . $ex->getMessage();
}
?>