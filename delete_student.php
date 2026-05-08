<?php
include ('db.php');

if (!isset($_SESSION['user'])) {
    die('Unauthorized access.');
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM students WHERE id=$id");

header('Location: dashboard.php');
?>
