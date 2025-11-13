<?php
include 'db.php';
$id = $_GET['id'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $query = "UPDATE students SET name=?, email=? WHERE id=?";
    $params = array($name, $email, $id);
    sqlsrv_query($conn, $query, $params);
    header("Location: index.php");
}

$query = "SELECT * FROM students WHERE id=?";
$params = array($id);
$stmt = sqlsrv_query($conn, $query, $params);
$student = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head><title>Edit Student</title></head>
<body>
<h2>Edit Student</h2>
<form method="POST">
  <label>Name:</label>
  <input type="text" name="name" value="<?= $student['name'] ?>" required><br>
  <label>Email:</label>
  <input type="email" name="email" value="<?= $student['email'] ?>" required><br>
  <button type="submit" name="update">Update</button>
</form>
</body>
</html>
