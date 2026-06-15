<?php
include "auth.php";
include "db.php";

$subject_id = $_GET['id'];

$subject = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM subjects WHERE id=$subject_id")
);

$books = mysqli_query($conn,"SELECT * FROM books WHERE subject_id=$subject_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="student-header">
    <h2><?php echo $subject['subject_name']; ?></h2>
    <a href="student.php" class="logout-btn">Back</a>
</div>

<div class="dashboard">

<?php while($book = mysqli_fetch_assoc($books)) { ?>

<div class="card">
    <h3><?php echo $book['title']; ?></h3>

    <a href="borrow.php?id=<?php echo $book['id']; ?>">
        Borrow Book
    </a>
</div>

<?php } ?>

</div>

</body>
</html>