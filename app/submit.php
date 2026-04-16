<?php

$servername = "rds-endpoint";
$username = "username";
$password = "your_mysql_password";
$dbname = "student_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$full_name = $_POST['full_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$course = $_POST['course'];

// Insert query
$sql = "INSERT INTO students (full_name, email, phone, course)
        VALUES ('$full_name', '$email', '$phone', '$course')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>Registration Successful!</h2>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>