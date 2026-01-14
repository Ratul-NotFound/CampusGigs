<?php
// Database connection
$host = 'localhost';
$db = 'microjobs';
$user = 'root';
$pass = ''; // update if using password

$conn = new mysqli($host, $user, $pass, $db);

include __DIR__ . '/../config/db.php';

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sanitize and collect form data
$name = trim($_POST['name']);
$universityEmail = trim($_POST['universityEmail']);
$universityID = trim($_POST['universityID']);
$skill = $_POST['skills'];
$mobile = trim($_POST['mobile']);
$password = $_POST['password'];
$confirmPassword = $_POST['confirmPassword'];

// Check if passwords match
if ($password !== $confirmPassword) {
    die("Error: Passwords do not match.");
}

// Hash the password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE university_email = ?");
$stmt->bind_param("s", $universityEmail);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    die("Error: An account with this university email already exists.");
}
$stmt->close();

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (name, university_email, university_id, skill, mobile, password_hash) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $name, $universityEmail, $universityID, $skill, $mobile, $passwordHash);

if ($stmt->execute()) {
    echo "Registration successful! <a href='Login.html'>Click here to login</a>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
