<?php
require_once 'includes/auth_check.php';

// CSV Export Handling
if (isset($_GET['format']) && $_GET['format'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=inventory_report_' . date('Y-m-d') . '.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Product ID', 'Product Name', 'Price (₱)', 'Stock', 'Brand', 'Supplier', 'Category', 'Date Added']);

    $query = "
        SELECT p.product_id, p.product_name, p.price, p.stock_quantity, 
               COALESCE(b.brand_name, 'Unassigned') AS brand_name, 
               COALESCE(b.supplier_name, 'Unassigned') AS supplier_name, 
               COALESCE(c.category_name, 'Unassigned') AS category_name,
               p.created_at
        FROM products p
        LEFT JOIN brands b ON p.brand_id = b.brand_id
        LEFT JOIN categories c ON p.category_id = c.category_id
    ";
    $stmt = $pdo->query($query);
    while ($row = $stmt->fetch()) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit();
}

$products = $pdo->query("
    SELECT p.*, b.brand_name, b.supplier_name, c.category_name 
    FROM products p 
    LEFT JOIN brands b ON p.brand_id = b.brand_id 
    LEFT JOIN categories c ON p.category_id = c.category_id
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export & Reports - Shoe Store System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <script src="js/export.js"></script>
    <style>
        @media print {
            .navbar, .no-print, .btn {
                display: none !important;
            }
            .container-fluid {
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-light">
    <?php include 'includes/sidebar.php'; ?>
    <div class="container-fluid px-4 pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <div>
                <h1 class="h3 fw-bold mb-1">Export & Printable Reports</h1>
                <p class="text-muted mb-0">Export inventory dataset to CSV format or print directly to PDF.</p>
            </div>
            <div class="d-flex gap-2">
                <button onclick="exportToCSV()" class="btn btn-primary">
                    <i class="bi bi-file-earmark-arrow-down me-1"></i> Export CSV File
                </button>
                <button onclick="triggerPrint()" class="btn btn-success">
                    <i class="bi bi-printer me-1"></i> Print / Save as PDF
                </button>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h5 fw-bold mb-0"><i class="bi bi-table me-2"></i>Full Inventory Dataset Overview</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Brand</th>
                                <th>Supplier</th>
                                <th>Category</th>
                                <th>Date & Time Added</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($products) > 0): ?>
                                <?php foreach ($products as $p): ?>
                                    <tr>
                                        <td>#<?= $p['product_id'] ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($p['product_name']) ?></td>
                                        <td>₱<?= number_format($p['price'], 2) ?></td>
                                        <td><?= $p['stock_quantity'] ?></td>
                                        <td><?= htmlspecialchars($p['brand_name'] ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($p['supplier_name'] ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($p['category_name'] ?? 'N/A') ?></td>
                                        <td><?= date('M j, Y h:i A', strtotime($p['created_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No inventory records available.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>