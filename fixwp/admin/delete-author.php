<?php
include "db/config.php";


$post_id = $_GET['id'];

$sql1 = "SELECT * FROM `post` WHERE post_id = '$post_id'";
$result = mysqli_query($conn, $sql1);
$row = mysqli_fetch_assoc($result);

unlink("upload/" . $row['post_img']);

$sql = "DELETE FROM `post` WHERE post_id = '$post_id'";

if (mysqli_query($conn, $sql)) {
    header("Location:/fixwp/admin/author.php");
} else {
    echo "<p style='color:red; margin:10px 0;'>Can't Delete the user Record.</p>";
}

mysqli_close($conn);
