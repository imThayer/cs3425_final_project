
<?php
session_start();
require_once "db.php";
require_once "common.php";

requireCustomer();

$dbh = connectDB();
$customerId = (int)$_SESSION["customer_id"];

$message = "";
$orderId = null;

// Process checkout when the customer confirms.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["checkout"])) {

    try {
        $stmt = $dbh->prepare("CALL checkout(:customer_id)");
        $stmt->execute([
            ":customer_id" => $customerId
        ]);

        $stmt->closeCursor();

        $message = "Your order was placed successfully!";

        // Find the newest order belonging to this customer.
        $orderQuery = $dbh->prepare(
            "SELECT order_id
             FROM Orders
             WHERE customer_id = :customer_id
             ORDER BY order_date DESC, order_id DESC
             LIMIT 1"
        );

        $orderQuery->execute([
            ":customer_id" => $customerId
        ]);

        $orderId = $orderQuery->fetchColumn();

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $message = "Checkout could not be completed. Please check your cart and product availability.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Store - Checkout</title>
</head>
<body>

<h1>Store - Checkout</h1>

<p><a href="cust_cart.php">Back to Shopping Cart</a></p>

<?php if ($message !== ""): ?>

    <p><?php echo h($message); ?></p>

    <?php if ($orderId !== false && $orderId !== null): ?>
        <h2>Order Confirmation</h2>
        <p>Your order number is: <?php echo h($orderId); ?></p>
        <p><a href="cust_main.php">Return to Store Home</a></p>
    <?php endif; ?>

<?php else: ?>

    <p>Ready to place your order?</p>

    <form method="post" action="cust_checkout.php">
        <button type="submit" name="checkout">
            Confirm Order
        </button>
    </form>

<?php endif; ?>

</body>
</html>
