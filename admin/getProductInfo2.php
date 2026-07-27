<?php
if($_SESSION['role'] != 'admin'){
    header('Location: index.php');
    die();
}
$sql = "SELECT productID, name, price, description, stock
        FROM PRODUCTS";
$res = $conn->query($sql);
$cnt = $res->num_rows;
?>