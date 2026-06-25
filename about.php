<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">

  <meta name="viewport"
  content="width=device-width, initial-scale=1.0">

  <title>About Us</title>

  <!-- Bootstrap -->

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
  rel="stylesheet">

  <!-- Bootstrap Icons -->

  <link rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>

    body{
        font-family: Arial, sans-serif;
        background:#f8f9fa;
      
    }
    .navbar{
    position:sticky;
    top:0;
    z-index:1000;
}
.nav-link{
    color:#fff !important;
    position:relative;
    padding:8px 14px !important;
}

.nav-link::after{
    content:'';
    position:absolute;
    left:50%;
    bottom:0;
    width:0;
    height:3px;
    background:#fff;
    border-radius:10px;
    transition:.3s;
    transform:translateX(-50%);
}

.nav-link:hover::after{
    width:70%;
}

.active-menu{
    color:#fff !important;
    font-weight:700;
}

.active-menu::after{
    width:70%;
}
    .about-section{
        padding:80px 0;
    }

    .about-img{
        width:100%;
        border-radius:15px;
        box-shadow:0 5px 15px rgba(0,0,0,0.1);
    }

    .icon-box{
        background:white;
        padding:25px;
        border-radius:15px;
        text-align:center;
        box-shadow:0 5px 15px rgba(0,0,0,0.1);
        transition:0.3s;
    }

    .icon-box:hover{
        transform:translateY(-5px);
    }

    .icon-box i{
        font-size:40px;
        color:green;
        margin-bottom:15px;
    }

  </style>

</head>

<body>
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
<div class="container">

    <a class="navbar-brand fw-bold" href="#">
        Grocery Shop
    </a>

    <button class="navbar-toggler" type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

        <ul class="navbar-nav me-auto">

            <li class="nav-item">
                <a class="nav-link <?= ($currentPage=='index.php') ? 'active-menu' : '' ?>" href="index.php">
                    Home
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= ($currentPage=='products.php') ? 'active-menu' : '' ?>" href="products.php">
                    Shop
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= ($currentPage=='about.php') ? 'active-menu' : '' ?>" href="about.php">
                    About
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= ($currentPage=='service.php') ? 'active-menu' : '' ?>" href="service.php">
                    Services
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= ($currentPage=='contact.php') ? 'active-menu' : '' ?>" href="contact.php">
                    Contact
                </a>
            </li>

        </ul>

        <div class="d-flex align-items-center gap-3">

            <a href="wishlist.php" class="text-white">
                <i class="bi bi-heart fs-5"></i>
            </a>

            <a href="cart.php" class="text-white">
                <i class="bi bi-cart fs-5"></i>
            </a>

            <a href="profile.php" class="text-white">
                <i class="bi bi-person-circle fs-4"></i>
            </a>

        </div>

    </div>

</div>
</nav>
<!-- ABOUT SECTION START -->

<section class="about-section">

<div class="container">

<div class="row align-items-center">

  <!-- IMAGE -->

  <div class="col-md-6 mb-4">

    <img
    src="https://images.unsplash.com/photo-1542838132-92c53300491e"
    class="about-img">

  </div>

  <!-- CONTENT -->

  <div class="col-md-6">

    <h1 class="fw-bold mb-4">
      About Our Grocery Store
    </h1>

    <p class="text-muted">

      Welcome to our online grocery shopping store.
      We provide fresh vegetables, fruits,
      dairy products, snacks and daily essentials
      at affordable prices.

    </p>

    <p class="text-muted">

      Our mission is to deliver high-quality
      grocery products quickly and safely
      to customers.

    </p>

    <button class="btn btn-success px-4 mt-3"
onclick="goToProducts()">
  Shop Now
</button>

  </div>


  </div>

</div>

<!-- FEATURES -->

<div class="row mt-5 g-4">

  <div class="col-md-4">

    <div class="icon-box">

      <i class="bi bi-truck"></i>

      <h4>Fast Delivery</h4>

      <p>
        Quick and safe grocery delivery service.
      </p>

    </div>

  </div>

  <div class="col-md-4">

    <div class="icon-box">

      <i class="bi bi-basket"></i>

      <h4>Fresh Products</h4>

      <p>
        100% fresh vegetables and fruits.
      </p>

    </div>

  </div>

  <div class="col-md-4">

    <div class="icon-box">

      <i class="bi bi-shield-check"></i>

      <h4>Secure Payment</h4>

      <p>
        Safe and trusted payment methods.
      </p>

    </div>

  </div>

</div>

</div>

</section>

<!-- ABOUT SECTION END -->
<script>
function goToProducts() {
    window.location.href = "products.php";
}
</script>
</body>
</html>