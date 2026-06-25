<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background: linear-gradient(135deg,#198754,#20c997);
    min-height:100vh;
    font-family:Arial, sans-serif;
}

.profile-card{
    background:#fff;
    border-radius:25px;
    padding:40px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
}

.profile-img{
    width:140px;
    height:140px;
    border-radius:50%;
    object-fit:cover;
    border:5px solid #198754;
}

.profile-name{
    font-size:30px;
    font-weight:bold;
    color:#333;
}

.profile-email{
    color:#777;
}

.info-box{
    background:#f8f9fa;
    padding:15px;
    border-radius:15px;
    margin-bottom:15px;
    transition:.3s;
}

.info-box:hover{
    transform:translateY(-3px);
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.btn-custom{
    border-radius:30px;
    padding:10px 25px;
}

</style>

</head>
<body>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="profile-card">

<div class="text-center">

<img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
class="profile-img">

<h2 class="profile-name mt-3">
Joyce Lidhiya
</h2>

<p class="profile-email">
joyce@example.com
</p>

</div>

<hr>

<h4 class="mb-3">
<i class="bi bi-person-circle"></i>
Personal Details
</h4>

<div class="info-box">
<b>👤 Name:</b> Joyce Lidhiya
</div>

<div class="info-box">
<b>📧 Email:</b> joyce@example.com
</div>

<div class="info-box">
<b>📱 Mobile:</b> +91 9876543210
</div>

<div class="info-box">
<b>📍 Address:</b> Tamil Nadu, India
</div>

<div class="info-box">
<b>📅 Member Since:</b> June 2026
</div>

<div class="text-center mt-4">




<a href="index.php"
class="btn btn-dark btn-custom">
<i class="bi bi-house"></i>
Home
</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>