<?php
require_once 'auth_check.php';

$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_stock = $pdo->query("SELECT SUM(stock_quantity) FROM products")->fetchColumn() ?? 0;
$total_value = $pdo->query("SELECT SUM(price * stock_quantity) FROM products")->fetchColumn() ?? 0;
$total_issues = $pdo->query("SELECT SUM(affected_quantity) FROM product_issues")->fetchColumn() ?? 0;

$report_items = $pdo->query("
    SELECT p.product_name, b.brand_name, b.supplier_name, c.category_name, p.price, m.campaign_name, m.discount_percentage
    FROM products p
    LEFT JOIN brands b ON p.brand_id = b.brand_id
    LEFT JOIN categories c ON p.category_id = c.category_id
    JOIN marketing_campaigns m ON p.product_id = m.product_id
    ORDER BY m.discount_percentage DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Shoe Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1>Dashboard Overview</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Welcome back, <?= htmlspecialchars($_SESSION['username']) ?></p>

        <div class="metrics-grid">
            <div class="card">
                <h3>Total Products</h3>
                <div class="metric-value"><?= number_format($total_products) ?></div>
            </div>
            <div class="card">
                <h3>Total Stock</h3>
                <div class="metric-value"><?= number_format($total_stock) ?></div>
            </div>
            <div class="card">
                <h3>Catalog Value</h3>
                <div class="metric-value">₱<?= number_format($total_value, 2) ?></div>
            </div>
            <div class="card">
                <h3>Defect & BO Stock</h3>
                <div class="metric-value" style="color: var(--danger);"><?= number_format($total_issues) ?></div>
            </div>
        </div>

        <h2>Active Promotional Report</h2>
        <br>
        <div class="data-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Brand & Supplier</th>
                        <th>Category</th>
                        <th>Original Price</th>
                        <th>Campaign Title</th>
                        <th>Discount Rate</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($report_items) > 0): ?>
                        <?php foreach ($report_items as $item): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($item['product_name']) ?></strong></td>
                                <td><?= htmlspecialchars($item['brand_name'] ?? 'Unassigned') ?> (<?= htmlspecialchars($item['supplier_name'] ?? 'N/A') ?>)</td>
                                <td><?= htmlspecialchars($item['category_name'] ?? 'Unassigned') ?></td>
                                <td>₱<?= number_format($item['price'], 2) ?></td>
                                <td><?= htmlspecialchars($item['campaign_name']) ?></td>
                                <td><span style="color: #059669; font-weight: bold;"><?= number_format($item['discount_percentage'], 0) ?>% OFF</span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center;">No active campaigns found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="js/main.js"></script>
</body>
</html>