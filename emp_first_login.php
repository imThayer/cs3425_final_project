
<?php
session_start();
require_once "common.php";
require_once "db.php";

requireEmployee();

$dbh = connectDB();

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if ($password === "" || $confirm === "") {
        $message = "Please fill in both password fields.";
    } elseif ($password !== $confirm) {
        $message = "Passwords do not match.";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    } else {
        $hashedPassword = hash("sha256", $password);

        $stmt = $dbh->prepare("
            UPDATE Employee
            SET password = ?, must_change_password = 0
            WHERE employee_id = ?
        ");

        $stmt->execute([
            $hashedPassword,
            $_SESSION["employee_id"]
        ]);

        header("Location: emp_main.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Employee Password</title>
</head>
<body>
    <h2>Change Your Password</h2>

    <p>You must change your temporary password before continuing.</p>

    <?php if ($message !== ""): ?>
        <p><?php echo h($message); ?></p>
    <?php endif; ?>

    <form method="post" action="emp_change_password.php">
        <label>New Password:</label>
        <input type="password" name="password" required>
        <br><br>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required>
        <br><br>

        <button type="submit">Change Password</button>
    </form>
</body>
</html>
