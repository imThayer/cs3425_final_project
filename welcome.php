/* welcome page to select 
1. employee login 
2. customer login 
3. customer regristration
*/

<?php
session_start();
require "db.php";


?>
html>
    <head>
        <title>Welcome</title>
    </head>
    <body>
        <h1>Welcome</h1>
        <form action="login.php" method="post">
            <input type="submit" name="employee_select" value="Employee Login">
        </form>

        <form action="login.php" method="post">
            <input type="submit" name="customer_select" value="Customer Login">
        </form>

        <form action="cust_register.php" method="post">
            <input type="submit" name="customer_select" value="Customer Login">
        </form>
    </body>
</html>