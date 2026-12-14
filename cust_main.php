
<?php
// Customer UI + calls into business logic

session_start();
require_once "common.php";
require_once "db.php";

requireCustomer();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Store</title>
</head>

<body>

    <h1>Welcome to Store!</h1>

    <p>
        Hello, <?php echo h($_SESSION["username"]); ?>!
    </p>

    <h2>Customer Menu</h2>

    <ul>
        <li>
            <a href="cust_products.php">Browse Products</a>
        </li>

        <li>
            <a href="cust_cart.php">View Shopping Cart</a>
        </li>

        <li>
            <a href="cust_orders.php">View My Orders</a>
        </li>
    </ul>

    <form action="cust_change_password.php" method="post">
        <button type="submit" name="changePass">
            Change Password
        </button>
    </form>

    <form action="login.php" method="post">
        <button type="submit" name="logout">
            Log Out
        </button>
    </form>

</body>
</html>
