<?php
// db_connect.php - Database connection file
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hbwebsite"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>