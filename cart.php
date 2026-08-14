<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require 'check_authen.php';
require 'database/connectdb.php';
require 'countCart.php';
require 'getCartInfo.php';
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Cart</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="style/style.css" rel="stylesheet">
    </head>
    <body style="background-color: white;">
        <div id="header">
        <?php 
        require 'header2.php'; 
        if(isset($_SESSION['ordNotify'])){
            echo '<script>window.alert("'. $_SESSION['ordNotify'] .'");</script>';
            unset($_SESSION['ordNotify']);
        }
        ?>
        </div>
        <div class="container text-center">
            <div class="row mt-5">
                <div class="col"></div>
                <div class="col-6">
                    <table class="table shadow">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name of Product</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Price/unit (VND)</th>
                                <th scope="col">Adjust</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            for($i = 0; $i < countCart(); $i++){
                                $pid = htmlspecialchars($product[$i][0]);
                                $pname = htmlspecialchars($product[$i][1]);
                                $quant = htmlspecialchars($product[$i][2]);
                                $price = htmlspecialchars($product[$i][3]);
                                $n = $i+1;
                                echo "<tr>";
                                    echo "<th scope='row'>$n</th>";
                                    echo "<td>$pname</td>";
                                    echo "<td>$quant</td>";
                                    echo "<td>$price</td>";
                                    echo "<td>";
                                        echo "<div class='btn-group' role='group' aria-label='Basic outlined example'>";
                                            echo "<a type='button' class='btn btn-outline-primary' href='rmvFromCart.php?pid=$pid'>-</a>";
                                            echo "<button type='button' class='btn btn-outline-primary'>$quant</button>";
                                            echo "<a type='button' class='btn btn-outline-primary' href='addToCart2.php?pid=$pid'>+</a>";
                                        echo "</div>";
                                    echo "</td>";
                                echo "</tr>";
                            }
                            ?>
                            <tr>
                                <th scope="row"></th>
                                <td></td>
                                <td>Total price:</td>
                                <td><?php echo "$totalPrice VND"; ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col"></div>
                <div>
                    <form action="orderOnSubmit.php" method="POST">
                        <button type="submit" class="btn btn-warning">Submit order</button>
                    </form>
                </div>
            </div> 
        </div> 
    </body>
</html>


