<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Snacks & Beverages</title>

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
          <a class="nav-link" href="products.php">Products 🛒</a>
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
Snacks & Beverages
</h1>

<div class="row g-4">

<!-- 1 Chips -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/UIjTV85hvfDvqLCjRLBtdMeE1WLa8lTFhfTETyVAfgJozzUsCitUHgvWHEo43nGlEsOSrJmonEuBEeVFwrJS_Zct8_qvoZcx2o3DAjPz7QE2_mL7cv7UzLhJAwRBxVCoL_7HUBdk_wPL7Xrj6_UAZlifcUwRxUwDvq24OWlgBVuKnReRFQVSQ07XHm_mfsJQ?purpose=fullsize" class="w-100">

<h4 class="mt-3">Chips</h4>

<p class="price">₹20 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Lays</option>
<option>Bingo</option>
<option>Kurkure</option>
</select>

<button onclick="addToCart('Chips', 20, 'snacks')" class="btn btn-success w-100">
  Add To Cart
</button>       
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Chips',20, 'snacks')">
  Add To Wishlist   

</button>

</div>
</div>

<!-- 2 Biscuits -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/59_L5b5S-fKDrVehEdhbF2YoKG6qHV2J7CkfqtcBXMQ9DHJ7XCG9LFhrtJPZhdlT11mzg74fLzYbti4xMdkMRocT4iNUvKIhok-THrVGHZWbOJjp65n6KWI6uzwNDTYHbk83Kr4HuxYLEeltfoyFHp_cHX4tWl_8TjqXrRJs6usCcYhVYc6zER0JQJM2EvSF?purpose=fullsize" class="w-100">

<h4 class="mt-3">Biscuits</h4>

<p class="price">₹30 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Britannia</option>
<option>Parle-G</option>
<option>Sunfeast</option>
</select>

<button onclick="addToCart('Biscuits', 30, 'snacks' )" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Biscuits',30, 'snacks')">
Add To Wishlist
</button>
</div>
</div>

<!-- 3 Chocolates -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/e3Sqw0oPIpxedTessWiem5VQD0R3LW9XnVD_Khygb3vECZI0aELCbIZdHykbKuZFrlzYU57Mgeszk1AYEppuRHWCbxbE9ypiUJ7Ai3N1gi9M9Vo72QseEE88NECjFR6NkeTmGgKdI64PFEL6CriViyQfQR7g4TY_Nss-jcL4ljNg_DT6rpJVn1H-b1HKVreo?purpose=fullsize" class="w-100">

<h4 class="mt-3">Chocolates</h4>

<p class="price">₹50 / box</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Cadbury</option>
<option>KitKat</option>
<option>Ferrero Rocher</option>
</select>

<button onclick="addToCart('Chocolates', 50, 'snacks')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Chocolates',50, 'snacks')">
Add To Wishlist
</button>

</div>
</div>

<!-- 4 Cookies -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/42w6VStXHbQZtwLJvy-HXTPYjyXA-eDW7CMIHED3Bb5czLqjLnOfPFiJwuCgpPMrcPZcKCqKOI2mtL5uN1R6AkwjZsZGvR_AAIFUZpM0zsLpdKZBf7nqwnGCsC388yoo9Yat5N1QMlSdoUbEnVyKIE1YUtmyU0VuEvXTMSClEQw?purpose=inline" class="w-100">

<h4 class="mt-3">Cookies</h4>

<p class="price">₹40 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Oreo</option>
<option>Hide & Seek</option>
<option>Unibic</option>
</select>

<button onclick="addToCart('Cookies', 40, 'snacks')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Cookies',40, 'snacks')">
Add To Wishlist
</button>
</div>
</div>

<!-- 5 Popcorn -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/ayepqlpdWcNZcsL3Au9SqbQSgemDRnSOvJ9H8uUHNgwm_xryHqCFwSkXZKTTItcarWkCN0ipQm27bgx6rHrpnVjY57vWnicbAi-gAvXONMpW3t64Roy_NvxgaG9KJq3CHWbxkBtvriCz3dOzBTlNFnj9ez5AVnBPOWLgfU-8y3CLlHBRiT49NmtBss8o7kpv?purpose=fullsize" class="w-100">

<h4 class="mt-3">Popcorn</h4>

<p class="price">₹60 / bucket</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Act II</option>
<option>Pop Secret</option>
<option>Butter Popcorn</option>
</select>

<button onclick="addToCart('Popcorn', 60, 'snacks')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Popcorn',60, 'snacks')">
Add To Wishlist
</button>
</div>
</div>

<!-- 6 Tea -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/zuI4g3jW-bnRxS4rAWD8sQNFFpSXMXnNMdy1l5ufLAexz8kiYpDZzb0Vjxo9crbxAJlRcFQjWT0my5rzJBTpWWEhWKVUQlcegAWSP3S-DgwTruySEFvM5niSawI2gm3ODV8bVTrOP0qrOfclPTPChqagph27inCQfz4S86PFSqAu_tJD53pXBi_z0z29EUZ7?purpose=fullsize" class="w-100">

<h4 class="mt-3">Tea</h4>

<p class="price">₹120 / kg</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Taj Mahal</option>
<option>Red Label</option>
<option>Tata Tea</option>
</select>

<button onclick="addToCart('Tea', 120, 'snacks')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
    onclick="addToWishlist('Tea',120, 'snacks')">
