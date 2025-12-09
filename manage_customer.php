<?php
// Database connection
$conn = new mysqli("localhost", "admin", "toto5", "crystal");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle record deletion
if (isset($_GET['delete'])) {
    $sn = intval($_GET['delete']); // Cast to integer to prevent SQL injection
    $delete_sql = "DELETE FROM customer WHERE sn=$sn";
    if ($conn->query($delete_sql)) {
        echo "<p>Record deleted successfully.</p>";
    } else {
        echo "<p>Error deleting record: " . $conn->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Customers</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .action-links a { margin-right: 10px; }
    </style>
</head>
<body>
    <h2>Customer Records</h2>
    <table>
        <tr>
            <th>SN</th>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>

        <?php
        // Retrieve all records
        $sql = "SELECT * FROM customer";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>".$row["sn"]."</td>
                    <td>".$row["id"]."</td>
                    <td>".$row["name"]."</td>
                    <td>".$row["email"]."</td>
                    <td>".$row["phone"]."</td>
                    <td class='action-links'>
                        <a href='edit_customer.php?sn=".$row["sn"]."'>Edit</a>
                        <a href='manage_customer.php?delete=".$row["sn"]."' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No records found</td></tr>";
        }

        $conn->close();
        ?>
    </table>
    <p><a href="add_customer.html">Add New Customer</a></p>
</body>
</html>
