<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coffee_shop";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rawUsername = $_POST["username"];
    $rawPassword = $_POST["password"];
    $fullname = $_POST["fullname"];
    $contactnumber = $_POST["contactnumber"];
    $date = $_POST["date"];


    $hashedUsername = hash('sha256', $rawUsername);


    $hashedPassword = password_hash($rawPassword, PASSWORD_DEFAULT);

    $sql = "INSERT INTO account(Username, Pssword, full_name, contact_number, date_created)
     VALUES ('$hashedUsername', '$hashedPassword', '$fullname', '$contactnumber', '$date')";

    if ($conn->query($sql) === TRUE) {
        echo '<script>
        window.onload = function() {
            alert("CREATED SUCCESSFULLY!");
            window.location.href = "index.php";
        };
      </script>';
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();


?>