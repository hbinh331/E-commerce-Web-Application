<?php
session_start();
require '../database/connectdb.php';

$name = $_POST['name'];
$price = $_POST['price'];
$description = $_POST['description'];
$stock = $_POST['stock'];

$sql = "INSERT INTO PRODUCTS (name, price, description, stock) VALUES ('$name', '$price', '$description', '$stock')";
$conn->query($sql);

header('Location: product-management.php');
die();
?>