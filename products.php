<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">

  <meta name="viewport"
  content="width=device-width, initial-scale=1.0">

  <title>Products Page</title>

  <!-- Bootstrap CSS -->

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
  rel="stylesheet">

  <!-- Bootstrap Icons -->

  <link rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>

    body{
        background:#f8f9fa;
        font-family:Arial, sans-serif;
    }

    /* NAVBAR */

    .navbar{
        background:#198754;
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
    /* SEARCH */

    .search-box{
        max-width:500px;
        margin:auto;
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

    .wishlist{
        position:absolute;
        top:15px;
        right:15px;
        background:white;
        width:40px;
        height:40px;
        border-radius:50%;
        display:flex;
        justify-content:center;
        align-items:center;
        font-size:20px;
        color:red;
        cursor:pointer;
    }

    .price{
        color:green;
        font-weight:bold;
    }
    .pb-5{
      padding-top:20px;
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
<!-- PRODUCTS SECTION -->

<section class="pb-5">

<div class="container">

<div class="row g-4" id="productList">

  <!-- PRODUCT 1 -->

  <div class="col-md-4 product-item">

    <div class="product-card position-relative">

      

      <img
      src="img/fresh vegetables.jpg"
      class="w-100">

      <div class="p-3">

        <h4 class="product-name">
          Fresh vegetables
        </h4>

        

       <a href="vegetables.php"
class="btn btn-success w-100 mt-2">

  View More

</a>
         
      </div>

    </div>

  </div>

  <!-- PRODUCT 2 -->

  <div class="col-md-4 product-item">

    <div class="product-card position-relative">

      
      <img
      src="img/fresh fruits.jpg"
      class="w-100">

      <div class="p-3">

        <h4 class="product-name">
          Fresh Fruits
        </h4>


<a href="fruits.php" class="btn btn-success w-100 mt-2">
  View More 
</a>

      </div>

    </div>

  </div>

  <!-- PRODUCT 3 -->

<div class="col-md-4 product-item">

  <div class="product-card position-relative">

 

    <!-- Product Image -->
    <img src="img/Snacks-Beverages_.jpg" class="w-100">

    <!-- Product Info -->
    <div class="p-3">

      <h4 class="product-name">snacks & Beverages</h4>

    
<a href="snacks.php" class="btn btn-success w-100">
  View More
</a>
    </div>

  </div>

</div>
  <!-- PRODUCT 4 -->

<div class="col-md-4 product-item">

  <div class="product-card position-relative">

    

    <!-- Product Image -->
    <img src="img/dairyproducts.jpg" class="w-100">

    <!-- Product Info -->
    <div class="p-3">

      <h4 class="product-name">Dairy products</h4>

    
<a href="dairy.php" class="btn btn-success w-100">
  View More
</a>
    </div>

  </div>

</div>
<!-- PRODUCT 5 -->
<div class="col-md-4 product-item">

  <div class="product-card position-relative">

   

    <!-- Product Image -->
    <img src="img/packedfood.jpg" class="w-100">

    <!-- Product Info -->
    <div class="p-3">

      <h4 class="product-name">packed food</h4>

    
<a href="packedfoods.php" class="btn btn-success w-100">
  View More
</a>
    </div>

  </div>

</div>
<!-- PRODUCT 6 -->
<div class="col-md-4 product-item">

  <div class="product-card position-relative">


    <!-- Product Image -->
    <img src="img/food items.jpg" class="w-100">

    <!-- Product Info -->
    <div class="p-3">
     <h4 class="product-name">Essential Grocery Items</h4>
      

    <a href="fooditem.php" class="btn btn-success w-100">
  View More
</a>

    </div>

  </div>

</div>
<!-- PRODUCT 5 -->
<div class="col-md-4 product-item">

  <div class="product-card position-relative">

   

    <!-- Product Image -->
<img src="https://images.openai.com/static-rsc-4/CB4aaCiTYAFkn9YGOesUQi6YzIcOtxRArE2uS9qIWNWSkZgnXW7x4XieLCkEF5kaY5nNVhAMHV-0gUzb0nxTuSecT9zcIg_sq6pCILYwKUrGJEdUgkzkA49eXyI8ooVPIABibDGrl1Gk0HvIb3iwU15m4IcJjf0eFgs8wbjRmY1pZ-VGc_Vl5EBZH2biZbQ5?purpose=fullsize" class="w-100">

    <!-- Product Info -->
    <div class="p-3">

      <h4 class="product-name">Household Essentials</h4>

    
<a href="household.php" class="btn btn-success w-100">
  View More
</a>
    </div>

  </div>

</div>
<!-- PRODUCT 5 -->
<div class="col-md-4 product-item">

  <div class="product-card position-relative">

    

    <!-- Product Image -->
<img src="https://images.openai.com/static-rsc-4/8jPS5a8XduX3vlw1BMQzMRipCuLyZ-ePURG8Dv-jToP_8aOc9hUATcAB3cKwqwJIn5PKGa4Qv25lN3k_zT04V6na1rDmCkp7ttUja2xBqLOJZcckJ6mvGFM2sPaIxginPTpTJQcWn_Ve0mAWCXb9Q0-VM3FBX7R0KOoM_5nxdUbHgyEupPJF1kKYDeDCHC32?purpose=fullsize" class="w-100">

    <!-- Product Info -->
    <div class="p-3">

     
      <h4 class="product-name">Personal Care</h4>

    
<a href="personalcare.php" class="btn btn-success w-100">
  View More
</a>
    </div>

  </div>

</div>
<!-- PRODUCT 5 -->
<div class="col-md-4 product-item">

  <div class="product-card position-relative">


    <!-- Product Image -->
<img src="https://images.openai.com/static-rsc-4/y8GDkp7igfE6Vvb05D5WjPUGiH2LiKfGTP-zwH2wITwailqNHZWSOho-7xXJVomYhyDEr0SZXKiBk3KWpOxWSViwpOxSVMAh8k-MHy176q9nLzR5D8MY8Bc5nKJPfF71_nNXZrQASTGSbbeAgsulrktxPhvQzEs6oJgj2g_PlWu50P6jaJLAvP3JGJhOcvtF?purpose=fullsize" class="w-100">

    <!-- Product Info -->
    <div class="p-3">

      <h4 class="product-name">Baby Care</h4>

    
<a href="babycare.php" class="btn btn-success w-100">
  View More
</a>
    </div>

  </div>

</div>
<!-- PRODUCT 5 -->
<div class="col-md-4 product-item">

  <div class="product-card position-relative">

   
    <!-- Product Image -->
<img src="https://images.openai.com/static-rsc-4/OHcv8orNQwcgW4M3smhZXTHUUQYkVCGiDTH5Zw49yAIAyBtOQmHxzNmha1B9hqvwTbchUcVCHn-udfi6CozYfpJXVdeKUC4Tx78K8qTvbN2XRMthBGOUz1r2XVLYSY7VU1gxtDZZImNYVfZ_FbIGCqZ-AaZq3JnlKCncpAmzgH2J8CBejfz4A2i7STARSC-Z?purpose=fullsize" class="w-100">

    <!-- Product Info -->
    <div class="p-3">

      <h4 class="product-name">Stationery</h4>

    
<a href="stationery.php" class="btn btn-success w-100">
  View More
</a>
    </div>

  </div>

</div>
<!-- PRODUCT 5 -->
<div class="col-md-4 product-item">

  <div class="product-card position-relative">

   

    <!-- Product Image -->
<img src="https://images.openai.com/static-rsc-4/ehCSGETWVz-r3VwUXhOvyzzGthlW_lufIvGxtZWFibqx0jUqO_Evm72qh7J7w2uVnRbBLQXA7UoypzjXD3rcwNs9g_tSrzbVaMWTdHqL0d1i9lluuPeycwAM75GM-5X9vwMMLAXBSA5BSXHdIsjvTIiNHPVvHeLCZeyLFRioOqetEUrcELKQvh6j6XuJhwiN?purpose=fullsize" class="w-100">

    <!-- Product Info -->
    <div class="p-3">

      <h4 class="product-name">combo offers</h4>

    
<a href="combooffers.php" class="btn btn-success w-100">
  View More
</a>
    </div>

  </div>

</div>
<!-- PRODUCT 5 -->
<div class="col-md-4 product-item">

  <div class="product-card position-relative">


    <!-- Product Image -->
<img src="https://images.openai.com/static-rsc-4/aYvM0XOFIBmzR_wHHwNZbw5L45Vr5PtcJz2M6Id8QE9dL5LA_SF2-ztugrSmsUZbeUYLgOJlHXbP1EpO1FF6wW5fQrUdqs7-z_uzcV0fVLvhZmd3-HDHM9PnNejDZq_6CNMGdLC2wn0Gx0o83VulMwyS8602L7UWddgK1h882o6u_UALHruwQKLoqV51l5-n?purpose=fullsize" class="w-100">

    <!-- Product Info -->
    <div class="p-3">

      <h4 class="product-name">Kitchen Essentials</h4>

    
<a href="kitchen.php" class="btn btn-success w-100">
  View More
</a>
    </div>

  </div>

</div>
<!-- BACK BUTTON -->
  

</div>
</section>

<!-- FOOTER -->

<footer class="bg-dark text-white text-center py-3">

<p class="mb-0">

  © 2026 Grocery Shop | All Rights Reserved

</p>

</footer>

<!-- BOOTSTRAP JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// Add product
function addToCart(name, price, id){
    let existing = cart.find(item => item.id === id);

    if(existing){
        existing.qty += 1;
    } else {
        cart.push({
            id: id,
            name: name,
            price: price,
            qty: 1
        });
    }

    saveCart();
}

// Save + update UI
function saveCart(){
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartCount();
}

// Update cart badge count
function updateCartCount(){
    let el = document.getElementById("cartCount");
    if(el){
        let totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
        el.innerText = totalQty;
    }
}

// Remove item
function removeFromCart(id){
    cart = cart.filter(item => item.id !== id);
    saveCart();
    location.reload();
}

// Clear cart
function clearCart(){
    cart = [];
    saveCart();
    location.reload();
}

document.addEventListener("DOMContentLoaded", updateCartCount);
</script>
</body>
</html>