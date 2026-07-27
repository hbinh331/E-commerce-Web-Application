<?php 
    require 'database/connectdb.php';
    session_start();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: register.php');
        die();
    }
    
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $address = $_POST['address'];

    $sql_check_duplicate = "SELECT username FROM USERS WHERE username='$username'";
    $res = $conn->query($sql_check_duplicate);

    if ($res->num_rows > 0) {
        $_SESSION['errMsg'] = 'Username already existed';
        header('Location: register.php');
        die();
    } else {
        $sql_reg_user = "INSERT INTO USERS(name, role, orderCount, address, username, password) VALUES ('$name', 'visitor', 0, '$address', '$username', '$password')";
        $conn->query($sql_reg_user);
        header('Location: login.php');
        die();
    }
?>