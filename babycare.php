
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Baby Care Products</title>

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
<div class="container py-5">

<h1 class="text-center mb-5">
Baby Care Products
</h1>

<div class="row g-4">

<!-- 1 Baby Diapers -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/6mZ4pnwGQ7w7doVLRnsOaD0V1tfMnvI5r5RnuD8GeMsD3ujgZ1Jl-kVKCdmynDV8aMmgqbK7uM-Dbw47Oe9GNXvGCqsL86Nnt_MGw5dfG27BHezLG3qAoFoHvMYstVm4BEWc-aSRAlWHJ0ix2HQlsKkKioAQmfhzhwqWRKL_yqmMFhRsmV8tDPJ5yYNQjwov?purpose=fullsize"
class="w-100">

<h4>Baby Diapers</h4>

<p class="price">
₹499 / pack
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Pampers</option>
<option>Huggies</option>
<option>MamyPoko</option>
</select>

<button onclick="addToCart('Baby Diapers', 49)" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Baby Diapers', 499)">
  Add To Wishlist
</button>

</div>
</div>

<!-- 2 Baby Soap -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/WqaBSvDJKWP034Qk-mYuLIeonf3-fgXSOe14peEnsW8Ru0Lm9F-GNp60zemCr1Dr5eTVwpP7_Oe4iSOdPaH82srruQAVCXzAFJPUmQPS9TxrYtHuctHtGvVlAUzklnTONzTVGXpPG0lkOYh1wIcG0SewAxCsV_VMi69YkNWXZC7GTdG6hSbpEoWxOehnyUNd?purpose=fullsize"
class="w-100">

<h4>Baby Soap</h4>

<p class="price">
₹80 / piece
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Johnson & Johnson</option>
<option>Himalaya</option>
<option>Pigeon</option>
</select>

<button onclick="addToCart('Baby Soap', 80)" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Baby Soap', 80, 'babycare')">
  Add To Wishlist
</button>

</div>
</div>

<!-- 3 Baby Powder -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/inkGaTgRlGsJQvKY_JZz1QeMqYjmZSYbv9fiAIlwpCgZIsPYZmePPzlmRjoHeVNd2KMbekvYsB7_EBfwDfvh0njd6h-P6Obp-wXj8YyvcQtJTbOmV5GW-o2PqEGU5Ir1td6Lx8NcaNR2WuTKYhf2R2HCa1sU3RhRxwncVCqQUZlsrvDp18Otowgs1WFTU7cn?purpose=fullsize"
class="w-100">

<h4>Baby Powder</h4>

<p class="price">
₹120 / pack
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Johnson & Johnson</option>
<option>Himalaya</option>
<option>Chicco</option>
</select>

<button onclick="addToCart('Baby Powder', 120)" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Baby Powder', 120, 'babycare')">
  Add To Wishlist
</button>

</div>
</div>

<!-- 4 Baby Wipes -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/AK-eMjrwSFFvE5fXUV-QuPmNCtbMheaqQ0DyCDuTvJFoZg63FWr-Ifn3G-dHjRlbMNRBqBzAS1Lt7R6Lq_NimVvcZX0YNbJGTmz98faFcSJbFKi5zJa4zZiaB-cT4XuSUUOmwwktHJEO4nYxl5Y2Y4HJ1NtOiaA3aynggQDHRB6BE6D2-aCRwHj1MRt4bB-R?purpose=fullsize"
class="w-100">

<h4>Baby Wipes</h4>

<p class="price">
₹150 / pack
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Huggies</option>
<option>Pampers</option>
<option>Mothercare</option>
</select>

<button onclick="addToCart('Baby Wipes', 150)" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Baby Wipes', 150)">
  Add To Wishlist

</button>
</div>
</div>

<!-- 5 Baby Food -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/vYkbGr_RDvdGSyVm19WqZ82iHhDXHok_b4lSZ_tkP044KcCc0vppdau0neEYVwHL_dsHQbhZNh9pDoqefSHmWcNFn9JD3APJLC6ISIYU9gRe2nTjPERHaoYRLmCaVIhgr0W3t_x9KRZnNpX6ss98nUBPZN1ENZkSvDbjgaXXplb5nW9xQTlwjdokN1cEsl7n?purpose=fullsize"
class="w-100">

<h4>Baby Food</h4>

<p class="price">
₹220 / pack
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Cerelac</option>
<option>Nestle</option>
<option>Farex</option>
</select>

<button onclick="addToCart('Baby Food', 220)" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Baby Food', 220)">
  Add To Wishlist
</button>

</div>
</div>

<!-- 6 Baby Lotion -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/62UnJCC8PlKrH7Z4KKdLmgDq5pydKJJdiCQrBuyeZx18-KdPjzRPLmqNi8p5qfntSLO4q2axxShHRla4FOy4uCavoGrK1aT-l2NJAxNVxUaWFD9-Tnb6CUTf30jJ9gdM47TVXYQjxxwc0BuaNrlA88BqZaLsc_cRHY9mC4hG_Menizw1LhTi26w7WGKptkcy?purpose=fullsize"
class="w-100">

<h4>Baby Lotion</h4>

<p class="price">
₹180 / bottle
</p>

<input type="number"
class="form-control mb-3"
value="1" min="1">

<select class="form-select mb-3">
<option>Johnson & Johnson</option>
<option>Himalaya</option>
<option>Chicco</option>
</select>
<button onclick="addToCart('Baby Lotion', 180, 'babycare')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Baby Lotion', 180, 'babycare')">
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
        body: "name="+name+"&price="+price+"&category="+category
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

