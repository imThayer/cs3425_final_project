// Customer Registration Page

<?php
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["cancel"])) {
        header("Location: welcome.php");
        exit;
    }

    if (isset($_POST["register"])) {

        $username = trim($_POST["username"]);
        $password = $_POST["password"];
        $firstName = trim($_POST["first_name"]);
        $lastName = trim($_POST["last_name"]);
        $email = trim($_POST["email"]);
        $address = trim($_POST["address"]);

        if (
            $username === "" || $password === "" ||
            $firstName === "" || $lastName === "" ||
            $email === "" || $address === ""
        ) {
            $message = "Please complete all fields.";

        } elseif (
            strlen($username) > 16 ||
            strlen($firstName) > 32 ||
            strlen($lastName) > 32 ||
            strlen($email) > 100 ||
            strlen($address) > 50
        ) {
            $message = "One or more fields exceed the allowed length.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Please enter a valid email address.";

        } else {
            $result = registerCustomer(
                $username,
                $password,
                $firstName,
                $lastName,
                $email,
                $address
            );

            if ($result === true) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $message = $result;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Registration</title>
</head>
<body>

<h1>Create Customer Account</h1>

<?php if ($message !== ""): ?>
    <p style="color:red">
        <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
    </p>
<?php endif; ?>

<form action="cust_register.php" method="post">

    <label>Username:</label>
    <input type="text" name="username" maxlength="16" required>
    <br><br>

    <label>Password:</label>
    <input type="password" name="password" required>
    <br><br>

    <label>First Name:</label>
    <input type="text" name="first_name" maxlength="32" required>
    <br><br>

    <label>Last Name:</label>
    <input type="text" name="last_name" maxlength="32" required>
    <br><br>

    <label>Email:</label>
    <input type="email" name="email" maxlength="100" required>
    <br><br>

    <label>Address:</label>
    <input type="text" name="address" maxlength="50" required>
    <br><br>

    <button type="submit" name="register">Register</button>
    <button type="submit" name="cancel" formnovalidate>Cancel</button>

</form>

<p><a href="login.php">Already have an account? Log in</a></p>

</body>
</html>
