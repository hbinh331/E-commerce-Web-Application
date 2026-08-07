<?php
session_start();
require 'database/connectdb.php';

$uid = $_SESSION['userID'];
if(!empty(trim($_POST['name']))){
    $name = $_POST['name'];
    $stmt = $conn->prepare("UPDATE USERS SET name = ? WHERE userID = ?");
    $stmt->bind_param("si", $name, $uid);
    $stmt->execute();
} 

if(!empty(trim($_POST['address']))){
    $adrr = $_POST['address'];
    $stmt = $conn->prepare("UPDATE USERS SET address = ? WHERE userID = ?");
    $stmt->bind_param("si", $adrr, $uid);
    $stmt->execute();
}

if(!empty(trim($_POST['password']))){
    $pwd = $_POST['password'];
    $hashed = password_hash($pwd, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE USERS SET password = ? WHERE userID = ?");
    $stmt->bind_param("si", $hashed, $uid);
    $stmt->execute();
}

$_SESSION["msg"] = "Update successfully!";

if (isset($_FILES["avatar"]) && $_FILES["avatar"]["error"] !== UPLOAD_ERR_NO_FILE) {
    $fileError = $_FILES["avatar"]["error"];

    if ($fileError !== UPLOAD_ERR_OK && $fileError !== UPLOAD_ERR_NO_FILE) {
        $_SESSION["msg"] = "Error in uploading file";
    } else {
        $target_dir = "uploads/";
        $rand = $uid . "_" . uniqid();
        $extension = strtolower(pathinfo($_FILES["avatar"]["name"], PATHINFO_EXTENSION));
        $target_file = $target_dir . $rand . "." . $extension;
        $uploadOk = 1;

        $check = getimagesize($_FILES["avatar"]["tmp_name"]);
        if ($check === false) {
            $_SESSION['msg'] = "Failed. File is not an image";
            $uploadOk = 0;
        }

        if ($extension != "jpg" && $extension != "png" && $extension != "jpeg") {
            $_SESSION['msg'] = "Failed. Only JPG, JPEG, PNG files are allowed.";
            $uploadOk = 0;
        }

        if ($uploadOk == 1) {
            if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file)) {
                $stmt = $conn->prepare("UPDATE USERS SET avatar = ? WHERE userID = ?");
                $stmt->bind_param("si", $target_file, $uid);
                $stmt->execute();
            } else {
                $_SESSION["msg"] = "Fail to move file";
            }
        }
    }
}

header('Location: profile.php');
die();
?>