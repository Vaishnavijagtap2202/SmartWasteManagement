<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for connection success
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $building = $_POST['building'];
    $weight = $_POST['weight'];

    // Prepare and bind
    $sql = "INSERT INTO report_waste (name, type, description, location, building, weight) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssd", $name, $type, $description, $location, $building, $weight);

    if ($stmt->execute()) {
        echo "<script>
                alert('✅ Your request has been submitted!');
                window.location.href = 'sucessmodel.php';
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
