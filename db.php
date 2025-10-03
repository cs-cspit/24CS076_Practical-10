<?php
$host = "localhost";
$user = "root";   // default in XAMPP
$pass = "";       // leave blank if no password set
$db   = "srujal10";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
