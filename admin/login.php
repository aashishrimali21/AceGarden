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
    $email    = $conn->real_escape_string(trim($_POST['email']));
    $password = $_POST['password'];

    // Check required fields
    if (empty($email) || empty($password)) {
        echo "<script>alert('Please enter both email and password.'); window.location.href='login.php';</script>";
        exit();
    }

    // Prepare a SELECT statement to fetch user data
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    if (!$stmt) {
        echo "<script>alert('Database error: Unable to prepare statement.'); window.location.href='login.php';</script>";
        exit();
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($userId, $hashedPassword);
        $stmt->fetch();
        
        // Verify hashed password
        if (password_verify($password, $hashedPassword)) {
            session_start();
            $_SESSION['user_id'] = $userId;
            $_SESSION['email'] = $email;
            header("Location: ../index.php?login_success=1"); // Redirect with success flag
            exit();
        } else {
            header("Location: ../index.php?login_error=1"); // Redirect with error flag
            exit();
        }
        
    } else {
        echo "<script>alert('Invalid email or password.'); window.location.href='login.php';</script>";
        exit();
    }
    
    $stmt->close();
}
$conn->close();
?>
