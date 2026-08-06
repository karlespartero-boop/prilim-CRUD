<?php
require_once 'includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = trim($_POST['product_name']);
    $price = $_POST['price'] ?? 0;
    $stock = $_POST['stock_quantity'] ?? 0;
    $brand_id = $_POST['brand_id'] ?: null;
    $category_id = $_POST['category_id'] ?: null;
    $created_at = !empty($_POST['created_at']) ? date('Y-m-d H:i:s', strtotime($_POST['created_at'])) : date('Y-m-d H:i:s');

    if ($action === 'create') {
        $stmt = $pdo->prepare("INSERT INTO products (product_name, price, stock_quantity, brand_id, category_id, created_at) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $price, $stock, $brand_id, $category_id, $created_at]);
    } elseif ($action === 'update') {
        $id = $_POST['product_id'];
        $stmt = $pdo->prepare("UPDATE products SET product_name = ?, price = ?, stock_quantity = ?, brand_id = ?, category_id = ?, created_at = ? WHERE product_id = ?");
        $stmt->execute([$name, $price, $stock, $brand_id, $category_id, $created_at, $id]);
    }
    header("Location: inventory.php");
    exit();
}

$brands = $pdo->query("SELECT * FROM brands ORDER BY brand_name ASC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();

$editItem = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editItem = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $editItem ? 'Edit Product' : 'Add Product' ?> - Shoe Store System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <?php include 'includes/sidebar.php'; ?>
    <div class="container-fluid px-4 pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1"><?= $editItem ? 'Edit Product Item' : 'Add New Shoe Product' ?></h1>
                <p class="text-muted mb-0"><?= $editItem ? 'Update details for product #' . htmlspecialchars($editItem['product_id']) : 'Fill out the details below to add a product to inventory.' ?></p>
            </div>
            <a href="inventory.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back to Inventory</a>
        </div>

        <div class="row">
            <div class="col-lg-10 col-xl-8 mx-auto">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form method="POST" action="add_product.php">
                            <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
                            <?php if ($editItem): ?>
                                <input type="hidden" name="product_id" value="<?= $editItem['product_id'] ?>">
                            <?php endif; ?>

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" name="product_name" class="form-control" placeholder="e.g. Air Zoom Pegasus 40" value="<?= htmlspecialchars($editItem['product_name'] ?? '') ?>" required>
                                </div>

                                <!-- Connected Brand & Supplier Choice Section -->
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label fw-semibold mb-0">Brand & Connected Supplier Choice</label>
                                        <a href="brands.php" class="small text-primary text-decoration-none" target="_blank"><i class="bi bi-plus-circle me-1"></i>New Brand</a>
                                    </div>
                                    <select name="brand_id" id="brandSelect" class="form-select" required>
                                        <option value="" data-supplier="None">-- Choose Connected Brand & Supplier --</option>
                                        <?php foreach ($brands as $b): ?>
                                            <option value="<?= $b['brand_id'] ?>" data-supplier="<?= htmlspecialchars($b['supplier_name']) ?>" <?= ($editItem['brand_id'] ?? '') == $b['brand_id'] ? 'selected' : '' ?>>
                                                👟 <?= htmlspecialchars($b['brand_name']) ?> (Distributor: <?= htmlspecialchars($b['supplier_name']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <!-- Connected Supplier Live Preview Card -->
                                    <div class="mt-2 p-2 bg-light border rounded-3 d-flex align-items-center" id="supplierInfoBox">
                                        <i class="bi bi-truck text-primary fs-5 me-2"></i>
                                        <div>
                                            <span class="text-muted small d-block">Connected Supplier / Distributor:</span>
                                            <strong class="text-dark small" id="connectedSupplierName">Select a brand above...</strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label fw-semibold mb-0">Category Choice</label>
                                        <a href="categories.php" class="small text-primary text-decoration-none" target="_blank"><i class="bi bi-plus-circle me-1"></i>New Category</a>
                                    </div>
                                    <select name="category_id" class="form-select" required>
                                        <option value="">-- Choose Category --</option>
                                        <?php foreach ($categories as $c): ?>
                                            <option value="<?= $c['category_id'] ?>" <?= ($editItem['category_id'] ?? '') == $c['category_id'] ? 'selected' : '' ?>>
                                                🏷️ <?= htmlspecialchars($c['category_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Price (₱) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">₱</span>
                                        <input type="number" step="0.01" min="0" name="price" class="form-control" placeholder="0.00" value="<?= htmlspecialchars($editItem['price'] ?? '') ?>" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Stock Quantity <span class="text-danger">*</span></label>
                                    <input type="number" min="0" name="stock_quantity" class="form-control" placeholder="0" value="<?= htmlspecialchars($editItem['stock_quantity'] ?? '') ?>" required>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Date & Time Product Added <span class="text-muted small">(Default: Current Time)</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="bi bi-calendar-event text-primary"></i></span>
                                        <input type="datetime-local" name="created_at" class="form-control" value="<?= isset($editItem['created_at']) ? date('Y-m-d\TH:i', strtotime($editItem['created_at'])) : date('Y-m-d\TH:i') ?>">
                                    </div>
                                    <div class="form-text">Specify the exact timestamp when this shoe product was added to stock.</div>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="bi bi-check-circle me-1"></i> <?= $editItem ? 'Update Product Details' : 'Save Product to Inventory' ?>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const brandSelect = document.getElementById('brandSelect');
        const connectedSupplierName = document.getElementById('connectedSupplierName');

        function updateConnectedSupplier() {
            if (brandSelect && connectedSupplierName) {
                const selectedOption = brandSelect.options[brandSelect.selectedIndex];
                const supplier = selectedOption.getAttribute('data-supplier');
                if (supplier && supplier !== 'None') {
                    connectedSupplierName.textContent = supplier;
                } else {
                    connectedSupplierName.textContent = 'None selected';
                }
            }
        }

        if (brandSelect) {
            brandSelect.addEventListener('change', updateConnectedSupplier);
            updateConnectedSupplier();
        }
    });
    </script>
</body>
</html>