<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>
            alert('You must log in first!');
            window.location.replace('registration.html?showLogin=true');
          </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
    <a href="logout.php">Logout</a>
</body>
</html>
