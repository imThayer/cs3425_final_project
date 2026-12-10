
<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
require "db.php";
?>

<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 8px;
}
</style>

<?php
if (isset($_POST["accounts"])) {
    $accounts = get_accounts($_SESSION["username"]);
?>
    <h2>Your Accounts</h2>
    <table>
        <tr>
            <th>Account</th>
            <th>Balance</th>
        </tr>
        <?php
        foreach ($accounts as $row) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row[0]) . "</td>";
            echo "<td>$" . number_format((float)$row[1], 2) . "</td>";
            echo "</tr>";
        }
        ?>

    </table>
<?php
}

if (isset($_POST["transfer"])) {
    $accounts = get_accounts($_SESSION["username"]);
?>
    <h2>Transfer Money</h2>
    <form action="bankoperation.php" method="post">
        <label>From Account:</label>
        <select name="from" required>
            <?php
            foreach ($accounts as $row) {
                echo "<option value='" . htmlspecialchars($row[0]) . "'>";
                echo htmlspecialchars($row[0]);
                echo "</option>";
            }
            ?>
        </select>
        <br><br>
        <label>To Account:</label>
        <select name="to" required>
            <?php
            foreach ($accounts as $row) {
                echo "<option value='" . htmlspecialchars($row[0]) . "'>";
                echo htmlspecialchars($row[0]);
                echo "</option>";
            }
            ?>
        </select>
        <br><br>
        <label>Amount:</label>
        <input type="number"
               name="amount"
               min="0.01"
               step="0.01"
               required>
        <br><br>
        <input type="submit" name="confirm" value="Confirm">
    </form>
<?php
}

if (isset($_POST["confirm"])) {
    $from = $_POST["from"];
    $to = $_POST["to"];
    $amount = $_POST["amount"];
    $user = $_SESSION["username"];
    if ($from == $to) {
        $result = "Cannot transfer to the same account.";
    } else {
        $result = transfer($from, $to, $amount, $user);
    }
    echo "<h3>" . htmlspecialchars($result) . "</h3>";
}
?>

<br>
<a href="main.php">Back to Main Menu</a>
