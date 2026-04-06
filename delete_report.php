<?php
include("../config/db.php");

$id = $_GET['id'];

$query = "DELETE FROM disasters WHERE id='$id'";
mysqli_query($conn, $query);

header("Location: my_reports.php");
?>
