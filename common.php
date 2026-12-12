// shared utilities (auth checks, validators, render helpers)

<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isCustomerLoggedIn()
{
    return isset($_SESSION["customer_id"])
        && isset($_SESSION["role"])
        && $_SESSION["role"] === "customer";
}

function isEmployeeLoggedIn()
{
    return isset($_SESSION["employee_id"])
        && isset($_SESSION["role"])
        && $_SESSION["role"] === "employee";
}

function requireCustomer()
{
    if (!isCustomerLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function requireEmployee()
{
    if (!isEmployeeLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function h($value)
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

?>
