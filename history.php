<?php
session_start();
require_once "db.php";
require_once "common.php";

requireEmployee();

?>
<!DOCTYPE html>
<html>
    <body>
        <form action="emp_manage.php" method="POST">
            <input type="submit" value="back">
        </form>
    </body>
</html>