<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require 'check_authen.php';
require 'database/connectdb.php';
require 'countCart.php';
require 'getCartInfo.php';
$uid = $_SESSION['userID'];
$stmt = $conn->prepare("SELECT name, address, username FROM USERS WHERE userID = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

$username = htmlspecialchars($user['username']);
$name = htmlspecialchars($user['name']);
$address = htmlspecialchars($user['address']);
if (isset($_SESSION["msg"])){
        echo '<script>window.alert("'. $_SESSION["msg"] .'");</script>';
        unset($_SESSION["msg"]);
}
$res = $conn->query("SELECT avatar FROM USERS WHERE userID='$uid'");
$avatar = $res->fetch_assoc()["avatar"];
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
            <div class="row justify-content-center">
                <div class="col"></div>
                <div class="col-md-8">
                    <form method="post" action="changeProfileOnSubmit.php" enctype="multipart/form-data" class="card p-4 shadow-sm">
                        <div class="row align-items-center mb-4">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <img src="<?php echo htmlspecialchars($avatar) ?>" alt="Avatar" class="rounded-circle"
                                    style="width: 150px; height: 150px; object-fit: cover;">
                                    <div>
                                        <label for="avatarInput" class="form-label btn btn-sm btn-outline-secondary mt-2">Change avatar</label>
                                        <input class="d-none" type="file" name="avatar" id="avatarInput" accept="image/*" onchange="previewImage(this)">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="floatingInput1" name="name" value='<?php echo "$name" ?>'>
                                    <label for="floatingInput">Name</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="floatingInput2" name="address" value='<?php echo "$address" ?>'>
                                    <label for="floatingInput">Address</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="floatingInput3" name="username" value='<?php echo "$username" ?>' disabled>
                                    <label for="floatingInput">Username</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control" id="floatingPassword" name="password">
                                    <label for="floatingPassword">Password</label>
                                </div>
                            </div>
                        </div>  
                        <div>
                            <button class="btn btn-warning" type="submit" name="submit">Update profile</button>
                        </div>
                    </form>
                </div>
                <div class="col"></div>
            </div>
        </div>  
        <script>
            function previewImage(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        document.querySelector('img[alt="Avatar"]').src = e.target.result;
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }
        </script>
    </body>
</html>


