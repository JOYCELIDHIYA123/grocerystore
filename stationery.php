
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Stationery Items</title>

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

<!-- 1 Pens -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/wnE_bdczF6BqmVtbdVlqVT2Xwwuhes0cQewXvWB3TW15tg36qWswcrq0CjHVspT57k3LYU5lbCCbtufb89SqGPdxZnUha89KbbX3SnQlm_pch6ARKMeRXgL7C-QBxEzK8ggfnbznrDOVVjrzve8pAQXo0ZPoyeJn5lGZfEReZZyHLejaA70F9QTTZEm9IvPt?purpose=fullsize"
class="w-100">

<h4>Pens</h4>

<p class="price">
₹20 / piece
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Cello</option>
<option>Reynolds</option>
<option>Parker</option>
</select>

<button onclick="addToCart('Pens', 20, 'stationery')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Pens',20, 'stationery')">
Add To Wishlist
</button>
</div>
</div>

<!-- 2 Notebooks -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/mg6NVhNGk8ZIO6MePQXvQ3t0ZLf1gUYTXC7V-KrWMfAUPUSLO8JZhnWmRcF8B4JtHkALxLZYq7g-GebOXZmQbHpElbZ0jAo7IV96J_Pa66Hb8XuBpm5IbAEEWul9OQ_tIGICu3NSiBKSAFaLa_5ngm-V_kd8z8Ajdy0cHfJi0F3pjxVcDqSOzXWZNukMNnG8?purpose=fullsize"
class="w-100">

<h4>Notebooks</h4>

<p class="price">
₹80 / book
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Classmate</option>
<option>Navneet</option>
<option>Camlin</option>
</select>

<button onclick="addToCart('Notebooks', 80, 'stationery')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Notebooks',80, 'stationery')">
Add To Wishlist
</button>

</div>
</div>

<!-- 3 Markers -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/Q6ND8Pm3Y_-Jer_Zwo_6D8-FfVvjQhbnfci_Flvzn31rjwTSLjtRKr5-sc8W1-tj7oM5BOeyZA807sYYsAq4UVDnK9l2Zt2xEssbWuTdJF8YsZfGluFeeI0qgoGMGw1JTRIOnsp-eXBjIT5cLVgmoOJdRFVo1PXpQ3t-xbJ2P-HBz7tC3BZAwvkwoza3hjtX?purpose=fullsize"
class="w-100">

<h4>Markers</h4>

<p class="price">
₹120 / pack
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Camlin</option>
<option>Faber Castell</option>
<option>Doms</option>
</select>

<button onclick="addToCart('Markers', 120, 'stationery')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Markers',120, 'stationery')">
Add To Wishlist
</button>

</div>
</div>

<!-- 4 Tape -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/Hf7a0tRfDnDosjrSxlkiRet9PsbeLU1VfzmfDnYWLZ5y7lW1TXN_GLDGFjrPSlX3hrlJVVSkka4RtYdnXz-UeZVNvqtkGtTjZCqRGv-7E15CLAdyaAoBnZu5oz2_p6En6LPK8KMfWH5ckDfktV-WXQrFyf3JOR0ZBtb4cS3Vq0JINJ2Ouu6OI8AAM_3sdsmK?purpose=fullsize"
class="w-100">

<h4>Tape</h4>

<p class="price">
₹40 / roll
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Cello Tape</option>
<option>Brown Tape</option>
<option>Double Side Tape</option>
</select>

<button onclick="addToCart('Tape', 40, 'stationery')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Tape',40, 'stationery')">
Add To Wishlist
</button>
</div>
</div>

<!-- 5 Pencils -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/b_k0AWKNQnQERmZapqsybPGVJH-m0Y_7-VOJU_IUmtu9tq6xRqAX0zQuDGFpGwiYEEYc1tnGVhSwVc10V3fNAb-yBU1bAUXzjAYbXRTRjiFYSdHwemD8PTNSDD9E9QMwYuVAQN5ceSFVIhNQHO6K7PxMgNEN-2m0q-SCFpuEkTa3uBo0oLmPx1mJwkdSSW_O?purpose=fullsize"
class="w-100">

<h4>Pencils</h4>

<p class="price">
₹10 / piece
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Nataraj</option>
<option>Apsara</option>
<option>Doms</option>
</select>

<button onclick="addToCart('Pencils', 10, 'stationery')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Pencils',10, 'stationery')"> 
Add To Wishlist
</button>
</div>
</div>

<!-- 6 Erasers -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/S2PByqrJQvRiubEkCsh9tFut6lFlbqrB_rp3yCj0uhQ9sFMMQS1dJWONG1m5iSDr39BASVXBSPWswXu1HHjfgXcjsMn6gnzSWvSTjK_PEKNdEthKNNCmABokqv6Fy-50nfqzWmpAE-xIbQiatwZHsg_DCiSmiPV2DGbfFsVzDEFqhhVzSOVsnRrft1_UCxzg?purpose=fullsize"
class="w-100">

<h4>Erasers</h4>

<p class="price">
₹15 / piece
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Nataraj</option>
<option>Faber Castell</option>
<option>Doms</option>
</select>

<button onclick="addToCart('Erasers', 15, 'stationery')" class="btn btn-success w-100">
  Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Erasers',15, 'stationery')">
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

