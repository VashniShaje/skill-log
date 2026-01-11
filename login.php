
<?php
$servername = "localhost";
$username = "root";
$password = "test1234";
$dbname = "userdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

$user = $_POST['username'];
$pass = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    echo "Login successful! Welcome, $user.";
    // Redirect to dashboard or home page
    // header("Location: dashboard.html");
} else {
    echo "Invalid username or password.";
}
$conn->close();
?>