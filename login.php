<?php
session_start();
require "db.php";

if (isset($_POST["logout"])) {
    session_destroy();
    header("Location: welcome.php");
    exit;
}

if (isset($_POST["employee_select"])) {
    $_SESSION["login_type"] = "employee";
} elseif (isset($_POST["customer_select"])) {
    $_SESSION["login_type"] = "customer";
}

// If someone lands here without choosing, send them back
if (!isset($_SESSION["login_type"])) {
    header("Location: welcome.php");
    exit;
}


if (isset($_POST["login"])) {
    if (isset($_SESSION["login_type"]) =="employee"){
        if (emp_authenticate($_POST["username"], $_POST["password"]) ==1) {

            $_SESSION["username"] = $_POST["username"];

            header("Location: main.php");
            exit;

        } else {
            echo '<p style="color:red">incorrect username and password</p>';
        }
    } else if (isset($_SESSION["login_type"]) =="customer"){
        if (cust_authenticate($_POST["username"], $_POST["password"]) ==1) {

            $_SESSION["username"] = $_POST["username"];

            header("Location: main.php");
            exit;

        } else {
            echo '<p style="color:red">incorrect username and password</p>';
        }
    }
}
?>

<html>
    <head>
        <title>Login</title>
    </head>
    <body>
        <h1>Login</h1>

        <form action="login.php" method="post">
            <label>Username:</label>
            <input type="text" name="username">

            <br><br>

            <label>Password:</label>
            <input type="password" name="password">

            <br><br>

            <input type="submit" name="login" value="Log in"> <br>
        </form>
        <form action="welcome.php" method="post">
            <input type="submit" name="logout" value="back">
        </form>
    </body>
</html>
