
<?php
session_start();
require_once "db.php";
require_once "common.php";

requireCustomer();

$dbh = connectDB();
$customerId = (int)$_SESSION["customer_id"];

// Retrieve this customer's orders.
$stmt = $dbh->prepare(
    "SELECT order_id, order_status, order_date, total
     FROM Orders
     WHERE customer_id = :customer_id
     ORDER BY order_date DESC, order_id DESC"
);

$stmt->execute([":customer_id" => $customerId]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get the selected order, if one was requested.
$selectedOrder = null;
$orderItems = [];

if (isset($_GET["order_id"])) {
    $orderId = (int)$_GET["order_id"];

    // Make sure this order belongs to the logged-in customer.
    $orderCheck = $dbh->prepare(
        "SELECT order_id, order_status, order_date, total
         FROM Orders
         WHERE order_id = :order_id
         AND customer_id = :customer_id"
    );

    $orderCheck->execute([
        ":order_id" => $orderId,
        ":customer_id" => $customerId
    ]);

    $selectedOrder = $orderCheck->fetch(PDO::FETCH_ASSOC);

    if ($selectedOrder) {
        $itemQuery = $dbh->prepare(
            "SELECT p.product_name, oi.quantity, oi.ordered_price
             FROM OrderItem oi
             JOIN Product p ON oi.product_id = p.product_id
             WHERE oi.order_id = :order_id"
        );

        $itemQuery->execute([":order_id" => $orderId]);
        $orderItems = $itemQuery->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Store - My Orders</title>
</head>
<body>

<h1>My Orders</h1>

<p><a href="cust_main.php">Back to Store Home</a></p>

<?php if (count($orders) === 0): ?>

    <p>You have not placed any orders yet.</p>

<?php else: ?>

    <h2>Order History</h2>

    <?php foreach ($orders as $order): ?>

        <div>
            <h3>Order #<?php echo (int)$order["order_id"]; ?></h3>

            <p>
                Date: <?php echo h($order["order_date"]); ?>
            </p>

            <p>
                Status: <?php echo h($order["order_status"]); ?>
            </p>

            <p>
                Total: $<?php echo number_format(
                    (float)$order["total"], 2
                ); ?>
            </p>

            <a href="cust_orders.php?order_id=<?php
                echo (int)$order["order_id"];
            ?>">
                View Order Details
            </a>
        </div>

        <hr>

    <?php endforeach; ?>

<?php endif; ?>

<?php if ($selectedOrder): ?>

    <h2>Details for Order #<?php echo (int)$selectedOrder["order_id"]; ?></h2>

    <?php foreach ($orderItems as $item): ?>

        <div>
            <p>Product: <?php echo h($item["product_name"]); ?></p>

            <p>Quantity: <?php echo (int)$item["quantity"]; ?></p>

            <p>
                Price at Purchase: $
                <?php echo number_format(
                    (float)$item["ordered_price"], 2
                ); ?>
            </p>

            <p>
                Subtotal: $
                <?php echo number_format(
                    (float)$item["ordered_price"] * (int)$item["quantity"],
                    2
                ); ?>
            </p>
        </div>

        <hr>

    <?php endforeach; ?>

<?php elseif (isset($_GET["order_id"])): ?>

    <p>That order could not be found.</p>

<?php endif; ?>

</body>
</html>
