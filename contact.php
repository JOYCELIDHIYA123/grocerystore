<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "grocery_shop";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contacts (name,email,subject,message)
            VALUES ('$name','$email','$subject','$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Message Sent Successfully ✔');</script>";
    } else {
        echo "Error";
    }
}
?>

</table>
<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">

  <meta name="viewport"
  content="width=device-width, initial-scale=1.0">

  <title>Contact Us</title>

  <!-- Bootstrap CSS -->

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
  rel="stylesheet">

  <!-- Bootstrap Icons -->

  <link rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>

    body{
        background:#f8f9fa;
        font-family:Arial, sans-serif;
    }
    .navbar{
    position:sticky;
    top:0;
    z-index:1000;
}
.nav-link{
    color:#fff !important;
    position:relative;
    padding:8px 14px !important;
}

.nav-link::after{
    content:'';
    position:absolute;
    left:50%;
    bottom:0;
    width:0;
    height:3px;
    background:#fff;
    border-radius:10px;
    transition:.3s;
    transform:translateX(-50%);
}

.nav-link:hover::after{
    width:70%;
}

.active-menu{
    color:#fff !important;
    font-weight:700;
}

.active-menu::after{
    width:70%;
}
    .contact-section{
        padding:80px 0;
    }

    .contact-box{
        background:white;
        padding:40px;
        border-radius:15px;
        box-shadow:0 5px 15px rgba(0,0,0,0.1);
    }

    .contact-info{
        background:#198754;
        color:white;
        padding:40px;
        border-radius:15px;
        height:100%;
    }

    .contact-info i{
        font-size:25px;
        margin-right:10px;
    }

    .form-control{
        padding:12px;
        border-radius:10px;
    }

    textarea{
        resize:none;
    }

  </style>

</head>

<body>
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
<div class="container">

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
<!-- CONTACT SECTION START -->

<section class="contact-section">

<div class="container">

  <div class="text-center mb-5">

    <h1 class="fw-bold">
      Contact Us
    </h1>

    <p class="text-muted">

      Have questions? Contact our grocery support team.

    </p>

  </div>

  <div class="row g-4">

    <!-- CONTACT INFO -->

    <div class="col-md-5">

      <div class="contact-info">

        <h3 class="mb-4">
          Get In Touch
        </h3>

        <p>

          <i class="bi bi-geo-alt"></i>

          Mettukattupudur, Tamil Nadu

        </p>

        <p>

          <i class="bi bi-telephone"></i>

          +91 9876543210

        </p>

        <p>

          <i class="bi bi-envelope"></i>

          groceryshop@gmail.com

        </p>

        <p>

          <i class="bi bi-clock"></i>

          Open: 8AM - 10PM

        </p>

      </div>

    </div>

    <!-- CONTACT FORM -->

    <div class="col-md-7">

      <div class="contact-box">

        <form action="" method="POST">

          <div class="mb-3">

            <label class="form-label">
              Full Name
            </label>

           <input type="text" name="name" class="form-control">

          </div>

          <div class="mb-3">

            <label class="form-label">
              Email Address
            </label>

            <input type="email"
            name="email"
            class="form-control"
            placeholder="Enter your email">

          </div>

          <div class="mb-3">

            <label class="form-label">
              Subject
            </label>

            <input type="text"
            name="subject"
            class="form-control"
            placeholder="Enter subject">

          </div>

          <div class="mb-3">

            <label class="form-label">
              Message
            </label>

            <textarea rows="5"
            class="form-control"name="message"
            placeholder="Write your message"></textarea>

          </div>

          <button type="submit"
          class="btn btn-success px-4">

            Send Message

          </button>

          <!-- BACK HOME BUTTON -->

          <a href="index.php"
          class="btn btn-dark px-4 ms-2">

            <i class="bi bi-house-door"></i>

            Back Home

          </a>

        </form>

      </div>

    </div>

  </div>

</div>

</section>

<!-- CONTACT SECTION END -->

</body>
</html>