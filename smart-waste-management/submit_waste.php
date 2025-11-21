<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_management";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form data only if POST request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $building = $_POST['building'];
    $weight = $_POST['weight'];

    // Insert into database
    $sql = "INSERT INTO report_waste (name, type, description, location, building, weight) 
            VALUES ('$name', '$type', '$description', '$location', '$building', '$weight')";

    if ($conn->query($sql) === TRUE) {
        // Show popup and redirect back to form page
        echo "<script>
                alert('✅ Your request has been submitted!');
                window.location.href = 'sucessmodel.html';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>
