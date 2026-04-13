<?php
include "db.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM users1 WHERE id=$id");

echo "Deleted";
?>