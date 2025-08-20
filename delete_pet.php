<?php
$conn = new mysqli("localhost", "root", "", "pet_clinic");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];
$conn->query("DELETE FROM pets WHERE id=$id");

header("Location: pets.php");
exit;
?>
