<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "smart_waste_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$interest = $conn->real_escape_string($_POST['interest']);

$sql = "INSERT INTO join_requests (name, email, interest)
        VALUES ('$name', '$email', '$interest')";

if ($conn->query($sql) === TRUE) {
    header("Location: success.php?status=success");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>
