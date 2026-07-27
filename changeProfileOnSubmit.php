<?php
session_start();
require 'database/connectdb.php';

$uid = $_SESSION['userID'];
if(!empty(trim($_POST['name']))){
    $name = $_POST['name'];
    $conn->query("UPDATE USERS SET name = '$name' WHERE userID = $uid");
} 
if(!empty(trim($_POST['address']))){
    $adrr = $_POST['address'];
    $conn->query("UPDATE USERS SET address = '$adrr' WHERE userID = $uid");
}
if(!empty(trim($_POST['password']))){
    $pwd = $_POST['password'];
    $conn->query("UPDATE USERS SET password = '$pwd' WHERE userID = $uid");
}

$_SESSION['msg'] = "Update successfully!";
header('Location: profile.php');
die();
?>