<?php
include "db.php";

if($_POST){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $file = $_FILES['photo']['name'];
    $tmp = $_FILES['photo']['tmp_name'];

    move_uploaded_file($tmp, "upload/".$file);

    $stmt = mysqli_prepare($conn, 
        "INSERT INTO users1(name,email,password,role,profile_pic) VALUES(?,?,?,?,?)"
    );

    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $password, $role, $file);
    mysqli_stmt_execute($stmt);

    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="/apexplanet/task3/style.css">
</head>

<body>

<div class="navbar">
    <h2>Register User</h2>
    <a href="dashboard.php">Dashboard</a>
</div>

<div class="container">
<div class="card">

<h2>Create Account</h2>

<form method="POST" enctype="multipart/form-data">

    <input name="name" placeholder="Name" required>
    <input name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="file" name="photo">

    <button>Register</button>

    <p style="text-align:center;">
        Already registered? <a href="login.php">Login</a>
    </p>

</form>

</div>
</div>

</body>
</html>