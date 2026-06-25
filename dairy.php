<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dairy Products</title>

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
    transform:translateY(-5px);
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

<h1 class="text-center mb-5">
Fresh Dairy Products
</h1>

<div class="row g-4">

<!-- 1 Milk -->
<div class="col-md-4">
<div class="card p-3">

<img src="img/milk.jpg" class="w-100">

<h4 class="mt-3">Milk</h4>

<p class="price">₹30 / litre</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Aavin</option>
<option>Heritage</option>
<option>Amul</option>
</select>

<button onclick="addToCart('Milk', 30, 'dairy')" class="btn btn-success w-100">
  Add To Cart
</button>

<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Milk',30, 'dairy')">
  Add To Wishlist
</button>

</div>
</div>

<!-- 2 Curd -->
<div class="col-md-4">
<div class="card p-3">

<img src="img/yogurt.jpg" class="w-100">

<h4 class="mt-3">Yogurt</h4>

<p class="price">₹40 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Aavin</option>
<option>Milky Mist</option>
<option>Amul</option>
</select>

<button onclick="addToCart('Yogurt', 40, 'dairy')" class="btn btn-success w-100">
Add To Cart
</button>

<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Yogurt',40, 'dairy')">
  Add To Wishlist
</button>

</div>
</div>

<!-- 3 Butter -->
<div class="col-md-4">
<div class="card p-3">

<img src="img/butter.jpg" class="w-100">

<h4 class="mt-3">Butter</h4>

<p class="price">₹55 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Amul</option>
<option>Britannia</option>
<option>Milky Mist</option>
</select>

<button onclick="addToCart('Butter', 55, 'dairy')" class="btn btn-success w-100">
Add To Cart
</button>

<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Butter',55, 'dairy')">
  Add To Wishlist
</button>

</div>
</div>

<!-- 4 Cheese -->
<div class="col-md-4">
<div class="card p-3">

<img src="img/cheese.jpg" class="w-100">

<h4 class="mt-3">Cheese</h4>

<p class="price">₹120 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Amul</option>
<option>Britannia</option>
<option>Go Cheese</option>
</select>

<button onclick="addToCart('Cheese', 120, 'dairy')" class="btn btn-success w-100">
Add To Cart
</button>

<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Cheese',120, 'dairy')">
  Add To Wishlist
</button>


</div>
</div>

<!-- 5 Paneer -->
<div class="col-md-4">
<div class="card p-3">

<img src="img/paneer.jpg" class="w-100">

<h4 class="mt-3">Paneer</h4>

<p class="price">₹90 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Milky Mist</option>
<option>Amul</option>
<option>Aavin</option>
</select>

<button onclick="addToCart('Paneer', 90, 'dairy')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Paneer',90, 'dairy')">
  Add To Wishlist
</button>

</div>
</div>

<!-- 6 Ice Cream -->
<div class="col-md-4">
<div class="card p-3">

<img src="img/ice cream.jpg" class="w-100">

<h4 class="mt-3">Ice Cream</h4>

<p class="price">₹80 / box</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Arun</option>
<option>Amul</option>
<option>Kwality Walls</option>
</select>

<button onclick="addToCart('Ice Cream', 80, 'dairy')" class="btn btn-success w-100">
Add To Cart
</button>

<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Ice Cream',80, 'dairy')">
  Add To Wishlist
</button>



</div>
</div>

<!-- 7 Ghee -->
<div class="col-md-4">
<div class="card p-3">

<img src="img/ghee.jpg" class="w-100">

<h4 class="mt-3">Ghee</h4>

<p class="price">₹250 / litre</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>A2 Ghee</option>
<option>Amul</option>
<option>GRB</option>
</select>

<button onclick="addToCart('Ghee', 250, 'dairy')" class="btn btn-success w-100">
Add To Cart
</button>

<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Ghee',250, 'dairy')">
  Add To Wishlist
</button>

</div>
</div>
      

<!-- 8 Cream -->
<div class="col-md-4">
<div class="card p-3">

<img src="img/fresh cream.jpg" class="w-100">

<h4 class="mt-3">Fresh Cream</h4>

<p class="price">₹70 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Amul</option>
<option>Milky Mist</option>
<option>Heritage</option>
</select>

<button onclick="addToCart('Fresh Cream', 70, 'dairy')" class="btn btn-success w-100">
Add To Cart
</button>

<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fresh Cream',70, 'dairy')">
  Add To Wishlist
</button>

</div>
</div>



<!-- 10 Curd -->
<div class="col-md-4">
<div class="card p-3">

<img src="img/curd.jpg" class="w-100">

<h4 class="mt-3">Curd</h4>

<p class="price">₹60 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Milky Mist</option>
<option>Amul</option>
<option>Heritage</option>
</select>

<button onclick="addToCart('Curd', 60, 'dairy')" class="btn btn-success w-100">
Add To Cart
</button>

<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Curd',60, 'dairy')">
  Add To Wishlist
</button>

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