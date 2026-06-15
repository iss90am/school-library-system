<?php
include "auth.php";
include "db.php";

$user_id = $_SESSION['user_id'];

if(isset($_GET['return']))
{
    $id = $_GET['return'];

    mysqli_query($conn,"
    UPDATE borrows 
    SET return_date = CURDATE(), status='Returned'
    WHERE id=$id
    ");

    header("Location: my_books.php");
    exit;
}

$books = mysqli_query($conn,"
SELECT b.title, bo.*
FROM borrows bo
JOIN books b ON bo.book_id=b.id
WHERE bo.user_id=$user_id
ORDER BY bo.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Books</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="student-header">
<h2>My Books</h2>
<a href="student.php" class="logout-btn">Back</a>
</div>

<div class="dashboard">

<?php while($row=mysqli_fetch_assoc($books)) { ?>

<div class="card">

<h3><?php echo $row['title']; ?></h3>

<p>Borrow: <?php echo $row['borrow_date']; ?></p>
<p>Due: <?php echo $row['due_date']; ?></p>

<?php if($row['return_date']) { ?>
<p style="color:green;">Returned</p>
<?php } else { ?>

<a href="?return=<?php echo $row['id']; ?>">
Return Book
</a>

<?php
$today = date("Y-m-d");
if($today > $row['due_date']){
    $days = (strtotime($today)-strtotime($row['due_date']))/86400;
    $fine = $days * 1;
    echo "<p style='color:red'>Fine: $fine OMR</p>";
}
?>

<?php } ?>

</div>

<?php } ?>

</div>

</body>
</html>