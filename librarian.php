<?php
include "auth.php";
include "db.php";

if($_SESSION['role'] != 'librarian'){
    die("Access Denied");
}

/* إضافة كتاب */
if(isset($_POST['add_book'])){
    $title = $_POST['title'];
    $subject_id = $_POST['subject_id'];

    mysqli_query($conn,"
    INSERT INTO books(title,subject_id)
    VALUES('$title',$subject_id)
    ");
}

/* حذف كتاب */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM books WHERE id=$id");
}

/* الاستعارات */
$rows = mysqli_query($conn,"
SELECT 
bo.*,
u.fullname,
b.title
FROM borrows bo
JOIN users u ON u.id=bo.user_id
JOIN books b ON b.id=bo.book_id
ORDER BY bo.id DESC
");

/* الكتب */
$books = mysqli_query($conn,"SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
<title>Librarian Dashboard</title>
<link rel="stylesheet" href="style.css">

<style>
.librarian-header{
    background:#198754;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
}

.section{
    margin:20px;
    padding:20px;
    background:white;
    border-radius:10px;
}

.delete-btn{
    color:white;
    background:red;
    padding:5px 10px;
    text-decoration:none;
    border-radius:5px;
}
</style>

</head>
<body>

<div class="librarian-header">
    <h2>📚 Librarian Panel</h2>
    <a href="logout.php" style="color:white;">Logout</a>
</div>

<div class="section">

<h2>Add New Book</h2>

<form method="POST">

<input type="text" name="title" placeholder="Book Title" required>
<br><br>

<input type="number" name="subject_id" placeholder="Subject ID" required>
<br><br>

<button name="add_book">Add Book</button>

</form>

</div>

<div class="section">

<h2>Borrowed Books</h2>

<?php while($r=mysqli_fetch_assoc($rows)) { ?>

<div class="card">

<h3><?php echo $r['title']; ?></h3>

<p><b>Student:</b> <?php echo $r['fullname']; ?></p>
<p><b>Borrow Date:</b> <?php echo $r['borrow_date']; ?></p>
<p><b>Due Date:</b> <?php echo $r['due_date']; ?></p>
<p><b>Return Date:</b> <?php echo $r['return_date']; ?></p>

</div>

<?php } ?>

</div>

<div class="section">

<h2>All Books</h2>

<?php while($b=mysqli_fetch_assoc($books)) { ?>

<div class="card">

<h3><?php echo $b['title']; ?></h3>

<a class="delete-btn"
href="?delete=<?php echo $b['id']; ?>">
Delete
</a>

</div>

<?php } ?>

</div>

</body>
</html>