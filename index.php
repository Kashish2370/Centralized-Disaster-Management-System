<!DOCTYPE html>
<html>
<head>
    <title>CDMS - Disaster Management System</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Times New Roman', Times, serif;
        }

        body{
    height:100vh;
    background: url('assets/background.jpeg');
    background-size:cover;
    background-position:center 40px;
    color:white;
}
        /* Navbar */
        .navbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:20px 50px;
        }

        .logo{
            font-size:22px;
            font-weight:bold;
        }

        .nav-links a{
            margin-left:20px;
            text-decoration:none;
            color:white;
            font-size:14px;
            transition:0.3s;
        }

        .nav-links a:hover{
            color:#93c5fd;
        }

        .btn{
            padding:8px 16px;
            border-radius:6px;
            background:linear-gradient(135deg,#1e3a8a,#3b82f6);
            color:white;
        }

        .hero{
    display:flex;
    flex-direction:column;
    justify-content:flex-start;
    align-items:center;
    text-align:center;
    height:80vh;
    padding-top:70px;  /* 🔥 move higher (adjust if needed) */
}
.hero-overlay{
    background: rgba(15, 23, 42, 0.6); /* navy transparent */
    padding:25px 40px;
    border-radius:8px;
    backdrop-filter: blur(6px);
    max-width:900px;
}

/* Text */
.hero h1{
    font-size:42px;
    margin-bottom:10px;
}


        .hero p{
            font-size:16px;
            max-width:600px;
            opacity:0.9;
            margin-bottom:25px;
        }

        .hero-buttons a{
            margin:10px;
            padding:12px 25px;
            border-radius:8px;
            text-decoration:none;
            font-weight:bold;
        }

        .primary{
            background:linear-gradient(135deg,#1e3a8a,#3b82f6);
            color:white;
        }

        .secondary{
            border:1px solid white;
            color:white;
        }

        /* Features */
        .features{
            display:flex;
            justify-content:center;
            gap:30px;
            padding:50px;
            background:#0f172a;
        }

        .feature-card{
            width:250px;
            padding:20px;
            border-radius:10px;
            background:#1e293b;
            text-align:center;
        }

        .feature-card h3{
            margin-bottom:10px;
        }

        /* Footer */
        .footer{
            text-align:center;
            padding:15px;
            background:#020617;
            font-size:13px;
            opacity:0.8;
        }

    </style>
</head>

<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">CDMS</div>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="login.php" class="btn">Login</a>
        <a href="register.php">Register</a>
    </div>
</div>

<div class="hero">
    
    <div class="hero-overlay">
        <h1>Disaster Management System</h1>
        <p>
            A smart platform to manage disaster reports, assign tasks to volunteers,
            and ensure rapid response during emergencies.
        </p>

        <div class="hero-buttons">
            <a href="login.php" class="primary">Get Started</a>
            <a href="register.php" class="secondary">Join as Volunteer</a>
        </div>
    </div>

</div>

<!-- Features -->
<div class="features">
    <div class="feature-card">
        <h3>📋 Task Management</h3>
        <p>Admins assign tasks and track volunteer progress in real time.</p>
    </div>

    <div class="feature-card">
        <h3>📍 Disaster Reporting</h3>
        <p>Volunteers submit detailed disaster reports with location and images.</p>
    </div>

    <div class="feature-card">
        <h3>📊 Dashboard</h3>
        <p>Monitor activities, reports, and response status efficiently.</p>
    </div>
</div>

<!-- Footer -->
<div class="footer">
    © 2026 CDMS | Built for Disaster Response & Management
</div>

</body>
</html>