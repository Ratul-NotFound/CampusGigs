<?php
session_start();
include __DIR__ . '/db_connection.php';

// Check if user is logged in (you can replace this with your own authentication check)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");  // Redirect to login page if not logged in
    exit();
}

// Get the job ID and user ID from the POST request
$job_id = $_POST['job_id'];
$user_id = $_POST['user_id'];

// Prepare SQL query to insert application
$sql = "INSERT INTO job_applications (job_id, user_id, status) VALUES (?, ?, 'pending')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $job_id, $user_id);

if ($stmt->execute()) {
    // Redirect to job feed page after applying
    header("Location: job_feed.php?application_status=success");
    exit();
} else {
    // Handle error
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
