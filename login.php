<?php
session_start();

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
    // Sanitize inputs
    $rawUsername = trim($_POST["username"] ?? '');
    $rawPassword = trim($_POST["password"] ?? '');

    // Validate required fields
    if (empty($rawUsername) || empty($rawPassword)) {
        echo '<script>
            alert("Username and password are required!");
            window.location.href = "dashboard.php";
        </script>';
        exit();
    }

    // Hash username for lookup
    $hashedUsername = hash('sha256', $rawUsername);

    // Use prepared statement
    $stmt = $conn->prepare("SELECT Pssword FROM account WHERE Username = ? LIMIT 1");
    $stmt->bind_param("s", $hashedUsername);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Verify password
        if (password_verify($rawPassword, $row["Pssword"])) {
            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);
            $_SESSION["username"] = $rawUsername;
            header("Location: dashboard.php");
            exit();
        }
    }

    // Generic error message for security (don't reveal if username or password is wrong)
    echo '<script>
        alert("Invalid username or password!");
        window.location.href = "dashboard.php";
    </script>';

    $stmt->close();
}

$conn->close();
?>

