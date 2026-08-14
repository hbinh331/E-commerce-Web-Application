<?php
session_start();

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: index.php");
    die();
}

$uid = $_SESSION['userID'];
$ordCnt = $_SESSION['ordCnt'];
require 'database/connectdb.php';
require 'countCart.php';
require 'getCartInfo.php';

$ordCnt += 1;
$_SESSION['ordCnt'] = $ordCnt;
$sql_updatedb_count = "UPDATE USERS SET orderCount = orderCount + 1 WHERE userID = '$uid'";
$conn->query($sql_updatedb_count);

$oid = $uid.'-'.$ordCnt;
$sql_create_order = "INSERT INTO ORDERS(orderID, userID, value, status) VALUES ('$oid','$uid', $totalPrice, 'Ordered')";
$conn->query($sql_create_order);

for($i = 0; $i < countCart(); $i++){
    $pid = $product[$i][0];
    $quant = $product[$i][2];
    $price = $product[$i][3];
    $sql_insert_orderitems = "INSERT INTO ORDERITEMS(productID, orderID, quantity, price) VALUES ('$pid', '$oid', $quant, $price)";
    $conn->query($sql_insert_orderitems);
}

$sql_clear_cart = "DELETE FROM CART WHERE userID = '$uid'";
$conn->query($sql_clear_cart);
$_SESSION['ordNotify'] = 'Order submitted successfully';
header('Location: cart.php');
?>