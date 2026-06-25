<?php
include "db.php";

$result = $conn->query("SELECT * FROM cart ORDER BY id DESC");

if(isset($_POST['place_order']))
{
    $conn->query("DELETE FROM cart");

    echo "<script>
    alert('Order Placed Successfully!');
    window.location='index.php';
    </script>";
    exit;
}

<!DOCTYPE html>
<html>
<head>
<title>Order Success</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5 text-center">

<div class="card p-5">

<h1 class="text-success">
✅ Order Placed Successfully
</h1>

<h3 class="mt-3">
Order ID: <?= $order_id ?>
</h3>

<a href="products.php"
class="btn btn-primary mt-4">
Continue Shopping
</a>

</div>

</div>

</body>
</html>