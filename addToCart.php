<?php
session_start();
require 'database/connectdb.php';
require 'check_authen.php';

$pid = $_GET['pid'] ?? '';
$uid = $_SESSION['userID'];

$sql_check_if_exists = $conn->prepare("SELECT 1 FROM CART WHERE productID = ? AND userID = ?");
$sql_check_if_exists->bind_param("ii", $pid, $uid);
$sql_check_if_exists->execute();
$res = $sql_check_if_exists->get_result();

if($res->num_rows > 0){
    $sql_update_quantity = $conn->prepare("UPDATE CART SET quantity = quantity + 1 WHERE productID = ? AND userID = ?");
    $sql_update_quantity->bind_param("ii", $pid, $uid);
    $sql_update_quantity->execute();
} else {
    $quant = 1;
    $sql_insert_new_item = $conn->prepare("INSERT CART(userID, productID, quantity) VALUES (?, ?, ?)");
    $sql_insert_new_item->bind_param("iii", $uid, $pid, $quant);
    $sql_insert_new_item->execute();
}
header('Location: index.php');
?>