<?php
include "db.php";

$total = 0;

$result = $conn->query("SELECT * FROM cart");

if($result){
    while($row = $result->fetch_assoc()){
        $total += $row['price'];
    }
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>

/* PAGE BACKGROUND */
body{
    font-family: Arial, sans-serif;
    background: #f4fff7;
    margin:0;
    padding:0;
}

/* CENTER CONTAINER */
.container{
    max-width:600px;
}

/* CARD STYLE */
.card{
    border:none;
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    padding:30px;
    background:#fff;
    animation: fadeUp 0.4s ease-in-out;
}

/* TITLE */
h2{
    color:#198754;
    font-weight:bold;
    text-align:center;
    margin-bottom:20px;
}

/* TOTAL BOX */
h4{
    text-align:center;
    background:#e9f8ef;
    padding:12px;
    border-radius:12px;
    color:#198754;
    font-weight:bold;
    margin-bottom:25px;
}

/* LABEL */
label{
    font-weight:600;
    color:#333;
    margin-bottom:5px;
}

/* INPUTS */
.form-control,
.form-select{
    border-radius:12px;
    padding:10px;
    border:1px solid #ccc;
    transition:0.3s;
}

.form-control:focus,
.form-select:focus{
    border-color:#198754;
    box-shadow:0 0 0 0.2rem rgba(25,135,84,0.15);
}

/* BUTTON */
.btn-success{
    width:100%;
    padding:12px;
    border-radius:25px;
    font-size:16px;
    font-weight:bold;
    background:#198754;
    border:none;
    transition:0.3s;
}

.btn-success:hover{
    background:#146c43;
    transform:scale(1.02);
}

/* ANIMATION */
@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* MOBILE */
@media(max-width:576px){
    .card{
        padding:20px;
    }
}

</style>
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<body>
<!-- TOP NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
  <div class="container-fluid">

    <a class="navbar-brand fw-bold" href="products.php">
        Grocery Store
    </a>

    <button class="navbar-toggler" type="button"
      data-bs-toggle="collapse"
      data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav ms-auto">

 <li class="nav-item">
          <a class="nav-link" href="index.php">
            Home
          </a>
        </li>
      
  <li class="nav-item">
          <a class="nav-link" href="products.php">
            Products 
          </a>
        </li>
       
        <li class="nav-item">
          <a class="nav-link" href="wishlist.php">
            Wishlist 
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cart.php">
            Cart 
          </a>
        </li>
      </ul>

    </div>

  </div>
</nav>
<div class="container mt-5">

<div class="card p-4">

<h2>Checkout</h2>

<h4>Total Amount: ₹<?= $total ?></h4>

<form action="place_order.php" method="POST">

<div class="mb-3">
<label>Name</label>
<input type="text" name="name"
class="form-control" required>
</div>

<div class="mb-3">
<label>Address</label>
<textarea name="address"
class="form-control" required></textarea>
</div>

<div class="mb-3">
<label>Payment Method</label>

<select name="payment"
class="form-select">

<option>Cash on Delivery</option>
<option>UPI</option>
<option>Card</option>

</select>

</div>

<button class="btn btn-success">
Place Order
</button>

</form>

</div>

</div>

</body>
</html>