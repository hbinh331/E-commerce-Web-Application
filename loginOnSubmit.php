<?php
    require 'database/connectdb.php';
    session_start();
    if ($_SERVER['REQUEST_METHOD'] != 'POST'){
        header("Location: login.php");
        die();
    }
    $username = trim($_POST["username"] ?? '');
    $input_pwd = $_POST["password"] ?? '';
    
    if($username === '' || $input_pwd === ''){
        $_SESSION['errMsg'] = 'Username or password cannot be empty';
        header('Location: login.php');
        die();
    }
    $sql_get_pwd = $conn->prepare("SELECT role, userID, name, orderCount, password FROM USERS WHERE username = ?");
    $sql_get_pwd->bind_param("s", $username);
    $sql_get_pwd->execute();

    $sql_get_pwd_res = $sql_get_pwd->get_result();
    $info = $sql_get_pwd_res->fetch_assoc();    

    if(!isset($info) || !password_verify($input_pwd, $info["password"])){
        $_SESSION['errMsg'] = 'Incorrect username or password';
        header("Location: login.php");
        die();
    } 

    $role = $info["role"];
    $_SESSION['userID'] = $info['userID'];
    $_SESSION['nameqx'] = $info['name'];
    $_SESSION['ordCnt'] = $info['orderCount'];
    
    if ($role == "admin") {
        $_SESSION['role'] = 'admin';
        header("Location: admin.php");
        die();
    } else {
        $_SESSION['role'] = 'visitor';
        header("Location: index.php");
        die();
    }
?>