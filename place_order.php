<?php
include "db.php";

$name = $_POST['name'];
$address = $_POST['address'];
$payment = $_POST['payment'];

// Order ID generate
$order_id = "ORD" . rand(10000,99999);

// Save order
$sql = "INSERT INTO orders(order_id,name,address,payment_method)
VALUES('$order_id','$name','$address','$payment')";

if($conn->query($sql)){

    // ✅ Cart Empty
    $conn->query("DELETE FROM cart");

    echo "
    <script>
    alert('Order Placed Successfully!');
    window.location='cart.php';
    </script>
    ";

}else{
    echo "Error: " . $conn->error;
}
?>