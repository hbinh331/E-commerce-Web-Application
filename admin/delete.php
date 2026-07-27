<?php
session_start();
require '../database/connectdb.php';
if($_SESSION['role'] != 'admin'){
    header('Location: ../index.php');
    die();
}

if($_GET['target'] == 'user'){
    $uid = $_GET['uid'];
    $sql = "DELETE FROM USERS WHERE userID = '$uid'";
    $conn->query($sql);

    header('Location: user-management.php');
    die();
}
if($_GET['target'] == 'product'){
    $pid = $_GET['pid'];
    $sql = "DELETE FROM PRODUCTS WHERE productID = '$pid'";
    $conn->query($sql);
    header('Location: product-management.php');
    die();
}
?>
