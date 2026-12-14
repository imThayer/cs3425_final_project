
<?php
session_start();
require_once "db.php";
require_once "common.php";

requireEmployee();

$dbh = connectDB();

$productId = (int)($_GET["product_id"] ?? 0);

// Get product info
$stmt = $dbh->prepare(
    "SELECT product_id, product_name
     FROM Product
     WHERE product_id = :product_id"
);
$stmt->execute([":product_id" => $productId]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    exit("Product not found.");
}

// Get history for product
$stmt = $dbh->prepare(
    "SELECT *
     FROM PurchaseHistory
     WHERE product_id = :product_id
     ORDER BY action_date DESC, history_id DESC"
);

$stmt->execute([":product_id" => $productId]);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product History</title>
</head>
<body>

<h1>Product History</h1>

<h2><?php echo h($product["product_name"]); ?></h2>

<form action="emp_manage.php" method="get">
    <input type="hidden" name="product_id"
           value="<?php echo $productId; ?>">
    <button type="submit">Back to Manage Product</button>
</form>

<?php if (count($history) === 0): ?>

    <p>No history records found for this product.</p>

<?php else: ?>

    <table border="1" cellpadding="8">
        <tr>
            <th>Date</th>
            <th>Action</th>
            <th>Old Price</th>
            <th>New Price</th>
            <th>Price Change</th>
            <th>Old Stock</th>
            <th>New Stock</th>
            <th>Employee/Customer</th>
            <th>Party ID</th>
            <th>Order ID</th>
        </tr>

        <?php foreach ($history as $record): ?>

            <tr>
                <td><?php echo h($record["action_date"]); ?></td>

                <td><?php echo h($record["action"]); ?></td>

                <td>
                    <?php
                    echo $record["old_price"] !== null
                        ? "$" . number_format((float)$record["old_price"], 2)
                        : "—";
                    ?>
                </td>

                <td>
                    <?php
                    echo $record["new_price"] !== null
                        ? "$" . number_format((float)$record["new_price"], 2)
                        : "—";
                    ?>
                </td>

                <td>
                    <?php
                    if (
                        $record["old_price"] !== null &&
                        $record["new_price"] !== null
                    ) {
                        $oldPrice = (float)$record["old_price"];
                        $newPrice = (float)$record["new_price"];

                        if ($oldPrice > 0) {
                            $change = (($newPrice - $oldPrice) / $oldPrice) * 100;
                            echo number_format($change, 2) . "%";
                        } elseif ($newPrice == 0) {
                            echo "0.00%";
                        } else {
                            echo "N/A";
                        }
                    } else {
                        echo "—";
                    }
                    ?>
                </td>

                <td><?php echo h($record["old_stock"] ?? "—"); ?></td>

                <td><?php echo h($record["new_stock"] ?? "—"); ?></td>

                <td><?php echo h($record["party_type"] ?? "—"); ?></td>

                <td><?php echo h($record["party_id"] ?? "—"); ?></td>

                <td><?php echo h($record["order_id"] ?? "—"); ?></td>
            </tr>

        <?php endforeach; ?>

    </table>

<?php endif; ?>

</body>
</html>
