<?php
session_start();
if($_SESSION['role'] != 'admin'){
    header('Location: index.php');
    die();
}
require '../database/connectdb.php';
$pid = $_GET['pid'];

if(!empty(trim($_POST['name']))){
    $name = $_POST['name'];
    $conn->query("UPDATE PRODUCTS SET name = '$name' WHERE productID = $pid");
} 
if(!empty(trim($_POST['price']))){
    $price = $_POST['price'];
    if ($price < 0){
        $_SESSION['msg'] = 'Price cannot be negative';
        header("Location: updateProduct.php?pid=$pid");
        die();
    }
    $conn->query("UPDATE PRODUCTS SET price = $price WHERE productID = $pid");
}
if(!empty(trim($_POST['description']))){
    $description = $_POST['description'];
    $conn->query("UPDATE PRODUCTS SET description = '$description' WHERE productID = $pid");
}
if(!empty(trim($_POST['stock']))){
    $stock = (int)$_POST['stock'];
    if ($stock < 0){
        $_SESSION['msg'] = 'Stock cannot be negative';
        header("Location: updateProduct.php?pid=$pid");
        die();
    }
    $conn->query("UPDATE PRODUCTS SET stock = $stock WHERE productID = $pid");
}


$_SESSION['msg'] = "Update successfully!";
header('Location: product-management.php');
die();
?>