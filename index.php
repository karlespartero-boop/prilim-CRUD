<?php
require_once 'includes/auth_check.php';

$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_stock = $pdo->query("SELECT SUM(stock_quantity) FROM products")->fetchColumn() ?? 0;
$total_value = $pdo->query("SELECT SUM(price * stock_quantity) FROM products")->fetchColumn() ?? 0;
$total_issues = $pdo->query("SELECT SUM(affected_quantity) FROM product_issues")->fetchColumn() ?? 0;
$total_brands = $pdo->query("SELECT COUNT(*) FROM brands")->fetchColumn();
$total_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$total_campaigns = $pdo->query("SELECT COUNT(*) FROM marketing_campaigns")->fetchColumn();

// Low stock items (stock <= 5)
$low_stock_items = $pdo->query("
    SELECT p.*, b.brand_name 
    FROM products p 
    LEFT JOIN brands b ON p.brand_id = b.brand_id 
    WHERE p.stock_quantity <= 5 
    ORDER BY p.stock_quantity ASC
")->fetchAll();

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Shoe Store System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <?php include 'includes/sidebar.php'; ?>
    <div class="container-fluid px-4 pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Dashboard Overview</h1>
                <p class="text-muted mb-0">Welcome back, <span class="fw-semibold text-dark"><?= htmlspecialchars($_SESSION['username']) ?></span></p>
            </div>
            <div class="d-flex gap-2">
                <a href="add_product.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Product</a>
                <a href="campaigns.php" class="btn btn-success"><i class="bi bi-megaphone me-1"></i> New Promo</a>
            </div>
        </div>

        <?php if (count($low_stock_items) > 0): ?>
            <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center mb-4 p-3 rounded-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-3 text-warning me-3"></i>
                <div class="flex-grow-1">
                    <strong class="d-block h6 mb-1">Low Stock Warning!</strong>
                    <span>There are <strong><?= count($low_stock_items) ?></strong> products with 5 or fewer units remaining in stock.</span>
                </div>
                <a href="inventory.php" class="btn btn-sm btn-dark text-nowrap ms-3">Review Inventory</a>
            </div>
        <?php endif; ?>

        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase text-muted fw-bold small">Total Products</span>
                            <h2 class="fw-bold mb-0 mt-1"><?= number_format($total_products) ?></h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle fs-3">
                            <i class="bi bi-tags"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase text-muted fw-bold small">Total Stock</span>
                            <h2 class="fw-bold mb-0 mt-1"><?= number_format($total_stock) ?></h2>
                        </div>
                        <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle fs-3">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase text-muted fw-bold small">Catalog Value</span>
                            <h2 class="fw-bold mb-0 mt-1 text-success">₱<?= number_format($total_value, 2) ?></h2>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle fs-3">
                            <i class="bi bi-cash-coin"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase text-muted fw-bold small">Defect & BO Stock</span>
                            <h2 class="fw-bold mb-0 mt-1 text-danger"><?= number_format($total_issues) ?></h2>
                        </div>
                        <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-circle fs-3">
                            <i class="bi bi-exclamation-octagon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-5">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold">BRANDS & SUPPLIERS</span>
                        <h4 class="fw-bold mb-0 mt-1"><?= number_format($total_brands) ?> Partners</h4>
                    </div>
                    <a href="brands.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold">SHOE CATEGORIES</span>
                        <h4 class="fw-bold mb-0 mt-1"><?= number_format($total_categories) ?> Types</h4>
                    </div>
                    <a href="categories.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold">ACTIVE PROMOTIONS</span>
                        <h4 class="fw-bold mb-0 mt-1"><?= number_format($total_campaigns) ?> Campaigns</h4>
                    </div>
                    <a href="campaigns.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h5 fw-bold mb-0"><i class="bi bi-percent me-2 text-danger"></i>Active Promotional Campaigns</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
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
                                        <td class="fw-bold"><?= htmlspecialchars($item['product_name']) ?></td>
                                        <td>
                                            <?= htmlspecialchars($item['brand_name'] ?? 'Unassigned') ?> 
                                            <small class="text-muted d-block">(Supplier: <?= htmlspecialchars($item['supplier_name'] ?? 'N/A') ?>)</small>
                                        </td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($item['category_name'] ?? 'Unassigned') ?></span></td>
                                        <td class="fw-semibold">₱<?= number_format($item['price'], 2) ?></td>
                                        <td><i class="bi bi-megaphone text-primary me-1"></i><?= htmlspecialchars($item['campaign_name']) ?></td>
                                        <td><span class="badge bg-success fs-6"><?= number_format($item['discount_percentage'], 0) ?>% OFF</span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No active promotional campaigns found.</td>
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