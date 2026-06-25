<?php
include "db.php";

// STEP 1: check wishlist has data
$check = $conn->query("SELECT * FROM wishlist");

if($check->num_rows == 0){
    die("Wishlist is empty");
}

// STEP 2: move to cart
$insert = $conn->query("
INSERT INTO cart (product_name, price, category)
SELECT product_name, price, category FROM wishlist
");

if(!$insert){
    die("Insert failed: " . $conn->error);
}

// STEP 3: clear wishlist
$delete = $conn->query("DELETE FROM wishlist");

if(!$delete){
    die("Delete failed: " . $conn->error);
}

echo "Moved to cart successfully ✔";
?>