<?php 
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
    session_start();
    require '../database/connectdb.php';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: addUser.php');
        die();
    }
    
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $input_pwd = $_POST['password'] ?? '';
    $address = trim($_POST['address'] ?? '');

    if($username === '' || $input_pwd === ''){
        $_SESSION['errMsg'] = 'Username or password cannot be empty';
        header('Location: addUser.php');
        die();
    }

    if(strpos($username,' ') !== false){
        $_SESSION['errMsg'] = 'Username cannot contain space';
        header('Location: addUser.php');
        die();
    }

    $sql_check_duplicate = $conn->prepare("SELECT userID FROM USERS WHERE username=?");
    $sql_check_duplicate->bind_param("s", $username);
    $sql_check_duplicate->execute();
    $res = $sql_check_duplicate->get_result();

    if ($res->num_rows > 0) {
        $_SESSION['errMsg'] = 'Username already existed';
        header('Location: addUser.php');
        die();
    } else {
        $hashed_pwd = password_hash($input_pwd, PASSWORD_DEFAULT);
        $role = 'visitor';
        $orderCount = 0;
        $sql_reg_user = $conn->prepare("INSERT INTO USERS(name, role, orderCount, address, username, password) VALUES (?, ?, ?, ?, ?, ?)");
        $sql_reg_user->bind_param("ssdsss", $name, $role, $orderCount, $address, $username, $hashed_pwd);
        $sql_reg_user->execute();
        header('Location: user-management.php');
        die();
    }
?>

