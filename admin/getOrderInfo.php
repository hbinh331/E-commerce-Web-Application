<?php
if($_SESSION['role'] != 'admin'){
    header('Location: index.php');
    die();
}
$sql = "SELECT orderID, o.userID, value, status, address 
        FROM ORDERS o 
        JOIN USERS u 
        ON o.userID = u.userID";
$res = $conn->query($sql);
$cnt = $res->num_rows;
?>