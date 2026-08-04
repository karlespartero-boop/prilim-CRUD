<?php
require_once 'includes/auth_check.php';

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - Shoe Store System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <?php include 'includes/sidebar.php'; ?>
    <div class="container-fluid px-4 pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Inventory Management</h1>
                <p class="text-muted mb-0">Manage shoe inventory items, view stock, and edit details.</p>
            </div>
            <a href="add_product.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Product</a>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Live search by item name, brand, supplier, or category...">
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Brand & Supplier</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Available Stock</th>
                                <th>Issues / BO</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($products) > 0): ?>
                                <?php foreach ($products as $item): ?>
                                    <tr>
                                        <td><span class="badge bg-light text-dark border">#<?= $item['product_id'] ?></span></td>
                                        <td class="fw-bold"><?= htmlspecialchars($item['product_name']) ?></td>
                                        <td>
                                            <?= htmlspecialchars($item['brand_name'] ?? 'Unassigned') ?><br>
                                            <small class="text-muted"><?= htmlspecialchars($item['supplier_name'] ?? 'N/A') ?></small>
                                        </td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($item['category_name'] ?? 'Unassigned') ?></span></td>
                                        <td class="fw-semibold">₱<?= number_format($item['price'], 2) ?></td>
                                        <td>
                                            <?php if ($item['stock_quantity'] <= 5): ?>
                                                <span class="badge bg-danger"><?= $item['stock_quantity'] ?> units (Low)</span>
                                            <?php else: ?>
                                                <span class="badge bg-success"><?= $item['stock_quantity'] ?> units</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($item['reported_issues'] > 0): ?>
                                                <span class="badge bg-warning text-dark"><i class="bi bi-flag me-1"></i><?= $item['reported_issues'] ?> flagged</span>
                                            <?php else: ?>
                                                <span class="text-muted small">Clean</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <a href="add_product.php?edit=<?= $item['product_id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                                <i class="bi bi-pencil me-1"></i> Edit
                                            </a>
                                            <a href="inventory.php?delete=<?= $item['product_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this product?')">
                                                <i class="bi bi-trash me-1"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">No inventory products found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>