<?php
    function countCart(){
        global $conn;
        $uid = $_SESSION["userID"];
        $res = $conn->query("SELECT COUNT(productID) AS cnt FROM CART WHERE userID = '$uid'");
        if($res->num_rows == 0){
            return 0;
        }
        $fetched = $res->fetch_assoc();
        return $fetched['cnt'];
    }
?>