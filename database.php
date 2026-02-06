<?php
$conn = mysqli_connect("localhost", "root", "root", "products");

if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>