<?php
$conn = new mysqli("localhost", "root", "", "pet_clinic");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM pets WHERE id=$id");
$pet = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pet_name = $_POST['pet_name'];
    $owner_name = $_POST['owner_name'];
    $pet_type = $_POST['pet_type'];
    $age = $_POST['age'];

    $conn->query("UPDATE pets 
                  SET pet_name='$pet_name', owner_name='$owner_name', pet_type='$pet_type', age='$age' 
                  WHERE id=$id");

    header("Location: pets.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pet</title>
</head>
<body>
    <h2>Edit Pet Details</h2>
    <form method="POST">
        Pet Name: <input type="text" name="pet_name" value="<?= $pet['pet_name'] ?>"><br><br>
        Owner Name: <input type="text" name="owner_name" value="<?= $pet['owner_name'] ?>"><br><br>
        Pet Type: <input type="text" name="pet_type" value="<?= $pet['pet_type'] ?>"><br><br>
        Age: <input type="number" name="age" value="<?= $pet['age'] ?>"><br><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>
