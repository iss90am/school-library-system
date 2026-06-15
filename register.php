<?php
include "db.php";

if(isset($_POST['register']))
{
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        $msg = "Email already exists";
    }
    else
    {
        mysqli_query($conn,
        "INSERT INTO users(fullname,email,password,role)
        VALUES('$fullname','$email','$password','student')");

        $success = "Registration completed successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">

<h1>Create Account</h1>

<?php
if(isset($msg))
{
    echo "<p style='color:red'>$msg</p>";
}

if(isset($success))
{
    echo "<p style='color:green'>$success</p>";
}
?>

<form method="POST">

<input
type="text"
name="fullname"
placeholder="Full Name"
required>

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

<button name="register">
Register
</button>

</form>

<br>

<center>
<a href="index.php">
Back to Login
</a>
</center>

</div>

</body>
</html>