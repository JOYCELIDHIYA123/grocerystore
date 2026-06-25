<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Fresh Fruits</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f8f9fa;
    font-family:Arial;
}

.card{
    border:none;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-6px);
}

.card img{
    height:220px;
    object-fit:cover;
}

.price{
    color:green;
    font-weight:bold;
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

<h1 class="text-center mb-5">Fresh Fruits</h1>

<div class="row g-4">
<!-- 1 Apple -->
<div class="col-md-4">
<div class="card">
<img src="img/apple.jpg" class="w-100">
<div class="p-3">
<h4>Apple</h4>
<p class="price">₹150 / kg</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Apple', 150, 'fruits')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Apple',150, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

<!-- 2 Banana -->
<div class="col-md-4">
<div class="card">
<img src="img/banana.jpg" class="w-100">
<div class="p-3">
<h4>Banana</h4>
<p class="price">₹60 / dozen</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Banana', 60, 'fruits')" class="btn btn-success w-100">
  Add To Cart
    </button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Banana',60, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

<!-- 3 Orange -->
<div class="col-md-4">
<div class="card">
<img src="img/orange.jpg" class="w-100">
<div class="p-3">
<h4>Orange</h4>
<p class="price">₹120 / kg</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Orange', 120, 'fruits')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Orange',120, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

<!-- 4 Grapes -->
<div class="col-md-4">
<div class="card">
<img src="img/grapes.jpg" class="w-100">
<div class="p-3">
<h4>Grapes</h4>
<p class="price">₹90 / kg</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Grapes', 90, 'fruits')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Grapes',90, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

<!-- 5 Mango -->
<div class="col-md-4">
<div class="card">
<img src="img/mango.jpg" class="w-100">
<div class="p-3">
<h4>Mango</h4>
<p class="price">₹180 / kg</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Mango', 180, 'fruits')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Mango',180, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

<!-- 6 Pineapple -->
<div class="col-md-4">
<div class="card">
<img src="img/pineapple.jpg" class="w-100">
<div class="p-3">
<h4>Pineapple</h4>
<p class="price">₹80 / piece</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Pineapple', 80, 'fruits')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Pineapple',80, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

<!-- 7 Watermelon -->
<div class="col-md-4">
<div class="card">
<img src="img/watermelon.jpg" class="w-100">
<div class="p-3">
<h4>Watermelon</h4>
<p class="price">₹40 / kg</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Watermelon', 40, 'fruits')" class="btn btn-success w-100">
  Add To Cart
    </button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Watermelon',40, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

<!-- 8 Papaya -->
<div class="col-md-4">
<div class="card">
<img src="img/papaya.jpg" class="w-100">
<div class="p-3">
<h4>Papaya</h4>
<p class="price">₹50 / kg</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Papaya', 50, 'fruits')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Papaya',50, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

<!-- 9 Pomegranate -->
<div class="col-md-4">
<div class="card">
<img src="img/pomegranate.jpg" class="w-100">
<div class="p-3">
<h4>Pomegranate</h4>
<p class="price">₹140 / kg</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Pomegranate', 140, 'fruits')" class="btn btn-success w-100">
  Add To Cart
    </button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Pomegranate',140, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

<!-- 10 Strawberry -->
<div class="col-md-4">
<div class="card">
<img src="img/strawberry.jpg" class="w-100">
<div class="p-3">
<h4>Strawberry</h4>
<p class="price">₹200 / box</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Strawberry', 200, 'fruits')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Strawberry',200, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

<!-- 11 Guava -->
<div class="col-md-4">
<div class="card">
<img src="img/guava.jpg" class="w-100">
<div class="p-3">
<h4>Guava</h4>
<p class="price">₹70 / kg</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Guava', 70, 'fruits')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Guava',70, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

<!-- 12 Kiwi -->
<div class="col-md-4">
<div class="card">
<img src="img/kiwi.jpg" class="w-100">
<div class="p-3">
<h4>Kiwi</h4>
<p class="price">₹250 / kg</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Kiwi', 250, 'fruits')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Kiwi',250, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

<!-- 13 cherry -->
<div class="col-md-4">
<div class="card">
<img src="img/cherry.jpg" class="w-100">
<div class="p-3">
<h4>Cherry</h4>
<p class="price">₹110 / kg</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Cherry', 110, 'fruits')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Cherry',110, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

<!-- 14 Peach -->
<div class="col-md-4">
<div class="card">
<img src="img/peach.jpg" class="w-100">
<div class="p-3">
<h4>Peach</h4>
<p class="price">₹160 / kg</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Peach', 160, 'fruits')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Peach',160, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

<!-- 15 jackfruit -->
<div class="col-md-4">
<div class="card">
<img src="img/jackfruit.jpg" class="w-100">
<div class="p-3">
<h4>Jackfruit</h4>
<p class="price">₹30 / piece</p>
<input type="number" class="form-control mb-2" value="1" min="1">
<button onclick="addToCart('Jackfruit', 30, 'fruits')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Jackfruit',30, 'fruits')">
  Add To Wishlist
</button>

</div>
</div>
</div>

</div>


</div>
<script>

let cart = JSON.parse(localStorage.getItem("cart")) || [];
let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

// ADD TO CART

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

// ADD TO WISHLIST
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

// UPDATE COUNTS
function updateCounts(){

    let cartEl = document.getElementById("cartCount");
    let wishEl = document.getElementById("wishlistCount");

    if(cartEl){
        cartEl.innerText = cart.length;
    }

    if(wishEl){
        wishEl.innerText = wishlist.length;
    }
}

document.addEventListener("DOMContentLoaded", updateCounts);

</script>
</body>
</html>