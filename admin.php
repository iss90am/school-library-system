<?php
include "auth.php";
include "db.php";

if($_SESSION['role'] != 'admin'){
    die("Access Denied");
}

$total_users = mysqli_fetch_row(
    mysqli_query($conn,"SELECT COUNT(*) FROM users")
)[0];

$total_books = mysqli_fetch_row(
    mysqli_query($conn,"SELECT COUNT(*) FROM books")
)[0];

$total_borrows = mysqli_fetch_row(
    mysqli_query($conn,"SELECT COUNT(*) FROM borrows")
)[0];

$users = mysqli_query($conn,"SELECT * FROM users");
$books = mysqli_query($conn,"
SELECT books.*, subjects.subject_name
FROM books
LEFT JOIN subjects ON books.subject_id = subjects.id
");

$borrows = mysqli_query($conn,"
SELECT borrows.*, users.fullname, books.title
FROM borrows
JOIN users ON borrows.user_id = users.id
JOIN books ON borrows.book_id = books.id
ORDER BY borrows.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>
body{
    font-family: Arial;
    background:#f4f4f4;
    margin:0;
}

.header{
    background:#6f42c1;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header a{
    color:white;
    text-decoration:none;
    background:red;
    padding:8px 15px;
    border-radius:5px;
}

.container{
    width:95%;
    margin:auto;
    padding:20px;
}

.cards{
    display:flex;
    gap:20px;
    margin-bottom:30px;
}

.card{
    flex:1;
    background:white;
    padding:20px;
    text-align:center;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,.1);
}

.card h2{
    color:#6f42c1;
    margin:0;
    font-size:35px;
}

.section{
    background:white;
    margin-bottom:25px;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#6f42c1;
    color:white;
    padding:10px;
}

table td{
    border:1px solid #ddd;
    padding:10px;
}

h3{
    color:#6f42c1;
}
</style>

</head>
<body>

<div class="header">
    <h2>School Library - Admin Dashboard</h2>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

    <div class="cards">

        <div class="card">
            <h2><?php echo $total_users; ?></h2>
            <p>Total Users</p>
        </div>

        <div class="card">
            <h2><?php echo $total_books; ?></h2>
            <p>Total Books</p>
        </div>

        <div class="card">
            <h2><?php echo $total_borrows; ?></h2>
            <p>Total Borrow Records</p>
        </div>

    </div>

    <div class="section">
        <h3>Users</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
            </tr>

            <?php while($user=mysqli_fetch_assoc($users)){ ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo $user['fullname']; ?></td>
                <td><?php echo $user['email']; ?></td>
                <td><?php echo $user['role']; ?></td>
            </tr>
            <?php } ?>

        </table>
    </div>

    <div class="section">
        <h3>Books</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Book Title</th>
                <th>Subject</th>
                <th>Price</th>
            </tr>

            <?php while($book=mysqli_fetch_assoc($books)){ ?>
            <tr>
                <td><?php echo $book['id']; ?></td>
                <td><?php echo $book['title']; ?></td>
                <td><?php echo $book['subject_name']; ?></td>
                <td><?php echo $book['book_price']; ?> OMR</td>
            </tr>
            <?php } ?>

        </table>
    </div>

    <div class="section">
        <h3>Borrow Records</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Book</th>
                <th>Borrow Date</th>
                <th>Due Date</th>
                <th>Return Date</th>
                <th>Status</th>
            </tr>

            <?php while($borrow=mysqli_fetch_assoc($borrows)){ ?>
            <tr>
                <td><?php echo $borrow['id']; ?></td>
                <td><?php echo $borrow['fullname']; ?></td>
                <td><?php echo $borrow['title']; ?></td>
                <td><?php echo $borrow['borrow_date']; ?></td>
                <td><?php echo $borrow['due_date']; ?></td>
                <td><?php echo $borrow['return_date']; ?></td>
                <td><?php echo $borrow['status']; ?></td>
            </tr>
            <?php } ?>

        </table>
    </div>

</div>

</body>
</html>