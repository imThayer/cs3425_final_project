<!DOCTYPE html>
<?php
// employee UI
session_start();
require_once "common.php";
requireEmployee();
?>
<html>
    <p>
        Hello, <?php echo h($_SESSION["username"]); ?>!
    </p>
    <form action="welcome.php" name="logout" method="post">
        <input type="submit" name="logout" value="Log out"> <br>
    </form>
    <form action="emp_manage.php" method="post">
        <input type="submit" value="Manage Products">
    </form>
</html>