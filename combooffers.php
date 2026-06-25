
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Combo Offers</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f8f9fa;
    font-family:Arial, sans-serif;
}

/* SECTION TITLE */

h1{
    font-weight:bold;
    color:#198754;
}

/* CARD */

.card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    background:#fff;
    transition:0.3s ease;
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
    border-radius:15px;
}

/* PRODUCT TITLE */

.card h4{
    font-weight:700;
    margin-top:15px;
    color:#222;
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
    transition:0.3s;
}

.btn-dark:hover{
    transform:translateY(-2px);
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
<!-- COMBO OFFERS SECTION -->

<div class="container py-5">

<h1 class="text-center mb-5">
Combo Offers
</h1>

<div class="row g-4">

<!-- 1 Family Pack -->
<div class="col-md-4">

<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/Lr3s-6wXFu1wUKOze6TqsBiMEfsWtVO6mcUggAZZvr7Q6wapNKInOERb_k-sM-1LFl5xbMxcOKjBrM0EVvKqMg0gOHVhhPUD0qKQtlRehmDkrkKhRNqeP4synOn4SKEFrUrXKtArqr9PtBO9imn1zyb5q-PT18Re9Go7nMqhRjVc0FbrAwjsurHYz1EUDSbS?purpose=fullsize"
class="w-100">

<h4>
Family Pack
</h4>

<p class="price">
₹1499 / combo
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">

<option>Small Family</option>
<option>Medium Family</option>
<option>Large Family</option>

</select>

<button onclick="addToCart('Family Pack', 1499, 'combo')" class="btn btn-success w-100">
Add To Cart
</button>

<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Family Pack', 1499, 'combo')">
  Add To Wishlist
</button>



</div>

</div>

<!-- 2 Festival Combo -->
<div class="col-md-4">

<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/0L5h0PPQ2EAKZQt9OcS9ajMUuHNkBvtZTA_sKlNY-P7KA1gFbHRTH7McmeCG_tEFD9YlSZivu1oo4y074IeNdMzkEdiD0vVuh1TOVo9db1L0EUrzO5EXasIymxWJUl531uU_WrsrEbFg3PwvYBDV-dFqyGwvzntfXa7bZe3fr9Dq9RLww4wdhzVDpVcmv7Ad?purpose=fullsize"
class="w-100">

<h4>
Festival Combo
</h4>

<p class="price">
₹2199 / combo
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">

<option>Diwali Special</option>
<option>Pongal Special</option>
<option>Christmas Special</option>

</select>

<button onclick="addToCart('Festival Combo', 2199, 'combo')" class="btn btn-success w-100">
Add To Cart
</button>

<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Festival Combo', 2199, 'combo')">
  Add To Wishlist
</button>



</div>

</div>

<!-- 3 Monthly Grocery Kit -->
<div class="col-md-4">

<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/idAj7JPB6cHT7TbzdwhZjpoGSp1ugVLrDUIMi9F1SMaTly_y4I_LMmtLZyXLeBHS_P2W_5Tv2hJufQyrVOe_tOrWb_zCAMGPtMa7VaaCALZ3gxXB0MI0pRr1dub1mQgWONLJKRREAGMcbt-lS8I2kCiTve0GmsxzQIL5heItPCX6ApXifHvmHrv3BEgwGgZI?purpose=fullsize"
class="w-100">

<h4>
Monthly Grocery Kit
</h4>

<p class="price">
₹3499 / kit
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">

<option>Basic Kit</option>
<option>Standard Kit</option>
<option>Premium Kit</option>

</select>

<button onclick="addToCart('Monthly Grocery Kit', 3499, 'combo')" class="btn btn-success w-100">
Add To Cart
</button>

<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Monthly Grocery Kit', 3499, 'combo')">
  Add To Wishlist
</button>



</div>

</div>

</div>

<!-- BACK BUTTON -->

<div class="text-center mt-5">

<a href="products.php"
class="btn btn-dark">

Back To Products

</a>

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

