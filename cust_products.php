
<?php
session_start();
require_once "db.php";
require_once "common.php";

requireCustomer();

$dbh = connectDB();
$message = "";

// Handle Add to Cart
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_to_cart"])) {

    $productId = (int)$_POST["product_id"];
    $customerId = (int)$_SESSION["customer_id"];

    try {
        // Check that the product exists and is not discontinued.
        $check = $dbh->prepare(
            "SELECT product_id
             FROM Product
             WHERE product_id = :product_id
             AND discontinued = 0"
        );

        $check->execute([":product_id" => $productId]);

        if (!$check->fetch()) {
            $message = "That product is not available.";
        } else {
            // Add one item or increase its quantity.
            $add = $dbh->prepare(
                "INSERT INTO CartItem (customer_id, product_id, quantity)
                 VALUES (:customer_id, :product_id, 1)
                 ON DUPLICATE KEY UPDATE quantity = quantity + 1"
            );

            $add->execute([
                ":customer_id" => $customerId,
                ":product_id" => $productId
            ]);

            $message = "Product added to your cart!";
        }

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $message = "Could not add the product. Please try again.";
    }
}

$categoryStmt = $dbh->query(
    "SELECT DISTINCT category_name
     FROM Product
     ORDER BY category_name"
);

$categories = $categoryStmt->fetchAll(PDO::FETCH_COLUMN);

// Get selected category.
$selectedCategory = $_GET["category"] ?? "";

// Retrieve active products.
if ($selectedCategory !== "") {
    $stmt = $dbh->prepare(
        "SELECT product_id, product_name, product_description,
                price, in_stock, category_name, img
         FROM Product
         WHERE discontinued = 0
         AND category_name = :category
         ORDER BY product_name"
    );

    $stmt->execute(["category" => $selectedCategory]);
} else {
    $stmt = $dbh->prepare(
        "SELECT product_id, product_name, product_description,
                price, in_stock, category_name, img
         FROM Product
         WHERE discontinued = 0
         ORDER BY category_name, product_name"
    );

    $stmt->execute();
}

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Store - Products</title>
</head>
<body>

<h1>Store - Products</h1>
<form action="cust_cart.php" method="post">
    <input type="submit" value="View Shopping Cart">
</form>


<form action="cust_products.php" method="get">
    <label for="category">Choose a category:</label>

    <select name="category" id="category">
        <option value="">All Categories</option>

        <?php foreach ($categories as $category): ?>
            <option value="<?php echo h($category); ?>"
                <?php echo ($selectedCategory === $category)
                    ? "selected"
                    : ""; ?>>
                <?php echo h($category); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">View Products</button>
</form>

<p><a href="cust_main.php">Back to Store Home</a></p>

<?php if ($message !== ""): ?>
    <p><?php echo h($message); ?></p>
<?php endif; ?>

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

            <?php if ((int)$product["in_stock"] > 0): ?>
                <form method="post" action="cust_products.php">
                    <input type="hidden" name="product_id"
                           value="<?php echo (int)$product["product_id"]; ?>">

                    <button type="submit" name="add_to_cart">
                        Add to Cart
                    </button>
                </form>
            <?php else: ?>
                <p>Currently unavailable</p>
            <?php endif; ?>

        </div>

        <hr>

    <?php endforeach; ?>

<?php endif; ?>

</body>
</html>
