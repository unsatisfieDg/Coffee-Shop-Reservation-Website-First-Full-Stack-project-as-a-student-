<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coffee_shop";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection (silent fail for security)
if ($conn->connect_error) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $name = trim($_POST["name"] ?? '');
    $number = trim($_POST["number"] ?? '');
    $guest = intval($_POST["guest"] ?? 0);
    $table = trim($_POST["table"] ?? '');
    $date = trim($_POST["date"] ?? '');
    $time = trim($_POST["time"] ?? '');

    // Validate required fields
    if (empty($name) || empty($number) || $guest <= 0 || empty($table) || $table === 'Table' || empty($date) || empty($time)) {
        echo '<script>
            alert("All fields are required and must be valid!");
            window.location.href = "dashboard.php";
        </script>';
        exit();
    }

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO contact(customer_name, customer_number, number_of_guest, table_type, date_of_reservation, time_of_reservation) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisss", $name, $number, $guest, $table, $date, $time);

    if ($stmt->execute()) {
        echo '<script>
            window.onload = function() {
                alert("Reservation successful!");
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