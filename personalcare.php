
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Personal Care Products</title>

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

<div class="container py-5">

<h1 class="text-center mb-5">
Personal Care Products
</h1>

<div class="row g-4">

<!-- 1 Face Wash -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/tJby8Dvwl3iPSr-JBYbLKR-ZEG4-06zRTyYtyqiIR2vhu6DzM3dgK2AgefzbkI7_8V9yRLMiBhMz43kz8pA7TLj--2ndQCd_A0szzDFM6-yFU5z6FjKyK6QzI2XQcTQ8HfKQWLANNHHlwynwroXEQrlnXuM0H7jb-ZnLjfkv8yOyLQOxRDkdWyGMkSgbxhCZ?purpose=fullsize"
class="w-100">

<h4>Face Wash</h4>

<p class="price">
₹199 / bottle
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Nivea</option>
<option>Ponds</option>
<option>Garnier</option>
</select>
<button onclick="addToCart('Face Wash', 199, 'personalcare')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
    onclick="addToWishlist('Face Wash',199, 'personalcare')">
Add To Wishlist
</button>
</div>
</div>

<!-- 2 Lotion -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/O7RbOBrDCDn5POAaZk1GRHyGwbUSJs9c9djpfoatvSmENXRGuODa1KwqePcaoSbQ2Ki5dtPgsYw2cnfezEkvOQCaYPcSRjsOEPl_NAvxmexwcAKYvklxG4l-0HGbSMFhrPqWhnxpfOzPDkr4GqLRetpVpt4xmn0uC7D6Sr-z7WZjf_JAN9vjDq8bI6SaLzzO?purpose=fullsize"
class="w-100">

<h4>Lotion</h4>

<p class="price">
₹180 / bottle
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Nivea</option>
<option>Vaseline</option>
<option>Dove</option>
</select>

<button onclick="addToCart('Lotion', 180, 'personalcare')"   class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Lotion',180, 'personalcare')">
Add To Wishlist
</button>

</div>
</div>

<!-- 3 Hair Oil -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/E-vvTLEuoYli-cQweOZdVEELLkKhW_DZ_5XX2_CKSgSM8Ujg9CRwNdXY7SmsD6eInEPneowC2cIdLXnvyrunKbdUXMfapHaZ5BzXQS0lF_bB24AaZvHDGae4Xy6T4SCxxAplqBYHSKJ5PYjl7lwTPaeI-qqppT7OFhL-cDCN4RmYpU7MTQ8icBN-ufVsX4zM?purpose=fullsize"
class="w-100">

<h4>Hair Oil</h4>

<p class="price">
₹120 / bottle
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Parachute</option>
<option>Dabur</option>
<option>Indulekha</option>
</select>

<button onclick="addToCart('Hair Oil', 120, 'personalcare'  )" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Hair Oil',120, 'personalcare'   )">
Add To Wishlist
</button>
</div>
</div>

<!-- 4 Deodorant -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/OPUdiHedllrAfn5BkPTia9pwaAxA_SlrUD2fflGkJ6Sk76J7Mn1wxGzGdZ5GhOt5O1W7AgYqlpwmuQtgaZVaxjFURDno8O1V2LCisUvgKC9GySwyXu_1-KwLY5rrTgQPGSfTts3A6XVONsNLK5xEOEgGRLlp3VvnK0MPGcc0Ic87srZW8vT6UygHAPAv1bd_?purpose=fullsize"
class="w-100">

<h4>Deodorant</h4>

<p class="price">
₹150 / bottle
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Fogg</option>
<option>Nivea</option>
<option>Wild Stone</option>
</select>

<button onclick="addToCart('Deodorant', 150, 'personalcare')"   class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Deodorant',150, 'personalcare')">
Add To Wishlist
</button>
</div>
</div>

<!-- 5 Sanitizer -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/NhWmk7bYbtEJGc0iFjfGfbl39qFNDJfhbwllo2vN7sk21nbwr4vh-lb-Eeb0Aa05pmYBi7xwgYdD5OIanrY8V69eIGYnEA5q58KXu4TcqzxCfSZAwSISBcJD7Bv5ddkFVhCJwTwccWqxk41nR_Mh1C559CZXv4pn-MtCZbXlVaU9P2a8IyWZVi4mFI2JWHT3?purpose=fullsize"
class="w-100">

<h4>Sanitizer</h4>

<p class="price">
₹60 / bottle
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Dettol</option>
<option>Lifebuoy</option>
<option>Himalaya</option>
</select>

<button onclick="addToCart('Sanitizer', 60, 'personalcare'  )" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Sanitizer',60, 'personalcare')">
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
