<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Food Items</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  background:#f8f9fa;
}
.card{
  border:none;
  border-radius:15px;
  box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
.price{
  color:green;
  font-weight:bold;
}
.card img{
  height:220px;
  object-fit:cover;
}
</style>
</head>

<body>
<!-- TOP NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
  <div class="container">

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
          <a class="nav-link" href="products.php">
            Products 🛒
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="wishlist.php">
            Wishlist ❤️
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="cart.php">
            Cart 🛒
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="checkout.php">
            Checkout 💳
          </a>
        </li>
 
      </ul>

    </div>

  </div>
</nav>
<div class="container py-5">

<h2 class="text-center mb-5">All Food Items</h2>

<div class="row g-4">

<!-- Rice -->
<div class="col-md-4">
  <div class="card p-3">
    <img src="img/rice.jpg" class="w-100">
    <h4>Rice</h4>
    <p class="price">₹60 / kg</p>
    <input type="number" class="form-control mb-2" value="1">
    <select class="form-select mb-2">
      <option>Ponni</option>
      <option>Basmati</option>
      <option>Organic</option>
    </select>
    <button onclick="addToCart('Rice', 60, 'food')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Rice',60, 'food')">
  Add To Wishlist
</button>

  </div>
</div>

<!-- Dal -->
<div class="col-md-4">
  <div class="card p-3">
    <img src="img/dhal.jpg" class="w-100">
    <h4>Dhal</h4>
    <p class="price">₹80 / kg</p>
    <input type="number" class="form-control mb-2" value="1">
    <select class="form-select mb-2">
      <option>Toor Dhal</option>
      <option>Moong Dhal</option>
      <option>Organic</option>
    </select>
    <button onclick="addToCart('Dhal', 80, 'food')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Dhal',80, 'food')">
  Add To Wishlist
</button>

  </div>
</div>

<!-- Wheat -->
<div class="col-md-4">
  <div class="card p-3">
    <img src="img/wheatflour.jpg" class="w-100">
    <h4>Wheat Flour</h4>
    <p class="price">₹40 / kg</p>
    <input type="number" class="form-control mb-2" value="1">
    <select class="form-select mb-2">
      <option>Aashirvaad</option>
      <option>Pillsbury</option>
      <option>Organic</option>
    </select>
    <button onclick="addToCart('Wheat Flour', 40, 'food')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Wheat Flour',40, 'food')">
  Add To Wishlist
</button>

  </div>
</div>

<!-- Sugar -->
<div class="col-md-4">
  <div class="card p-3">
    <img src="img/sugar.jpg" class="w-100">
    <h4>Sugar</h4>
    <p class="price">₹45 / kg</p>
    <input type="number" class="form-control mb-2" value="1">
    <select class="form-select mb-2">
      <option>Tata Sugar</option>
      <option>Dhampur</option>
      <option>Organic</option>
    </select>
    <button onclick="addToCart('Sugar', 45, 'food')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Sugar',45, 'food')">
  Add To Wishlist
</button>

  </div>
</div>

<!-- Salt -->
<div class="col-md-4">
  <div class="card p-3">
    <img src="img/salt.jpg" class="w-100">
    <h4>Salt</h4>
    <p class="price">₹20 / kg</p>
<input type="number" class="form-control mb-2" value="1" min="1">
    <select class="form-select mb-2">
      <option>Tata Salt</option>
      <option>Aashirvaad</option>
    </select>
    <button onclick="addToCart('Salt', 20, 'food')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Salt',20, 'food')">
  Add To Wishlist
</button>

  </div>
</div>

<!-- Oil -->
<div class="col-md-4">
  <div class="card p-3">
    <img src="img/cookingoil.jpg" class="w-100">
    <h4>Cooking Oil</h4>
    <p class="price">₹120 / litre</p>
    <input type="number" class="form-control mb-2" value="1" min="1">
    <select class="form-select mb-2">
      <option>Fortune</option>
      <option>Saffola</option>
      <option>Gold Winner</option>
    </select>
    <button onclick="addToCart('Cooking Oil', 120, 'food')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Cooking Oil',120, 'food')">
  Add To Wishlist
</button>

  </div>
</div>

<!-- Spices -->
<div class="col-md-4">
  <div class="card p-3">
    <img src="img/spices.jpg" class="w-100">
   <h4>Masala & Spices</h4>
    <p class="price">₹150 / kg</p>
    <input type="number" class="form-control mb-2" value="1" min="1">
    <select class="form-select mb-2">
      <option>Sakthi</option>
      <option>Aachi</option>
      <option>Everest</option>
      <option>MDH</option>
    </select>
      <button onclick="addToCart('Masala & Spices', 150, 'food')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Masala & Spices',150, 'food')">
  Add To Wishlist
</button>

  </div>
</div>

</div> <!-- row end -->



</div>
<script>
// GET CART FROM STORAGE
let cart = JSON.parse(localStorage.getItem("cart")) || [];
let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

// ADD TO CART FUNCTION
function addToCart(name, price, category){

    fetch("add_cart.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "name="+name+"&price="+price+"&qty=1&category="+category
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
    });

}

// ADD TO WISHLIST FUNCTION
function addToWishlist(name, price, category){

    fetch("add_wishlist.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "name="+name+"&price="+price+"&category="+category
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
    });

}
// UPDATE CART COUNT (if you have navbar badge)
function updateCart(){
    let el = document.getElementById("cartCount");
    if(el){
        el.innerText = cart.length;
    }
}

// UPDATE WISHLIST COUNT
function updateWishlist(){
    let el = document.getElementById("wishlistCount");
    if(el){
        el.innerText = wishlist.length;
    }
}

// RUN ON PAGE LOAD
document.addEventListener("DOMContentLoaded", function() {
    updateCart();
    updateWishlist();
});
</script>
</body>
</html>