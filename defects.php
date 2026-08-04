<?php
require_once 'includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['log_issue'])) {
    $product_id = $_POST['product_id'];
    $issue_type = $_POST['issue_type'];
    $qty = (int)$_POST['affected_quantity'];
    $notes = trim($_POST['notes']);

    // Log the issue
    $stmt = $pdo->prepare("INSERT INTO product_issues (product_id, issue_type, affected_quantity, notes) VALUES (?, ?, ?, ?)");
    $stmt->execute([$product_id, $issue_type, $qty, $notes]);

    // Automatically deduct physical available stock for damaged/defective/odor items
    if (in_array($issue_type, ['Damage', 'Factory Defect', 'Shoe Odor'])) {
        $updateStock = $pdo->prepare("UPDATE products SET stock_quantity = GREATEST(0, stock_quantity - ?) WHERE product_id = ?");
        $updateStock->execute([$qty, $product_id]);
    }

    header("Location: defects.php");
    exit();
}

$products = $pdo->query("SELECT product_id, product_name FROM products ORDER BY product_name ASC")->fetchAll();
$issues = $pdo->query("
    SELECT i.*, p.product_name 
    FROM product_issues i
    JOIN products p ON i.product_id = p.product_id
    ORDER BY i.reported_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Defects & BO Tracker - Shoe Store System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <?php include 'includes/sidebar.php'; ?>
    <div class="container-fluid px-4 pb-5">
        <div class="mb-4">
            <h1 class="h3 fw-bold mb-1">Flag Issues, BO & Defects</h1>
            <p class="text-muted mb-0">Record product defects, physical damage, shoe odor reports, or back-orders.</p>
        </div>

        <div class="card border-0 shadow-sm mb-5">
            <div class="card-header bg-white py-3">
                <h2 class="h5 fw-bold mb-0 text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Report New Product Issue</h2>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="defects.php">
                    <input type="hidden" name="log_issue" value="1">
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label fw-semibold">Select Product <span class="text-danger">*</span></label>
                            <select name="product_id" class="form-select" required>
                                <option value="">-- Choose Product --</option>
                                <?php foreach ($products as $p): ?>
                                    <option value="<?= $p['product_id'] ?>"><?= htmlspecialchars($p['product_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label fw-semibold">Issue Type <span class="text-danger">*</span></label>
                            <select name="issue_type" class="form-select" required>
                                <option value="Back-Order">Back-Order (BO)</option>
                                <option value="Damage">Physical Damage</option>
                                <option value="Factory Defect">Factory Defect</option>
                                <option value="Shoe Odor">Shoe Odor Issue</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-2">
                            <label class="form-label fw-semibold">Affected Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="affected_quantity" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="form-label fw-semibold">Notes / Details</label>
                            <input type="text" name="notes" class="form-control" placeholder="e.g. Returned due to sole detachment">
                        </div>
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-flag-fill me-1"></i> Log Issue & Update Stock
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h5 fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Reported Issues History</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date Flagged</th>
                                <th>Product</th>
                                <th>Issue Category</th>
                                <th>Qty Affected</th>
                                <th>Notes / Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($issues) > 0): ?>
                                <?php foreach ($issues as $issue): ?>
                                    <tr>
                                        <td class="text-muted small"><?= $issue['reported_at'] ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($issue['product_name']) ?></td>
                                        <td>
                                            <?php
                                            $badgeClass = 'bg-secondary';
                                            if ($issue['issue_type'] === 'Damage') $badgeClass = 'bg-danger';
                                            elseif ($issue['issue_type'] === 'Factory Defect') $badgeClass = 'bg-warning text-dark';
                                            elseif ($issue['issue_type'] === 'Shoe Odor') $badgeClass = 'bg-info text-dark';
                                            elseif ($issue['issue_type'] === 'Back-Order') $badgeClass = 'bg-dark';
                                            ?>
                                            <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($issue['issue_type']) ?></span>
                                        </td>
                                        <td class="fw-semibold"><?= $issue['affected_quantity'] ?></td>
                                        <td><?= htmlspecialchars($issue['notes'] ?? 'None') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No product issues logged yet.</td>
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