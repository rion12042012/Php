
<?php
session_start();
require_once 'config.php';

// Kontrollo login e administratorit
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Kontrollo databazen
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// Funksion per kontrollin e query-ve
function getCount($conn, $table) {
    $allowed = ['products', 'orders', 'reservations'];

    if (!in_array($table, $allowed, true)) {
        return 0;
    }

    $query = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM `$table`"
    );

    if (!$query) {
        return 0;
    }

    $data = mysqli_fetch_assoc($query);
    return (int)$data['total'];
}

// Statistikat
$total = getCount($conn, 'products');
$orders = getCount($conn, 'orders');
$reservations = getCount($conn, 'reservations');

// Merr produktet
$result = mysqli_query(
    $conn,
    "SELECT * FROM products ORDER BY id DESC"
);

if (!$result) {
    die("Products error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Mint Coffee | Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #f4f6f1;
    font-family: Arial, sans-serif;
    color: #173d32;
}

/* SIDEBAR */

.admin-sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #173d32;
    padding: 25px 15px;
    color: white;
    overflow-y: auto;
    z-index: 1000;
}

.admin-sidebar h3 {
    margin-bottom: 35px;
    font-weight: bold;
}

.admin-sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 13px;
    margin-bottom: 8px;
    border-radius: 8px;
    transition: .3s;
}

.admin-sidebar a:hover,
.admin-sidebar a.active {
    background: #3c7059;
}

/* CONTENT */

.admin-content {
    margin-left: 250px;
    padding: 35px;
}

.section-title {
    color: #173d32;
    font-weight: bold;
    margin-bottom: 20px;
}

/* CARDS */

.stat-card,
.table-card,
.editor-card {
    background: white;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
    margin-bottom: 25px;
}

.stat-card {
    transition: .3s;
}

.stat-card:hover {
    transform: translateY(-4px);
}

.stat-card h2 {
    color: #285b46;
    font-weight: bold;
    font-size: 32px;
}

/* BUTTONS */

.btn-coffee {
    display: inline-block;
    background: #285b46;
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: .3s;
}

.btn-coffee:hover {
    background: #173d32;
    color: white;
}

/* TABLE */

.table {
    vertical-align: middle;
}

.table thead {
    background: #173d32;
    color: white;
}

.table thead th {
    background: #173d32;
    color: white;
    padding: 15px;
}

.product-image {
    width: 55px;
    height: 50px;
    object-fit: cover;
    border-radius: 8px;
}

/* FORMS */

.form-control {
    margin-bottom: 15px;
}

.form-label {
    font-weight: bold;
}

/* EMPTY STATE */

.empty-message {
    text-align: center;
    padding: 35px;
    color: #777;
}

/* MOBILE */

@media(max-width: 768px) {

    .admin-sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .admin-sidebar h3 {
        margin-bottom: 15px;
    }

    .admin-content {
        margin-left: 0;
        padding: 15px;
    }

    .stat-card {
        padding: 20px;
    }

}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="admin-sidebar">

<h3>☕ Mint Admin</h3>

<a href="#dashboard" class="active">🏠 Dashboard</a>

<a href="#products">📦 Manage Products</a>

<a href="create.php">➕ Add Product</a>

<a href="#menu">☕ Menu Settings</a>

<a href="#design">🎨 Website Design</a>

<a href="#images">🖼️ Website Images</a>

<a href="order.php">🛒 Orders</a>

<a href="reservation.php">📅 Reservations</a>

<a href="index.php">🌐 View Website</a>

<a href="logout.php">🚪 Logout</a>

</div>


<!-- MAIN CONTENT -->

<div class="admin-content">


<!-- DASHBOARD -->

<section id="dashboard">

<h2 class="fw-bold">Dashboard</h2>

<p class="text-secondary">
Welcome to The Mint Coffee Administration.
</p>


<div class="row g-4 mt-2">


<div class="col-md-4">

<div class="stat-card">

<h6>Total Products</h6>

<h2><?= $total ?></h2>

</div>

</div>


<div class="col-md-4">

<div class="stat-card">

<h6>Total Orders</h6>

<h2><?= $orders ?></h2>

</div>

</div>


<div class="col-md-4">

<div class="stat-card">

<h6>Reservations</h6>

<h2><?= $reservations ?></h2>

</div>

</div>


</div>

</section>



<!-- PRODUCTS -->

<section id="products" class="table-card">

<h4 class="section-title">
📦 Manage Products
</h4>

<a href="create.php" class="btn-coffee">
+ Add Product
</a>


<div class="table-responsive mt-4">

<table class="table table-hover">

<thead>

<tr>

<th>ID</th>

<th>Image</th>

<th>Name</th>

<th>Category</th>

<th>Price</th>

<th>Actions</th>

</tr>

</thead>


<tbody>

<?php if (mysqli_num_rows($result) > 0): ?>

<?php while ($row = mysqli_fetch_assoc($result)): ?>

<tr>

<td>
<?= (int)$row['id'] ?>
</td>


<td>

<?php if (!empty($row['image'])): ?>

<img
src="<?= htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8') ?>"
class="product-image"
alt="Product image"
>

<?php else: ?>

<span class="text-secondary">No image</span>

<?php endif; ?>

</td>


<td>
<?= htmlspecialchars($row['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
</td>


<td>
<?= htmlspecialchars($row['category'] ?? '', ENT_QUOTES, 'UTF-8') ?>
</td>


<td>
<?= number_format((float)$row['price'], 2) ?> €
</td>


<td>

<a
href="edit.php?id=<?= (int)$row['id'] ?>"
class="btn btn-success btn-sm"
>
Edit
</a>


<form
action="delete.php"
method="POST"
class="d-inline"
onsubmit="return confirm('Are you sure you want to delete this product?');"
>

<input
type="hidden"
name="id"
value="<?= (int)$row['id'] ?>"
>

<button
type="submit"
class="btn btn-danger btn-sm"
>
Delete
</button>

</form>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="6" class="empty-message">

No products found.

<br><br>

<a href="create.php" class="btn-coffee">
Add Your First Product
</a>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</section>



<!-- MENU SETTINGS -->

<section id="menu" class="editor-card">

<h4 class="section-title">
☕ Menu Settings
</h4>

<p>
Manage your coffee shop menu and products.
</p>

<a href="view.php" class="btn-coffee">
Manage Menu Products
</a>

<a href="create.php" class="btn-coffee">
Add Menu Item
</a>

</section>



<!-- WEBSITE DESIGN -->

<section id="design" class="editor-card">

<h4 class="section-title">
🎨 Website Design
</h4>

<p>
Choose the colors for your website.
</p>


<form action="save_design.php" method="POST">


<label class="form-label">
Primary Color
</label>

<input
type="color"
name="primary_color"
value="#285b46"
class="form-control form-control-color"
required
>


<label class="form-label">
Background Color
</label>

<input
type="color"
name="background_color"
value="#f4f6f1"
class="form-control form-control-color"
required
>


<label class="form-label">
Text Color
</label>

<input
type="color"
name="text_color"
value="#173d32"
class="form-control form-control-color"
required
>


<button type="submit" class="btn-coffee mt-3">
Save Design
</button>


</form>

</section>



<!-- WEBSITE IMAGES -->

<section id="images" class="editor-card">

<h4 class="section-title">
🖼️ Website Images
</h4>

<p>
Manage product images from the product editor.
</p>

<a href="view.php" class="btn-coffee">
Manage Images
</a>

</section>


</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
