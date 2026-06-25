<?php

include "db.php";

$result = $conn->query("SELECT * FROM cart ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Cart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>

<body>


<div class="container py-5">

<h2>🛒 Admin Cart Items</h2>

<table class="table table-striped">

<tr>
<th>ID</th>
<th>Product</th>
<th>Price</th>
<th>Category</th>
<th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['product_name'] ?></td>
<td>₹<?= $row['price'] ?></td>
<td><?= $row['category'] ?></td>
<td><?= $row['created_at'] ?></td>
</tr>

<?php } ?>

</table>
<div class="text-center mt-4">
    <a href="admin.php" class="btn btn-dark">
        ← Back To Admin Dashboard
    </a>
</div>
</div>

</body>
</html>