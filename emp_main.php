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
    <form action="emp_manage.php" method="post">
        <input type="Manage Products">
    </form>
</html>