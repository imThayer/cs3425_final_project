
<?php
session_start();
require_once "db.php";
require_once "common.php";

requireCustomer();

$dbh = connectDB();
$customerId = (int)$_SESSION["customer_id"];
$message = "";

// Remove an item from the cart.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["remove_item"])) {
    $productId = (int)$_POST["product_id"];

    $remove = $dbh->prepare(
        "DELETE FROM CartItem
         WHERE customer_id = :customer_id
         AND product_id = :product_id"
    );

    $remove->execute([
        ":customer_id" => $customerId,
        ":product_id" => $productId
    ]);

    $message = "Item removed from your cart.";
}

// Update an item's quantity.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_quantity"])) {
    $productId = (int)$_POST["product_id"];
    $quantity = (int)$_POST["quantity"];

    if ($quantity < 1) {
        $message = "Quantity must be at least 1.";
    } else {
        $update = $dbh->prepare(
            "UPDATE CartItem
             SET quantity = :quantity
             WHERE customer_id = :customer_id
             AND product_id = :product_id"
        );

        $update->execute([
            ":quantity" => $quantity,
            ":customer_id" => $customerId,
            ":product_id" => $productId
        ]);

        $message = "Cart quantity updated.";
    }
}

// Retrieve the customer's cart.
$stmt = $dbh->prepare(
    "SELECT p.product_id, p.product_name, p.price,
            c.quantity
     FROM CartItem c
     JOIN Product p ON c.product_id = p.product_id
     WHERE c.customer_id = :customer_id
     ORDER BY p.product_name"
);

$stmt->execute([":customer_id" => $customerId]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;

foreach ($cartItems as $item) {
    $total += (float)$item["price"] * (int)$item["quantity"];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Store - Shopping Cart</title>
</head>
<body>

<h1>My Shopping Cart</h1>

<p><a href="cust_main.php">Back to Store Home</a></p>
<p><a href="cust_products.php">Continue Shopping</a></p>

<?php if ($message !== ""): ?>
    <p><?php echo h($message); ?></p>
<?php endif; ?>

<?php if (count($cartItems) === 0): ?>

    <p>Your shopping cart is empty.</p>

<?php else: ?>

    <?php foreach ($cartItems as $item): ?>

        <div>
            <h2><?php echo h($item["product_name"]); ?></h2>

            <p>
                Price: $<?php echo number_format((float)$item["price"], 2); ?>
            </p>

            <form method="post" action="cust_cart.php">
                <input type="hidden" name="product_id"
                       value="<?php echo (int)$item["product_id"]; ?>">

                <label>Quantity:</label>
                <input type="number" name="quantity"
                       min="1" value="<?php echo (int)$item["quantity"]; ?>">

                <button type="submit" name="update_quantity">
                    Update
                </button>
            </form>

            <p>
                Subtotal: $
                <?php echo number_format(
                    (float)$item["price"] * (int)$item["quantity"], 2
                ); ?>
            </p>

            <form method="post" action="cust_cart.php">
                <input type="hidden" name="product_id"
                       value="<?php echo (int)$item["product_id"]; ?>">

                <button type="submit" name="remove_item">
                    Remove
                </button>
            </form>
        </div>

        <hr>

    <?php endforeach; ?>

    <h2>
        Cart Total: $<?php echo number_format($total, 2); ?>
    </h2>

    <form action="cust_checkout.php" method="post">
    <button type="submit">
        Proceed to Checkout
    </button>
    </form>

<?php endif; ?>

</body>
</html>
