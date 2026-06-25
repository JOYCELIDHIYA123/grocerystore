<?php
$conn = mysqli_connect("localhost", "root", "", "grocery");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>