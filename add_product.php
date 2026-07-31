<?php
require_once 'auth_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = trim($_POST['product_name']);
    $price = $_POST['price'] ?? 0;
    $stock = $_POST['stock_quantity'] ?? 0;
    $brand_id = $_POST['brand_id'] ?: null;
    $category_id = $_POST['category_id'] ?: null;

    if ($action === 'create') {
        $stmt = $pdo->prepare("INSERT INTO products (product_name, price, stock_quantity, brand_id, category_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $price, $stock, $brand_id, $category_id]);
    } elseif ($action === 'update') {
        $id = $_POST['product_id'];
        $stmt = $pdo->prepare("UPDATE products SET product_name = ?, price = ?, stock_quantity = ?, brand_id = ?, category_id = ? WHERE product_id = ?");
        $stmt->execute([$name, $price, $stock, $brand_id, $category_id, $id]);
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
    <title><?= $editItem ? 'Edit Product' : 'Add Product' ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1><?= $editItem ? 'Edit Product' : 'Add New Shoe Product' ?></h1>
        <div class="card-panel">
            <form method="POST" action="add_product.php">
                <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
                <?php if ($editItem): ?>
                    <input type="hidden" name="product_id" value="<?= $editItem['product_id'] ?>">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="product_name" value="<?= htmlspecialchars($editItem['product_name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Brand (Supplier Info Included)</label>
                        <select name="brand_id">
                            <option value="">-- Select Brand --</option>
                            <?php foreach ($brands as $b): ?>
                                <option value="<?= $b['brand_id'] ?>" <?= ($editItem['brand_id'] ?? '') == $b['brand_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($b['brand_name']) ?> (Supplier: <?= htmlspecialchars($b['supplier_name']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id">
                            <option value="">-- Select Category --</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c['category_id'] ?>" <?= ($editItem['category_id'] ?? '') == $c['category_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['category_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price (₱)</label>
                        <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($editItem['price'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity</label>
                        <input type="number" name="stock_quantity" value="<?= htmlspecialchars($editItem['stock_quantity'] ?? '') ?>" required>
                    </div>
                </div>
                <button type="submit" class="btn-primary" style="margin-top: 1.5rem;">Save Product</button>
            </form>
        </div>
    </div>
</body>
</html>