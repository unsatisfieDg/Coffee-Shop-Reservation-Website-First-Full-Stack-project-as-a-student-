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
    $name = $_POST["name"];
    $number = $_POST["number"];
    $guest = $_POST["guest"];
    $table = $_POST["table"];
    $date = $_POST["date"];
    $time = $_POST["time"];


    $sql = "INSERT INTO contact(customer_name, customer_number, number_of_guest, table_type, date_of_reservation, time_of_reservation)
     VALUES  ('$name', $number, $guest, '$table', '$date', '$time')";


    if ($conn->query($sql) === TRUE) {
        echo '<script>
        window.onload = function() {
            alert("Reservation successful!");
            window.location.href = "index.php";
        };
      </script>';
        ;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();

?>