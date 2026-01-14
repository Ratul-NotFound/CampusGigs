<?php
include __DIR__ . '/config/db.php';

// Get data from POST request
$title = $_POST['title'];
$description = $_POST['description'];
$category = $_POST['category'];
$budget = $_POST['budget'];
$deadline = $_POST['deadline'];
$location = $_POST['location'];

// Insert into database
$sql = "INSERT INTO jobs (title, description, category, budget, deadline, location) 
        VALUES ('$title', '$description', '$category', '$budget', '$deadline', '$location')";

if ($conn->query($sql) === TRUE) {
    echo "New job posted successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
