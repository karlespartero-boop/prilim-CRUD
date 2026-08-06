<?php
require_once 'includes/auth_check.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create' || $action === 'update') {
        $category_choice = $_POST['category_name_choice'] ?? '';
        $category_name = ($category_choice === 'CUSTOM') ? trim($_POST['custom_category_name'] ?? '') : trim($category_choice);

        if (!empty($category_name)) {
            if ($action === 'create') {
                try {
                    $stmt = $pdo->prepare("INSERT INTO categories (category_name) VALUES (?)");
                    $stmt->execute([$category_name]);
                    $message = "Category '$category_name' created successfully!";
                } catch (\PDOException $e) {
                    $error = "Category '$category_name' already exists.";
                }
            } else {
                $category_id = (int)$_POST['category_id'];
                if ($category_id > 0) {
                    try {
                        $stmt = $pdo->prepare("UPDATE categories SET category_name = ? WHERE category_id = ?");
                        $stmt->execute([$category_name, $category_id]);
                        $message = "Category updated successfully!";
                    } catch (\PDOException $e) {
                        $error = "Failed to update category. Name may already exist.";
                    }
                }
            }
        } else {
            $error = "Category name choice is required.";
        }
    } elseif ($action === 'delete') {
        $category_id = (int)$_POST['category_id'];
        if ($category_id > 0) {
            $stmt = $pdo->prepare("DELETE FROM categories WHERE category_id = ?");
            $stmt->execute([$category_id]);
            $message = "Category deleted successfully!";
        }
    }
}

$categories = $pdo->query("
    SELECT c.*, COUNT(p.product_id) as total_products
    FROM categories c
    LEFT JOIN products p ON c.category_id = p.category_id
    GROUP BY c.category_id
    ORDER BY c.category_name ASC
")->fetchAll();

$editCategory = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE category_id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editCategory = $stmt->fetch();
}

$preset_categories = [
    "Running Shoes" => "🏃 Running Shoes",
    "Basketball Shoes" => "🏀 Basketball Shoes",
    "Casual Sneakers" => "👟 Casual Sneakers",
    "Outdoor & Trail" => "🏔️ Outdoor & Trail",
    "Football & Soccer Cleats" => "⚽ Football & Soccer Cleats",
    "Tennis & Court Shoes" => "🎾 Tennis & Court Shoes",
    "Skateboarding Shoes" => "🛹 Skateboarding Shoes",
    "Training & Gym Shoes" => "🏋️ Training & Gym Shoes",
    "Sandals & Slides" => "🩴 Sandals & Slides",
    "Boots & Safety Footwear" => "🥾 Boots & Safety Footwear",
    "Formal & Dress Shoes" => "👞 Formal & Dress Shoes",
    "Kids & Youth Footwear" => "👶 Kids & Youth Footwear"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Shoe Store System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <?php include 'includes/sidebar.php'; ?>
    <div class="container-fluid px-4 pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Categories Management</h1>
                <p class="text-muted mb-0">Select category choices to organize footwear products.</p>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h2 class="h5 fw-bold mb-0">
                            <i class="bi bi-<?= $editCategory ? 'pencil-square' : 'plus-circle-fill' ?> me-2 text-primary"></i>
                            <?= $editCategory ? 'Edit Category' : 'Add New Category' ?>
                        </h2>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="categories.php" id="categoryForm">
                            <input type="hidden" name="action" value="<?= $editCategory ? 'update' : 'create' ?>">
                            <?php if ($editCategory): ?>
                                <input type="hidden" name="category_id" value="<?= $editCategory['category_id'] ?>">
                            <?php endif; ?>

                            <!-- Category Name Choice Dropdown -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Category Name Choice <span class="text-danger">*</span></label>
                                <select name="category_name_choice" id="categorySelectChoice" class="form-select" required>
                                    <option value="">-- Choose Category Name --</option>
                                    <?php foreach ($preset_categories as $c_value => $c_label): ?>
                                        <option value="<?= htmlspecialchars($c_value) ?>" <?= ($editCategory['category_name'] ?? '') === $c_value ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($c_label) ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <option value="CUSTOM" <?= ($editCategory && !array_key_exists($editCategory['category_name'], $preset_categories)) ? 'selected' : '' ?>>➕ Other Custom Category...</option>
                                </select>
                            </div>

                            <!-- Custom Category Name Input (Hidden unless Custom selected) -->
                            <div class="mb-4 d-none" id="customCategoryGroup">
                                <label class="form-label fw-semibold">Enter Custom Category Name</label>
                                <input type="text" name="custom_category_name" id="customCategoryInput" class="form-control" placeholder="e.g. Cleats, Hiking Boots" value="<?= htmlspecialchars($editCategory['category_name'] ?? '') ?>">
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                                    <i class="bi bi-check-lg me-1"></i> <?= $editCategory ? 'Update Category' : 'Save Category Choice' ?>
                                </button>
                                <?php if ($editCategory): ?>
                                    <a href="categories.php" class="btn btn-outline-secondary">Cancel</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h2 class="h5 fw-bold mb-0"><i class="bi bi-grid me-2"></i>Product Categories Directory</h2>
                        <span class="badge bg-primary rounded-pill"><?= count($categories) ?> Categories</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Category Choice Name</th>
                                        <th>Linked Products</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($categories) > 0): ?>
                                        <?php foreach ($categories as $c): ?>
                                            <tr>
                                                <td><span class="badge bg-light text-dark border">#<?= $c['category_id'] ?></span></td>
                                                <td class="fw-bold">
                                                    <i class="bi bi-tag-fill text-primary me-1"></i><?= htmlspecialchars($c['category_name']) ?>
                                                </td>
                                                <td><span class="badge bg-info text-dark"><?= $c['total_products'] ?> items</span></td>
                                                <td class="text-end">
                                                    <a href="categories.php?edit=<?= $c['category_id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                                        <i class="bi bi-pencil me-1"></i> Edit
                                                    </a>
                                                    <form method="POST" action="categories.php" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="category_id" value="<?= $c['category_id'] ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="bi bi-trash me-1"></i> Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">No categories created yet.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const categorySelectChoice = document.getElementById('categorySelectChoice');
        const customCategoryGroup = document.getElementById('customCategoryGroup');

        function toggleCustomCategory() {
            if (categorySelectChoice.value === 'CUSTOM') {
                customCategoryGroup.classList.remove('d-none');
            } else {
                customCategoryGroup.classList.add('d-none');
            }
        }

        if (categorySelectChoice) {
            categorySelectChoice.addEventListener('change', toggleCustomCategory);
            toggleCustomCategory();
        }
    });
    </script>
</body>
</html>
