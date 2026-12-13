<?php
session_start();
require_once "db.php";
require_once "common.php";

$dbh = connectDB();

// Retrieve active products.
$stmt = $dbh->prepare(
    "SELECT product_id, product_name, product_description,
            price, in_stock, category_name, img
     FROM Product
     WHERE discontinued = 0
     ORDER BY category_name, product_name"
);

$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Store - Products</title>
</head>
<body>

<form action="welcome.php" method="get">
    <button type="submit">Log In</button>
</form>

<h1>Store - Products</h1>

<?php if (count($products) === 0): ?>

    <p>No products are currently available.</p>

<?php else: ?>

    <?php foreach ($products as $product): ?>

        <div>
            <h2><?php echo h($product["product_name"]); ?></h2>

            <p><?php echo h($product["product_description"]); ?></p>

            <p>Category: <?php echo h($product["category_name"]); ?></p>

            <p>
                Price: $<?php echo number_format((float)$product["price"], 2); ?>
            </p>

            <p>
                Stock:
                <?php echo ((int)$product["in_stock"] > 0)
                    ? "Available"
                    : "Out of stock"; ?>
            </p>
        </div>

        <hr>

    <?php endforeach; ?>

<?php endif; ?>

</body>
</html>
