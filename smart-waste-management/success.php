<?php
// Check if the status parameter is set
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    $message = "Your registration was successful!";
} else {
    $message = "There was an error, please try again.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success</title>
    <style>
        /* Basic reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }

        /* Success message container */
        .success-message {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 80%;
            max-width: 500px;
        }

        /* Success message text */
        .success-message h2 {
            font-size: 24px;
            color: #4CAF50; /* Green color */
            margin-bottom: 15px;
        }

        .success-message p {
            font-size: 16px;
            color: #555;
            margin-bottom: 20px;
        }

        /* Link styling */
        .success-message a {
            font-size: 16px;
            color: #007BFF;
            text-decoration: none;
            border: 1px solid #007BFF;
            padding: 10px 20px;
            border-radius: 5px;
            display: inline-block;
            margin-top: 10px;
        }

        .success-message a:hover {
            background-color: #007BFF;
            color: white;
        }

        /* Optional redirect message */
        .success-message p {
            margin-top: 20px;
            font-size: 14px;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="success-message">
        <h2><?php echo $message; ?></h2>
        <p>Thank you for joining! You will be redirected shortly.</p>
        <a href="Homepage1.html">Go back to the form</a>
    </div>
    <script>
        // Optionally, redirect after a few seconds
        setTimeout(function() {
            window.location.href = 'joinNow.html'; // Redirect to the form page
        }, 5000); // 5000ms = 5 seconds
    </script>
</body>
</html>
