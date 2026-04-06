<?php
session _start();
require 'db.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHEREusername = ? AND password = ?");
    $stmt->execute([$username, $password]);

    if($stmt->rowCount() > 0){
        $_SESSION['user'] =$username;
        header("Location; dashboard.php");
        exit();
    }else{
        $error = "Invalid Username or Password";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>CIE BALUYOS</h2>
    <h3>LOGIN_SYSTEM</h3>

    <?php if (!empty($error)) echo "<p style = "

<form method = "POST">
    <label>User Name: </label><br>
    <input type = "text" name = "username"><br>
    <label>Password:</label><br>
    <input type = "password" name = "password"><br>
    <button type = "">Login</button>
</form>


