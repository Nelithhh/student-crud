<?php
include 'db.php';
$id = $_GET['id'];

$query = "DELETE FROM students WHERE id=?";
$params = array($id);
sqlsrv_query($conn, $query, $params);

header("Location: index.php");
?>
