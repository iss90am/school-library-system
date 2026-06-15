<?php
include "auth.php";
include "db.php";

$subjects = mysqli_query($conn,"SELECT * FROM subjects");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="student-header">
    <h2>Welcome, <?php echo $_SESSION['fullname']; ?></h2>

    <a href="my_books.php" class="logout-btn">My Books</a>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="dashboard">

<h2>School Subjects</h2>

<?php while($subject = mysqli_fetch_assoc($subjects)) { ?>

    <div class="card">

        <h3><?php echo $subject['subject_name']; ?></h3>

        <br>

        <a href="subject_books.php?id=<?php echo $subject['id']; ?>">
            View Books
        </a>

    </div>

<?php } ?>

</div>

</body>
</html>