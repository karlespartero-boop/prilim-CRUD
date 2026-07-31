<?php
require_once 'auth_check.php';

// CSV Export Handling
if (isset($_GET['format']) && $_GET['format'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=inventory_report_' . date('Y-m-d') . '.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Product ID', 'Product Name', 'Price (PHP)', 'Stock', 'Brand', 'Supplier', 'Category']);

    $query = "
        SELECT p.product_id, p.product_name, p.price, p.stock_quantity, 
               COALESCE(b.brand_name, 'Unassigned') AS brand_name, 
               COALESCE(b.supplier_name, 'Unassigned') AS supplier_name, 
               COALESCE(c.category_name, 'Unassigned') AS category_name 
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
    <title>Export & Reports</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/export.js"></script>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1>Export & Printable Reports</h1>
        <p class="no-print" style="margin-bottom: 1.5rem;">Select your preferred output format below:</p>

        <div class="no-print" style="margin-bottom: 2rem; display: flex; gap: 10px;">
            <button onclick="exportToCSV()" class="btn-primary">📁 Export CSV File</button>
            <button onclick="triggerPrint()" class="btn-primary" style="background-color: #059669;">🖨️ Print / Save as PDF</button>
        </div>

        <div class="data-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Brand</th>
                        <th>Supplier</th>
                        <th>Category</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>#<?= $p['product_id'] ?></td>
                            <td><?= htmlspecialchars($p['product_name']) ?></td>
                            <td>₱<?= number_format($p['price'], 2) ?></td>
                            <td><?= $p['stock_quantity'] ?></td>
                            <td><?= htmlspecialchars($p['brand_name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($p['supplier_name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($p['category_name'] ?? 'N/A') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>