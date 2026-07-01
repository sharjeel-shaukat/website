<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "ecommerce_website";

$conn = mysqli_connect($host, $user, $password, $database);

if(!$conn){
    die("Database Connection Failed");
}

?>