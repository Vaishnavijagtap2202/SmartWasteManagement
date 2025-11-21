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

// Fetch data from report_waste table
$sql = "SELECT * FROM report_waste ORDER BY submitted_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Waste Reports</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #eef;
      padding: 20px;
    }
    h2 {
      color: #28a745;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #fff;
    }
    th, td {
      padding: 12px;
      border: 1px solid #ccc;
      text-align: left;
    }
    th {
      background-color: #28a745;
      color: white;
    }
    tr:hover {
      background-color: #f1f1f1;
    }
    a {
      text-decoration: none;
      color: #28a745;
    }
  </style>
</head>
<body>

  <h2>📋 Waste Reports</h2>
  <a href="homepage1.html">⬅️ Back to Home</a><br><br>

  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Type</th>
      <th>Description</th>
      <th>Location</th>
      <th>Building</th>
      <th>Weight (KG)</th>
      <th>Submitted At</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['type']}</td>
                    <td>{$row['description']}</td>
                    <td>{$row['location']}</td>
                    <td>{$row['building']}</td>
                    <td>{$row['weight']}</td>
                    <td>{$row['submitted_at']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='8'>No reports found.</td></tr>";
    }

    $conn->close();
    ?>
  </table>

</body>
</html>
