<?php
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

// Check if passwords match
if ($_POST['password'] !== $_POST['confirmPassword']) {
    die("Passwords do not match.");
}

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO users (name, mobile, email, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $mobile, $email, $password);

// Set parameters and execute
$name = $_POST['name'];
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password for security

if ($stmt->execute()) {
    // Registration successful
    echo "<script>
            alert('Registration successful! You can now login.');
            window.location.href = 'login.html'; // Redirect to login page
          </script>";
} else {
    // Handle error
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>