<?php
// fetch_jobs.php
$servername = "localhost";  // Adjust if needed
$username = "root";         // Use your DB credentials
$password = "";
$dbname = "your_database_name";  // Replace with your DB name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';
$sql = "SELECT title, description, category FROM jobs WHERE category = '$category' ORDER BY created_at DESC";
$result = $conn->query($sql);

$jobs = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $jobs[] = $row;
    }
}
header('Content-Type: application/json');
echo json_encode($jobs);
$conn->close();
?>
