<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require 'database/connectdb.php';
require 'countCart.php';
require 'getProductInfo.php';
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>My shop</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="style/style.css" rel="stylesheet">
    </head>
    <body class="normalpage">
        <div id="header">
            <?php
            if(!isset($_SESSION['userID'])){
                require 'header.php';
            } else {
                require 'header2.php';
            }
            ?>
        </div>
        <div class="p-5 mb-3 introbox">
            <div class="container py-5">
                <h1 class="display-5 fw-bold">We sell books</h1>
                <p class="col-md-8 fs-4">Vẻy gud books (See below)</p>
                <?php if(!isset($_SESSION['userID'])): ?>
                    <a class="btn btn-secondary btn-lg" type="button" href="login.php">Start shopping</a>
                <?php else: ?>
                    <a class="btn btn-secondary btn-lg" type="button" href="index.php">Start shopping</a>
                <?php endif ?>
            </div>
        </div>
        <div class="container text-center py-5">
            <!-- <div class="row"> -->
                <?php
                for($i = 0; $i < $cnt; $i++){
                    $pid = $productsList[$i][0];
                    $pname = $productsList[$i][1];
                    $pprice = $productsList[$i][2];
                    $pdes = $productsList[$i][3];

                    if($i % 4 == 0){
                        if($i != 0) echo "</div>";
                        echo "<div class='row'>";
                    }
                    echo "<div class='col mb-5'>
                            <div class='card h-100' style='width: 16rem;'>
                                <img src='/images/brand.jpg' class='card-img-top'>
                                <div class='card-body d-flex flex-column'>";
                        echo "<h5 class='card-title'>$pname</h5>";
                        echo "<p class='card-text'>$pdes</p>";
                        echo "<p class='card-text fw-bold'>Price: $pprice VND</p>";
                        if(!isset($_SESSION['userID'])) {
                            echo "<a href='login.php' class='btn btn-primary'>Login to buy</a>";
                        } else { 
                            echo "<a href='addToCart.php?pid=$pid' class='btn btn-primary mt-auto'>Add to cart</a>";
                        }
                        echo "</div></div></div>";
                }
                echo "</div>";
                ?>
        </div>
    </body>
</html>