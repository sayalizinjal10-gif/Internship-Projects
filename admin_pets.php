<?php
$conn = new mysqli("localhost", "root", "", "pet_clinic");

$result = $conn->query("SELECT * FROM pets");

echo "<h2>Registered Pets</h2>";
echo "<table border='1' cellpadding='10'>
<tr>
  <th>ID</th>
  <th>Pet Name</th>
  <th>Type</th>
  <th>Age</th>
  <th>Owner</th>
  <th>Phone</th>
</tr>";

while($row = $result->fetch_assoc()) {
  echo "<tr>
          <td>".$row['id']."</td>
          <td>".$row['pet_name']."</td>
          <td>".$row['pet_type']."</td>
          <td>".$row['age']."</td>
          <td>".$row['owner_name']."</td>
          <td>".$row['phone']."</td>
        </tr>";
}

echo "</table>";
$conn->close();
?>
