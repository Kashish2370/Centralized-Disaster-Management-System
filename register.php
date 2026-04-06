<?php 
include("config/db.php"); 
include("includes/header.php"); 

if(isset($_POST['register'])){
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = trim($_POST['password']); // raw password
    $role = trim(mysqli_real_escape_string($conn, $_POST['role']));

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);
    if(mysqli_num_rows($result) > 0){
        $error = "Email already registered!";
    } else {
        // Insert user into DB
        $query = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashed_password', '$role')";
        if(mysqli_query($conn, $query)){
            $success = "Registration successful! You can now login.";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<div class="container container-box d-flex justify-content-center">
  <div class="col-md-5">
    <h2 class="text-center">Register</h2>

    <?php 
    if(isset($error)){
        echo "<p class='text-danger'>$error</p>";
    }
    if(isset($success)){
        echo "<p class='text-success'>$success</p>";
    }
    ?>

    <form method="POST">
        <input class="form-control mb-3" type="text" name="name" placeholder="Name" required>
        <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
        <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
        <select class="form-control mb-3" name="role">
            <option value="volunteer">Volunteer</option>
            <option value="admin">Admin</option>
        </select>
        <button class="btn btn-primary w-100" name="register">Register</button>
    </form>
  </div>
</div>

<?php include("includes/footer.php"); ?>

