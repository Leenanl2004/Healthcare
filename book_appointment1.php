<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $gender = trim($_POST['gender']);
    $email = trim($_POST['email']);
    $doctor_name = trim($_POST['doctor_name']);
    $appointment_date = trim($_POST['appointment_date']);
    $contact_number = trim($_POST['contact_number']);
    $address = trim($_POST['address']);
    $disease_description = trim($_POST['disease_description']);

    // Check if email exists in the Registration table
    $checkEmailQuery = "SELECT email FROM Registration WHERE email = ?";
    $stmt = $conn->prepare($checkEmailQuery);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "<script>alert('Error: Email not registered! Please register first.'); window.location.href='registration.html';</script>";
        exit();
    }

    // Insert appointment if email exists
    $sql = "INSERT INTO appointments (first_name, last_name, gender, email, doctor_name, appointment_date, contact_number, address, disease_description) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssss", $first_name, $last_name, $gender, $email, $doctor_name, $appointment_date, $contact_number, $address, $disease_description);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment booked successfully!'); window.location.href='index.html';</script>";
    } else {
        die("Error: " . $stmt->error);
    }

    $stmt->close();
}
$conn->close();
?>
