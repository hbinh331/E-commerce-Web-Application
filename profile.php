<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require 'check_authen.php';
require 'database/connectdb.php';
require 'countCart.php';
require 'getCartInfo.php';
$uid = $_SESSION['userID'];
$res = $conn->query("SELECT username FROM USERS WHERE userID = '$uid'");
$username = $res->fetch_assoc()['username'];
if (isset($_SESSION["msg"])){
        echo '<script>window.alert("'. $_SESSION["msg"] .'");</script>';
        unset($_SESSION["msg"]);
}
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Profile</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="style/style.css" rel="stylesheet">
    </head>
    <body style="background-color: white;">
        <?php 
        require 'header2.php'; 
        ?>
        <div class="container text-center mt-5">
        <div class="row">
            <div class="col"></div>
            <div class="col-4">
                <form method="post" action="changeProfileOnSubmit.php">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="name">
                        <label for="floatingInput">Name</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="address">
                        <label for="floatingInput">Address</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="username" value='<?php echo "$username" ?>' disabled>
                        <label for="floatingInput">Username</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control" id="floatingPassword" name="password">
                        <label for="floatingPassword">Password</label>
                    </div>
                    <button class="btn btn-warning" type="submit">Update profile</button>
                </form>
            </div>
            <div class="col"></div>
        </div>
    </body>
</html>


