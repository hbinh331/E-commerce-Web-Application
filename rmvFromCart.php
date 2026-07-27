<?php
session_start();
require 'database/connectdb.php';
require 'check_authen.php';

$pid = $_GET['pid'];
$uid = $_SESSION['userID'];
$sql_check_if_exists = "SELECT quantity FROM CART WHERE productID = '$pid' AND userID = '$uid'";
$res = $conn->query($sql_check_if_exists);
if($res->num_rows > 0){
    $fetched = $res->fetch_assoc();
    $quantity = $fetched['quantity'];
    if($quantity == 1){
        $conn->query("DELETE FROM CART WHERE productID = '$pid' AND userID = '$uid'");
    } else {
        $conn->query("UPDATE CART SET quantity = quantity - 1 WHERE productID = '$pid' AND userID = '$uid'");
    }
} else {}
header('Location: cart.php');
?>