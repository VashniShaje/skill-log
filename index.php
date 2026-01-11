
<?php
// Show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connect to MySQL
$servername = "localhost";
$username = "root";
$password = "";
$database = "yogask";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// Get form values
$Full_Name = $_POST['Full_Name'];
$Marital_State = $_POST['Marital_State'];
$Date_of_Birth = $_POST['Date_of_Birth'];
$Email = $_POST['Email'];
$Mobile_Number = $_POST['Mobile_Number'];
$Address = $_POST['Address'];

// Insert into your table 'ink'
$sql = "INSERT INTO ink (Full_Name, Marital_State, Date_of_Birth, Email, Mobile_Number, Address)
        VALUES ('$Full_Name', '$Marital_State', '$Date_of_Birth', '$Email', '$Mobile_Number', '$Address')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>✅ Registration Successful!</h2>";
    echo "<a href='registration.html'>Go back to form</a>";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>