<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "school_library"
);

if (!$conn) {
    die("Database Connection Failed");
}
?>