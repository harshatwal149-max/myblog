<?php

$category = $_REQUEST['category_name'];
$status = $_REQUEST['status'];

$conn = mysqli_connect('localhost','root','root','products');

if(!$conn){
    die('connection failed');
}

$query = "insert into category (category,status) values('$ProductName',$Price)";

if(mysqli_query($conn,$query)){
    header('location:products.php');
}else{
    echo 'sorry! try again';
}   

?>