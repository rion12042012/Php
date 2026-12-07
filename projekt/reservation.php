
<?php
include 'config.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date = $_POST['reservation_date'] ?? '';
    $time = $_POST['reservation_time'] ?? '';
    $guests = filter_input(INPUT_POST, 'guests', FILTER_VALIDATE_INT);

    if (
        $first_name !== '' &&
        $last_name !== '' &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        $phone !== '' &&
        $date >= date('Y-m-d') &&
        $time !== '' &&
        $guests !== false &&
        $guests !== null &&
        $guests >= 1 &&
        $guests <= 20
    ) {

        try {

            $sql = "INSERT INTO reservations
            (first_name, last_name, email, phone,
             reservation_date, reservation_time, guests, message)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            $extra_message = '';

            mysqli_stmt_bind_param(
                $stmt,
                "ssssssis",
                $first_name,
                $last_name,
                $email,
                $phone,
                $date,
                $time,
                $guests,
                $extra_message
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Your table has been reserved successfully!";
                $messageType = "success";
            }

            mysqli_stmt_close($stmt);

        } catch (mysqli_sql_exception $e) {
            $message = "Reservation error: " . $e->getMessage();
            $messageType = "danger";
        }

    } else {
        $message = "Please check your reservation information.";
        $messageType = "warning";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Reserve Your Table | The Mint Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container py-5">

    <div class="form-card mx-auto" style="max-width:650px">

        <h2 class="mb-3">☕ Reserve Your Table</h2>

        <p class="text-secondary">
            Enjoy a wonderful moment at The Mint Coffee.
        </p>

        <?php if ($message): ?>

            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <label class="form-label">First Name</label>

            <input
                type="text"
                name="first_name"
                class="form-control mb-3"
                placeholder="Enter your first name"
                required
            >

            <label class="form-label">Last Name</label>

            <input
                type="text"
                name="last_name"
                class="form-control mb-3"
                placeholder="Enter your last name"
                required
            >

            <label class="form-label">Email</label>

            <input
                type="email"
                name="email"
                class="form-control mb-3"
                placeholder="Enter your email"
                required
            >

            <label class="form-label">Phone</label>

            <input
                type="tel"
                name="phone"
                class="form-control mb-3"
                placeholder="Enter your phone number"
                required
            >

            <label class="form-label">Reservation Date</label>

            <input
                type="date"
                name="reservation_date"
                min="<?php echo date('Y-m-d'); ?>"
                class="form-control mb-3"
                required
            >

            <label class="form-label">Reservation Time</label>

            <input
                type="time"
                name="reservation_time"
                class="form-control mb-3"
                required
            >

            <label class="form-label">Number of Guests</label>

            <input
                type="number"
                name="guests"
                min="1"
                max="20"
                class="form-control mb-4"
                placeholder="Number of people"
                required
            >

            <button type="submit" class="btn-coffee">
                Reserve Now ☕
            </button>

            <a href="index.php" class="btn btn-secondary">
                Back Home
            </a>

        </form>

    </div>

</div>

</body>
</html>
