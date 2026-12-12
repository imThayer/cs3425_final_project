<?php// customer UI + calls into business logic

session_start();
require "common.php";
require "db.php";
requireCustomer();

?>

<html>
    <title>Customer Main Page</title>
    <head>Welcome Customer</head>
    <body>
        <form action="welcome.php" method="post">
            <input type="submit" name="logout" value="Log out">
        </form>
    </body>
</html>