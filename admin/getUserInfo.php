<?php
if($_SESSION['role'] != 'admin'){
    header('Location: index.php');
    die();
}
$sql = "SELECT userID, name, role, orderCount, address 
        FROM USERS WHERE role <> 'admin'";
$res = $conn->query($sql);
$cnt = $res->num_rows;
?>