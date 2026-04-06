<?php
include("../config/db.php");

$id = $_GET['id'];

$query = "UPDATE tasks SET status='Completed' WHERE id='$id'";
mysqli_query($conn, $query);

header("Location: dashboard.php");
?>
