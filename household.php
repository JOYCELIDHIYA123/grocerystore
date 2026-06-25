<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Household Items</title>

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
Household Items
</h1>

<div class="row g-4">

<!-- 1 Soap -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/OHDMgdn3o61ANMgs6VKRzHZ1YT41jmMNt-apie4f5pY8b2pS1-byC0EjaMHzjG3DqvRoEeWUx1fkkJe3hkgJ6i91Ez-o1-nBBz-wMAfJyRM5r3ZYlV6JOkqrP0X0RN1qt2NZiAolzmWBWmxlDgoQg7aDffvaxHuyKpIBbntKmyf77lxtrAq3FEvWblP2Z2PJ?purpose=fullsize" class="w-100">

<h4 class="mt-3">Soap</h4>

<p class="price">₹40 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Lux</option>
<option>Dove</option>
<option>Hamam</option>
</select>

<button onclick="addToCart('Soap', 40, 'household')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Soap',40, 'household')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 2 Shampoo -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/hcB4cAyzNlMXPEejcxPG7C59dAYDTT2MoWAOXmZNJqmleWNLwxlyyFzodksJL6TuCFFr482BxcsfY8T8A9hyhg8cxXXgL_a47TSiNlSihxhhCQsADtyKHvlK9ZGByGAF_A06MZ20l-EhzPuwnjUISAtSJBvWoV0p7GOPEVAg6kNs1AvkXCWlmD-b4COd4fAK?purpose=fullsize" class="w-100">

<h4 class="mt-3">Shampoo</h4>

<p class="price">₹180 / bottle</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Clinic Plus</option>
<option>Dove</option>
<option>Sunsilk</option>
</select>

<button onclick="addToCart('Shampoo', 180, 'household')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Shampoo',180, 'household')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 3 Toothpaste -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/9fijRZC0-fLYwGy_U_A5wHWm8prO1UREpf4poNubSWRkhpCaMFc_k98LwOswmPl4py5TmS8e39wsaFDL5ZTqqW99JGdzaTyTLLxn5LPKadMwDTiaJbOeLvfFDYPFMmLDWznA-OtGilVXkdBX064LcummasNk7fWuN-VDpKJASYgHs-c5ZHv8YJrHyk71AlYM?purpose=fullsize" class="w-100">

<h4 class="mt-3">Toothpaste</h4>

<p class="price">₹95 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Colgate</option>
<option>Closeup</option>
<option>Dabur Red</option>
</select>

<button onclick="addToCart('Toothpaste', 95, 'household')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Toothpaste',95, 'household')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 4 Detergent Powder -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/qsK64CrmGvbxu1fRKEIAcTKfk6ZM85AUzwnj6QWKTeLVU8JEXA-HXEE4OOuxJdH4XdhxPGQooFK5C6ivKKn5gHhLK0NgNH9Qsghc1EgEH1sLL1CSwEbBnptQww9-_ZLx96Ck6HMoDc3a25iMj8CgFiGjAF_w8iMjE84xohguP3pPEd5gBeTXtvD3rWHSMWky?purpose=fullsize" class="w-100">

<h4 class="mt-3">Detergent Powder</h4>

<p class="price">₹120 / kg</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Surf Excel</option>
<option>Ariel</option>
<option>Rin</option>
</select>

<button onclick="addToCart('Detergent Powder', 120, 'household')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Detergent Powder',120, 'household' )">
  Add To Wishlist
</button>
</div>
</div>

<!-- 5 Dish Wash Liquid -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/1kq9XP1jM0h3nNBf2_QmL_qLpS5TwpGR83r1cQTPptzUphBpMEr2MFK_OKUel9GtWS-xQMbgqZCesZgQag6BmhoOnNL05kyljBXXLygcgi-kay9XnF1NtrpBkdakyDxsXB_UqpzMhmyaSWRWLa1fXlVbbZ7jORfOVJLOXorw2JCB4HuZBeBvxNEIrxAlBLiO?purpose=fullsize" class="w-100">

<h4 class="mt-3">Dishwashing Liquid</h4>

<p class="price">₹110 / bottle</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Vim</option>
<option>Pril</option>
<option>Exo</option>
</select>

<button onclick="addToCart('Dish Wash Liquid', 110, 'household')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Dish Wash Liquid',110, 'household')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 6 Floor Cleaner -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/4T4Fl7WCGhX8V93T6R2dIMZbdBeIGZyUd56gpQFrr8cu0U0uIDmSkGO7ltehATb0fUKWC7AZojJMtjxgx3whvuxY1cwcRtLdjgAHq-DKBt4pi6INd7mCzXGA9oevBODKnMyYv9nFnfljLOzMX0nz8pODUn2lFDzAFsXfqvRdb3CMLZcMKUYXO5ub0UNzW_O1?purpose=fullsize" class="w-100">

<h4 class="mt-3">Floor Cleaner</h4>

<p class="price">₹160 / bottle</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Lizol</option>
<option>Domex</option>
<option>Harpic</option>
</select>

