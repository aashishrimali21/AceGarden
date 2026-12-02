
<style type="text/css">

    /* Container and table styling */
    .t1 {
        width: 90%;
        margin: 20px auto;
        border-collapse: collapse;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Header styling */
    .t1 th {
        background-color:rgb(19, 17, 17);
        color: #ffffff;
        text-align: center;
        padding: 12px;
    }

    /* Cell styling */
    .t1 td {
        border: 1px solid #dddddd;
        text-align: center;
        padding: 10px;
    }

    /* Zebra striping for table rows */
    .t1 tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    /* Hover effect for rows */
    .t1 tr:hover {
        background-color: #f1f1f1;
    }

    /* Button styling */
    button {
        background-color: #28a745;
        border: none;
        color: #fff;
        padding: 6px 12px;
        font-size: 14px;
        margin: 2px;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    button:hover {
        background-color: #218838;
    }

    /* Inline form display to keep buttons together */
    form {
        display: inline-block;
        margin: 0;
    }

</style>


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

// Handle approve, decline or change status via POST method
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && isset($_POST['id'])) {
    $appointment_id = $_POST['id'];
    $action = $_POST['action'];

    if ($action == 'approve' || $action == 'decline' || $action == 'pending') {
        $sql = "UPDATE appointments SET status='$action' WHERE id=$appointment_id";
        if ($conn->query($sql) === TRUE) {
            echo "Appointment status updated successfully.";
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }
}

// Fetch all appointments
$sql = "SELECT * FROM appointments";
$result = $conn->query($sql);

echo "<h2>Manage Bookings</h2>";
echo "<table class='t1' border='1'>
<tr>
<th>ID</th>
<th>Check-in</th>
<th>Check-out</th>
<th>Adults</th>
<th>Children</th>
<th>Status</th>
<th>Actions</th>
</tr>";

if ($result->num_rows > 0) {
    // Output data of each row
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
        <td>" . $row["id"] . "</td>
        <td>" . $row["check_in"] . "</td>
        <td>" . $row["check_out"] . "</td>
        <td>" . $row["adult"] . "</td>
        <td>" . $row["children"] . "</td>
        <td>" . $row["status"] . "</td>
        <td>
        <form method='POST' action='appointment_manage.php'>
            <input type='hidden' name='id' value='" . $row["id"] . "'>
            <input type='hidden' name='action' value='approve'>
            <button type='submit'>Approve</button>
        </form>
        <form method='POST' action='appointment_manage.php'>
            <input type='hidden' name='id' value='" . $row["id"] . "'>
            <input type='hidden' name='action' value='decline'>
            <button type='submit'>Decline</button>
        </form>
        <form method='POST' action='appointment_manage.php'>
            <input type='hidden' name='id' value='" . $row["id"] . "'>
            <input type='hidden' name='action' value='pending'>
            <button type='submit'>Pending</button>
        </form>
        </td>
        </tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}

$conn->close();
