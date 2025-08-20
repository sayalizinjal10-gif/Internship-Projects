<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "pet_clinic");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM pets");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pet Clinic - Pets</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    
    <!-- jQuery + DataTables -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 50px;
        }
        h2 {
            text-align: center;
            color: #0759d4ff;
            margin-bottom: 30px;
        }
        /* Black border table */
        table.dataTable {
            border: 1px solid black !important;
        }
        table.dataTable th, table.dataTable td {
            border: 1px solid black !important;
            padding: 10px;
            text-align: center;
        }
        table.dataTable thead {
            background-color: #0d6efd;
            color: white;
        }
        table.dataTable tbody tr:hover {
            background-color: #e9f2ff;
        }
        .btn-edit {
            background-color: #198754;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn-edit:hover {
            background-color: #157347;
            color: white;
        }
        .btn-delete {
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn-delete:hover {
            background-color: #bb2d3b;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🐾 Pets List</h2>
        <table id="petsTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pet Name</th>
                    <th>Owner Name</th>
                    <th>Pet Type</th>
                    <th>Age</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['pet_name'] ?></td>
                        <td><?= $row['owner_name'] ?></td>
                        <td><?= $row['pet_type'] ?></td>
                        <td><?= $row['age'] ?></td>
                        <td>
                            <a href="edit_pet.php?id=<?= $row['id'] ?>" class="btn-edit">✏ Edit</a> 
                            <a href="delete_pet.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure?')">🗑 Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script>
        $(document).ready(function(){
            $('#petsTable').DataTable();
        });
    </script>
</body>
</html>
