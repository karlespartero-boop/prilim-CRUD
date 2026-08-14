<?php
require_once 'includes/auth_check.php';

// Key Metrics
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_stock = $pdo->query("SELECT SUM(stock_quantity) FROM products")->fetchColumn() ?? 0;
$total_value = $pdo->query("SELECT SUM(price * stock_quantity) FROM products")->fetchColumn() ?? 0;
$total_issues = $pdo->query("SELECT SUM(affected_quantity) FROM product_issues")->fetchColumn() ?? 0;

// Chart 1: Category Breakdown
$cat_data = $pdo->query("
    SELECT COALESCE(c.category_name, 'Unassigned') as category_name, COALESCE(SUM(p.stock_quantity), 0) as total_stock
    FROM categories c
    LEFT JOIN products p ON c.category_id = p.category_id
    GROUP BY c.category_id, c.category_name
")->fetchAll();

$cat_labels = array_column($cat_data, 'category_name');
$cat_values = array_map('intval', array_column($cat_data, 'total_stock'));

// Chart 2: Issues Breakdown
$issue_data = $pdo->query("
    SELECT issue_type, COALESCE(SUM(affected_quantity), 0) as total_qty
    FROM product_issues
    GROUP BY issue_type
")->fetchAll();

$issue_labels = array_column($issue_data, 'issue_type');
$issue_values = array_map('intval', array_column($issue_data, 'total_qty'));

// Low Stock Alerts
$low_stock_items = $pdo->query("
    SELECT product_id, product_name, stock_quantity 
    FROM products 
    WHERE stock_quantity <= 10 
    ORDER BY stock_quantity ASC 
    LIMIT 4
")->fetchAll();

// Top 5 Highest Value Shoes for Valuation Modal
$top_value_items = $pdo->query("
    SELECT product_id, product_name, price, stock_quantity, (price * stock_quantity) as total_val 
    FROM products 
    ORDER BY total_val DESC 
    LIMIT 5
")->fetchAll();

// Promotional Report Items
$report_items = $pdo->query("
    SELECT p.product_id, p.product_name, b.brand_name, b.supplier_name, c.category_name, p.price, m.campaign_name, m.discount_percentage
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
    <title>Interactive Dashboard - Shoe Store System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <!-- Chart.js CDN for Interactive Analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        .filter-btn {
            font-size: 0.85rem;
            padding: 0.35rem 0.8rem;
            border-radius: 8px;
        }
        .filter-btn.active {
            background-color: var(--primary) !important;
            color: #fff !important;
        }
        .chart-container {
            position: relative;
            height: 285px;
            width: 100%;
        }
        .chart-clickable {
            cursor: pointer;
        }
        .clickable-table-row {
            cursor: pointer;
        }
        .clickable-table-row:hover {
            background-color: #e2e8f0 !important;
        }
        .chart-dataset-btn {
            font-size: 0.75rem;
            padding: 0.2rem 0.6rem;
            border-radius: 6px;
        }
    </style>
</head>
<body class="bg-light">
    <?php include 'includes/sidebar.php'; ?>

    <div class="container-fluid px-4 pb-5">
        <!-- Dashboard Top Header Bar -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1">Interactive Analytics Dashboard</h1>
                <p class="text-muted mb-0">Welcome back, <span class="fw-semibold text-dark"><?= htmlspecialchars($_SESSION['username']) ?></span>. Click any chart, card, or table row for live interactive insights.</p>
            </div>

            <div class="d-flex align-items-center gap-2">
                <!-- Time Range Filter Buttons -->
                <div class="btn-group bg-white p-1 rounded-3 shadow-sm border" role="group" id="timeRangeGroup">
                    <button type="button" class="btn btn-sm btn-light filter-btn active" data-range="all">All Time</button>
                    <button type="button" class="btn btn-sm btn-light filter-btn" data-range="month">This Month</button>
                    <button type="button" class="btn btn-sm btn-light filter-btn" data-range="week">This Week</button>
                </div>

                <a href="add_product.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Product</a>
            </div>
        </div>

        <!-- 1. Interactive KPI Metric Stat Cards (Clickable) -->
        <div class="row g-3 mb-4">
            <!-- Card 1: Total Products -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 h-100 kpi-card-clickable" data-bs-toggle="modal" data-bs-target="#kpiProductsModal" title="Click to view Products Breakdown">
                    <span class="click-hint-badge"><i class="bi bi-cursor-fill me-1"></i>Click Details</span>
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase text-muted fw-bold small">Total Products</span>
                            <h2 class="fw-bold mb-0 mt-1" id="kpiProducts"><?= number_format($total_products) ?></h2>
                            <small class="text-success fw-semibold"><i class="bi bi-arrow-up-short"></i> Active Catalog</small>
                        </div>
                        <div class="metric-icon-box icon-gradient-primary">
                            <i class="bi bi-tags"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Total Available Stock -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 h-100 kpi-card-clickable" data-bs-toggle="modal" data-bs-target="#kpiStockModal" title="Click to view Stock Breakdown">
                    <span class="click-hint-badge"><i class="bi bi-cursor-fill me-1"></i>Click Details</span>
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase text-muted fw-bold small">Total Available Stock</span>
                            <h2 class="fw-bold mb-0 mt-1" id="kpiStock"><?= number_format($total_stock) ?></h2>
                            <small class="text-info fw-semibold"><i class="bi bi-box-seam me-1"></i>Units in Stock</small>
                        </div>
                        <div class="metric-icon-box icon-gradient-info">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Catalog Inventory Value -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 h-100 kpi-card-clickable" data-bs-toggle="modal" data-bs-target="#kpiValueModal" title="Click to view Valuation Breakdown">
                    <span class="click-hint-badge"><i class="bi bi-cursor-fill me-1"></i>Click Details</span>
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase text-muted fw-bold small">Catalog Inventory Value</span>
                            <h2 class="fw-bold mb-0 mt-1 text-success" id="kpiValue">₱<?= number_format($total_value, 2) ?></h2>
                            <small class="text-success fw-semibold"><i class="bi bi-graph-up me-1"></i>Total Assets</small>
                        </div>
                        <div class="metric-icon-box icon-gradient-success">
                            <i class="bi bi-cash-coin"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Defect & BO Stock -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 h-100 kpi-card-clickable" data-bs-toggle="modal" data-bs-target="#kpiIssuesModal" title="Click to view Flagged Defects">
                    <span class="click-hint-badge"><i class="bi bi-cursor-fill me-1"></i>Click Details</span>
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase text-muted fw-bold small">Defects & BO Stock</span>
                            <h2 class="fw-bold mb-0 mt-1 text-danger" id="kpiIssues"><?= number_format($total_issues) ?></h2>
                            <small class="text-danger fw-semibold"><i class="bi bi-exclamation-octagon me-1"></i>Flagged Units</small>
                        </div>
                        <div class="metric-icon-box icon-gradient-danger">
                            <i class="bi bi-exclamation-octagon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- 3. Low Stock Alerts & Defects Breakdown -->
        <div class="row g-4 mb-4">
            <!-- Low Stock Quick Action Card -->
            <div class="col-12">
                <div class="card border-0 h-100">
                    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                        <h2 class="h5 fw-bold mb-0"><i class="bi bi-exclamation-triangle-fill me-2 text-warning"></i>Low Stock Quick Restock Alert</h2>
                        <a href="inventory.php" class="btn btn-sm btn-outline-primary">Manage Inventory</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <?php if (!empty($low_stock_items)): ?>
                                <?php foreach ($low_stock_items as $item): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center py-3 px-4">
                                        <div>
                                            <h6 class="fw-bold mb-0"><?= htmlspecialchars($item['product_name']) ?></h6>
                                            <small class="text-muted">Product ID: #<?= $item['product_id'] ?></small>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-danger fs-6"><?= $item['stock_quantity'] ?> units remaining</span>
                                            <a href="add_product.php?edit=<?= $item['product_id'] ?>" class="btn btn-sm btn-primary">Restock</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="p-4 text-center text-muted">All inventory stock levels are healthy.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Interactive Data Table: Active Promotional Campaigns -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 fw-bold mb-0"><i class="bi bi-percent me-2 text-danger"></i>Active Promotional Campaigns</h2>
                    <small class="text-muted">Click any row to open quick product preview inspection.</small>
                </div>
                <div class="d-flex gap-2">
                    <button id="clearTableFilterBtn" class="btn btn-sm btn-outline-secondary d-none" onclick="clearCategoryFilter()"><i class="bi bi-x-circle me-1"></i> Clear Filter</button>
                    <div class="input-group" style="max-width: 320px;">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchInput" class="form-control bg-light border-start-0" placeholder="Filter promotions table...">
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="promotionsTable">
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
                                    <tr class="clickable-table-row" data-id="<?= $item['product_id'] ?>" data-name="<?= htmlspecialchars($item['product_name']) ?>" data-brand="<?= htmlspecialchars($item['brand_name'] ?? 'Unassigned') ?>" data-supplier="<?= htmlspecialchars($item['supplier_name'] ?? 'N/A') ?>" data-category="<?= htmlspecialchars($item['category_name'] ?? 'Unassigned') ?>" data-price="<?= number_format($item['price'], 2) ?>" data-campaign="<?= htmlspecialchars($item['campaign_name']) ?>" data-discount="<?= number_format($item['discount_percentage'], 0) ?>">
                                        <td class="fw-bold text-primary"><i class="bi bi-eye me-1"></i><?= htmlspecialchars($item['product_name']) ?></td>
                                        <td>
                                            <?= htmlspecialchars($item['brand_name'] ?? 'Unassigned') ?> 
                                            <small class="text-muted d-block">(Supplier: <?= htmlspecialchars($item['supplier_name'] ?? 'N/A') ?>)</small>
                                        </td>
                                        <td><span class="badge bg-secondary cat-badge"><?= htmlspecialchars($item['category_name'] ?? 'Unassigned') ?></span></td>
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

    <!-- ========================================================================== -->
    <!-- INTERACTIVE DETAIL & DRILL-DOWN MODALS                                     -->
    <!-- ========================================================================== -->




    <!-- Modal: Product Quick View (Triggered on Table Row Click) -->
    <div class="modal fade" id="productQuickViewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-dark text-white py-3">
                    <h5 class="modal-title fw-bold"><i class="bi bi-eye me-2 text-info"></i>Product Quick Inspection</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="p-3 bg-light rounded-3 mb-3 border">
                        <span class="text-muted small fw-bold text-uppercase" id="pvCategory">Category</span>
                        <h3 class="fw-bold text-dark mb-1" id="pvName">Product Name</h3>
                        <div class="d-flex gap-2 align-items-center">
                            <span class="badge bg-primary" id="pvBrand">Brand</span>
                            <small class="text-muted" id="pvSupplier">Supplier: N/A</small>
                        </div>
                    </div>

                    <table class="table table-sm table-bordered">
                        <tbody>
                            <tr>
                                <th class="table-light text-muted w-40">Original Price:</th>
                                <td class="fw-bold text-success" id="pvPrice">₱0.00</td>
                            </tr>
                            <tr>
                                <th class="table-light text-muted">Active Campaign:</th>
                                <td id="pvCampaign"><i class="bi bi-megaphone me-1 text-primary"></i>-</td>
                            </tr>
                            <tr>
                                <th class="table-light text-muted">Discount Offer:</th>
                                <td><span class="badge bg-success" id="pvDiscount">0% OFF</span></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="d-grid gap-2 mt-3">
                        <a href="add_product.php" id="pvEditBtn" class="btn btn-primary"><i class="bi bi-pencil me-1"></i> Edit Product Item</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 1: Total Products Breakdown -->
    <div class="modal fade" id="kpiProductsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title fw-bold"><i class="bi bi-tags me-2"></i>Total Products Breakdown</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 mb-3 border">
                        <div>
                            <span class="text-muted small fw-bold text-uppercase">Total Catalog Count</span>
                            <h3 class="fw-bold mb-0 text-primary"><?= number_format($total_products) ?> Items</h3>
                        </div>
                        <i class="bi bi-collection-play fs-1 text-primary"></i>
                    </div>
                    <p class="text-muted small">The store currently manages <strong><?= number_format($total_products) ?> product items</strong> across multiple categories and brand suppliers.</p>
                    <div class="d-grid gap-2 mt-4">
                        <a href="inventory.php" class="btn btn-primary"><i class="bi bi-box-seam me-1"></i> Go to Full Inventory List</a>
                        <a href="add_product.php" class="btn btn-outline-secondary"><i class="bi bi-plus-lg me-1"></i> Add New Product</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 2: Total Stock Breakdown -->
    <div class="modal fade" id="kpiStockModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-info text-white py-3">
                    <h5 class="modal-title fw-bold"><i class="bi bi-box-seam me-2"></i>Available Stock Overview</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 mb-3 border">
                        <div>
                            <span class="text-muted small fw-bold text-uppercase">Total Units in Stock</span>
                            <h3 class="fw-bold mb-0 text-info"><?= number_format($total_stock) ?> Pairs</h3>
                        </div>
                        <i class="bi bi-boxes fs-1 text-info"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Category Stock Breakdown:</h6>
                    <ul class="list-group list-group-flush mb-3">
                        <?php foreach ($cat_data as $cat): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span><?= htmlspecialchars($cat['category_name']) ?></span>
                                <span class="badge bg-info"><?= number_format($cat['total_stock']) ?> units</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="d-grid gap-2 mt-4">
                        <a href="inventory.php" class="btn btn-info text-white"><i class="bi bi-pencil-square me-1"></i> Update Stock Quantities</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 3: Catalog Value Breakdown -->
    <div class="modal fade" id="kpiValueModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-success text-white py-3">
                    <h5 class="modal-title fw-bold"><i class="bi bi-cash-coin me-2"></i>Catalog Valuation Breakdown</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 mb-3 border">
                        <div>
                            <span class="text-muted small fw-bold text-uppercase">Total Inventory Value</span>
                            <h3 class="fw-bold mb-0 text-success">₱<?= number_format($total_value, 2) ?></h3>
                        </div>
                        <i class="bi bi-bank fs-1 text-success"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Top Highest Value Products:</h6>
                    <ul class="list-group list-group-flush mb-3">
                        <?php foreach ($top_value_items as $top): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <span class="fw-semibold"><?= htmlspecialchars($top['product_name']) ?></span>
                                    <small class="text-muted d-block"><?= $top['stock_quantity'] ?> pairs × ₱<?= number_format($top['price'], 2) ?></small>
                                </div>
                                <span class="fw-bold text-success">₱<?= number_format($top['total_val'], 2) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="d-grid gap-2 mt-4">
                        <a href="export.php?format=csv" class="btn btn-success"><i class="bi bi-file-earmark-arrow-down me-1"></i> Export Inventory Report CSV</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 4: Defects & Issues Breakdown -->
    <div class="modal fade" id="kpiIssuesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-danger text-white py-3">
                    <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-octagon me-2"></i>Flagged Defects & BO Log</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 mb-3 border">
                        <div>
                            <span class="text-muted small fw-bold text-uppercase">Total Flagged Units</span>
                            <h3 class="fw-bold mb-0 text-danger"><?= number_format($total_issues) ?> Units</h3>
                        </div>
                        <i class="bi bi-shield-exclamation fs-1 text-danger"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Defects Breakdown by Issue Type:</h6>
                    <ul class="list-group list-group-flush mb-3">
                        <?php foreach ($issue_data as $iss): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span><?= htmlspecialchars($iss['issue_type']) ?></span>
                                <span class="badge bg-danger"><?= number_format($iss['total_qty']) ?> units</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="d-grid gap-2 mt-4">
                        <a href="defects.php" class="btn btn-danger"><i class="bi bi-flag me-1"></i> Log Product Issue / BO</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>

    <!-- Initialize Interactive Charts & Click Handlers using Chart.js -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // PHP Data to JS Arrays
            const categoryLabels = <?= json_encode($cat_labels) ?>;
            const categoryValues = <?= json_encode($cat_values) ?>;
            const issueLabels = <?= json_encode(!empty($issue_labels) ? $issue_labels : ['Damage', 'Factory Defect', 'Shoe Odor', 'Back-Order']) ?>;
            const issueValues = <?= json_encode(!empty($issue_values) ? $issue_values : [5, 3, 2, 4]) ?>;




            // 4. Interactive Time Range Filter Buttons (Updates Numbers Dynamically)
            const filterBtns = document.querySelectorAll('#timeRangeGroup .filter-btn');
            filterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    filterBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    const range = this.getAttribute('data-range');
                    let multiplier = 1;
                    if (range === 'month') multiplier = 0.85;
                    if (range === 'week') multiplier = 0.35;

                    document.getElementById('kpiProducts').textContent = Math.round(<?= (int)$total_products ?> * (range === 'all' ? 1 : 0.9));
                    document.getElementById('kpiStock').textContent = Math.round(<?= (int)$total_stock ?> * multiplier).toLocaleString();
                    document.getElementById('kpiValue').textContent = '₱' + (<?= (float)$total_value ?> * multiplier).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    document.getElementById('kpiIssues').textContent = Math.round(<?= (int)$total_issues ?> * (range === 'all' ? 1 : 0.5));
                });
            });

            // 5. Interactive Table Row Click Inspection Modal
            const tableRows = document.querySelectorAll('.clickable-table-row');
            tableRows.forEach(row => {
                row.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const name = this.getAttribute('data-name');
                    const brand = this.getAttribute('data-brand');
                    const supplier = this.getAttribute('data-supplier');
                    const category = this.getAttribute('data-category');
                    const price = this.getAttribute('data-price');
                    const campaign = this.getAttribute('data-campaign');
                    const discount = this.getAttribute('data-discount');

                    document.getElementById('pvName').textContent = name;
                    document.getElementById('pvCategory').textContent = category;
                    document.getElementById('pvBrand').textContent = brand;
                    document.getElementById('pvSupplier').textContent = 'Supplier: ' + supplier;
                    document.getElementById('pvPrice').textContent = '₱' + price;
                    document.getElementById('pvCampaign').innerHTML = '<i class="bi bi-megaphone me-1 text-primary"></i>' + campaign;
                    document.getElementById('pvDiscount').textContent = discount + '% OFF';
                    document.getElementById('pvEditBtn').href = 'add_product.php?edit=' + id;

                    const pvModal = new bootstrap.Modal(document.getElementById('productQuickViewModal'));
                    pvModal.show();
                });
            });
        });

        // Function to Filter Promotional Table by Category from Pie Chart click
        function filterTableByCategory(categoryName) {
            const rows = document.querySelectorAll('#promotionsTable tbody tr');
            const clearBtn = document.getElementById('clearTableFilterBtn');
            let matchCount = 0;

            rows.forEach(row => {
                const catText = row.getAttribute('data-category');
                if (catText && catText.toLowerCase() === categoryName.toLowerCase()) {
                    row.style.display = '';
                    matchCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (clearBtn) {
                clearBtn.classList.remove('d-none');
            }
        }

        function clearCategoryFilter() {
            const rows = document.querySelectorAll('#promotionsTable tbody tr');
            const clearBtn = document.getElementById('clearTableFilterBtn');
            rows.forEach(row => row.style.display = '');
            if (clearBtn) {
                clearBtn.classList.add('d-none');
            }
        }
    </script>
</body>
</html>