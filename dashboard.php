<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

// 🔥 ALWAYS FETCH LATEST DATA
$user_id = $_SESSION['user']['id'];
$res = mysqli_query($conn, "SELECT * FROM users1 WHERE id=$user_id");
$user = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="/apexplanet/task3/style.css">
</head>

<body>

<div class="navbar">
    <h2>Dashboard</h2>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

<div class="card">
    <h3>Welcome <?php echo $user['name']; ?> 👋</h3>
    <p>Role: <?php echo "Admin"; ?></p>

    <?php
    if($user['profile_pic']){
        echo "<img src='upload/".$user['profile_pic']."' width='100'>";
    } else {
        echo "No Image";
    }
    ?>
</div>

<!-- ADD USER BUTTON -->
<a href="register.php" class="btn">+ Add User</a>

<!-- USERS TABLE -->
<div class="card">

<h3>Users List</h3>

<table>
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM users1");

while($row = mysqli_fetch_assoc($result)){
    echo "<tr>
        <td>".$row['name']."</td>
        <td>".$row['email']."</td>
        <td>
            <a href='edit_user.php?id=".$row['id']."'>Edit</a> |
            <a href='delete_user.php?id=".$row['id']."' onclick='return confirm(\"Delete?\")'>Delete</a>
        </td>
    </tr>";
}
?>

</table>

</div>

</div>

</body>
</html>