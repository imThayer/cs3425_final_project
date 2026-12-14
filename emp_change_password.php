
<?php
session_start();
require_once "common.php";
require_once "db.php";

requireEmployee();

$dbh = connectDB();
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $oldPassword = $_POST["old_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if ($oldPassword === "" || $newPassword === "" || $confirmPassword === "") {
        $message = "Please fill in all password fields.";
    } elseif ($newPassword !== $confirmPassword) {
        $message = "New passwords do not match.";
    } elseif (strlen($newPassword) < 8) {
        $message = "New password must be at least 8 characters.";
    } else {
        // Verify the current password.
        $oldHash = hash("sha256", $oldPassword);

        $check = $dbh->prepare(
            "SELECT employee_id
             FROM Employee
             WHERE employee_id = ?
             AND password = ?"
        );

        $check->execute([
            $_SESSION["employee_id"],
            $oldHash
        ]);

        if (!$check->fetch()) {
            $message = "Your current password is incorrect.";
        } else {
            // Save the new password.
            $newHash = hash("sha256", $newPassword);

            $update = $dbh->prepare(
                "UPDATE Employee
                 SET password = ?, must_change_password = 0
                 WHERE employee_id = ?"
            );

            $update->execute([
                $newHash,
                $_SESSION["employee_id"]
            ]);

            $message = "Password changed successfully.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Employee Password</title>
</head>
<body>

    <h1>Change Your Password</h1>

    <?php if ($message !== ""): ?>
        <p><?php echo h($message); ?></p>
    <?php endif; ?>

    <form method="post" action="emp_change_password.php">

        <label>Current Password:</label>
        <input type="password" name="old_password" required>

        <br><br>

        <label>New Password:</label>
        <input type="password" name="new_password" required>

        <br><br>

        <label>Confirm New Password:</label>
        <input type="password" name="confirm_password" required>

        <br><br>

        <button type="submit">Change Password</button>

    </form>

    <p><a href="emp_main.php">Back to Employee Home</a></p>

</body>
</html>
