<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "studend_info";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = $_POST["fname"];
    $mname = $_POST["mname"];
    $lname = $_POST["lname"];
    $gender = $_POST["gender"];
    $addrss = $_POST["addrss"];
    $number = $_POST["number"];
    $pg = $_POST["pg"];

    $sql = "INSERT INTO student(student_fname, student_mname, student_lname, gender, addrss, contact_number, guardian)
     VALUES ('$fname', '$mname', '$lname', '$gender', '$addrss', '$number', '$pg')";

    if ($conn->query($sql) === TRUE) {
        echo '<script>
        window.onload = function() {
            alert("PUTANAYDAMO!");
            window.location.href = "webtech.php";
        };
      </script>';
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();

?>