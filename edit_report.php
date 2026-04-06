<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['email'])){
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

$query = "SELECT * FROM disasters WHERE id='$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $type = $_POST['type'];
    $desc = $_POST['description'];
    $loc = $_POST['location'];

    $update = "UPDATE disasters 
               SET title='$title', type='$type', description='$desc', location='$loc'
               WHERE id='$id'";

    mysqli_query($conn, $update);

    header("Location: my_reports.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Report</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #5c5bb6, #220b5e);
}

.card{
    width:400px;
    padding:30px;
    border-radius:15px;
    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    color:#333;
}

/* Title */
.card h2{
    text-align:center;
    margin-bottom:20px;
}

/* Inputs */
.input-group{
    margin-bottom:15px;
}

.input-group input,
.input-group textarea{
    width:100%;
    padding:10px;
    border-radius:6px;
    border:none;
    outline:none;
    font-size:14px;
}

textarea{
    resize:none;
    height:80px;
}

button{
    width:100%;
    padding:10px;
    border:none;
    border-radius:6px;
    background: linear-gradient(135deg,#38bdf8,#60a5fa);
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    opacity:0.9;
}
</style>

</head>

<body>

<div class="card">
    <h2>Edit Report</h2>

    <form method="POST">

        <div class="input-group">
            <input type="text" name="title" value="<?php echo $data['title']; ?>" required>
        </div>

        <div class="input-group">
            <input type="text" name="type" value="<?php echo $data['type']; ?>" required>
        </div>

        <div class="input-group">
            <textarea name="description" required><?php echo $data['description']; ?></textarea>
        </div>

        <div class="input-group">
            <input type="text" name="location" value="<?php echo $data['location']; ?>" required>
        </div>

        <button name="update">Update Report</button>

    </form>
</div>

</body>
</html>
