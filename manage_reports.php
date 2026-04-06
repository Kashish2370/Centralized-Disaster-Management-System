<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['email'])){
    header("Location: ../login.php");
    exit();
}

$res = mysqli_query($conn, "SELECT * FROM disasters ORDER BY id DESC");

// Optional: AI verification feedback for toast
$verifiedStatus = $_GET['verified'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Reports - Admin</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}

:root {
    /* Light Theme */
    --bg-color:#f5f7fa;             
    --sidebar-bg:#071d45;           
    --card-bg:#ffffff;               
    --navbar-bg:#071d45;             
    --text-color:#111827;            
    --text-light:#475569;            
    --border-color:#cbd5e1;          
    --btn-view-bg:#1d4ed8;           
    --btn-download-bg:#d6ad60;       
    --btn-verify-bg:linear-gradient(135deg,#16a34a,#22c55e);
    --btn-assign-bg:linear-gradient(135deg,#1d4ed8,#3b82f6);
    --btn-delete-bg:#dc2626;
    --status-pending-bg:#fde68a;     
    --status-pending-color:#b45309;
    --status-verified-bg:#dcfce7;    
    --status-verified-color:#166534;
    --toast-bg-verified:#16a34a;
    --toast-bg-pending:#facc15;
}

/* Dark Theme */
body.dark-theme {
    --bg-color:#0f172a;
    --sidebar-bg:#071d45;
    --card-bg:#1e293b;
    --navbar-bg:#071d45;
    --text-color:#e2e8f0;
    --text-light:#cbd5f5;
    --border-color:#374151;
    --btn-view-bg:#3b82f6;
    --btn-download-bg:#d6ad60;
    --btn-verify-bg:linear-gradient(135deg,#16a34a,#22c55e);
    --btn-assign-bg:linear-gradient(135deg,#3b82f6,#2563eb);
    --btn-delete-bg:#dc2626;
    --status-pending-bg:#fbbf24;
    --status-pending-color:#1f2937;
    --status-verified-bg:#16a34a;
    --status-verified-color:#f0fdf4;
    --toast-bg-verified:#16a34a;
    --toast-bg-pending:#facc15;
}

body{background:var(--bg-color);color:var(--text-color); display:flex;transition:0.3s;}

/* Sidebar */
.sidebar{
    width:230px;height:100vh;background:var(--sidebar-bg);position:fixed;top:0;left:0;
    display:flex;flex-direction:column;transition:0.3s;
}
.sidebar h2{text-align:center;padding:20px;border-bottom:1px solid var(--border-color);color:#fff;font-size:20px;}
.sidebar a{display:block;padding:14px 20px;color:#cbd5e1;text-decoration:none;transition:0.3s;}
.sidebar a:hover{background:#0a2c66;color:#fff;}

/* Main */
.main{
    margin-left:230px;width:100%;min-height:100vh;display:flex;flex-direction:column;align-items:center;padding-bottom:40px;transition:0.3s;
}

/* Navbar */
.navbar{
    background:var(--navbar-bg);padding:15px 25px;width:100%;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--border-color);position:sticky;top:0;z-index:10;transition:0.3s;
}
.navbar h3{color:var(--text-color);font-size:20px;}
.navbar-actions{display:flex;gap:10px;}
.logout-btn{background:#1d4ed8;color:white;padding:8px 15px;border-radius:6px;text-decoration:none;font-weight:500;cursor:pointer;}
.btn-toggle{background:#f59e0b;color:#fff;border:none;padding:8px 15px;border-radius:6px;cursor:pointer;font-weight:500;transition:0.3s;}
.btn-toggle:hover{opacity:0.9;transform:translateY(-2px);}

/* Content */
.content{padding:30px;width:100%;max-width:1200px;}
.title{margin-bottom:25px;font-size:24px;color:var(--text-color);}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:30px;justify-items:center;}

/* Cards */
.card{
    background:var(--card-bg);padding:25px;border-radius:15px;border:1px solid var(--border-color);
    box-shadow:0 10px 25px rgba(0,0,0,0.1);width:100%;max-width:350px;display:flex;flex-direction:column;transition:0.3s;
}
.card:hover{transform:translateY(-5px);box-shadow:0 15px 35px rgba(0,0,0,0.15);}
.card h4{margin-bottom:15px;font-size:18px;color:var(--text-color);}
.card p{font-size:14px;color:var(--text-light);margin-bottom:8px;}

/* Status */
.status{display:inline-block;padding:8px 14px;border-radius:25px;font-size:13px;margin-bottom:12px;font-weight:500;text-transform:capitalize;}
.pending{background:var(--status-pending-bg);color:var(--status-pending-color);}
.verified{background:var(--status-verified-bg);color:var(--status-verified-color);}

/* File box */
.file-box{margin:15px 0;padding:15px;background:var(--card-bg);border:1px solid var(--border-color);border-radius:12px;}
.file-box p{margin-bottom:10px;font-size:14px;color:var(--text-light);}

/* Actions */
.actions{margin-top:15px;display:flex;flex-wrap:wrap;}
.btn{padding:8px 14px;border-radius:8px;font-size:14px;margin:5px 5px 0 0;text-decoration:none;font-weight:500;transition:0.3s;cursor:pointer;}
.btn-view{background:var(--btn-view-bg);color:white;}
.btn-download{background:var(--btn-download-bg);color:black;}
.btn-verify{background:var(--btn-verify-bg);color:white;}
.btn-assign{background:var(--btn-assign-bg);color:white;}
.btn-delete{background:var(--btn-delete-bg);color:white;}
.btn:hover{transform:translateY(-2px);opacity:0.9;}

/* Spinner */
.spinner{border:3px solid #f3f3f3;border-top:3px solid #fff;border-radius:50%;width:16px;height:16px;animation:spin 1s linear infinite;display:inline-block;margin-left:8px;vertical-align:middle;}
@keyframes spin{0%{transform:rotate(0deg);}100%{transform:rotate(360deg);}}

/* Toast */
.toast{position:fixed;top:20px;left:50%;transform:translateX(-50%) translateY(-20px);padding:15px 20px;color:#fff;border-radius:6px;font-weight:500;box-shadow:0 5px 15px rgba(0,0,0,0.3);opacity:0;transition:0.5s;z-index:1000;}
.toast.show{opacity:1;transform:translateX(-50%) translateY(0);}
.toast.verified{background:var(--toast-bg-verified);}
.toast.pending{background:var(--toast-bg-pending);}

/* Responsive */
@media screen and (max-width:768px){
    .main{margin-left:0;padding:20px;}
    .grid{grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;}
    .card{max-width:100%;}
    .navbar{flex-direction:column;align-items:flex-start;gap:10px;}
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>CDMS Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="assign.php">Assign Tasks</a>
    <a href="manage_reports.php">Manage Reports</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">
    <div class="navbar">
        <h3>Manage Reports</h3>
        <div class="navbar-actions">
            <button id="theme-toggle" class="btn-toggle">🌙 Toggle Theme</button>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="content">
        <h2 class="title">All Disaster Reports</h2>
        <div class="grid">
        <?php while($row = mysqli_fetch_assoc($res)){ ?>
            <div class="card">
                <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                <p><strong>Type:</strong> <?php echo htmlspecialchars($row['type']); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
                <span class="status <?php echo strtolower($row['status']); ?>">
                    <?php echo htmlspecialchars($row['status']); ?>
                </span>

                <?php if(!empty($row['image'])){ ?>
                <div class="file-box">
                    <p>📄 <?php echo htmlspecialchars($row['image']); ?></p>
                    <a href="../uploads/<?php echo $row['image']; ?>" target="_blank" class="btn btn-view">View File</a>
                    <a href="../uploads/<?php echo $row['image']; ?>" download class="btn btn-download">Download</a>
                </div>
                <?php } ?>

                <div class="actions">
                    <a href="verify.php?id=<?php echo $row['id']; ?>" class="btn btn-verify">Verify</a>
                    <a href="assign.php?id=<?php echo $row['id']; ?>" class="btn btn-assign">Assign</a>
                    <a href="delete_report.php?id=<?php echo $row['id']; ?>" class="btn btn-delete">Delete</a>
                </div>
            </div>
        <?php } ?>
        </div>
    </div>
</div>

<div id="toast" class="toast"></div>

<script>
document.addEventListener("DOMContentLoaded", ()=>{
    const body = document.body;
    const toggleBtn = document.getElementById('theme-toggle');
    const toast = document.getElementById('toast');

    if(localStorage.getItem('theme')==='dark'){ body.classList.add('dark-theme'); }

    toggleBtn.addEventListener('click', ()=>{
        body.classList.toggle('dark-theme');
        localStorage.setItem('theme', body.classList.contains('dark-theme')?'dark':'light');
    });

    const status = "<?php echo $verifiedStatus; ?>";
    if(status){
        toast.textContent = status.charAt(0).toUpperCase() + status.slice(1) + " by AI";
        toast.className='toast show '+status;
        setTimeout(()=>{ toast.classList.remove('show'); },4000);
    }

    function showToast(message,status){
        toast.textContent = message;
        toast.className='toast show '+status;
        setTimeout(()=>{ toast.classList.remove('show'); },4000);
    }

    document.querySelectorAll('.btn-verify').forEach(btn=>{
        btn.addEventListener('click', function(e){
            e.preventDefault();
            const reportId = this.href.split('id=')[1];
            const card = this.closest('.card');
            if(this.disabled) return;
            this.disabled=true;
            let spinner = document.createElement('span');
            spinner.className='spinner';
            let originalText = this.textContent;
            this.textContent='AI is thinking...';
            this.appendChild(spinner);

            fetch('verify.php?id='+reportId)
            .then(res=>res.json())
            .then(data=>{
                this.textContent=originalText;
                this.disabled=false;
                if(data.success){
                    const statusBadge = card.querySelector('.status');
                    statusBadge.textContent=data.status;
                    statusBadge.className='status '+data.status;
                    showToast('AI Decision: '+data.aiDecision,data.status);
                } else showToast('Verification failed','pending');
            })
            .catch(err=>{
                this.textContent=originalText;
                this.disabled=false;
                showToast('Error verifying report','pending');
            });
        });
    });
});
</script>
</body>
</html>
