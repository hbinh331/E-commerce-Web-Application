<?php
$uid = $_SESSION['userID'];
$sql = $conn->prepare("SELECT C.productID, name, quantity, price 
        FROM CART C
        JOIN PRODUCTS P ON P.productID = C.productID
        WHERE userID = ?");
$sql->bind_param("i", $uid);
$sql->execute();
$res = $sql->get_result();
$i = 0;
$product = array(array());
$totalPrice = 0;
while($i < countCart()){
    $fetched = $res->fetch_assoc();
    $product[$i][0] = htmlspecialchars($fetched['productID']);
    $product[$i][1] = htmlspecialchars($fetched['name']);
    $product[$i][2] = htmlspecialchars($fetched['quantity']);
    $product[$i][3] = htmlspecialchars($fetched['price']);
    $totalPrice += $product[$i][2] * $product[$i][3];
    $i++;
}
?>