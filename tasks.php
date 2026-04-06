<?php
include("../includes/auth_check.php");
include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");

$user_id = $_SESSION['user']['id'];

$sql = "SELECT d.title, a.status 
        FROM assignments a
        JOIN disasters d ON a.disaster_id = d.id
        WHERE a.volunteer_id = $user_id";

$res = $conn->query($sql);
?>

<h2>My Tasks</h2>

<div class="container">
<?php while($row = $res->fetch_assoc()){ ?>
    <div class="card p-3 mb-3">
        <h4><?php echo $row['title']; ?></h4>
        <p class="text-primary"><?php echo $row['status']; ?></p>
    </div>
<?php } ?>
</div>
