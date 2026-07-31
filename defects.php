<?php
require_once 'auth_check.php';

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
    <title>Defects & BO Tracker</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1>Flag Issues, BO & Defects</h1>
        
        <div class="card-panel">
            <h3>Report New Product Issue</h3>
            <form method="POST" action="defects.php">
                <input type="hidden" name="log_issue" value="1">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Select Product</label>
                        <select name="product_id" required>
                            <option value="">-- Choose Product --</option>
                            <?php foreach ($products as $p): ?>
                                <option value="<?= $p['product_id'] ?>"><?= htmlspecialchars($p['product_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Issue Type</label>
                        <select name="issue_type" required>
                            <option value="Back-Order">Back-Order (BO)</option>
                            <option value="Select Problem">Select Problem</option>
                            <option value="Damage">Physical Damage</option>
                            <option value="Factory Defect">Factory Defect</option>
                            <option value="Shoe Odor">Shoe Odor Issue</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Affected Quantity</label>
                        <input type="number" name="affected_quantity" min="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <label>Notes / Details</label>
                        <input type="text" name="notes" placeholder="e.g. Returned due to sole detachment">
                    </div>
                </div>
                <button type="submit" class="btn-primary" style="margin-top: 1rem;">Log Issue</button>
            </form>
        </div>

        <h2>Reported Issues History</h2>
        <br>
        <div class="data-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Date Flagged</th>
                        <th>Product</th>
                        <th>Issue Category</th>
                        <th>Qty Affected</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($issues as $issue): ?>
                        <tr>
                            <td><?= $issue['reported_at'] ?></td>
                            <td><strong><?= htmlspecialchars($issue['product_name']) ?></strong></td>
                            <td><span class="btn-danger"><?= htmlspecialchars($issue['issue_type']) ?></span></td>
                            <td><?= $issue['affected_quantity'] ?></td>
                            <td><?= htmlspecialchars($issue['notes'] ?? 'None') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>