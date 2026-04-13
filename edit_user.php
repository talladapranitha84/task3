<?php
include "db.php";

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM users1 WHERE id=$id");
$user = mysqli_fetch_assoc($result);

if($_POST){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    // image update (optional)
    if($_FILES['photo']['name']){
        $file = $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], "upload/".$file);

        mysqli_query($conn, "UPDATE users1 SET profile_pic='$file' WHERE id=$id");
    }

    $stmt = mysqli_prepare($conn, 
        "UPDATE users1 SET name=?, email=?, role=? WHERE id=?"
    );

    mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $role, $id);
    mysqli_stmt_execute($stmt);

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="/apexplanet/task3/style.css">
</head>

<body>

<div class="navbar">
    <h2>Edit User</h2>
    <a href="dashboard.php">Dashboard</a>
</div>

<div class="container">
<div class="card">

<h2>Update User</h2>

<form method="POST" enctype="multipart/form-data">

    <input name="name" value="<?php echo $user['name']; ?>">
    <input name="email" value="<?php echo $user['email']; ?>">

    <select name="role">
        <option <?php if($user['role']=="user") echo "selected"; ?>>user</option>
        <option <?php if($user['role']=="admin") echo "selected"; ?>>admin</option>
    </select>

    <input type="file" name="photo">

    <button>Update</button>

</form>

</div>
</div>

</body>
</html>