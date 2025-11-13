<?php
include 'db.php';

$query = "SELECT * FROM students";
$stmt = sqlsrv_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Records</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Student Records</h2>
<a href="add.php">Add New Student</a>
<table>
  <tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Actions</th>
  </tr>
  <?php while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td>
      <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> | 
      <a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
</body>
</html>
