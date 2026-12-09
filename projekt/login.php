
<?php
session_start();
include 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Admin login
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_id'] = 1;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Username or password is incorrect!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login - The Mint Coffee</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body style="background:#f4f6f1;">

<div class="container py-5">
<div class="form-card mx-auto p-4" style="max-width:450px;">

<h2 class="text-center mb-4">☕ Admin Login</h2>

<?php if ($error): ?>
<div class="alert alert-danger">
<?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<form method="POST">

<label class="form-label">Username</label>
<input type="text" name="username" class="form-control mb-3" required>

<label class="form-label">Password</label>
<input type="password" name="password" class="form-control mb-4" required>

<button type="submit" class="btn-coffee w-100">
Login
</button>

</form>

<a href="index.php" class="d-block text-center mt-3">
Back to Website
</a>

</div>
</div>

</body>
</html>
