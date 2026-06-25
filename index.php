<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">

  <meta name="viewport"
  content="width=device-width, initial-scale=1.0">

  <title>Fresh Grocery Store</title>

  <!-- Bootstrap CSS -->

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
  rel="stylesheet">

  <!-- Bootstrap Icons -->

  <link rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
html, body{
    margin:0;
    padding:0;
    width:100%;
    overflow-x:hidden;
}

.carousel,
.carousel-inner,
.carousel-item{
    margin:0;
    padding:0;
}

footer{
    margin-bottom:0 !important;
}

section:last-of-type{
    margin-bottom:0 !important;
    padding-bottom:0 !important;
}

p{
    margin-bottom:0;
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
    /* SLIDER */

    .carousel-item img{
        height:90vh;
        object-fit:cover;
    }

    .carousel-caption{
        bottom:30%;
    }

    .carousel-caption h1{
        font-size:60px;
        font-weight:bold;
    }

    /* OFFER SECTION */

    .offer-box{
        background:white;
        border-radius:15px;
        padding:25px;
        text-align:center;
        box-shadow:0 5px 15px rgba(0,0,0,0.1);
    }

    /* CATEGORY */

    .category-card{
        background:white;
        border-radius:15px;
        padding:25px;
        text-align:center;
        box-shadow:0 5px 15px rgba(0,0,0,0.1);
        transition:0.3s;
    }

    .category-card:hover{
        transform:translateY(-8px);
    }

    .category-card i{
        font-size:50px;
        color:green;
    }

    /* PRODUCT CARD */

    .product-card{
        background:white;
        border-radius:15px;
        overflow:hidden;
        box-shadow:0 5px 15px rgba(0,0,0,0.1);
        transition:0.3s;
    }

    .product-card:hover{
        transform:translateY(-8px);
    }

    .product-card img{
        height:250px;
        object-fit:cover;
    }
   

 </style>

</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
<!-- SLIDER START -->

<div id="mainSlider"
class="carousel slide"
data-bs-ride="carousel">

<div class="carousel-inner">

  <div class="carousel-item active">

    <img
    src="img/homepage.jpg"
    class="d-block w-100">

    <div class="carousel-caption">

      <h1>Fresh Vegetables</h1>

      <p>
        Healthy and fresh grocery products
      </p>

    </div>

  </div>

  <div class="carousel-item">

    <img
    src="img/homepage2.jpg"
    class="d-block w-100">

    <div class="carousel-caption">

      <h1>Organic Grocery</h1>

      <p>
        Best quality grocery delivered fast
      </p>

    </div>

  </div>

</div>

<button class="carousel-control-prev"
type="button"
data-bs-target="#mainSlider"
data-bs-slide="prev">

<span class="carousel-control-prev-icon"></span>

</button>

<button class="carousel-control-next"
type="button"
data-bs-target="#mainSlider"
data-bs-slide="next">

<span class="carousel-control-next-icon"></span>

</button>

</div>

<!-- SLIDER END -->

<!-- OFFERS SECTION -->

<section class="py-5">

<div class="container">

  <div class="row g-4">

    <div class="col-md-4">

      <div class="offer-box">

        <h3>50% OFF</h3>

        <p>Fresh Vegetables</p>

      </div>

    </div>

    <div class="col-md-4">

      <div class="offer-box">

        <h3>Free Delivery</h3>

        <p>Orders Above ₹500</p>

      </div>

    </div>

    <div class="col-md-4">

      <div class="offer-box">

        <h3>Organic Fruits</h3>

        <p>Healthy & Fresh</p>

      </div>

    </div>

  </div>

</div>

</section>

<!-- CATEGORY SECTION -->

<section class="py-5">

<div class="container">

  <div class="text-center mb-5">

    <h1 class="fw-bold">
      Categories
    </h1>

  </div>

  <div class="row g-4">

    <div class="col-md-3">

      <div class="category-card">

        <i class="bi bi-basket"></i>

        <h4 class="mt-3">
          Vegetables
        </h4>

      </div>

    </div>

    <div class="col-md-3">

      <div class="category-card">
<i class="bi bi-basket"></i> 

        <h4 class="mt-3">
          Fruits
        </h4>

      </div>

    </div>

    <div class="col-md-3">

      <div class="category-card">

        <i class="bi bi-cup-straw"></i>

        <h4 class="mt-3">
          Beverages
        </h4>

      </div>

    </div>

    <div class="col-md-3">

      <div class="category-card">

        <i class="bi bi-egg-fried"></i>

        <h4 class="mt-3">
          Snacks
        </h4>

      </div>

    </div>

  </div>

</div>

</section>

<!-- FEATURED PRODUCTS -->

<section class="py-5">

<div class="container">

  <div class="text-center mb-5">

    <h1 class="fw-bold">
      Featured Products
    </h1>

  </div>

  <div class="row g-4" id="featuredProducts">
    <!-- Products loaded from backend -->
  </div>

</div>

</section>

<footer class="bg-dark text-white text-center py-3 mb-0">
    <p>© 2026 Grocery Shop | All Rights Reserved</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Load featured products
fetch('api_products.php?action=get_featured&limit=3')
    .then(res => res.json())
    .then(data => {
        if (data.success && data.products) {
            let html = '';
            data.products.forEach(product => {
                html += `
                    <div class="col-md-4">
                        <div class="product-card">
                            <img src="${product.image || 'img/product1.jpg'}" class="w-100">
                            <div class="p-3">
                                <h4>${product.name}</h4>
                                <p class="text-muted">₹${product.price}</p>
                                <button class="btn btn-success w-100" onclick="addToCart(${product.id}, '${product.name}', ${product.price})">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            document.getElementById('featuredProducts').innerHTML = html;
        }
    });

// Update cart and wishlist count
function updateCounts() {
    fetch('api_cart.php?action=get_count')
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cartCount').innerText = data.count;
            }
        });

    fetch('api_wishlist.php?action=get_count')
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById('wishlistCount').innerText = data.count;
            }
        });
}

function addToCart(productId, productName, price) {
    let formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', 1);

    fetch('api_cart.php?action=add', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Added to cart!');
            updateCounts();
        } else {
            alert(data.message || 'Please login first');
        }
    });
}

document.addEventListener('DOMContentLoaded', updateCounts);
</script>

</body>
</html>