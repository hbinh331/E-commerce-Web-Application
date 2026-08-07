<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if($_SESSION['role'] != 'admin'){
    header('Location: index.php');
    die();
}
require '../database/connectdb.php';
require '../countCart.php';
require '../getProductInfo.php';
require 'getOrderInfo.php';
$name = $_SESSION['nameqx'];
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Order management</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="../style/style.css" rel="stylesheet">
    </head>
    <body>
        <div id="header">
            <?php
            require 'headerAdmin.php';
            ?>
        </div>
        <h1 class="display-5 m-3 text-center">Order management</h1>
        <div class="container text-center">
            <div class="row mt-5">
                <table class="table shadow">
                    <thead>
                        <tr>
                            <th scope="col">Order ID</th>
                            <th scope="col">User ID</th>
                            <th scope="col">Value</th>
                            <th scope="col">Status</th>
                            <th scope="col">Shipping address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        for($i = 0; $i < $cnt; $i++){
                            $fetched = $res->fetch_assoc();
                            $orderID = htmlspecialchars($fetched['orderID']);
                            $userID = htmlspecialchars($fetched['userID']);
                            $value = htmlspecialchars($fetched['value']);
                            $status = htmlspecialchars($fetched['status']);
                            $addr = htmlspecialchars($fetched['address']);
                            echo "<tr>";
                                echo "<th scope='row'>$orderID</th>";
                                echo "<td>$userID</td>";
                                echo "<td>$value</td>";
                                echo "<td>$status</td>";
                                echo "<td>$addr</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div> 
        </div> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>