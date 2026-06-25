<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Packed Foods</title>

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

<div class="container py-5">

<h1 class="text-center mb-5">
Packed Foods
</h1>

<div class="row g-4">

<!-- 17 Pickles -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/Y0NFiy9As2cYrjPOl6MrQ6QIQnhzbx1ZqevCrXMkd4y2n60CHTOHGxBIt1CEUTqP2wVcOyY6GA59zvkVPtEq7uoWXyeCz0VlGDshek_WMPwc43LFCSL9MAfSPtxcTdrDpgHAq0kDrJ1XpOLPFRARihtzY0neHE2stAVmM367qFw-yfMQPute3Rud8KUB0GaQ?purpose=fullsize" class="w-100">

<h4 class="mt-3">Pickles</h4>

<p class="price">₹160 / bottle</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Priya</option>
<option>Aachi</option>
<option>Mother's Recipe</option>
</select>
<button onclick="addToCart('Pickles', 160, 'packedfoods')" class="btn btn-success w-100">
  Add To Cart
</button>
  <button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Pickles',160, 'packedfoods' )">
  Add To Wishlist
</button>
</div>
</div>

<!-- 18 Honey -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/o_UqecgRZw36Zya4Fp97PehmKRXPG4YLL9sdgWWK9xTySO0_JGtN33l2eG5njM336hVSBP2ydzZUPl1_1EfRBAcC-8q-8HEp-iXbr1Iq-613heE6WWmfIM_TcWbxzZC9SyN4Lxt21fh8lTtxMinrACPHU_MKcPKAbs_ZKnBq0HGqKSs2qcHZAlhynvQ1J8Xk?purpose=fullsize" class="w-100">

<h4 class="mt-3">Honey</h4>

<p class="price">₹280 / bottle</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Dabur</option>
<option>Patanjali</option>
<option>Apis Himalaya</option>
</select>

<button onclick="addToCart('Honey', 280, 'packedfoods')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Honey',280, 'packedfoods' )">
  Add To Wishlist
</button>
</div>
</div>

<!-- 19 Baking Powder -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/CdQvo-0PrtYMkhv_pXPA7LmFb7t_7h4ZtTkNoy8-B59TFnc0CyQClYwJpYa_H7sxuM71KxALfDgLzswSfiRSGYhf5dlaoltoP_xwnmk_wbsvyQbt4ZEDoXmo4kWh1_I2rBsNg3jh4gDOXgN-5yKKsMQUMbdgYixQ4O4LBGnKnxJlfW37xgL-Vv7i3-2rlYIJ?purpose=fullsize" class="w-100">

<h4 class="mt-3">Baking Powder</h4>

<p class="price">₹55 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Weikfield</option>
<option>Blue Bird</option>
<option>Keya</option>
</select>

<button onclick="addToCart('Baking Powder', 55, 'packedfoods')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Baking Powder',55, 'packedfoods' )">
  Add To Wishlist
</button>
</div>
</div>

<!-- 20 Instant Cake Mix -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/UGEJiFxWFLMPseYF9BegVlmy_B21BOk-5KXWAOyKdBvPI667j2LDOoIs-_okFZCbRYz4cHfNIbe3TqSmoJxH-ud4ygJBdgNl9HrF4evhCNMQUPeFsXTslHV3K4i-hr_6w0cxGyi-SjYGX3L_DEsTG5TiHcuKpbHFT8h_K9larGY5d6KGoKezUOkli3eBTePd?purpose=fullsize" class="w-100">

<h4 class="mt-3">Instant Cake Mix</h4>

<p class="price">₹180 / box</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Pillsbury</option>
<option>Betty Crocker</option>
<option>MTR</option>
</select>

<button onclick="addToCart('Instant Cake Mix', 180, 'packedfoods')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Instant Cake Mix',180, 'packedfoods' )">
  Add To Wishlist
</button>
</div>
</div>

<!-- 21 Mayonnaise -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/Qntw0MH560KMDmBoqg7WAuV5GgquSugSAZqGGi_DegEe-BesJYDL5q2w6xmmTNOcJ0fBBiJImsCyUiImdyp7stbj3YrTsKOF0_Y_fYgfpK1KAonOeTPsBz2BAKcbCiDFzIj_JhJbaIfFVad3R_rhMvF6yt0nx2nXn_Kd6KzQNpBs0UER8W4cHbO-FTrdfq_W?purpose=fullsize" class="w-100">

<h4 class="mt-3">Mayonnaise</h4>

<p class="price">₹190 / bottle</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Veeba</option>
<option>Del Monte</option>
<option>Dr. Oetker</option>
</select>

<button onclick="addToCart('Mayonnaise', 190, 'packedfoods')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Mayonnaise',190, 'packedfoods' )">
  Add To Wishlist
</button>
</div>
</div>

<!-- 5 Noodles -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/A-mHnxm_l5tzxP6t3BhOXdZJAtmIPI2Bb-ViPDkeOU82ETu-Xr_MolRtICUJ4qHx2DXyCFGshq-16kezIclL1HqWuBd1cdyNpK_5DMET1ySwIwtw1P57ia4CwuZmQREihyj89pnibyKan4Wal-S5Bii0vimphLhqJakoW7o5hBrgr2DL5e5QA2JyRM7DF4Vq?purpose=fullsize" class="w-100">

<h4 class="mt-3">Noodles</h4>

<p class="price">₹25 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Maggi</option>
<option>Yippee</option>
<option>Top Ramen</option>
</select>