Add To Wishlist
</button>
</div>
</div>

<!-- 7 Coffee -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/9jbRGZB7qMzJ7kmOFEQwvfWvlJo2SJcVnIYCz1vIzA_nuy3Eg_UyJTH5A-3MdDuASX8GzRZxc3cC4rxFva687xxlreHi8I4t0Jqj4ns0KlIAYcJwlUYeP1Lqz6ItZrh_bFOtNfxr5oGgQldDX9K8FM1qFM2BMMpwvc0tY33EOegZi8d-htad1yBZlbVQJlCq?purpose=fullsize" class="w-100">

<h4 class="mt-3">Coffee</h4>

<p class="price">₹180 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Nescafe</option>
<option>Bru</option>
<option>Continental</option>
</select>

<button onclick="addToCart('Coffee', 180, 'snacks')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Coffee',180, 'snacks')">
Add To Wishlist
</button>

</div>
</div>

<!-- 8 Fruit Juice -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/20koliibUIK6c5LBKG82NkgW50gKdVPVTienqe2Spjh8clGatHdFIWqJ2nguAhrs3NKGc0kVRk2I5mX6wSryz22dUUXl9Da9Uf-yBt6jbrHWX0mdeDfVR73mFwOpkSfuz6qmpQgSz-_xG2RSVC0TrCegsREmU9txr1sAleZmbY9J0Z-SbIhyGV-B4ZQQLt8m?purpose=fullsize" class="w-100">

<h4 class="mt-3">Fruit Juice</h4>

<p class="price">₹40 / bottle</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Tropicana</option>
<option>Real</option>
<option>B Natural</option>
</select>

<button onclick="addToCart('Fruit Juice', 40, 'snacks')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fruit Juice',40, 'snacks')">
Add To Wishlist
</button>

</div>
</div>

<!-- 9 Soft Drinks -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/osfg5OnI0-bbDC9kZfw6RRYS5gZzKyqWygcvSkOaUTAst8JFQqIzSlcrXsEnInMibtktTH06nUH52vIkZAB8hqa_w00cp05RkrJ3Mb9ku4MwZzLnyM99uEHx7_AjZKBR3t6pLK2H2-on96QF0hYhVhRBNrdiu3YESlIA5cXM8rZ6_qxPCrkprUpBYo5CTx-z?purpose=fullsize" class="w-100">

<h4 class="mt-3">Soft Drinks</h4>

<p class="price">₹45 / bottle</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Coca Cola</option>
<option>Pepsi</option>
<option>Sprite</option>
</select>

<button onclick="addToCart('Soft Drinks', 45, 'snacks')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Soft Drinks',45, 'snacks')">
Add To Wishlist
</button>
</div>
</div>

<!-- 10 Energy Drinks -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/8pCCg1Sbb-BlJsAI2ToMrKLXf0t7rPmpC8LjLJP2KzvK2BDMT52M2idYzb2Y2Iz-8j9gZmm-TBzeRicWl9bcNfe6cyYHUlUfuqaXZIujVLw1OUHG7FGbd9Hl6q1glcjWRW-hIxv1efepeFZW_R8fQ_BxP36IIcpCBndNauPNnpeRnjNRVo_7o-Bd5sSqN0kZ?purpose=fullsize" class="w-100">

<h4 class="mt-3">Energy Drinks</h4>

<p class="price">₹110 / can</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Red Bull</option>
<option>Monster</option>
<option>Sting</option>
</select>

<button onclick="addToCart('Energy Drinks', 110, 'snacks')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Energy Drinks',110, 'snacks')">
Add To Wishlist
</button>
</div>
</div>
<!-- 11 Jam Bottles -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/rSIHHQvDzn5uHPFPExOCKFedeDJT6VzSSWwxWti20NwOcIj-s2gN98f30LaDsI2VGg5biG2KGC_ycQodmArpvvy9okCtur-VvGbhPDuaOvByrmjN3a12HGaBGKfWOnjApmgjiQuMIL13Hc_mqagPv2ELc8xJmZ0r6tZarotG0R_b0WklBDETpvXbH7lx_zyH?purpose=fullsize" class="w-100">

<h4 class="mt-3">Jam Bottles</h4>

<p class="price">₹140 / bottle</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Kissan</option>
<option>Mapro</option>
<option>Mala's</option>
</select>

<button onclick="addToCart('Jam Bottles', 140, 'snacks')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Jam Bottles',140, 'snacks')">
Add To Wishlist
</button>
</div>
</div>
<!-- 15 Peanut Butter -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/v4XyfPYT7BQxpw-kiveLcKfgp6AjS3Y1b7CvVG25jyOEHjlh_hDWxel9wWsN6wN2PEtzRWHUFzuIkYiAApE8Tnhe4DQFhhBjJ4dW_TKN_MSd6C01Lj4PmfyL7BrKiA7iU_zDp3qIfNrkNyD31YoeORj83gMs1UKf2bUzfgVZlIKNwPPTDwUh6nkz0QZJpI82?purpose=fullsize" class="w-100">

<h4 class="mt-3">Peanut Butter</h4>

<p class="price">₹250 / jar</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Pintola</option>
<option>Alpino</option>
<option>MyFitness</option>
</select>

<button onclick="addToCart('Peanut Butter', 250, 'snacks')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Peanut Butter',250, 'snacks')">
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