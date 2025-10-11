<?php
$servername = "localhost";
$username = "root"; // default username ng XAMPP
$password = "";     // default password (blank)
$dbname = "bookings_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$contact = $_POST['contact'];
$place = $_POST['place'];
$date = $_POST['date'];
$guests = $_POST['guests'];
$message = $_POST['message'];

// Insert into database
$sql = "INSERT INTO bookings (fullname, email, contact, place, date_of_visit, guests, message)
        VALUES ('$fullname', '$email', '$contact', '$place', '$date', '$guests', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "<h2 style='text-align:center; color:green;'>✅ Booking Successful!</h2>";
    echo "<p style='text-align:center;'><a href='book.html'>Back to Booking Page</a></p>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