<button onclick="addToCart('Noodles', 25, 'packedfoods')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Noodles',25, 'packedfoods')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 6 Pasta -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/-m2vbwfQi6JwLgvbktTrWJQa5RWbn0UttOcGgNZEpnJ7Ojmfhq-FDHZJ05oJ2Gdz9lqSz97tLdL2REBqZ7MAhor7Dlb1zyp5RshOESBVQQCJI6hVcV78Z2KMzYFmUubkbp1afifJW7pP2beDJW6FfcxF4s0S8lIM1tl-YdHH1PkgKUbtt1p4kGi6WJpQzUSi?purpose=fullsize" class="w-100">

<h4 class="mt-3">Pasta</h4>

<p class="price">₹80 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Bambino</option>
<option>Del Monte</option>
<option>Weikfield</option>
</select>

<button onclick="addToCart('Pasta', 80, 'packedfoods')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Pasta',80)">
  Add To Wishlist
</button>
</div>
</div>



<!-- 8 Dry Fruits -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/RTbVIoeNM1zxt6AHVKdj0J_b6XeLCHzVHa-K-vOHe2kaCYIrhJVC9KEpnCyTPlH9vY2D1cciJwhZr-1yqtwout_AOf-kFcHIPsyeUIc_jtxrFtGZaMS1qnDM_tHuMJn8A0mYHh9_qdgUQHuRbiIC531Z6ObdIcKDDKhs76AepAWadFAFcBwOxGe4wXnRf63d?purpose=fullsize" class="w-100">

<h4 class="mt-3">Dry Fruits</h4>

<p class="price">₹350 / box</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Almonds</option>
<option>Cashews</option>
<option>Mixed Nuts</option>
</select>

<button onclick="addToCart('Dry Fruits', 350, 'packedfoods')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Dry Fruits',350)">
  Add To Wishlist
</button>
</div>
</div>

<!-- 9 Fruit Juice Packs -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/mkBohgvRCtHF2d1Pf3rJgyotY-zJK-RhCqnFUEg8Nv0lF0j-eiHnEcFVzerPiHjPmEYiGLf9I1-a-83u7-nk5UJk0vmJXzkNathl79bQgrvzNhQx6CC-HSBiFB-WoZEnm0VZ0kA9P0rBpl0wkwWoRKfFPe3Do3PHq3zjTvGvZjN2baWn-igRReI5XWQ2zYvh?purpose=fullsize" class="w-100">

<h4 class="mt-3">Fruit Juice Packs</h4>

<p class="price">₹40 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Real</option>
<option>Tropicana</option>
<option>B Natural</option>
</select>

<button onclick="addToCart('Fruit Juice Packs', 40, 'packedfoods')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Fruit Juice Packs',40, 'packedfoods')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 10 Breakfast Cereals -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/6EfMuc7Hu1RUfw3MEJf9qO4SoVoEENhvWB5TStF9gu5duywqK_iS7D1wYC5Jf1WOKVKqcXgrJPRyhD2YkkhrxgrZ_lN_NT4m190TK1qUlCaOEXqc0h5F1RKma2I5P4R1iHn6rIQVMnksMlf_mAtPxn26qv7lOdmXCbvNrtCJECX_mWy9pnHM8tC7igQGdYM8?purpose=fullsize" class="w-100">

<h4 class="mt-3">Breakfast Cereals</h4>

<p class="price">₹220 / box</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Kellogg's</option>
<option>Bagrry's</option>
<option>Quaker</option>
</select>

<button onclick="addToCart('Breakfast Cereals', 220, 'packedfoods')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Breakfast Cereals',220, 'packedfoods')">
  Add To Wishlist
</button>
</div>
</div>
<!-- 13 Instant Idli Mix -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/s9dV7UyA6vC2wYE4lEm4R9iEpx81meLjeL-efKaVNrpiUE2gqvIXTS9lFbVY0PEe1uKksvD20MtqnhALMKaguORorY0tLsEe5PKM1aquRkrghvIiRyUeZHjtlkNaf0hldntUWNjEr233d5NOHf09CPIx_E7rZh8GCVtRHVZ3DNNmQbJpZxb1X_vK09EkMk03?purpose=fullsize" class="w-100">

<h4 class="mt-3">Instant Idli Mix</h4>

<p class="price">₹85 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>MTR</option>
<option>Aachi</option>
<option>Gits</option>
</select>

<button onclick="addToCart('Instant Idli Mix', 85, 'packedfoods')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Instant Idli Mix',85, 'packedfoods')">
  Add To Wishlist
</button>
</div>
</div>

<!-- 14 Ready-to-Cook Curry Mix -->
<div class="col-md-4">
<div class="card p-3">

<img src="https://images.openai.com/static-rsc-4/ZBUw_FBjuRsAo8jLXSoT_NBmX0mdkkVd4-waG1FJCWzxnp3EP4_jevk7DYLmFTmg96HjXWDiYO-Jy4G0KR7JR1N5_6nufSyEwRbZ1uZxNmIPMDfSg0Chvfx9hakqFRYrKSD0i7Jyv-Vl20uVAermPQJULEi72_uRHFgYAw69qXR7WSmUqdPJov9fetMfHlEj?purpose=fullsize" class="w-100">

<h4 class="mt-3">Ready-to-Cook Curry Mix</h4>

<p class="price">₹120 / pack</p>

<input type="number"
class="form-control mb-2"
value="1" min="1">

<select class="form-select mb-3">
<option>Aachi</option>
<option>Sakthi</option>
<option>MTR</option>
</select>

<button onclick="addToCart('Ready-to-Cook Curry Mix', 120, 'packedfoods')" class="btn btn-success w-100">
Add To Cart
</button>
<button class="btn btn-success w-100 mt-2"
onclick="addToWishlist('Ready-to-Cook Curry Mix',120, 'packedfoods')">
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