<button onclick="addToCart('Floor Cleaner', 160, 'household')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Floor Cleaner',160, 'household')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 7 Hand Wash -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/z7hEW2l3Vy5EW1CsStkRgfo5vxRpG_yZYFbkTHW1WpcnKLvHZCPxipGJKSO2bmPH-YL6PyWaMUpML8mcj_NejvU56uRNeeCSYi7Ekk7Uwa3W8Y9_yhI0xCxFysPRI2-xB4ASxG8Xc4W17Xrp1NWaMu8xhZvnYzhBqcszqZh4XInT56u4CaKtxOKyoO2JsBmO?purpose=fullsize" class="w-100">

<h4 class="mt-3">Hand Wash</h4>

<p class="price">₹90 / bottle</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Dettol</option>
<option>Lifebuoy</option>
<option>Savlon</option>
</select>

<button onclick="addToCart('Hand Wash', 90, 'household')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Hand Wash',90, 'household')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 8 Toilet Cleaner -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/ufB_tzZdTwZ4NpVWYr7eEOwTHJDjCCbKHgdlHIXLm_pIwUhDvzyllCyi8AsG_46TGFY7chirZE6_xwr9qlEt0dJsqEiaNEhIOBRyrOL1LqlgTE875Nekx68lZ6h41Fs-UdYKWSBDMbhgj69ST-tT2BI2AIbPmXMJH4KPEvc_ZHC7RmaB5c9v6tPg-E753_9t?purpose=fullsize" class="w-100">

<h4 class="mt-3">Toilet Cleaner</h4>

<p class="price">₹140 / bottle</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Harpic</option>
<option>Domex</option>
<option>Sanifresh</option>
</select>

<button onclick="addToCart('Toilet Cleaner', 140, 'household')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Toilet Cleaner',140, 'household')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 9 Garbage Bags -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/9eV14ZQHuZgw_995CibjIYGyceMz4ypK5OBjrks__cjiy3J2q4vZhIv2b96fOEzjvNNUtszIOiPCN34qiMMtQHFNMjpERdirjWRcqHy2uy0OLA9NpjamODNfsmY1reamuVgml4QU-cQu19e-4_IA8Ro7nn-NmossNZQUe9DlmY7ukMcnFmyHvyFHQLV6QViK?purpose=fullsize" class="w-100">

<h4 class="mt-3">Garbage Bags</h4>

<p class="price">₹70 / roll</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Large</option>
<option>Medium</option>
<option>Small</option>
</select>

<button onclick="addToCart('Garbage Bags', 70, 'household')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Garbage Bags',70, 'household')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 10 Air Freshener -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/FTMzc6FXibmJFxPCGHcmaEQcFogKpj2WBSddInby0bYg-PqD3BGuX_T7A0cfUts8xIhUd7pc0tj6-mut46hm-kMAeBoeDWFpfqkpBsQGgNNvNgi3xZCijXgMhzqm-v6Ce8LkLjvc6-lwbQeHsB_sNlk0brTwf8NNIKg68yLe7g2jRfGmURrZk39fC1wqIcHe?purpose=fullsize" class="w-100">

<h4 class="mt-3">Air Freshener</h4>

<p class="price">₹180 / bottle</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Odonil</option>
<option>Godrej Aer</option>
<option>Ambi Pur</option>
</select>

<button onclick="addToCart('Air Freshener', 180, 'household')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Air Freshener',180, 'household')">
  Add To Wishlist
</button>
</div>
</div>
<!-- 11  Brush -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/SbhIoagxNUYbiAxA1WeZOkQKX-rtq_JKw6pQDAlqzozLDK9irTbAuFLMS4YzFUKxd2esg4BW-pRAKdLtu9ofeu6ui6Gs1jTPdobmtwnxAQ3XbNiqzVxyWQ02d4EJo2QUselqnaDLoeBLp48XQUxUMpSH6laUg_-N1jhD2g3FZnOWJQtaSfH7X8B2ItRW_QzR?purpose=fullsize" class="w-100">

<h4 class="mt-3">Brush</h4>

<p class="price">₹85 / piece</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Scotch Brite</option>
<option>Spotzero</option>
<option>Generic</option>
</select>

<button onclick="addToCart('Toilet Brush', 85, 'household')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Toilet Brush',85, 'household')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 12 Fabric Conditioner -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/qxNP5OHM6YchFEZJA4TCd1ZVW-exbI2PH5vbimX5cpp82GRmICcC_SvaoLBtbu2hNnFklbqj07BmnQRvHcxtghZjhJMzlk46EFjh3H6U_MAxxxltigUHD30GNSbkrluA4UhxUnPer1air6iXJw-OQnz7OaXP4tmTWXr-4U7BnboDYTasKFexVKAGZvyIgw0n?purpose=fullsize" class="w-100">

<h4 class="mt-3">Fabric Conditioner</h4>

<p class="price">₹220 / bottle</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Comfort</option>
<option>Genteel</option>
<option>Ujala</option>
</select>

<button onclick="addToCart('Fabric Conditioner', 220, 'household')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fabric Conditioner',220, 'household')">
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
function addToWishlist(name, price , category){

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