<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$subject = $_POST['subject'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encrypt password

// Insert data into MySQL
$sql = "INSERT INTO users (name, email, phone, subject, password) VALUES ('$name', '$email', '$phone', '$subject', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully! <a href='index.html'>Go Back</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
