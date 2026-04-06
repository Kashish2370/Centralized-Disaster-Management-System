
<?php  
session_start();
include("config/db.php"); 

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = trim($_POST['password']);

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);

        if($password == $user['password'] || password_verify($password, $user['password'])){
            
            $_SESSION['email'] = $email;
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'admin'){
                header("Location: admin/dashboard.php");
            } else {
                header("Location: volunteer/dashboard.php");
            }
            exit();

        } else {
            $error = "Invalid email or password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
/* ================= BASE STYLES ================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #0f172a; 
    color: #0f172a; /* dark navy */
}

/* ================= LOGIN CARD ================= */
.login-card {
    width: 340px;
    padding: 35px;
    border-radius: 15px;
    background: #ffffff; /* white card */
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    text-align: center;
    color: #0f172a;
    transition: 0.3s;
}

.login-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(216, 211, 211, 0.91);
}

/* ================= TITLE ================= */
.login-card h2 {
    margin-bottom: 25px;
    font-size: 24px;
    font-weight: 600;
    color: #0f172a;
}

/* ================= INPUT GROUP ================= */
.input-group {
    position: relative;
    margin-bottom: 20px;
}

.input-group input {
    width: 100%;
    padding: 12px 40px;
    border-radius: 8px;
    border: 1px solid #cbd5f5;
    outline: none;
    font-size: 14px;
    background: #f1f5f9; /* soft white input */
    color: #0f172a;
    transition: 0.3s;
}

.input-group input:focus {
    border: 2px solid #1e3a8a; /* navy accent */
    background: #ffffff;
}

.input-group i {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: #1e3a8a; /* navy icon */
}

.toggle-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    font-size: 14px;
    color: #1e3a8a;
}

/* ================= BUTTON ================= */
button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, #1e3a8a, #d6ad60); /* navy + beige */
    color: #ffffff;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

button:hover {
    opacity: 0.95;
    transform: translateY(-2px);
}

/* ================= ERROR ================= */
.error {
    background: rgba(220, 38, 38, 0.2);
    padding: 8px;
    border-radius: 5px;
    margin-bottom: 10px;
    color: #b91c1c;
    font-size: 13px;
}

/* ================= FOOTER ================= */
.footer {
    margin-top: 15px;
    font-size: 12px;
    color: #475569; /* secondary text color */
    opacity: 0.7;
}

/* ================= RESPONSIVE ================= */
@media screen and (max-width: 400px) {
    .login-card {
        width: 90%;
        padding: 25px;
    }
    .input-group input {
        padding: 10px 35px;
    }
    button {
        padding: 10px;
    }
}
</style>
<!-- Icons -->
<script src="https://kit.fontawesome.com/yourcode.js" crossorigin="anonymous"></script>

</head>

<body>

<div class="login-card">
    <h2>Welcome Back</h2>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">

        <div class="input-group">
            <i>📧</i>
            <input type="text" name="email" placeholder="Email" required>
        </div>

        <div class="input-group">
    <i>🔒</i>
    <input type="password" id="password" name="password" placeholder="Password" required>
    <span class="toggle-password" onclick="togglePassword()">👁️</span>
</div>

        <button type="submit">Login</button>

    </form>

    <div class="footer">
        CDMS System • Secure Login
    </div>
</div>

<script>
function togglePassword() {
    let pass = document.getElementById("password");

    if (pass.type === "password") {
        pass.type = "text";
    } else {
        pass.type = "password";
    }
}
</script>

</body>
</html>
