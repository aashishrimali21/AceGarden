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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and retrieve form inputs
    $name    = $conn->real_escape_string(trim($_POST['name']));
    $email   = $conn->real_escape_string(trim($_POST['email']));
    $phone   = $conn->real_escape_string(trim($_POST['phone']));
    $address = $conn->real_escape_string(trim($_POST['address']));
    $pincode = $conn->real_escape_string(trim($_POST['pincode']));
    $dob     = $conn->real_escape_string(trim($_POST['dob']));
    $password        = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Check required fields
    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($confirmPassword)) {
        die("Please fill in all required fields.");
    }

    // Validate password match
    if ($password !== $confirmPassword) {
        die("Passwords do not match.");
    }

    // Hash the password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Prepare an INSERT statement to store the user data
    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, address, pincode, dob, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sssssss", $name, $email, $phone, $address, $pincode, $dob, $hashedPassword);

    // Execute the statement and check for errors
    if ($stmt->execute()) {
        // Redirect to index.php with success flag
        header("Location: ../index.php?register_success=1");
        exit();
        
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>
