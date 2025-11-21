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

// Total registered users (from users table)
$userCountSql = "SELECT COUNT(*) AS total_users FROM users";
$userCountResult = $conn->query($userCountSql);
$userCount = $userCountResult->fetch_assoc()['total_users'];

// Total waste collected (from report_waste table)
$wasteCollectedSql = "SELECT SUM(weight) AS total_waste FROM report_waste";
$wasteCollectedResult = $conn->query($wasteCollectedSql);
$wasteCollected = $wasteCollectedResult->fetch_assoc()['total_waste'];

// Total reports submitted
$reportCountSql = "SELECT COUNT(*) AS total_reports FROM report_waste";
$reportCountResult = $conn->query($reportCountSql);
$totalReports = $reportCountResult->fetch_assoc()['total_reports'];

// Waste reports data
$sql = "SELECT name, location, type FROM report_waste";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f4f4;
      color: #333;
    }

    .topnav {
      background: linear-gradient(90deg, #28a745, #218838);
      display: flex;
      justify-content: center;
      padding: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .topnav a {
      color: white;
      padding: 12px 20px;
      text-decoration: none;
      font-size: 16px;
      font-weight: bold;
    }
    .topnav a:hover,
    .topnav a.active {
      background-color: rgba(255, 255, 255, 0.2);
      border-radius: 6px;
    }

    .content {
      margin: 20px auto;
      padding: 20px 30px;
      width: 90%;
      background-color: white;
      border-radius: 6px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    header {
      text-align: center;
      padding: 30px;
      background-color: #28a745;
      color: white;
      border-radius: 6px;
    }

    .stats-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    .stat-item {
      background-color: #f9f9f9;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: center;
    }
    th {
      background: #28a745;
      color: white;
    }

    #searchInput {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
  </style>
</head>
<body>

  <!-- Top Navigation -->
  <div class="topnav">
    <a href="homepage1.html">🏠 Home</a>
    <a href="service.html">🛠 Services</a>
    <a href="view_reports.php">📋 View Requests</a>
    <a href="aboutpage.html">👥 About</a>
    <a href="contact.html">📞 Contact</a>
    <a href="login.html">🔐 Login</a>
  </div>

  <!-- Main Content -->
  <div class="content">
    <header>
      <h1>Welcome to Admin Dashboard</h1>
    </header>

    <!-- Quick Stats -->
    <div class="stats-container">
      <div class="stat-item">
        <h2><?php echo $userCount; ?></h2>
        <p>Total Registered Users</p>
      </div>
      <div class="stat-item">
        <h2><?php echo $totalReports; ?></h2>
        <p>Reports Submitted</p>
      </div>
      <div class="stat-item">
        <h2><?php echo $wasteCollected ?: 0; ?> KG</h2>
        <p>Total Waste Collected</p>
      </div>
    </div>

    <!-- Waste Report Table -->
    <div class="card">
      <h3>Waste Collection Requests</h3>
      <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="🔍 Search by user/type...">
      <table>
        <tr>
          <th>User</th>
          <th>Address</th>
          <th>Type</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['location']); ?></td>
              <td><?php echo htmlspecialchars($row['type']); ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="3">No data found</td></tr>
        <?php endif; ?>
      </table>
    </div>
  </div>

  <!-- JavaScript for Search -->
  <script>
    function searchTable() {
      const input = document.getElementById("searchInput").value.toUpperCase();
      const rows = document.querySelectorAll("table tr:not(:first-child)");
      rows.forEach(row => {
        const user = row.cells[0].textContent.toUpperCase();
        const type = row.cells[2].textContent.toUpperCase();
        row.style.display = (user.includes(input) || type.includes(input)) ? "" : "none";
      });
    }
  </script>

</body>
</html>

<?php $conn->close(); ?>
