<?php
include "db.php";

$result = $conn->query("SELECT * FROM wishlist ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Wishlist</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>

/* PAGE BACKGROUND */
body{
    font-family: Arial, sans-serif;
    background: #f4fff7; /* soft white-green */
    margin:0;
    padding:0;
}

/* MAIN CONTAINER */
.container{
    max-width:900px;
    margin:auto;
    padding:20px;
}

/* TITLE */
h2{
    text-align:center;
    color:#198754;
    font-weight:bold;
    margin-bottom:25px;
}

/* TOP BUTTON AREA */
.top-btns{
    display:flex;
    justify-content:center;
    gap:15px;
    margin-bottom:25px;
    flex-wrap:wrap;
}

/* COMMON BUTTON STYLE */
.btn{
    padding:10px 18px;
    border:none;
    border-radius:25px;
    cursor:pointer;
    font-size:15px;
    transition:0.3s;
    text-decoration:none;
    display:inline-block;
}

/* GREEN BUTTON */
.btn-cart{
    background:#198754;
    color:#fff;
}

.btn-cart:hover{
    background:#146c43;
    transform:scale(1.05);
}

/* BLUE BUTTON */
.btn-view{
    background:#ffffff;
    color:#198754;
    border:2px solid #198754;
}

.btn-view:hover{
    background:#198754;
    color:#fff;
    transform:scale(1.05);
}

/* ITEM CARD */
.item{
    background:#fff;
    padding:15px 20px;
    margin-bottom:15px;
    border-radius:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.06);
    transition:0.3s;
    border-left:5px solid #198754;
}

.item:hover{
    transform:translateY(-4px);
    box-shadow:0 10px 20px rgba(0,0,0,0.12);
}

/* PRODUCT NAME */
.item b{
    color:#333;
    font-size:16px;
}

/* PRICE */
.price{
    color:#198754;
    font-weight:bold;
}

/* REMOVE BUTTON */
.btn-remove{
    background:#dc3545;
    color:#fff;
    padding:8px 15px;
    border:none;
    border-radius:20px;
    cursor:pointer;
}

.btn-remove:hover{
    background:#b02a37;
}

/* EMPTY WISHLIST */
.empty{
    text-align:center;
    padding:40px;
    background:#fff;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
    color:#dc3545;
    font-size:18px;
}

/* FLOAT ANIMATION */
.item{
    animation: fadeUp 0.4s ease-in-out;
}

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
          <a class="nav-link" href="cart.php">
            Cart 
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="checkout.php">
            Checkout 
          </a>
        </li>
 
      </ul>

    </div>

  </div>
</nav>
<div class="container">

<h2>❤️ My Wishlist</h2>

<!-- TOP BUTTONS -->
<div class="top-btns">

    <!-- ADD ALL TO CART -->
    <button class="btn btn-cart" onclick="moveWishlistToCart()">
        🛒 Add All To Cart
    </button>

    <!-- GO TO CART PAGE -->
    <a href="cart.php" class="btn btn-view">
        🛒 Go To Cart Page
    </a>

</div>

<?php while($row = $result->fetch_assoc()) { ?>

<div class="item">
    
    <div>
        <b><?= $row['product_name'] ?></b><br>
        <span class="price">₹<?= $row['price'] ?></span>
    </div>

    <a href="remove_wishlist.php?id=<?= $row['id'] ?>"
       class="btn-remove"
         onclick="return confirm('Are you sure you want to remove this item from wishlist?')">
          Remove
    </a>

</div>

<?php } ?>

</div>

<script>

function moveWishlistToCart(){

fetch("move_wishlist_to_cart.php")
.then(res => res.text())
.then(data => {
    alert(data);
    location.reload();
});

}

</script>

</body>
</html>