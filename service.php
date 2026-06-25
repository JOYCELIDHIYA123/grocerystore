<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Our Services</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f8;
    font-family:Arial;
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
.service-card{
    background:#fff;
    border-radius:15px;
    padding:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
    height:100%;
}

.service-card:hover{
    transform:translateY(-5px);
}

.icon{
    font-size:40px;
    margin-bottom:10px;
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
<div class="container py-5">

<h1 class="text-center mb-5">🛠️ Our Services</h1>

<div class="row g-4">

<!-- 1 -->
<div class="col-md-4">
<div class="service-card text-center">
<div class="icon">🚚</div>
<h4>Fast Delivery</h4>
<p>We deliver groceries within 24 hours at your doorstep safely and quickly.</p>
</div>
</div>

<!-- 2 -->
<div class="col-md-4">
<div class="service-card text-center">
<div class="icon">💳</div>
<h4>Secure Payment</h4>
<p>Pay using Cash on Delivery, UPI, Debit/Credit card safely.</p>
</div>
</div>

<!-- 3 -->
<div class="col-md-4">
<div class="service-card text-center">
<div class="icon">🛒</div>
<h4>Easy Shopping</h4>
<p>Simple and user-friendly shopping experience with cart & wishlist.</p>
</div>
</div>

<!-- 4 -->
<div class="col-md-4">
<div class="service-card text-center">
<div class="icon">📞</div>
<h4>24/7 Support</h4>
<p>Our support team is always ready to help you anytime.</p>
</div>
</div>

<!-- 5 -->
<div class="col-md-4">
<div class="service-card text-center">
<div class="icon">🎁</div>
<h4>Combo Offers</h4>
<p>Special discounts on family packs and combo offers every week.</p>
</div>
</div>

<!-- 6 -->
<div class="col-md-4">
<div class="service-card text-center">
<div class="icon">🔄</div>
<h4>Easy Returns</h4>
<p>Hassle-free return policy within 7 days for damaged products.</p>
</div>
</div>

</div>





</div>
</div>

</body>
</html>