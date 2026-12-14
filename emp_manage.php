<?php
session_start();
require_once "db.php";
require_once "common.php";

requireEmployee();

$dbh = connectDB();
$message = "";
$productId = (int)($_POST["product_id"] ?? $_GET["product_id"] ?? 0);

// Handle the update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save"])) {

    $price = filter_var($_POST["price"] ?? "", FILTER_VALIDATE_FLOAT);
    $stock = filter_var($_POST["in_stock"] ?? "", FILTER_VALIDATE_INT);
    $discontinued = isset($_POST["discontinued"]) ? 1 : 0;

    if ($price === false || $price < 0 || $stock === false || $stock < 0) {
        $message = "Price and stock must be numbers that are 0 or higher.";
    } else {
        try {
            $update = $dbh->prepare(
                "UPDATE Product
                SET price = :price,
                    in_stock = :in_stock,
                    discontinued = :discontinued
                WHERE product_id = :product_id"
            );

            // Start transaction
            $dbh->beginTransaction();

            // Identify the employee for the history trigger
            $dbh->exec(
                "SET @current_party_type = 'Employee',
                    @current_party_id = " . (int)$_SESSION["employee_id"]
            );

            // Update product; trigger writes the history record
            $update->execute([
                ":price" => $price,
                ":in_stock" => $stock,
                ":discontinued" => $discontinued,
                ":product_id" => $productId
            ]);

            // Clear employee information
            $dbh->exec(
                "SET @current_party_type = NULL, @current_party_id = NULL"
            );

            // Commit both changes
            $dbh->commit();

            $message = "Product updated.";

        } catch (PDOException $e) {
            if ($dbh->inTransaction()) {
                $dbh->rollBack();
            }

            // Make sure employee information does not carry over
            $dbh->exec(
                "SET @current_party_type = NULL, @current_party_id = NULL"
            );

            error_log($e->getMessage());
            $message = "Could not update the product. Please try again.";
        }
    }
}


// All products for the dropdown, including discontinued ones.
$products = $dbh->query(
    "SELECT product_id, product_name
     FROM Product
     ORDER BY product_name"
)->fetchAll(PDO::FETCH_ASSOC);

// The selected product
$product = false;
if ($productId > 0) {
    $stmt = $dbh->prepare(
        "SELECT product_id, product_name, price, in_stock, discontinued
         FROM Product
         WHERE product_id = :product_id"
    );
    $stmt->execute([":product_id" => $productId]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee - Manage Product</title>
</head>
<body>

<h1>Manage Product</h1>
    <form action="emp_main.php" method="post">
        <input type="submit" value="Back"> <br>
    </form>
<?php if ($message !== ""): ?>
    <p><?php echo h($message); ?></p>
<?php endif; ?>

<form method="get" action="emp_manage.php">
    <label>Product:
        <select name="product_id">
            <?php foreach ($products as $item): ?>
                <option value="<?php echo (int)$item["product_id"]; ?>"
                    <?php if ((int)$item["product_id"] === $productId) echo "selected"; ?>>
                    <?php echo h($item["product_name"]); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit">Select</button>
</form>

<?php if ($product): ?>

    <h2><?php echo h($product["product_name"]); ?></h2>

    <p>
        <a href="history.php?product_id=<?php echo (int)$product["product_id"]; ?>">
            View Product History
        </a>
    </p>

    <form method="post" action="emp_manage.php">
        <input type="hidden" name="product_id"
               value="<?php echo (int)$product["product_id"]; ?>">

        <p>
            <label>Price: $
                <input type="number" name="price" min="0" step="0.01" required
                       value="<?php echo h($product["price"]); ?>">
            </label>
        </p>

        <p>
            <label>Stock:
                <input type="number" name="in_stock" min="0" step="1" required
                       value="<?php echo (int)$product["in_stock"]; ?>">
            </label>
        </p>

        <p>
            <label>
                <input type="checkbox" name="discontinued"
                    <?php if ((int)$product["discontinued"] === 1) echo "checked"; ?>>
                Discontinued
            </label>
        </p>

        <button type="submit" name="save">Save Changes</button>
    </form>

<?php endif; ?>

</body>
</html>
