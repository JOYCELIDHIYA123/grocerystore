
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Kitchen Essentials</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f8f9fa;
    font-family:Arial, sans-serif;
}

/* TITLE */

h1{
    color:#198754;
    font-weight:bold;
}

/* CARD */

.card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    background:#fff;
    transition:0.3s;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 12px 25px rgba(0,0,0,0.15);
}

/* IMAGE */

.card img{
    height:220px;
    object-fit:cover;
}

/* PRODUCT TITLE */

.card h4{
    font-weight:700;
    margin-top:15px;
}

/* PRICE */

.price{
    color:green;
    font-size:18px;
    font-weight:bold;
}

/* INPUT */

.form-control{
    height:45px;
    border-radius:10px;
}

.form-control:focus{
    box-shadow:none;
    border-color:#198754;
}

/* SELECT */

.form-select{
    height:45px;
    border-radius:10px;
}

.form-select:focus{
    box-shadow:none;
    border-color:#198754;
}

/* BUTTON */

.btn-success{
    border:none;
    border-radius:12px;
    padding:10px;
    font-weight:600;
    transition:0.3s;
}

.btn-success:hover{
    background:#146c43;
    transform:scale(1.02);
}

/* BACK BUTTON */

.btn-dark{
    border-radius:12px;
    padding:10px 25px;
    font-weight:600;
}

</style>

</head>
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
<body>

<div class="container py-5">

<h1 class="text-center mb-5">
Kitchen Essentials
</h1>

<div class="row g-4">

<!-- 1 Pressure Cooker -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/-cgDli2b-qbZ3h9S2AehX-g6gAGyH1PjdlE4Bfvo5MDCBDT8wGdXETkym3cZYCXR1E95kVEBHm5aYHqmka4hlWjmgrv_9yOKGLOATmhbQY5lWzN6kO1l2G4VVtQ-b2mdM70Q4CwAsfi59qjgibZvNu6p-cVcw1l6yPUDWbCPMkEkYiKQ05bsMtz6cCNC7PmZ?purpose=fullsize"
class="w-100">

<h4>Pressure Cooker</h4>

<p class="price">
₹2499 / piece
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Prestige</option>
<option>Hawkins</option>
<option>Pigeon</option>
</select>

<button onclick="addToCart('Pressure Cooker', 2499  )" class="btn btn-success w-100">
  Add To Cart
</button>   
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Pressure Cooker',2499)">
  Add To Wishlist
</button>
</div>
</div>

<!-- 2 Frying Pan -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/XkgFWSrv2BHgdorkEd3Oy6a_0w9q20CvVXrFjWBxHeuWHkmWUOGG0xGPGYF2V1PCt4HkKU0MIjPn4KGOu61AG2_cT_RASDfVXSw0Uur0aaSMbPXeRBGBcePldKIuVgAynNJo_CAluQv0l-HhMSyH8Jc9_LoK1jM38vmQ4nNoxCDqooe13VkqgmZQHp2cR5E-?purpose=fullsize"
class="w-100">

<h4>Frying Pan</h4>

<p class="price">
₹899 / piece
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Prestige</option>
<option>Pigeon</option>
<option>Wonderchef</option>
</select>

<button onclick="addToCart('Frying Pan', 899, 'kitchen')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Frying Pan',899, 'kitchen')">
  Add To Wishlist
</button>

</div>
</div>

<!-- 3 Water Bottle -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/xZa9UKHmwXg85K7viSPG2ewsylcHDXR6mWpXTUNMnLeBjEAbI0LS5KC6kdIN8WI3oTrTz9G-pQaS-jyWUlFunMMBBbvc5iRlwentkrp0ANMDTVAgWDx9yBbKWtwz4k0pjPKbzcLHu9kjpiY8LRELi9DHTqPIpjRgw9u3wPiJUZMYp-Ugyaqomwit_izZowJ4?purpose=fullsize"
class="w-100">

<h4>Water Bottle</h4>

<p class="price">
₹299 / piece
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Milton</option>
<option>Cello</option>
<option>Tupperware</option>
</select>

<button onclick="addToCart('Water Bottle', 299, 'kitchen')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Water Bottle',299, 'kitchen')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 4 Storage Container -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/7pniqareKrj3GOASqF0jc54bxA2psJ9LhM6HLLeme7gnGXTjyYybbNpR8zkzrv0pEZJ9Tvy0CU4nyV-ejr9Qhuz_RoF1J6QF146xi5Jqbn3Ycl_28-G55pucQkmt12wFa0as2ttKJmeA_F5KP_xbBni9ippEsg_YeZNm9mwJgU0NbXs2TY7jgqh6xTpOcxxK?purpose=fullsize"
class="w-100">

<h4>Storage Container</h4>

<p class="price">
₹499 / set
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Plastic</option>
<option>Steel</option>
<option>Glass</option>
</select>

<button onclick="addToCart('Storage Container', 499, 'kitchen')"  class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Storage Container',499, 'kitchen')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 5 Kitchen Knife -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/pHTCvi18q0Bi7pZl-Oa7PymOXjb42R8FZw37YLB2CtS5m1PhGh8bWiy96zkG81BA_tZqrrQgr3ePoAZkIr2r3KrLodLd8i9TxErcUVJNCWTo3PXBOZLtAbXI1CKwfyC0enxpNxjX5USUX2FttLDbc71btlgf-AYiLJRALHsZwxOx0f_xvhjl0O_5TLv-sOjS?purpose=fullsize"
class="w-100">

<h4>Kitchen Knife</h4>

<p class="price">
₹350 / piece
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Pigeon</option>
<option>Prestige</option>
<option>Amazon Basics</option>
</select>

<button onclick="addToCart('Kitchen Knife', 350, 'kitchen')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Kitchen Knife',350, 'kitchen')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 6 Mixer Grinder -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/a8meP3vwdh3UFsiiRV5Owtim8JP3v141WoW0iaTPtw2YW1Giy1JZUonsBM6MtPu2S4jfc95XpToM1D_gdk8i4Kbv9eIZkec3H0Qq0RBEaD9s2-WaZv7mRiDYVZFfjwk3QKCxnz4U4EZT1SMLEKccEWgAhWz7xBu-MXpvKS1EKRFdiRzRwa6ncj0aN5KSZB98?purpose=fullsize"
class="w-100">

<h4>Mixer Grinder</h4>

<p class="price">
₹3999 / piece
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Preethi</option>
<option>Bajaj</option>
<option>Philips</option>
</select>

<button onclick="addToCart('Mixer Grinder', 3999, 'kitchen')"   class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Mixer Grinder',3999, 'kitchen')">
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

