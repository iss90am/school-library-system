<?php
session_start();
include "db.php";

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($query)>0)
    {
        $user = mysqli_fetch_assoc($query);

        if($password == $user['password'])
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            if($user['role']=="admin")
            {
                header("Location: admin.php");
                exit;
            }

            if($user['role']=="librarian")
            {
                header("Location: librarian.php");
                exit;
            }

            header("Location: student.php");
            exit;
        }
        else
        {
            $msg = "Incorrect Password";
        }
    }
    else
    {
        $msg = "User Not Found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Al Sahwa School Library</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="login-container">

<h1>Al Sahwa School Library</h1>

<h3>Welcome to School Library</h3>

<?php
if(isset($msg))
{
    echo "<p style='color:red'>$msg</p>";
}
?>

<form method="POST">

<input
type="email"
name="email"
placeholder="Email"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button name="login">
Login
</button>

</form>

<br>

<center>

<a href="register.php">
Create New Account
</a>

</center>

</div>

</body>
</html>