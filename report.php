<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['email'])){
    header("Location: ../login.php");
    exit();
}

if(isset($_POST['submit'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $loc = mysqli_real_escape_string($conn, $_POST['location']);

    // File upload
    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    $path = "../uploads/" . $img;

    if(move_uploaded_file($tmp, $path)){
        $email = $_SESSION['email'];

        $query = "INSERT INTO disasters(title,type,description,location,image,created_by)
                  VALUES('$title','$type','$desc','$loc','$img','$email')";

        if(mysqli_query($conn, $query)){
            $success = "Report submitted successfully!";
        } else {
            $error = "Database error!";
        }
    } else {
        $error = "File upload failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Report</title>

    <style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    display: flex;
    background: linear-gradient(135deg, #0f172a, #1e3a8a);
}

/* Sidebar */
.sidebar {
    width: 220px;
    height: 100vh;
    background: #0f172a;
    color: white;
    position: fixed;
}

.sidebar h2 {
    text-align: center;
    padding: 20px;
    background: linear-gradient(135deg,#0f172a,#1e3a8a);
}

.sidebar a {
    display: block;
    padding: 15px 20px;
    color: #cbd5f5;
    text-decoration: none;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #1e293b;
    color: white;
}

/* Main */
.main {
    margin-left: 220px;
    width: 100%;
}

/* Navbar */
.navbar {
    background: white;
    padding: 15px 25px;
    display: flex;
    justify-content: space-between;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

/* Content */
.content {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 90vh;
}

/* Form Card */
.form-card {
    width: 420px;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* Title */
.form-card h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #1e3a8a;
}

/* Inputs */
.form-card input,
.form-card textarea {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #cbd5f5;
    outline: none;
    transition: 0.3s;
}

/* Focus effect */
.form-card input:focus,
.form-card textarea:focus {
    border-color: #1e3a8a;
    box-shadow: 0 0 5px rgba(30,58,138,0.4);
}

/* Textarea */
.form-card textarea {
    height: 100px;
    resize: none;
}

/* Button */
.form-card button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg,#0f172a,#1e3a8a);
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

.form-card button:hover {
    opacity: 0.9;
}

/* Messages */
.msg {
    text-align: center;
    margin-bottom: 10px;
    font-weight: 500;
}

.success { color: #16a34a; }
.error { color: #dc2626; }

</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>CDMS</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="tasks.php">My Tasks</a>
    <a href="my_reports.php">My Reports</a>
    <a href="report.php">Submit Report</a>
    <a href="../logout.php">Logout</a>
</div>

<!-- Main -->
<div class="main">

    <!-- Navbar -->
    <div class="navbar">
        <h3>Submit Disaster Report</h3>
        <span><?php echo $_SESSION['name']; ?></span>
    </div>

    <!-- Content -->
    <div class="content">

        <div class="form-card">
            <h2>New Report</h2>

            <?php 
            if(isset($success)) echo "<p class='msg success'>$success</p>";
            if(isset($error)) echo "<p class='msg error'>$error</p>";
            ?>

            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="title" placeholder="Report Title" required>
                <input type="text" name="type" placeholder="Disaster Type (Flood, Fire, etc.)" required>
                <textarea name="description" placeholder="Describe the situation..." required></textarea>
                <input type="text" name="location" placeholder="Location" required>
                <input type="file" name="image" required>
                <button type="submit" name="submit">Submit Report</button>
            </form>
        </div>

    </div>

</div>

</body>
</html>
