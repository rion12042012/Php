
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "mint_coffee";

// Krijo lidhjen me databazen
$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

// Kontrollo lidhjen
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// UTF-8 support
$conn->set_charset("utf8mb4");

?>
