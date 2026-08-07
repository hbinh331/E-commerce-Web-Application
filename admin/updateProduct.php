<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if($_SESSION['role'] != 'admin'){
    header('Location: index.php');
    die();
}
require '../database/connectdb.php';
$pid = $_GET['pid'];
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Update product</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="../style/style.css" rel="stylesheet">
    </head>
    <body style="background-color: white;">
        <?php 
        require 'headerAdmin.php'; 
        if(isset($_SESSION['msg'])){
            echo '<script>window.alert("' . $_SESSION['msg'] . '");</script>';
            unset($_SESSION['msg']);
        }
        ?>
        <div class="container text-center mt-5">
        <div class="row">
            <div class="col"></div>
            <div class="col-4">
                <form method="post" action="updateProductOnSubmit.php?pid=<?php echo $pid; ?>">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput1" name="name">
                        <label for="floatingInput">Name</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput2" name="price">
                        <label for="floatingInput">Price</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput3" name="description">
                        <label for="floatingInput">Description</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput4" name="stock">
                        <label for="floatingInput">Stock</label>
                    </div>
                    <button class="btn btn-warning" type="submit">Update product</button>
                </form>
            </div>
            <div class="col"></div>
        </div>
    </body>
</html>


