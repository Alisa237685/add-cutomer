<?php
if(isset($_POST['submit'])){
    if($_SERVER["REQUEST_METHOD"] =="POST"){
        $conn=new mysqli("localhost","Peter_Kitonga_David","QHWS7H4S","crystal");
        if($conn->connect_error){
            die("Connection Failed:".$conn->connect_error);
        }
        $id=$_POST['id'];
        $name=$_POST['Y_Name'];
        $email=$_POST['Email'];
        $phone=$_POST['Phone'];
    }
    $sql="UPDATE  customer_table SET id='$id',Y_Name='$name',Email='$email',Phone='$phone' WHERE id=$id";
    if($conn->query($sql)){
        echo "You  have successifully edited the record.";
    }
    else{
        echo "Error:".$sql."<br>".$conn->error;
    }
}
?>
<html>
    <head>
        <title>Edit</title>
    </head>
    <body>
        <h1>Customer Info form</h1>
        <form action="" method="post">
            <label for="id">National ID</label><input type="text" name="id"><br>
            <label for="Y_Name">Customer Name</label><input type="text" name="Y_Name"><br>
            <label for="Email">Email Account</label><input type="text" name="Email"><br>
            <label for="Phone">Phone Number</label><input type="text" name="Phone"><br>
            <input type="Submit" name="submit">
        </form>
    </body>
</html>