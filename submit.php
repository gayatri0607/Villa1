<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Content-Type: text/plain");

$host = "localhost";
$user = "root";
$password = "";
$database = "contact_form";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    http_response_code(500);
    echo "Database connection failed.";
    exit();
}

$fullname = $_POST['fullname'] ?? '';
$email = $_POST['email'] ?? '';
$subject = $_POST['subject'] ?? '';
$message = $_POST['message'] ?? '';

$sql = "INSERT INTO messages (fullname, email, subject, message) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("ssss", $fullname, $email, $subject, $message);
    if ($stmt->execute()) {
        echo "success";
    } else {
        http_response_code(500);
        echo "Failed to save.";
    }
    $stmt->close();
} else {
    http_response_code(500);
    echo "Statement preparation failed.";
}

$conn->close();
?>
