<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coffee_shop";

// Create connection with error suppression for production
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection (silent fail for security)
if ($conn->connect_error) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $rawUsername = trim($_POST["username"] ?? '');
    $rawPassword = trim($_POST["password"] ?? '');
    $fullname = trim($_POST["fullname"] ?? '');
    $contactnumber = trim($_POST["contactnumber"] ?? '');
    $date = trim($_POST["date"] ?? '');

    // Validate required fields
    if (empty($rawUsername) || empty($rawPassword) || empty($fullname) || empty($contactnumber) || empty($date)) {
        echo '<script>
            alert("All fields are required!");
            window.location.href = "dashboard.php";
        </script>';
        exit();
    }

    // Hash username and password
    $hashedUsername = hash('sha256', $rawUsername);
    $hashedPassword = password_hash($rawPassword, PASSWORD_DEFAULT);

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO account(Username, Pssword, full_name, contact_number, date_created) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $hashedUsername, $hashedPassword, $fullname, $contactnumber, $date);

    if ($stmt->execute()) {
        echo '<script>
            window.onload = function() {
                alert("Account created successfully! Please login.");
                window.location.href = "dashboard.php";
            };
        </script>';
    } else {
        // Generic error message for security
        echo '<script>
            alert("An error occurred. Please try again.");
            window.location.href = "dashboard.php";
        </script>';
    }

    $stmt->close();
}

$conn->close();
?>