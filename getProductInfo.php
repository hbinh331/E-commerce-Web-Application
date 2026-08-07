<?php
$sql = "SELECT productID, name, price, description FROM PRODUCTS";
$res = $conn->query($sql);

$productsList = array(array());
$i = 0;
while ($fetched =  $res->fetch_assoc()){
    $productsList[$i][0] = htmlspecialchars($fetched['productID']);
    $productsList[$i][1] = htmlspecialchars($fetched['name']);
    $productsList[$i][2] = htmlspecialchars($fetched['price']);
    $productsList[$i][3] = htmlspecialchars($fetched['description']);
    $i++;
}

$cnt = count($productsList);
?>