<?php
session_start();

// Collect form data
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$message = trim($_POST['message']);

// Array to store validation errors
$errors = [];
$old = $_POST;

// Validation rules
if (empty($name)) {
    $errors['name'] = "Name is required";
} elseif (strlen($name) < 3) {
    $errors['name'] = "Name must be at least 3 characters";
}

if (empty($email)) {
    $errors['email'] = "Email is required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Enter a valid email address";
}

if (empty($message)) {
    $errors['message'] = "Message is required";
} elseif (strlen($message) < 10) {
    $errors['message'] = "Message must be at least 10 characters";
}

// If errors exist, redirect back with error messages
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;
    header("Location: contact-us.php");
    exit;
}

// Set India timezone
date_default_timezone_set('Asia/Kolkata');
$created_at = date("Y-m-d H:i:s");

// Database connection
$conn = new mysqli("localhost", "iscom_uniworld", "uniworld@admin1234", "iscom_nutroyumm");

if ($conn->connect_error) {
    die("Database error: " . $conn->connect_error);
}

// Prepare SQL statement
$stmt = $conn->prepare("INSERT INTO contacts (name, email, message, created_at) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $message, $created_at);

// Execute
$stmt->execute();
$stmt->close();
$conn->close();

// Redirect back with success message
header("Location: contact-us.php?success=1");
exit;
?>
