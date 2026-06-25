<?php
include "db.php";

$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Orders</title>

<style>

body{
    font-family: Arial;
    background:#f4fff7;
    margin:0;
    padding:0;
}

.container{
    max-width:1000px;
    margin:auto;
    padding:30px;
}

h2{
    text-align:center;
    color:#198754;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

th{
    background:#198754;
    color:#fff;
    padding:12px;
    text-align:left;
}

td{
    padding:12px;
    border-bottom:1px solid #eee;
}

tr:hover{
    background:#e9f8ef;
}

.badge{
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    background:#198754;
    color:#fff;
}

.back-btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 18px;
    background:#198754;
    color:#fff;
    text-decoration:none;
    border-radius:25px;
}

.back-btn:hover{
    background:#146c43;
}

</style>

</head>

<body>

<div class="container">

<h2>🧑‍💼 Admin Order Dashboard</h2>

<table>

<tr>
    <th>ID</th>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Address</th>
    <th>Payment</th>
    <th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['order_id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['address'] ?></td>
    <td><?= $row['payment_method'] ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>

<?php } ?>

</table>

<a href="admin.php" class="back-btn">
Back To Admin
</a>

</div>

</body>
</html>