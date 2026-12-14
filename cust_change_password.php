
<?php
session_start();
require_once "common.php";
require_once "db.php";

requireCustomer();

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
        // Verify the old password.
        $oldHash = hash("sha256", $oldPassword);

        $check = $dbh->prepare(
            "SELECT customer_id
             FROM Customer
             WHERE customer_id = ?
             AND password = ?"
        );

        $check->execute([
            $_SESSION["customer_id"],
            $oldHash
        ]);

        if (!$check->fetch()) {
            $message = "Your old password is incorrect.";
        } else {
            // Save the new password as a SHA-256 hash.
            $newHash = hash("sha256", $newPassword);

            $update = $dbh->prepare(
                "UPDATE Customer
                 SET password = ?
                 WHERE customer_id = ?"
            );

            $update->execute([
                $newHash,
                $_SESSION["customer_id"]
            ]);

            $message = "Password changed successfully.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Customer Password</title>
</head>
<body>

    <h1>Change Your Password</h1>

    <?php if ($message !== ""): ?>
        <p><?php echo h($message); ?></p>
    <?php endif; ?>

    <form method="post" action="cust_change_password.php">

        <label>Old Password:</label>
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

    <p><a href="cust_main.php">Back to Store Home</a></p>

</body>
</html>
