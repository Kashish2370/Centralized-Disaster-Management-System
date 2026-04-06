
<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['email'])){
    header("Location: ../login.php");
    exit();
}

$email = $_SESSION['email'];

$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tasks WHERE assigned_to='$email'"));
$completed = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tasks WHERE assigned_to='$email' AND status='Completed'"));
$pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tasks WHERE assigned_to='$email' AND status='Pending'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    display:flex;
    background:#f1f5f9;
}

/* Sidebar */
.sidebar{
    width:230px;
    height:100vh;
    background:#0f172a;
    color:#fff;
    position:fixed;
}

.sidebar h2{
    text-align:center;
    padding:20px;
    background:linear-gradient(135deg,#0f172a,#1e3a8a);
    letter-spacing:1px;
}

.sidebar a{
    display:block;
    padding:14px 20px;
    color:#cbd5f5;
    text-decoration:none;
    transition:0.3s;
}

.sidebar a:hover{
    background:#1e293b;
    color:#fff;
}

/* Main */
.main{
    margin-left:230px;
    width:100%;
}

/* Navbar */
.navbar{
    background:#ffffff;
    padding:15px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.logout-btn{
    background:linear-gradient(135deg,#0f172a,#1e3a8a);
    color:white;
    padding:8px 15px;
    border-radius:6px;
    text-decoration:none;
    transition:0.3s;
}

.logout-btn:hover{
    opacity:0.9;
}

/* Content */
.content{
    padding:30px;
}

/* Cards */
.cards{
    display:flex;
    gap:20px;
    margin-bottom:30px;
}

.card{
    flex:1;
    padding:25px;
    border-radius:12px;
    background:linear-gradient(135deg,#0f172a,#1e3a8a);
    color:white;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

/* Layout */
.grid{
    display:grid;
    grid-template-columns: 2fr 1fr;
    gap:20px;
}

/* Table */
.table-container{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:12px;
    text-align:center;
}

th{
    background:#1e3a8a;
    color:white;
}

tr:nth-child(even){
    background:#f8fafc;
}

/* Status */
.status{
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
}

.pending{
    background:#e0e7ff;
    color:#1e3a8a;
}

.completed{
    background:#dcfce7;
    color:#065f46;
}

/* Button */
.btn{
    padding:6px 12px;
    border-radius:5px;
    background:#1e3a8a;
    color:white;
    text-decoration:none;
    transition:0.3s;
}

.btn:hover{
    background:#1d4ed8;
}

/* Chart Box */
.chart-box{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>CDMS</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="tasks.php">My Tasks</a>
    <a href="my_reports.php">My Reports</a>
    <a href="report.php">Submit Report</a>
</div>

<div class="main">

    <div class="navbar">
        <h3>Welcome, <?php echo $_SESSION['name']; ?> 👋</h3>
        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="content">

        <!-- Cards -->
        <div class="cards">
            <div class="card">
                <h2><?php echo $total; ?></h2>
                <p>Total Tasks</p>
            </div>

            <div class="card">
                <h2><?php echo $completed; ?></h2>
                <p>Completed</p>
            </div>

            <div class="card">
                <h2><?php echo $pending; ?></h2>
                <p>Pending</p>
            </div>
        </div>

        <!-- Grid Layout -->
        <div class="grid">

            <!-- Table -->
            <div class="table-container">
                <h3>My Tasks</h3><br>

                <table>
                    <tr>
                        <th>ID</th>
                        <th>Task</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                    <?php
                    $query = "SELECT * FROM tasks WHERE assigned_to='$email'";
                    $result = mysqli_query($conn, $query);

                    while($row = mysqli_fetch_assoc($result)){
                    ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['title']; ?></td>

                        <td>
                            <?php if($row['status']=="Pending"){ ?>
                                <span class="status pending">Pending</span>
                            <?php } else { ?>
                                <span class="status completed">Completed</span>
                            <?php } ?>
                        </td>

                        <td>
                            <?php if($row['status']=="Pending"){ ?>
                                <a href="complete_task.php?id=<?php echo $row['id']; ?>" class="btn">Done</a>
                            <?php } else { echo "✔"; } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            </div>

            <!-- Chart -->
            <div class="chart-box">
                <h3>Task Overview</h3>
                <canvas id="taskChart"></canvas>
            </div>

        </div>

    </div>

</div>

<script>
const ctx = document.getElementById('taskChart');

new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Completed', 'Pending'],
        datasets: [{
            data: [<?php echo $completed; ?>, <?php echo $pending; ?>],
            backgroundColor: ['#4f46e5','#c7d2fe']
        }]
    }
});
</script>

</body>
</html>
