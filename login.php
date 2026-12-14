
<?php
session_start();
require_once "db.php";

$error = "";

// Handle customer logout
if (isset($_POST["logout"])) {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php");
    exit;
}

if (isset($_POST["login"])) {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // Check customer login
    $customer = cust_authenticate($username, $password);

    if ($customer) {

        session_regenerate_id(true);

        $_SESSION["customer_id"] = $customer["customer_id"];
        $_SESSION["username"] = $customer["username"];
        $_SESSION["role"] = "customer";

        header("Location: cust_main.php");
        exit;
    }

    // Check employee login
    $employee = emp_authenticate($username, $password);

    if ($employee) {

        session_regenerate_id(true);

        $_SESSION["employee_id"] = $employee["employee_id"];
        $_SESSION["username"] = $employee["username"];
        $_SESSION["role"] = "employee";

        if ($employee["must_change_password"]) {
            header("Location: emp_change_password.php");
        } else {
            header("Location: emp_main.php");
        }

        exit;
    }

    $error = "Incorrect username or password.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

    <h1>Login</h1>

    <?php if ($error !== ""): ?>
        <p style="color:red">
            <?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?>
        </p>
    <?php endif; ?>

    <form action="login.php" method="post">

        <label>Username:</label>
        <input type="text" name="username" required>

        <br><br>

        <label>Password:</label>
        <input type="password" name="password" required>

        <br><br>

        <button type="submit" name="login">Log In</button>

    </form>

    <p>
        <a href="cust_register.php">Create a customer account</a>
    </p>
    <form action="welcome.php" method="get">
        <button type="submit">Back</button>
    </form>

</body>
</html>
