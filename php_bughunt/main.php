<?php
require "debug.php";

if (!isset($_SESSION["username"])) {
    header("LOCATION:login.php");
    exit;
}
$user = $_SESSION["username"];
echo '<p>Welcome $user</p>';
echo '<p>Welcome to our online minibank!</p>';
?>
