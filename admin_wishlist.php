<?php
include "db.php";

$result = $conn->query("SELECT * FROM wishlist ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Wishlist</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.dashboard{
    max-width:1100px;
    margin:auto;
    padding:40px 20px;
}

.card-box{
    background:#fff;
    border-radius:20px;
    padding:25px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.heading{
    text-align:center;
    color:#dc3545;
    font-weight:bold;
    margin-bottom:25px;
}

.table{
    border-radius:10px;
    overflow:hidden;
}

.btn-back{
    padding:10px 25px;
    border-radius:30px;
}

</style>

</head>
<body>

<div class="dashboard">

<div class="card-box">

<h2 class="heading">
❤️ Admin Wishlist Items
</h2>

<div class="table-responsive">

<table class="table table-bordered table-hover text-center align-middle">

<thead class="table-danger">

<tr>
<th>ID</th>
<th>Product</th>
<th>Price</th>
<th>Category</th>
<th>Date</th>
</tr>

</thead>

<tbody>

<?php

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['product_name'] ?></td>

<td>₹<?= $row['price'] ?></td>

<td><?= $row['category'] ?></td>

<td><?= $row['created_at'] ?></td>

</tr>

<?php
}

}else{
?>

<tr>
<td colspan="5">
No Wishlist Items Found ❤️
</td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

<div class="text-center mt-4">

<a href="admin.php" class="btn btn-dark btn-back">
← Back To Admin Dashboard
</a>

</div>

</div>

</div>

</body>
</html>