<?php
session_start();
include "connect.php"; // Make sure this file connects to your database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get form data safely
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Validate required fields
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        die("Please fill in all required fields.");
    }

    // Optional: validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    // Prepared statement to prevent SQL injection
    $stmt = $con->prepare("INSERT INTO contact (name, email, subject, message) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $con->error);
    }

    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {
        // Success - redirect or show message
        echo "<h3 style='text-align:center; color:green;'>Message sent successfully! Thank you, " . htmlspecialchars($name) . ".</h3>";
        echo "<p style='text-align:center;'><a href='contact.php'>Go Back</a></p>";
    } else {
        echo "<h3 style='text-align:center; color:red;'>Error: " . htmlspecialchars($stmt->error) . "</h3>";
    }

    $stmt->close();
    $con->close();
} else {
    // If someone tries to access the page directly
    header("Location: contact.php");
    exit();
}
?>
