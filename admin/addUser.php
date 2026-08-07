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
        <title>Add new user</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="../style/style.css" rel="stylesheet">
    </head>
    <body>
        <div id="header">
            <?php
            require 'headerAdmin.php';
            if(isset($_SESSION['errMsg'])){
                echo '<script>window.alert("'. $_SESSION['errMsg'] . '");</script>';
                unset($_SESSION['errMsg']);
            }
            ?>
        </div>
        <div style="display: flex; justify-content: center; align-items: center; height: 100vh;">
            <div class="border border-2 p-3 shadow-lg rounded-2 text-center" style="width: 350px" >
            <form method="post" action="addUserOnSubmit.php">
                <br>
                <h3 class="text-center">Add a new user</h3>
                <br>
                <div class="mb-3">
                <!-- <input type="text" class="form-control border-2 rounded-2" placeholder="Your name" name="name"> -->
                <input type="text" class="form-control" id="validationCustom01" name="name" placeholder="Name" required>
                <div class="valid-feedback">
                    Looks good!
                </div>
                </div>
                <div class="mb-3">
                    <!-- <input type="password" class="form-control border-2 rounded-2" placeholder="Password" name="password"> -->
                    <input type="text" class="form-control" id="validationCustom01" name="address" placeholder="Address" required>
                <div class="valid-feedback">
                    Looks good!
                </div>
                </div>
                <div class="mb-3">
                    <!-- <input type="text" class="form-control border-2 rounded-2" placeholder="Username" name="username"> -->
                    <input type="text" class="form-control" id="validationCustom01" name="username" placeholder="Username" required>
                <div class="valid-feedback">
                    Looks good!
                </div>
                </div>
                <div class="mb-3">
                    <!-- <input type="password" class="form-control border-2 rounded-2" placeholder="Password" name="password"> -->
                    <input type="text" class="form-control" id="validationCustom01" name="password" placeholder="Password" required>
                <div class="valid-feedback">
                    Looks good!
                </div>
                </div>
                <button class="btn btn-warning mb-2" type="submit">Add</button>
            </form>
            </div>
        </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>