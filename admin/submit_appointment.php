<?php
// Connect to the database
$servername = "localhost";
$username = "root"; // your MySQL username
$password = ""; // your MySQL password
$dbname = "hbwebsite"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $adult = $_POST['adult'];
    $children = $_POST['children'];

    // Insert the data into the database
    $sql = "INSERT INTO appointments (check_in, check_out, adult, children) VALUES ('$check_in', '$check_out', '$adult', '$children')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('New appointment created successfully!');
                window.location.href = '../index.php'; // Redirect to index.php
              </script>";
    } else {
        echo "<script>
                alert('Error: " . $conn->error . "');
                window.location.href = '../index.php';
              </script>";
    }

    // Close the connection
    $conn->close();
}
?>
