<?php
$conn = new mysqli("localhost","root","","pet_clinic");
if($conn->connect_error){ die("Connection failed: ".$conn->connect_error); }

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO contacts (name,email,message) VALUES ('$name','$email','$message')";

if($conn->query($sql)===TRUE){
    echo "<h2 style='color:green;text-align:center;'>✅ Message sent successfully!</h2>";
    echo "<div style='text-align:center; margin-top:10px;'>
            <a href='9a47acc9-dffb-4435-a0bf-faa27b763421.html'>Send Another</a> | 
            <a href='admin_contact.php'>Contact us</a>
          </div>";
} else {
    echo "<h2 style='color:red;text-align:center;'>❌ Error: ".$conn->error."</h2>";
}
$conn->close();
?>