<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$user = $_SESSION['user'];

echo "<h2>Welcome ".$user['name']."</h2>";
echo "<p>Role: ".$user['role']."</p>";

echo "<img src='upload/".$user['profile_pic']."' width='100'><br>";

echo "<a href='logout.php'>Logout</a><br><br>";

// DISPLAY USERS
$result = mysqli_query($conn, "SELECT * FROM users1");

echo "<table border=1>";
while($row = mysqli_fetch_assoc($result)){
    echo "<tr>
        <td>".$row['name']."</td>
        <td>".$row['email']."</td>
        <td><a href='edit_user.php?id=".$row['id']."'>Edit</a></td>
        <td><a href='delete_user.php?id=".$row['id']."' onclick='return confirm(\"Delete?\")'>Delete</a></td>
    </tr>";
}
echo "</table>";
?>