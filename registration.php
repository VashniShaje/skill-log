<?php
$servername = "localhost";
$username = "root";
$password = "test1234";
$dbname = "userdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Get data from form
$fullname = $_POST['fullname'];
$user = $_POST['username'];
$pass = $_POST['password'];
$marital_status = $_POST['marital_status'];
$gender = $_POST['gender'];
$dob = $_POST['dob'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];

// Insert query
$sql = "INSERT INTO users (fullname, username, password, marital_status, gender, dob, email, mobile)
VALUES ('$fullname', '$user', '$pass', '$marital_status', '$gender', '$dob', '$email', '$mobile')";

if ($conn->query($sql) === TRUE) {
    echo "Registration successful!";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>