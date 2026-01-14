<?php
$servername = "localhost";
$username = "root";  // default XAMPP user
$password = "";      // default is empty
$dbname = "microjobs"; // replace this with your DB name

$conn = new mysqli($servername, $username, $password, $dbname);
$stmt = $conn->prepare("SELECT name, email, university, skills, avatar FROM users WHERE id = ?");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

