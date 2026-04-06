
<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['email'])){
    header("Location: ../login.php");
    exit();
}

$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html>
<head>
<title>My Reports</title>

<style>
body{
    font-family: 'Segoe UI';
    background:#f1f5f9;
    margin:0;
}

/* Container */
.container{
    padding:30px;
}

/* Table Box */
.table-box{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:12px;
    text-align:center;
}

/* Header */
th{
    background:#1e3a8a; /* dark navy blue */
    color:white;
}

/* Rows */
tr:nth-child(even){
    background:#f8fafc;
}

/* Image */
img{
    width:60px;
    height:60px;
    border-radius:6px;
    object-fit:cover;
}
</style>

</head>

<body>

<div class="container">

    <h2>My Reports</h2><br>

    <div class="table-box">

        <table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Type</th>
        <th>Location</th>
        <th>Image</th>
        <th>Action</th>
    </tr>

<?php
$query = "SELECT * FROM disasters WHERE created_by='$email' ORDER BY id DESC";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['type']; ?></td>
    <td><?php echo $row['location']; ?></td>

    <td>
        <img src="../uploads/<?php echo $row['image']; ?>" width="50">
    </td>

    <td>
        <!-- ✏️ Edit -->
        <a href="edit_report.php?id=<?php echo $row['id']; ?>" class="btn edit">Edit</a>

        <!-- 🗑️ Delete -->
        <a href="delete_report.php?id=<?php echo $row['id']; ?>" 
           class="btn delete"
           onclick="return confirm('Are you sure you want to delete this report?')">
           Delete
        </a>
    </td>
</tr>
<?php } ?>

</table>

    </div>

</div>

</body>
</html>
