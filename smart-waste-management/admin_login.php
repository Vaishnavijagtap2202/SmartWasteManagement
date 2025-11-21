<?php
session_start();

// If form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "user_management");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get form values
    $username = $_POST['username'];
    $password = hash('sha256', $_POST['password']); // hash to match stored one

    // SQL to check user
    $sql = "SELECT * FROM admin_users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        // Set session and redirect
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;

        echo "<script>
                alert('Login successful!');
                window.location.href='admin_dashboard.php';
              </script>";
    } else {
        echo "<script>
                alert('Invalid credentials. Please try again.');
                window.location.href='admin_login.html';
              </script>";
    }

    $conn->close();
}
?>
