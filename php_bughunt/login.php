<?php
require "debug.php";
session_start()

if (isset($_POST["login"])) {
    if ($_POST["username"] == "Mary" && $_POST["password"] = "Hello") {
        $_SESSION["username"] = $_POST["username"];
        header("LOCATION:main.php");
        exit;
    } else {
        echo "<p style='color:red'>incorrect username and password</p>";
    }
}
?>
<html>
<body>
<h2>Mini Bank login</h2>
<form method="post" action="login.php">
  username: <input type="text" name="user"><br>
  password: <input type="password" name="password"><br>
  <input type="submit" name="login" value="login">
</form>
</body>
</html>
