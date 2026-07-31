<?php
require_once 'auth_check.php';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: inventory.php");
    exit();
}

$query = "
    SELECT p.*, b.brand_name, b.supplier_name, c.category_name, m.campaign_name, m.discount_percentage,
    COALESCE(SUM(i.affected_quantity), 0) as reported_issues
    FROM products p
    LEFT JOIN brands b ON p.brand_id = b.brand_id
    LEFT JOIN categories c ON p.category_id = c.category_id
    LEFT JOIN marketing_campaigns m ON p.product_id = m.product_id
    LEFT JOIN product_issues i ON p.product_id = i.product_id
    GROUP BY p.product_id
    ORDER BY p.product_id DESC
";
$products = $pdo->query($query)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1>Inventory Items</h1>
        <div class="search-container no-print" style="margin-top: 1rem;">
            <input type="text" id="searchInput" class="search-input" placeholder="🔍 Live Search items, suppliers, campaigns..." style="width: 100%; padding: 0.75rem;">
        </div>
        <br>
        <div class="data-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Brand & Supplier</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Available Stock</th>
                        <th>Issues / BO</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $item): ?>
                        <tr>
                            <td>#<?= $item['product_id'] ?></td>
                            <td><strong><?= htmlspecialchars($item['product_name']) ?></strong></td>
                            <td><?= htmlspecialchars($item['brand_name'] ?? 'Unassigned') ?><br><small style="color: var(--text-muted);"><?= htmlspecialchars($item['supplier_name'] ?? 'N/A') ?></small></td>
                            <td><?= htmlspecialchars($item['category_name'] ?? 'Unassigned') ?></td>
                            <td>₱<?= number_format($item['price'], 2) ?></td>
                            <td><?= $item['stock_quantity'] ?> units</td>
                            <td><span style="color: <?= $item['reported_issues'] > 0 ? 'var(--danger)' : 'inherit' ?>;"><?= $item['reported_issues'] ?> flagged</span></td>
                            <td class="no-print">
                                <a href="add_product.php?edit=<?= $item['product_id'] ?>">Edit</a> | 
                                <a href="inventory.php?delete=<?= $item['product_id'] ?>" class="btn-danger" onclick="return confirm('Delete item?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="js/main.js"></script>
</body>
</html>