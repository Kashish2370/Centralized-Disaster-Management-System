<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['email'])){
    header("Location: ../login.php");
    exit();
}

if(isset($_POST['assign'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $query = "INSERT INTO tasks (title, assigned_to, status) 
              VALUES ('$title', '$email', 'Pending')";
    mysqli_query($conn, $query);

    $msg = "Task Assigned Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Assign Task - Admin</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

/* Theme colors */
:root {
    --bg-color:#f9fafb;           /* page background - soft white */
    --sidebar-bg:#071d45;         /* dark navy sidebar */
    --card-bg:#ffffff;             /* white cards/form background */
    --navbar-bg:#071d45;           /* dark navy navbar */
    --text-color:#0f172a;         /* main text color over white */
    --text-light:#475569;         /* secondary text color */
    --border-color:#cbd5f5;       /* subtle border */
    --accent-color:#d6ad60;       /* beige accent */
    --btn-primary:#1e3a8a;        /* navy button */
    --btn-gradient:linear-gradient(135deg,#1e3a8a,#d6ad60);
    --table-header:#1e3a8a;       /* table header */
}

/* Body */
body{
    display:flex;
    background:var(--bg-color);
    color:var(--text-color);
}

/* Sidebar */
.sidebar{
    width:230px;
    height:100vh;
    background:var(--sidebar-bg);
    position:fixed;
}

.sidebar h2{
    text-align:center;
    padding:20px;
    background:var(--sidebar-bg);
    border-bottom:1px solid var(--border-color);
    color:white;
}

.sidebar a{
    display:block;
    padding:14px 20px;
    color:#cbd5f5;
    text-decoration:none;
}

.sidebar a:hover{
    background:var(--btn-primary);
    color:white;
}

/* Main */
.main{
    margin-left:230px;
    width:100%;
}

/* Navbar */
.navbar{
    background:var(--navbar-bg);
    padding:15px 25px;
    display:flex;
    justify-content:space-between;
    border-bottom:1px solid var(--border-color);
}

.navbar h3{
    color:white;
}

/* Buttons in navbar */
.logout-btn{
    background:var(--btn-primary);
    color:white;
    padding:8px 15px;
    border-radius:6px;
    text-decoration:none;
    cursor:pointer;
}

/* Content */
.content{
    padding:40px;
    display:flex;
    justify-content:center;
}

/* Form Card */
.form-card{
    width:420px;
    background:var(--card-bg);
    padding:30px;
    border-radius:12px;
    border:1px solid var(--border-color);
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.form-card h2{
    text-align:center;
    margin-bottom:20px;
    color:var(--text-color);
}

/* Inputs */
.form-card input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid var(--border-color);
    background:#f1f5f9;
    color:var(--text-color);
}

.form-card input:focus{
    border-color:var(--accent-color);
    outline:none;
}

/* Button */
.form-card button{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:8px;
    background:var(--btn-gradient);
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.form-card button:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

/* Message */
.msg{
    text-align:center;
    margin-bottom:10px;
    color:var(--accent-color);
}

/* Recent Tasks / Table */
.table-box{
    margin-top:30px;
    background:var(--card-bg);
    padding:20px;
    border-radius:12px;
    border:1px solid var(--border-color);
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    padding:10px;
    text-align:center;
    color:var(--text-color);
}

th{
    background:var(--table-header);
    color:white;
}

tr:nth-child(even){
    background:#f1f5f9;
}

tr:hover{
    background:#e2e8f0;
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>CDMS Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="assign.php">Assign Tasks</a>
    <a href="manage_reports.php">Manage Reports</a>
    <a href="../logout.php">Logout</a>
</div>

<!-- Main -->
<div class="main">

    <div class="navbar">
        <h3>Assign Task</h3>
        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="content">

        <div>
            <!-- Form -->
            <div class="form-card">
                <h2>Assign Task</h2>

                <?php if(isset($msg)){ ?>
                    <div class="msg"><?php echo $msg; ?></div>
                <?php } ?>

                <form method="POST">
                    <input type="text" name="title" placeholder="Enter Task Title" required>
                    <input type="email" name="email" placeholder="Assign to (User Email)" required>
                    <button name="assign">Assign Task</button>
                </form>
            </div>

            <!-- Recent Tasks -->
            <div class="table-box">
                <h3>Recently Assigned Tasks</h3>
                <br>

                <table>
                    <tr>
                        <th>ID</th>
                        <th>Task</th>
                        <th>Assigned To</th>
                        <th>Status</th>
                    </tr>

                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM tasks ORDER BY id DESC LIMIT 5");
                    while($row = mysqli_fetch_assoc($res)){
                    ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['title']; ?></td>
                        <td><?php echo $row['assigned_to']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                    </tr>
                    <?php } ?>

                </table>
            </div>

        </div>

    </div>

</div>

</body>
</html>
