<?php
session_start();
if($_SESSION['role'] != 'admin'){
    header('Location: index.php');
    die();
}
require '../database/connectdb.php';
$uid = $_GET['uid'];

if(!empty(trim($_POST['name']))){
    $name = $_POST['name'];
    $conn->query("UPDATE USERS SET name = '$name' WHERE userID = $uid");
} 
if(!empty(trim($_POST['address']))){
    $adrr = $_POST['address'];
    $conn->query("UPDATE USERS SET address = '$adrr' WHERE userID = $uid");
}

$_SESSION['msg'] = "Update successfully!";
header('Location: user-management.php');
die();
?>