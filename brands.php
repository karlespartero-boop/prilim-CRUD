<?php
require_once 'includes/auth_check.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create' || $action === 'update') {
        // Read Brand Name Choice or Custom Input
        $brand_choice = $_POST['brand_name_choice'] ?? '';
        $brand_name = ($brand_choice === 'CUSTOM') ? trim($_POST['custom_brand_name'] ?? '') : trim($brand_choice);

        // Read Supplier Name Choice or Custom Input
        $supplier_choice = $_POST['supplier_name_choice'] ?? '';
        $supplier_name = ($supplier_choice === 'CUSTOM') ? trim($_POST['custom_supplier_name'] ?? '') : trim($supplier_choice);

        if (!empty($brand_name) && !empty($supplier_name)) {
            if ($action === 'create') {
                $stmt = $pdo->prepare("INSERT INTO brands (brand_name, supplier_name) VALUES (?, ?)");
                $stmt->execute([$brand_name, $supplier_name]);
                $message = "Brand '$brand_name' with supplier '$supplier_name' created successfully!";
            } else {
                $brand_id = (int)$_POST['brand_id'];
                if ($brand_id > 0) {
                    $stmt = $pdo->prepare("UPDATE brands SET brand_name = ?, supplier_name = ? WHERE brand_id = ?");
                    $stmt->execute([$brand_name, $supplier_name, $brand_id]);
                    $message = "Brand updated successfully!";
                }
            }
        } else {
            $error = "Please select or enter both Brand Name and Supplier/Distributor Name.";
        }
    } elseif ($action === 'delete') {
        $brand_id = (int)$_POST['brand_id'];
        if ($brand_id > 0) {
            $stmt = $pdo->prepare("DELETE FROM brands WHERE brand_id = ?");
            $stmt->execute([$brand_id]);
            $message = "Brand deleted successfully!";
        }
    }
}

$brands = $pdo->query("
    SELECT b.*, COUNT(p.product_id) as total_products
    FROM brands b
    LEFT JOIN products p ON b.brand_id = p.brand_id
    GROUP BY b.brand_id
    ORDER BY b.brand_name ASC
")->fetchAll();

$editBrand = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM brands WHERE brand_id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editBrand = $stmt->fetch();
}

