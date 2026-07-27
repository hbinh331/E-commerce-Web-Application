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
require 'getUserInfo.php';
$name = $_SESSION['nameqx'];
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>User management</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="../style/style.css" rel="stylesheet">
    </head>
    <body>
        <div id="header">
            <?php
            require 'headerAdmin.php';
            ?>
        </div>
        <h1 class="display-5 m-3 text-center">User management</h1>
        <div class="container text-center">
            <div class="row mt-5">
                <table class="table shadow">
                    <thead>
                        <tr>
                            <th scope="col">User ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Role</th>
                            <th scope="col">Order count</th>
                            <th scope="col">Address</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            for($i = 0; $i < $cnt; $i++){
                                $fetched = $res->fetch_assoc();
                                $userID = $fetched['userID'];
                                $name = $fetched['name'];
                                $role = $fetched['role'];
                                $orderCount = $fetched['orderCount'];
                                $addr = $fetched['address'];
                                echo "<tr>";
                                    echo "<th scope='row'>$userID</th>";
                                    echo "<td>$name</td>";
                                    echo "<td>$role</td>";
                                    echo "<td>$orderCount</td>";
                                    echo "<td>$addr</td>";
                                    echo "<td>";
                                        // echo "<div class='btn-group' role='group' aria-label='Basic outlined example'>";
                                            echo "<a type='button' class='btn btn-outline-primary m-1' href='updateUser.php?uid=$userID'>Update</a>";
                                            // echo "<a type='button' class='btn btn-outline-danger' href='deleteUser.php?uid=$userID'>Delete</a>";
                                            echo "<button type='button' class='btn btn-outline-danger' data-bs-toggle='modal' data-bs-target='#staticBackdrop'>
                                                    Delete
                                                </button>
                                                <div class='modal fade' id='staticBackdrop' data-bs-backdrop='static' data-bs-keyboard='false' tabindex='-1' aria-labelledby='staticBackdropLabel' aria-hidden='true'>
                                                    <div class='modal-dialog'>
                                                        <div class='modal-content'>
                                                        <div class='modal-header'>
                                                            <h1 class='modal-title fs-5' id='staticBackdropLabel'>Delete this user?</h1>
                                                            <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
                                                        </div>
                                                        <div class='modal-body'>
                                                            Are du sure
                                                        </div>
                                                        <div class='modal-footer'>
                                                            <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>
                                                            <a type='button' class='btn btn-danger' href='delete.php?uid=$userID&target=user'>Confirm</a>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>";
                                        // echo "</div>";
                                    echo "</td>";
                                echo "</tr>";
                            }
                        ?>
                    </tbody>
                </table>
                <div>
                    <a type="button" class="btn btn-primary" href="addUser.php">+ Add user</a>
                </div>
            </div> 
        </div> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>