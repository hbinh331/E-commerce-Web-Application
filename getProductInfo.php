<?php
$sql = "SELECT productID, name, price, description FROM PRODUCTS";
$res = $conn->query($sql);

$productsList = array(array());
$i = 0;
while ($fetched =  $res->fetch_assoc()){
    $productsList[$i][0] = $fetched['productID'];
    $productsList[$i][1] = $fetched['name'];
    $productsList[$i][2] = $fetched['price'];
    $productsList[$i][3] = $fetched['description'];
    $i++;
}

$cnt = count($productsList);
?>