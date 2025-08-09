<?php
// Database connection settings
$servername = "localhost";
$username = "root"; // default in XAMPP
$password = ""; // default in XAMPP
$dbname = "overglow"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Get form data
$product = $_POST['product'];
$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$quantity = $_POST['quantity'];

// Insert into database
$sql = "INSERT INTO orders (product, name, phone, address, quantity, order_date)
        VALUES ('$product', '$name', '$phone', '$address', '$quantity', NOW())";

if ($conn->query($sql) === TRUE) {
    echo "<h2 style='text-align:center;color:green;'>✅ Order placed successfully!</h2>";
    echo "<p style='text-align:center;'><a href='index.html'>Back to Home</a></p>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
