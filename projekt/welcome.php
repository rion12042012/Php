
<?php
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === 'admin' && $password === 'admin123') {

        $_SESSION['admin_id'] = 1;

        header("Location: admin.php");
        exit;

    } else {
        $error = "Incorrect username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Welcome - The Mint Coffee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    font-family: Arial, sans-serif;
    background:
    linear-gradient(rgba(15,35,27,.78),rgba(15,35,27,.78)),
    url('https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=1600');

    background-size: cover;
    background-position: center;

    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.welcome-box {
    background: #fffaf3;
    width: 100%;
    max-width: 480px;
    padding: 40px;
    border-radius: 22px;
    text-align: center;
    box-shadow: 0 15px 50px rgba(0,0,0,.3);
}

.logo {
    font-size: 30px;
    font-weight: bold;
    color: #285b46;
    margin-bottom: 15px;
}

.welcome-box h1 {
    color: #49372c;
    font-weight: 800;
    margin-bottom: 10px;
}

.subtitle {
    color: #938477;
    margin-bottom: 30px;
}

.option {
    background: white;
    padding: 22px;
    border-radius: 15px;
    margin-bottom: 18px;
    border: 1px solid #eee4d8;
}

.option h4 {
    color: #49372c;
    font-weight: bold;
}

.option p {
    color: #998779;
    font-size: 14px;
}

.btn-coffee {
    display: block;
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 9px;
    background: #285b46;
    color: white;
    text-decoration: none;
    font-weight: bold;
    cursor: pointer;
    transition: .3s;
}

.btn-coffee:hover {
    background: #173d32;
    color: white;
}

.btn-admin {
    background: #49372c;
}

.btn-admin:hover {
    background: #30231c;
}

.admin-form {
    display: none;
    text-align: left;
    margin-top: 20px;
}

.admin-form.show {
    display: block;
}

.form-control {
    padding: 12px;
    margin-bottom: 14px;
}

.error {
    background: #ffe2e2;
    color: #a00000;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
}

.footer-text {
    color: #998779;
    font-size: 12px;
    margin-top: 25px;
}

</style>
</head>

<body>

<div class="welcome-box">

<div class="logo">☕ The Mint Coffee</div>

<h1>Welcome!</h1>

<p class="subtitle">
Choose how you want to continue.
</p>

<!-- CUSTOMER -->

<div class="option">

<h4>👤 I'm a Customer</h4>

<p>
Explore our menu, order delicious food
and reserve your table.
</p>

<a href="index.php" class="btn-coffee">
Continue to Website →
</a>

</div>

<!-- ADMIN -->

<div class="option">

<h4>🔐 I'm an Admin</h4>

<p>
Login to manage products, orders,
reservations and website design.
</p>

<button type="button"
class="btn-coffee btn-admin"
onclick="showLogin()">

Admin Login

</button>

<div class="admin-form" id="adminForm">

<?php if ($error): ?>
<div class="error">
<?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<form method="POST">

<label class="form-label">Username</label>

<input
type="text"
name="username"
class="form-control"
placeholder="Enter username"
required
>

<label class="form-label">Password</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Enter password"
required
>

<button type="submit" class="btn-coffee btn-admin">
Login to Dashboard
</button>

</form>

</div>

</div>

<p class="footer-text">
© 2026 The Mint Coffee. All Rights Reserved.
</p>

</div>

<script>
function showLogin() {
    document.getElementById('adminForm').classList.toggle('show');
}
</script>

</body>
</html>
