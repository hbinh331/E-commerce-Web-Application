<?php
    function countCart(){
        global $conn;
        $uid = $_SESSION["userID"];
        $stmt = $conn->prepare("SELECT COUNT(productID) AS cnt FROM CART WHERE userID = ?");
        $stmt->bind_param("i", $uid);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if($res->num_rows == 0){
            return 0;
        }
        $fetched = $res->fetch_assoc();
        return $fetched['cnt'];
    }
?>