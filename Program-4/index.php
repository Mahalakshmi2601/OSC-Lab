<?php
session_start();
include('db.php');
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);//mysql_query executes sql query on mysql database
    if(mysqli_num_rows($result) == 1) {//It returns the number of rows in the query result query 1 is equal to login successful and 0 is false statement.
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");///It redirects the user to dashboard after the successful login.
        exit(); ///it stop the execution of the script after the redirect.
    } else {
        echo ("Invalid username or password");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method = "post">
        Username 
        <input type="text" name="username" required><br><br>
        Password
        <input type="password" name="password" required><br><br>
        <input type="submit"  name="login" value="Login">
        </form>
</body>
</html>