$brand_options = [
    'Nike' => 'Nike Global Trading Ltd.',
    'Adidas' => 'Adidas Footwear Philippines Inc.',
    'Puma' => 'Puma Sports Asia Pacific',
    'New Balance' => 'NB Logistics Corp.',
    'Jordan' => 'Jordan Brand Distribution',
    'Under Armour' => 'UA Supply Chain Asia',
    'Asics' => 'Asics Retail Asia Pte Ltd',
    'Converse' => 'Converse Trading Co.',
    'Vans' => 'VF Corporation Footwear',
    'Reebok' => 'Authentic Brands Group',
    'Skechers' => 'Skechers USA Inc.',
    'On Running' => 'On Cloud Footwear AG',
    'Hoka One One' => 'Deckers Outdoor Corp.',
    'Salomon' => 'Amer Sports Footwear'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brands & Suppliers - Shoe Store System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <?php include 'includes/sidebar.php'; ?>
    <div class="container-fluid px-4 pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Brands & Suppliers Management</h1>
                <p class="text-muted mb-0">Select brand choices and official distributor options for shoe inventory.</p>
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
            <div class="col-lg-5 col-xl-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h2 class="h5 fw-bold mb-0">
                            <i class="bi bi-<?= $editBrand ? 'pencil-square' : 'plus-circle-fill' ?> me-2 text-primary"></i>
                            <?= $editBrand ? 'Edit Brand' : 'Add Brand & Supplier' ?>
                        </h2>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="brands.php" id="brandForm">
                            <input type="hidden" name="action" value="<?= $editBrand ? 'update' : 'create' ?>">
                            <?php if ($editBrand): ?>
                                <input type="hidden" name="brand_id" value="<?= $editBrand['brand_id'] ?>">
                            <?php endif; ?>

                            <!-- Brand Name Dropdown Choice -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Brand Name Choice <span class="text-danger">*</span></label>
                                <select name="brand_name_choice" id="brandSelectChoice" class="form-select" required>
                                    <option value="">-- Choose Brand Name --</option>
                                    <?php foreach ($brand_options as $b_name => $s_name): ?>
                                        <option value="<?= htmlspecialchars($b_name) ?>" data-supplier="<?= htmlspecialchars($s_name) ?>" <?= ($editBrand['brand_name'] ?? '') === $b_name ? 'selected' : '' ?>>
                                            👟 <?= htmlspecialchars($b_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <option value="CUSTOM" <?= ($editBrand && !array_key_exists($editBrand['brand_name'], $brand_options)) ? 'selected' : '' ?>>➕ Other Custom Brand...</option>
                                </select>
                            </div>

                            <!-- Custom Brand Name Input (Hidden unless Custom selected) -->
                            <div class="mb-3 d-none" id="customBrandGroup">
                                <label class="form-label fw-semibold">Enter Custom Brand Name</label>
                                <input type="text" name="custom_brand_name" id="customBrandInput" class="form-control" placeholder="e.g. Puma, Jordan" value="<?= htmlspecialchars($editBrand['brand_name'] ?? '') ?>">
                            </div>

                            <!-- Supplier / Distributor Dropdown Choice -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Supplier / Distributor Choice <span class="text-danger">*</span></label>
                                <select name="supplier_name_choice" id="supplierSelectChoice" class="form-select" required>
                                    <option value="">-- Choose Supplier / Distributor --</option>
                                    <?php foreach ($brand_options as $b_name => $s_name): ?>
                                        <option value="<?= htmlspecialchars($s_name) ?>" <?= ($editBrand['supplier_name'] ?? '') === $s_name ? 'selected' : '' ?>>
                                            🚚 <?= htmlspecialchars($s_name) ?> (<?= htmlspecialchars($b_name) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                    <option value="CUSTOM" <?= ($editBrand && !in_array($editBrand['supplier_name'], $brand_options)) ? 'selected' : '' ?>>➕ Other Custom Supplier / Distributor...</option>
                                </select>
                            </div>

                            <!-- Custom Supplier Name Input (Hidden unless Custom selected) -->
                            <div class="mb-4 d-none" id="customSupplierGroup">
                                <label class="form-label fw-semibold">Enter Custom Supplier / Distributor Name</label>
                                <input type="text" name="custom_supplier_name" id="customSupplierInput" class="form-control" placeholder="e.g. Global Logistics Corp." value="<?= htmlspecialchars($editBrand['supplier_name'] ?? '') ?>">
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                                    <i class="bi bi-check-lg me-1"></i> <?= $editBrand ? 'Update Details' : 'Save Brand & Supplier' ?>
                                </button>
                                <?php if ($editBrand): ?>
                                    <a href="brands.php" class="btn btn-outline-secondary">Cancel</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h2 class="h5 fw-bold mb-0"><i class="bi bi-building me-2"></i>Active Brands & Suppliers Directory</h2>
                        <span class="badge bg-primary rounded-pill"><?= count($brands) ?> Total Brands</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Brand Choice</th>
                                        <th>Supplier / Distributor Choice</th>
                                        <th>Linked Products</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($brands) > 0): ?>
                                        <?php foreach ($brands as $b): ?>
                                            <tr>
                                                <td><span class="badge bg-light text-dark border">#<?= $b['brand_id'] ?></span></td>
                                                <td class="fw-bold">
                                                    <i class="bi bi-patch-check-fill text-primary me-1"></i><?= htmlspecialchars($b['brand_name']) ?>
                                                </td>
                                                <td class="text-muted">
                                                    <i class="bi bi-truck me-1 text-success"></i><?= htmlspecialchars($b['supplier_name']) ?>
                                                </td>
                                                <td><span class="badge bg-info text-dark"><?= $b['total_products'] ?> products</span></td>
                                                <td class="text-end">
                                                    <a href="brands.php?edit=<?= $b['brand_id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                                        <i class="bi bi-pencil me-1"></i> Edit
                                                    </a>
                                                    <form method="POST" action="brands.php" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this brand?')">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="brand_id" value="<?= $b['brand_id'] ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="bi bi-trash me-1"></i> Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">No brands found in database.</td>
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
        const brandSelectChoice = document.getElementById('brandSelectChoice');
        const supplierSelectChoice = document.getElementById('supplierSelectChoice');
        const customBrandGroup = document.getElementById('customBrandGroup');
        const customSupplierGroup = document.getElementById('customSupplierGroup');

        function toggleCustomInputs() {
            if (brandSelectChoice.value === 'CUSTOM') {
                customBrandGroup.classList.remove('d-none');
            } else {
                customBrandGroup.classList.add('d-none');
            }

            if (supplierSelectChoice.value === 'CUSTOM') {
                customSupplierGroup.classList.remove('d-none');
            } else {
                customSupplierGroup.classList.add('d-none');
            }
        }

        if (brandSelectChoice) {
            brandSelectChoice.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const matchingSupplier = selectedOption.getAttribute('data-supplier');

                if (matchingSupplier && supplierSelectChoice) {
                    for (let i = 0; i < supplierSelectChoice.options.length; i++) {
                        if (supplierSelectChoice.options[i].value === matchingSupplier) {
                            supplierSelectChoice.selectedIndex = i;
                            break;
                        }
                    }
                }
                toggleCustomInputs();
            });
        }

        if (supplierSelectChoice) {
            supplierSelectChoice.addEventListener('change', toggleCustomInputs);
        }

        toggleCustomInputs();
    });
    </script>
</body>
</html>
