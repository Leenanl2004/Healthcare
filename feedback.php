<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php'; // Ensure database connection is correct

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $contact_number = trim($_POST['contact_number']);
    $email = trim($_POST['email']);
    $feedback = trim($_POST['feedback']);

    // Validate inputs
    if (empty($name) || empty($contact_number) || empty($email) || empty($feedback)) {
        echo json_encode(["status" => "error", "message" => "All fields are required!"]);
        exit();
    }

    // Validate phone number (only numbers, length 10-15)
    if (!preg_match("/^[0-9]{10,15}$/", $contact_number)) {
        echo json_encode(["status" => "error", "message" => "Enter a valid phone number (10-15 digits)."]);
        exit();
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO feedback (name, contact_number, email, feedback) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $contact_number, $email, $feedback);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Feedback submitted successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database Error: " . $stmt->error]);
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>
