<?php

include "db.php";

$name = $_POST['name'];
$price = $_POST['price'];
$category = $_POST['category'];

$sql = "INSERT INTO cart(product_name,price,category)
VALUES('$name','$price','$category')";

if($conn->query($sql)){
    echo "Added To Cart 🛒";
}else{
    echo $conn->error;
}

?>