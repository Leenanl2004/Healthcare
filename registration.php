<?php
include 'config.php'; // Include database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];

    // Hash the password before storing it
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if the email is already registered
    $checkEmail = "SELECT email FROM Registration WHERE email=?";
    $stmt = $conn->prepare($checkEmail);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        // Email already registered - Show popup and stay on the same page
        echo "<script>
                alert('Email already registered! Please login.');
                window.location.replace('registration.html');
              </script>";
        exit();
    } else {
        // Insert new user into database
        $sql = "INSERT INTO Registration (first_name, last_name, gender, email, password, contact_number, address) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssss", $first_name, $last_name, $gender, $email, $hashed_password, $contact, $address);
        
        if ($stmt->execute()) {
            // Registration successful - Show popup and redirect to login page
            echo "<script>
                    alert('Registered Successfully! You can now login.');
                    window.location.replace('registration.html?showLogin=true');
                  </script>";
            exit();
        } else {
            echo "<script>
                    alert('Error occurred! Please try again.');
                    window.location.replace('registration.html');
                  </script>";
            exit();
        }
    }

    $stmt->close();
}
$conn->close();
?>
