<?php
include "db.php";

$title = $_POST['title'];
$subject_id = $_POST['subject_id'];

mysqli_query($conn,
"INSERT INTO books(title,subject_id)
VALUES('$title',$subject_id)");

header("Location: librarian.php");
exit;
?>