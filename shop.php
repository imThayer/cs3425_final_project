<!DOCTYPE html>
<html>
<?php
// shop, can browse products, add to cart, checkout
session_start();
require "db.php";

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: welcome.php");
    exit;
}
?>
    <body>
<?php
if (isset($_SESSION['username'])) {
        echo "<h1>Welcome to the Shop</h1>" . $_SESSION['username'];
        echo "<form action=\"shop.php\" method=\"post\">";
            echo "<input type=\"submit\" name=\"logout\" value=\"log out\">";
        echo "</form> <br>";
    } else {
        echo "<h1>Welcome to the Shop</h1>";
        echo "<form action=\"welcome.php\" method=\"post\">";
            echo "<input type=\"submit\" value=\"Log in\">";
        echo "</form> <br>";
    }
?>
    </body>

</html>
<?php
?>