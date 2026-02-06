<?php

if(empty($_REQUEST['name']) || empty($_REQUEST['price'])|| empty($_REQUEST['category'])){
    
     header('location:products.php');
     exit;
         

}
$product = $_REQUEST['name'];
$price = $_REQUEST['price'];
$category = $_REQUEST['category'];

$conn = mysqli_connect('localhost','root','root','products');

if(!$conn){
    die('connection failed');
}

$query =  "INSERT INTO products_data (category_id, name, price,categories) 
          VALUES ('$category', '$product', '$price')";

if(mysqli_query($conn,$query)){
    header('location:products.php');
}else{
    echo 'sorry! try again';
}   

?>