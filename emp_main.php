<?php
// employee UI
session_start();
require_once "common.php";
requireEmployee();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["logout"])) {
    $_SESSION = [];
    session_destroy();
    header("Location: welcome.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
    <p>
        Hello, <?php echo h($_SESSION["username"]); ?>!
    </p>
    <form action="emp_main.php" name="logout" method="post">
        <input type="submit" name="logout" value="Log out"> <br>
    </form>
    <form action="emp_manage.php" method="post">
        <input type="submit" value="Manage Products">
    </form>
</html>
