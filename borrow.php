<?php
include "auth.php";
include "db.php";

$user_id = $_SESSION['user_id'];
$book_id = $_GET['id'];

$book = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM books WHERE id=$book_id")
);

if(isset($_POST['agree']))
{
    $borrow_date = date("Y-m-d");
    $due_date = date("Y-m-d", strtotime("+7 days"));

    mysqli_query($conn,"
    INSERT INTO borrows(user_id,book_id,borrow_date,due_date)
    VALUES($user_id,$book_id,'$borrow_date','$due_date')
    ");

    header("Location: my_books.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borrow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="student-header">
    <h2>Borrow Book</h2>
</div>

<div class="login-container">

<h2><?php echo $book['title']; ?></h2>

<p>Rules:</p>
<ul>
<li>Late = Fine</li>
<li>Damage = 20 OMR</li>
<li>Return within 7 days</li>
</ul>

<form method="POST">
<button name="agree">I Agree</button>
</form>

</div>

</body>
</html>