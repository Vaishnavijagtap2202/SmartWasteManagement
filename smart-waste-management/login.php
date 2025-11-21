<?php
session_start(); // Start a session

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare and bind
$stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);

// Set parameters and execute
$email = $_POST['email'];
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($hashed_password);
$stmt->fetch();

if ($stmt->num_rows > 0) {
    // Verify the password
    if (password_verify($_POST['password'], $hashed_password)) {
        // Password is correct, start a session
        $_SESSION['email'] = $email;
        // Show success message and redirect
        echo "<script>
                alert('Login successful! Welcome, " . htmlspecialchars($email) . ".');
                window.location.href = 'index.html'; // Redirect to index page
              </script>";
    } else {
        echo "<script>
                alert('Invalid password.');
                window.location.href = 'login.html'; // Redirect back to login page
              </script>";
    }
} else {
    echo "<script>
            alert('No user found with that email.');
            window.location.href = 'login.html'; // Redirect back to login page
          </script>";
}

$stmt->close();
$conn->close();
?>