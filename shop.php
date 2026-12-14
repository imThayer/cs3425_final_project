<?php
session_start();
require_once "db.php";
require_once "common.php";

$dbh = connectDB();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["logout"])) {
    $_SESSION = [];
    session_destroy();
    header("Location: shop.php");
    exit;
}

$isEmployee = isEmployeeLoggedIn();

// Retrieve active products.
// Retrieve all categories.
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

<form action="shop.php" method="get">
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

<?php if ($isEmployee): ?>

    <form action="shop.php" method="post">
        <button type="submit" name="logout">Log Out</button>
    </form>
    <form action="emp_main.php" method="get" style="display: inline;">
        <button type="submit">Back</button>
    </form>
    <form action="emp_manage.php" method="get" style="display: inline;">
        <button type="submit">Manage</button>
    </form>

<?php else: ?>

    <form action="welcome.php" method="get">
        <button type="submit">Log In</button>
    </form>

<?php endif; ?>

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
