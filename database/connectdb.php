<?php 
$servername = "localhost";
$username = "root";
$password = "vkhphb108113@";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed");
}
?>