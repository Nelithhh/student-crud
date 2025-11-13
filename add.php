<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $query = "INSERT INTO students (name, email) VALUES (?, ?)";
    $params = array($name, $email);
    sqlsrv_query($conn, $query, $params);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head><title>Add Student</title></head>
<body>
<h2>Add Student</h2>
<form method="POST">
  <label>Name:</label><input type="text" name="name" required><br>
  <label>Email:</label><input type="email" name="email" required><br>
  <button type="submit" name="submit">Add</button>
</form>
</body>
</html>
