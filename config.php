<?php
// Chapter 4 Part 2: connect to MySQL using mysqli_connect().
// Set your local XAMPP username and password here.
$host = "localhost";
$username = "root";
$password = "";
$database = "campus_workshop_db";

$conn = mysqli_connect($host, $username, $password, $database);
if (!$conn) {
    die("Database connection failed. Start MySQL and check config.php.");
}
mysqli_set_charset($conn, "utf8mb4");

// Chapter 3 and Chapter 5: sessions store the logged-in user.
session_start();
?>
