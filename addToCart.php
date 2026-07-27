<?php
session_start();
require 'database/connectdb.php';
require 'check_authen.php';

$pid = $_GET['pid'];
$uid = $_SESSION['userID'];

$sql_check_if_exists = "SELECT * FROM CART WHERE productID = '$pid' AND userID = '$uid'";
$res = $conn->query($sql_check_if_exists);

if($res->num_rows > 0){
    $sql_update_quantity = "UPDATE CART SET quantity = quantity + 1 WHERE productID = '$pid' AND userID = '$uid'";
    $conn->query($sql_update_quantity);
} else {
    $sql_insert_new_item = "INSERT CART(userID, productID, quantity) VALUES ('$uid', '$pid', '1')";
    $conn->query($sql_insert_new_item);
}
header('Location: index.php');
?>