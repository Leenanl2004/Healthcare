<?php
include 'config.php'; // Database connection

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Debugging: Check if POST data is received
    if (empty($_POST)) {
        die("<script>alert('Error: No form data received!'); window.history.back();</script>");
    }

    // Retrieve and sanitize input values
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $message = trim($_POST["message"]);

    // Validate inputs
    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        die("<script>alert('All fields are required!'); window.history.back();</script>");
    }

    // Validate phone number (only digits, length 10-15)
    if (!preg_match("/^[0-9]{10,15}$/", $phone)) {
        die("<script>alert('Enter a valid phone number (10-15 digits).'); window.history.back();</script>");
    }

    // Insert data into the database
    $stmt = $conn->prepare("INSERT INTO contact (name, email, phone_number, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Message Sent Successfully!'); window.location.href='contact.html';</script>";
    } else {
        echo "<script>alert('Database Error: " . $stmt->error . "'); window.history.back();</script>";
    }

    // Close resources
    $stmt->close();
    $conn->close();
}
?>
