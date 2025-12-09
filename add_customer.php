<?php
// Step 1: Check if the form has been submitted
if (isset($_POST['submit'])) {
// Step 2: Establish database connection
$conn = new mysqli("localhost", "root", "", "crystal");
// Step 3: Check connection
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}
// Step 4: Collect form data
$id = $_POST['id'];$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
// Step 5: Insert data into the database
$sql = "INSERT INTO customer (id, name, email, phone) VALUES ('$id', '$name',
'$email', '$phone')";
if ($conn->query($sql) === TRUE) {
echo "New record added successfully.";
} else {
echo "Error: " . $sql . "<br>" . $conn->error;
}
// Step 6: Close connection
$conn->close();
}
?>