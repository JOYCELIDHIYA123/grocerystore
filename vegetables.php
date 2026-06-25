<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Vegetables</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f8f9fa;
}

.card{
    border:none;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.card img{
    height:250px;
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
<div class="row g-4">

<h2 class="text-center mb-5">vegetables</h2>
<div class="col-md-4">
<div class="card">

<img src="img/tomato.jpg"
class="w-100">

<div class="p-3">

<h4>Tomato</h4>

<p class="price">₹40 / kg</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">
<button class="btn btn-success w-100"
onclick="addToCart('Tomato',40,'vegetables')">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
  onclick="addToWishlist('Fresh Tomato',50  ,'vegetables')">
Add To Wishlist
</button>
</div>
</div>
</div>

<!-- 2 -->

<div class="col-md-4">
<div class="card">

<img src="img/carrot.jpg" class="w-100">

<div class="p-3">
 <h4>Carrot</h4>

<p class="price">₹60 / kg</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<button class="btn btn-success w-100"
onclick="addToCart('Carrot', 60, 'vegetables')">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fresh Carrot',60,'vegetables')">
Add To Wishlist
</button>
</div>
</div>
</div>

<!-- 3 -->

<div class="col-md-4">
<div class="card">

<img src="img/broccoli.jpg"class="w-100">

<div class="p-3">

<h4>Broccoli</h4>

<p class="price">₹90 / kg</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<button class="btn btn-success w-100"
onclick="addToCart('Broccoli', 90, 'vegetables')">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fresh Broccoli',90,'vegetables')">
Add To Wishlist
</button>
</div>
</div>
</div>

<!-- 4 -->

<div class="col-md-4">
<div class="card">

<img src="img/ladiesfinger.jpg"class="w-100">


<div class="p-3">

<h4>ladies finger</h4>

<p class="price">₹35 / kg</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<button class="btn btn-success w-100"
onclick="addToCart('ladies finger', 35, 'vegetables')">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fresh Ladies Finger',35,'vegetables')">
Add To Wishlist
</button>
</div>
</div>
</div>

<!-- 5 -->

<div class="col-md-4">
<div class="card">

<img src="img/beetroot.jpg" class="w-100">

<div class="p-3">

<h4>beetroot</h4>

<p class="price">₹45 / kg</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<button class="btn btn-success w-100"
onclick="addToCart('beetroot', 45, 'vegetables')">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fresh Beetroot',45,'vegetables')">
Add To Wishlist
</button>
</div>
</div>
</div>

<!-- 6 -->

<div class="col-md-4">
<div class="card">

<img src="img/cabbage.jpg" class="w-100">

<div class="p-3">

<h4>Cabbage</h4>

<p class="price">₹50 / kg</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<button class="btn btn-success w-100"
onclick="addToCart('Cabbage', 50, 'vegetables')">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fresh Cabbage',50,'vegetables')">
Add To Wishlist
</button>
</div>
</div>
</div>

<!-- 7 -->

<div class="col-md-4">
<div class="card">

<img src="img/spinach.jpg"
class="w-100">

<div class="p-3">

<h4>Spinach</h4>

<p class="price">₹30 / bunch</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<button class="btn btn-success w-100"
onclick="addToCart('Spinach', 30, 'vegetables')">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fresh Spinach',30,'vegetables')">
Add To Wishlist
</button>
</div>
</div>
</div>

<!-- 8 -->

<div class="col-md-4">
<div class="card">

<img src="img/cauliflower.jpg"
class="w-100">

<div class="p-3">

<h4>Cauliflower</h4>

<p class="price">₹70 / kg</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<button class="btn btn-success w-100"
onclick="addToCart('Cauliflower', 70, 'vegetables')">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fresh Cauliflower',70,'vegetables')">
Add To Wishlist
</button>
</div>
</div>
</div>

<!-- 9 -->

<div class="col-md-4">
<div class="card">

<img src="img/pumpkin.jpg"
class="w-100">

<div class="p-3">

<h4>pumpkin</h4>

<p class="price">₹80 / kg</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<button class="btn btn-success w-100"
onclick="addToCart('pumpkin', 80, 'vegetables')">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fresh Pumpkin',80,'vegetables')">
Add To Wishlist
</button>
</div>
</div>
</div>

<!-- 10 -->

<div class="col-md-4">
<div class="card">

<img src="img/onion.jpg"
class="w-100">

<div class="p-3">

<h4>Onion</h4>

<p class="price">₹100 / kg</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<button class="btn btn-success w-100"
onclick="addToCart('  Onion', 100, 'vegetables')">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fresh Onion',100,'vegetables')">
Add To Wishlist
</button>
</div>
</div>
</div>

<!-- 11 -->

<div class="col-md-4">
<div class="card">

<img src="img/brinjal.jpg"
class="w-100">

<div class="p-3">

<h4>Brinjal</h4>

<p class="price">₹55 / kg</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<button class="btn btn-success w-100"
onclick="addToCart('Brinjal', 55, 'vegetables')">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fresh Brinjal',55,'vegetables')">
Add To Wishlist
</button>
</div>
</div>
</div>

<!-- 12 -->

<div class="col-md-4">
<div class="card">
<img src="img/bottle gourd.jpg"
class="w-100">

<div class="p-3">

<h4>bottle gourd</h4>

<p class="price">₹120 / kg</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">
<button class="btn btn-success w-100"
onclick="addToCart('bottle gourd', 120, 'vegetables')">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fresh Bottle Gourd',120,'vegetables')">
Add To Wishlist
</button>
</div>
</div>
</div>

<!-- 13 -->

<div class="col-md-4">
<div class="card">

<img src="img/cucumber.jpg"
class="w-100">

<div class="p-3">

<h4>Cucumber</h4>

<p class="price">₹40 / kg</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">
<button class="btn btn-success w-100"
onclick="addToCart('Cucumber', 40, 'vegetables')">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fresh Cucumber',40,'vegetables')">
Add To Wishlist
</button>
</div>
</div>
</div>

<!-- 14 -->

<div class="col-md-4">
<div class="card">

<img src="img/drumstick.jpg"
class="w-100">

<div class="p-3">

<h4>drumstick</h4>

<p class="price">₹35 / kg</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">
<button class="btn btn-success w-100"
onclick="addToCart('drumstick', 35, 'vegetables')">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fresh Drumstick',35,'vegetables')">
Add To Wishlist
</button>
</div>
</div>
</div>

<!-- 15 -->

<div class="col-md-4">
<div class="card">

<img src="img/potato.jpg"
class="w-100">

<div class="p-3">

<h4>potato</h4>

<p class="price">₹65 / kg</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<button class="btn btn-success w-100"
onclick="addToCart('potato', 65, 'vegetables')">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
  onclick="addToWishlist('Fresh Potato',65,'vegetables')">
Add To wishlist
</button>


</div>
</div>

</div>

</div>



</div>
<script>

// CART
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// WISHLIST
let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

// ADD TO CART
function addToCart(name, price, category){

    fetch("add_cart.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `name=${name}&price=${price}&category=${category}`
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
            "Content-Type":"application/x-www-form-urlencoded"
        },
        body: `name=${name}&price=${price}&category=${category}`
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
    });
}

// UPDATE CART COUNT
function updateCart(){

    let el = document.getElementById("cartCount");

    if(el){
        el.innerText = cart.length;
    }
}

document.addEventListener("DOMContentLoaded", updateCart);

</script>
</body>
</html>