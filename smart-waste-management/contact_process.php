<?php
$host = "localhost";
$username = "root";
$password = ""; // Default for XAMPP
$database = "smart_waste_db";

// Create DB connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form values
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

// Insert into DB
$sql = "INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $email, $message);

if ($stmt->execute()) {
    echo "<script>
        alert('Message sent successfully!');
        window.location.href = 'contact.html';
    </script>";
} else {
    echo "<script>
        alert('Message could not be sent. Please try again.');
        window.location.href = 'contact.html';
    </script>";
}

$stmt->close();
$conn->close();
?>
