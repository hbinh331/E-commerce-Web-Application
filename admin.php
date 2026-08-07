<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if($_SESSION['role'] != 'admin'){
    header('Location: index.php');
    die();
}
require 'database/connectdb.php';
require 'countCart.php';
require 'getProductInfo.php';
$name = $_SESSION['nameqx'];
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin Dashboard</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="style/style.css" rel="stylesheet">
    </head>
    <body class="adminpage">
        <div id="header">
            <?php
            require 'admin/headerAdmin2.php';
            ?>
        </div>
        <div class="p-5 mb-5 introbox">
            <div class="container py-5 text-center">
                <h1 class="display-5">Welcome, <span class="fw-bold"><?php echo "$name"; ?></span>!</h1>
                <p class="col-md-8 fs-4"></p>
            </div>
        </div>
        <div class="row">
            <div class="col"></div>
            <div class="col-sm-2">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">User management</h5>
                        <p class="card-text">Create, update, view, delete users</p>
                        <a href="admin/user-management.php" class="btn btn-primary mt-auto">Continue -></a>
                    </div>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Order management</h5>
                        <p class="card-text">Keep track of all orders</p>
                        <a href="admin/order-management.php" class="btn btn-primary mt-auto">Continue -></a>
                    </div>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Product management</h5>
                        <p class="card-text">Add, update, delete products</p>
                        <a href="admin/product-management.php" class="btn btn-primary mt-auto">Continue -></a>
                    </div>
                </div>
            </div>
            <div class="col"></div>
        </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>