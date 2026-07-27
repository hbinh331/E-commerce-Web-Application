<?php
$uid = $_SESSION['userID'];
$sql = "SELECT C.productID, name, quantity, price 
        FROM CART C
        JOIN PRODUCTS P ON P.productID = C.productID
        WHERE userID = '$uid'";
$res = $conn->query($sql);
$i = 0;
$product = array(array());
$totalPrice = 0;
while($i < countCart()){
    $fetched = $res->fetch_assoc();
    $product[$i][0] = $fetched['productID'];
    $product[$i][1] = $fetched['name'];
    $product[$i][2] = $fetched['quantity'];
    $product[$i][3] = $fetched['price'];
    $totalPrice += $product[$i][2] * $product[$i][3];
    $i++;
}
?>