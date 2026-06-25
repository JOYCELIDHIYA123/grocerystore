<?php
include "db.php";

$result = $conn->query("SELECT * FROM cart ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>🧑‍💼 Admin Dashboard</h2>
<div class="mb-4">

    <a href="admin.php" class="btn btn-primary">
        📦 Orders
    </a>

    <a href="admin_cart.php" class="btn btn-success">
        🛒 Cart Items
    </a>

    <a href="admin_wishlist.php" class="btn btn-danger">
        ❤️ Wishlist Items
    </a>

</div>
    <table class="table table-bordered mt-3">
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Category</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['product_name'] ?></td>
            <td>₹<?= $row['price'] ?></td>
            <td><?= $row['qty'] ?></td>
            <td><?= $row['category'] ?></td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>