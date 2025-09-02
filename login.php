<?php
session_start();
include 'config.php'; // Include database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch user from database
    $sql = "SELECT id, first_name, password FROM Registration WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // If user exists, verify password
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $hashed_password = $row['password'];

        if (password_verify($password, $hashed_password)) { // Check password
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['first_name'];
            $_SESSION['user_email'] = $email;

            echo "<script>alert('Login Successful!'); window.location.href='index.html';</script>"; // Redirect to Home Page
            exit();
        } else {
            echo "<script>alert('Incorrect Password! Try again.'); window.location.href='registration.html?showLogin=true';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Email not registered! Please register first.'); window.location.href='registration.html';</script>";
        exit();
    }

    $stmt->close();
}
$conn->close();
?>