<?php
// Step 1: Database connect
$conn = new mysqli("localhost", "root", "", "pet_clinic");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 2: Form se data lena
$pet_name = $_POST['pet_name'];
$pet_type = $_POST['pet_type'];
$age = $_POST['age'];
$owner_name = $_POST['owner_name'];
$phone = $_POST['phone'];

// Step 3: Database me insert karna
$sql = "INSERT INTO pets (pet_name, pet_type, age, owner_name, phone) 
        VALUES ('$pet_name', '$pet_type', '$age', '$owner_name', '$phone')";

if ($conn->query($sql) === TRUE) {
    echo "✅ Pet registered successfully!";
    echo "<br><a href='admin_pets.php'>View Registered Pets</a>";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>
