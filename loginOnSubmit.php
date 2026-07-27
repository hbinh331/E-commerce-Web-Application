<?php
    require 'database/connectdb.php';
    session_start();
    if ($_SERVER['REQUEST_METHOD'] != 'POST'){
        header("Location: login.php");
        die();
    }
    $username = $_POST["username"];
    $password = $_POST["password"];
    
    $sql = "SELECT role, userID, name, orderCount FROM USERS WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);
    $fetched = $result->fetch_assoc();

    if($result->num_rows == 0) {
        $_SESSION['errMsg'] = 'Incorrect username or password';
        header("Location: login.php");
        die();
    } else {
        $role = $fetched['role'];
    }

    if ($role == "admin") {
        $_SESSION['role'] = 'admin';
        $_SESSION['userID'] = $fetched['userID'];
        $_SESSION['nameqx'] = $fetched['name'];
        $_SESSION['ordCnt'] = $fetched['orderCount'];
        header("Location: admin.php");
        die();
    } else {
        $_SESSION['role'] = 'visitor';
        $_SESSION['userID'] = $fetched['userID'];
        $_SESSION['nameqx'] = $fetched['name'];
        $_SESSION['ordCnt'] = $fetched['orderCount'];
        header("Location: index.php");
        die();
    }
?>