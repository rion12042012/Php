
<?php
include 'config.php';

// Merr produktet nga databaza
$result = mysqli_query(
    $conn,
    "SELECT * FROM products ORDER BY category, name"
);

if (!$result) {
    die("Database error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>The Mint Coffee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

<style>

* {
    box-sizing: border-box;
}

body {
    background: #f8f4ef;
    color: #49372c;
    margin: 0;
    font-family: Arial, sans-serif;
}

/* NAVBAR */

.navbar {
    background: #173d32;
    padding: 16px 0;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 3px 15px rgba(0,0,0,.12);
}

.navbar-brand {
    color: white !important;
    font-size: 23px;
    font-weight: 800;
}

.navbar-nav .nav-link {
    color: white !important;
    font-weight: 500;
    margin: 0 8px;
    transition: .3s;
}

.navbar-nav .nav-link:hover {
    color: #d8b58e !important;
}

.navbar-toggler {
    border-color: white;
}

.navbar-toggler-icon {
    filter: brightness(0) invert(1);
}

/* ADMIN LOGIN BUTTON */

.admin-login {
    background: #f8f4ef;
    color: #173d32 !important;
    padding: 10px 20px;
    border-radius: 30px;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    transition: .3s;
}

.admin-login:hover {
    background: #d8b58e;
    color: #173d32 !important;
    transform: translateY(-2px);
}

/* HERO */

.hero {
    min-height: 480px;

    background:
    linear-gradient(
        rgba(40,25,17,.65),
        rgba(40,25,17,.65)
    ),
    url('https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=1600');

    background-position: center;
    background-size: cover;

    display: flex;
    align-items: center;

    color: white;
    padding: 60px;

    border-radius: 0 0 35px 35px;
}

.hero h1 {
    font-size: 52px;
    font-weight: 800;
}

.hero p {
    color: #eee0d1;
    max-width: 550px;
    font-size: 17px;
    line-height: 1.7;
}

/* BUTTONS */

.btn-coffee {
    display: inline-block;
    background: #285b46;
    color: white;
    padding: 12px 22px;
    border-radius: 8px;
    text-decoration: none;
    border: none;
    margin: 8px 5px 0 0;
    transition: .3s;
}

.btn-coffee:hover {
    background: #173d32;
    color: white;
    transform: translateY(-2px);
}

/* MENU */

.menu-section {
    padding-bottom: 60px;
}

.section-title {
    text-align: center;
    margin: 55px 0 35px;
}

.section-title h2 {
    font-weight: 800;
    font-size: 35px;
}

.section-title p {
    color: #998779;
}

.product-card {
    background: white;
    border-radius: 18px;
    overflow: hidden;
    height: 100%;
    box-shadow: 0 5px 20px rgba(70,45,25,.08);
    transition: .3s;
}

.product-card:hover {
    transform: translateY(-8px);
}

.product-card img {
    width: 100%;
    height: 260px;
    object-fit: cover;
    display: block;
}

.product-info {
    padding: 22px;
}

.product-info h5 {
    font-weight: 700;
    color: #49372c;
    margin-top: 10px;
}

.product-info p {
    color: #998779;
    min-height: 40px;
}

.product-price {
    color: #a46e45;
    font-weight: 800;
    font-size: 20px;
}

.empty-menu {
    text-align: center;
    padding: 30px;
    color: #998779;
}

/* RESERVATION */

.reservation-section {
    padding: 70px 20px;
}

.reservation-container {
    max-width: 1150px;
    margin: auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 45px;
    align-items: center;
}

.reservation-info .category {
    color: #a46e45;
    font-weight: bold;
    letter-spacing: 3px;
}

.reservation-info h2 {
    font-size: 38px;
    font-weight: 800;
    margin: 20px 0;
}

.reservation-info p {
    color: #998779;
    line-height: 1.8;
}

.reservation-image img {
    width: 100%;
    height: 380px;
    object-fit: cover;
    border-radius: 20px;
}

/* FOOTER */

.footer {
    background: #173d32;
    color: white;
    text-align: center;
    padding: 40px 20px;
}

.footer h3 {
    font-weight: 800;
    margin-bottom: 15px;
}

.footer p {
    color: #e1d8cf;
    margin-bottom: 8px;
}

/* RESPONSIVE */

@media(max-width: 768px) {

    .hero {
        padding: 30px 20px;
        min-height: 350px;
    }

    .hero h1 {
        font-size: 34px;
    }

    .hero p {
        font-size: 15px;
    }

    .product-card img {
        height: 220px;
    }

    .reservation-container {
        grid-template-columns: 1fr;
    }

    .reservation-info h2 {
        font-size: 30px;
    }

    .reservation-image img {
        height: 280px;
    }

    .admin-login {
        margin-top: 10px;
        text-align: center;
    }

}

</style>

</head>

<body>


<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand" href="index.php">
☕ The Mint Coffee
</a>

<button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#mainNavbar"
aria-controls="mainNavbar"
aria-expanded="false"
aria-label="Toggle navigation">

<span class="navbar-toggler-icon"></span>

</button>


<div class="collapse navbar-collapse" id="mainNavbar">

<ul class="navbar-nav ms-auto align-items-lg-center">

<li class="nav-item">
<a class="nav-link" href="index.php">
Home
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#menu">
Our Menu
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="reservation.php">
Reservation
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="order.php">
Order
</a>
</li>

<li class="nav-item ms-lg-3">

<a href="login.php" class="admin-login">
🔐 Admin Login
</a>

</li>

</ul>

</div>

</div>

</nav>


<!-- HERO SECTION -->

<section class="hero">

<div>

<h1>
Fresh Coffee,<br>
Sweet Moments!
</h1>

<p>
Enjoy delicious coffee, refreshing matcha
and wonderful cakes at The Mint Coffee.
</p>

<a href="#menu" class="btn-coffee">
Explore Our Menu
</a>

<a href="reservation.php" class="btn-coffee">
Reserve a Table
</a>

</div>

</section>


<!-- COMPLETE MENU -->

<div class="container menu-section" id="menu">

<div class="section-title">

<h2>Our Special Menu ☕</h2>

<p>
Discover our delicious Coffee, Matcha, Desserts and Bakery.
</p>

</div>


<div class="row g-4">

<?php if (mysqli_num_rows($result) > 0): ?>

<?php while ($row = mysqli_fetch_assoc($result)): ?>

<div class="col-lg-4 col-md-6">

<div class="product-card">

<?php if (!empty($row['image'])): ?>

<img
src="<?= htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8') ?>"
alt="<?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?>"
loading="lazy"
>

<?php else: ?>

<div class="empty-menu">
No image available
</div>

<?php endif; ?>


<div class="product-info">

<small class="text-secondary">

<?= htmlspecialchars($row['category'], ENT_QUOTES, 'UTF-8') ?>

</small>


<h5>

<?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?>

</h5>


<p>

<?= htmlspecialchars($row['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>

</p>


<div class="d-flex justify-content-between align-items-center flex-wrap">

<span class="product-price">

<?= number_format((float)$row['price'], 2) ?> €

</span>


<a
href="order.php?product_id=<?= (int)$row['id'] ?>"
class="btn-coffee">

Order Now

</a>

</div>

</div>

</div>

</div>

<?php endwhile; ?>

<?php else: ?>

<div class="col-12">

<p class="empty-menu">
No products available yet.
</p>

</div>

<?php endif; ?>

</div>

</div>


<!-- RESERVATION SECTION -->

<section class="reservation-section">

<div class="reservation-container">


<div class="reservation-info">

<span class="category">
THE MINT COFFEE
</span>

<h2>
Your Perfect Coffee Moment Starts Here
</h2>

<p>
Enjoy a relaxing atmosphere, delicious coffee
and sweet moments with the people you love.
Reserve your table today!
</p>

<a href="reservation.php" class="btn-coffee">
Reserve a Table →
</a>

</div>


<div class="reservation-image">

<img
src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=1000"
alt="Beautiful coffee shop interior"
loading="lazy"
>

</div>


</div>

</section>


<!-- FOOTER -->

<footer class="footer">

<h3>☕ The Mint Coffee</h3>

<p>
Fresh Coffee • Delicious Drinks • Sweet Moments
</p>

<p>
© 2026 The Mint Coffee. All Rights Reserved.
</p>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
