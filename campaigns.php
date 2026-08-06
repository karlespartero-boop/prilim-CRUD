<?php
require_once 'includes/auth_check.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create' || $action === 'update') {
        $campaign_choice = $_POST['campaign_name_choice'] ?? '';
        $campaign_name = ($campaign_choice === 'CUSTOM') ? trim($_POST['custom_campaign_name'] ?? '') : trim($campaign_choice);
        $discount_percentage = (float)($_POST['discount_percentage'] ?? 0);
        $start_date = $_POST['start_date'] ?: null;
        $end_date = $_POST['end_date'] ?: null;

        if ($action === 'create') {
            $apply_type = $_POST['apply_type'] ?? 'product';

            if (!empty($campaign_name) && $discount_percentage >= 0) {
                $target_product_ids = [];

                if ($apply_type === 'product') {
                    $pid = (int)($_POST['product_id'] ?? 0);
                    if ($pid > 0) $target_product_ids[] = $pid;
                } elseif ($apply_type === 'brand') {
                    $bid = (int)($_POST['brand_id'] ?? 0);
                    if ($bid > 0) {
                        $stmt = $pdo->prepare("SELECT product_id FROM products WHERE brand_id = ?");
                        $stmt->execute([$bid]);
                        $target_product_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
                    }
                } elseif ($apply_type === 'category') {
                    $cid = (int)($_POST['category_id'] ?? 0);
                    if ($cid > 0) {
                        $stmt = $pdo->prepare("SELECT product_id FROM products WHERE category_id = ?");
                        $stmt->execute([$cid]);
                        $target_product_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
                    }
                } elseif ($apply_type === 'all') {
                    $target_product_ids = $pdo->query("SELECT product_id FROM products")->fetchAll(PDO::FETCH_COLUMN);
                }

                if (count($target_product_ids) > 0) {
                    $inserted = 0;
                    $stmt = $pdo->prepare("INSERT INTO marketing_campaigns (product_id, campaign_name, discount_percentage, start_date, end_date) VALUES (?, ?, ?, ?, ?)");
                    foreach ($target_product_ids as $pid) {
                        $stmt->execute([$pid, $campaign_name, $discount_percentage, $start_date, $end_date]);
                        $inserted++;
                    }
                    $message = "Successfully launched '$campaign_name' choice for $inserted product(s)!";
                } else {
                    $error = "No products found for the selected campaign target choices.";
                }
            } else {
                $error = "Please select or enter a valid Campaign Title and discount percentage.";
            }
        } elseif ($action === 'update') {
            $campaign_id = (int)$_POST['campaign_id'];
            $product_id = (int)($_POST['product_id'] ?? 0);

            if ($campaign_id > 0 && $product_id > 0 && !empty($campaign_name) && $discount_percentage >= 0) {
                $stmt = $pdo->prepare("UPDATE marketing_campaigns SET product_id = ?, campaign_name = ?, discount_percentage = ?, start_date = ?, end_date = ? WHERE campaign_id = ?");
                $stmt->execute([$product_id, $campaign_name, $discount_percentage, $start_date, $end_date, $campaign_id]);
                $message = "Campaign details updated successfully!";
            } else {
                $error = "Valid campaign details are required for update.";
            }
        }
    } elseif ($action === 'delete') {
        $campaign_id = (int)$_POST['campaign_id'];
        if ($campaign_id > 0) {
            $stmt = $pdo->prepare("DELETE FROM marketing_campaigns WHERE campaign_id = ?");
            $stmt->execute([$campaign_id]);
            $message = "Campaign deleted successfully!";
        }
    }
}

$products = $pdo->query("SELECT product_id, product_name, price FROM products ORDER BY product_name ASC")->fetchAll();
$brands = $pdo->query("SELECT brand_id, brand_name FROM brands ORDER BY brand_name ASC")->fetchAll();
$categories = $pdo->query("SELECT category_id, category_name FROM categories ORDER BY category_name ASC")->fetchAll();

$campaigns = $pdo->query("
    SELECT m.*, p.product_name, p.price, b.brand_name, c.category_name
    FROM marketing_campaigns m
    JOIN products p ON m.product_id = p.product_id
    LEFT JOIN brands b ON p.brand_id = b.brand_id
    LEFT JOIN categories c ON p.category_id = c.category_id
    ORDER BY m.campaign_id DESC
")->fetchAll();

$editCampaign = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM marketing_campaigns WHERE campaign_id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editCampaign = $stmt->fetch();
}

$campaign_title_options = [
    "Back-to-School Flash Sale" => "🎒 Back-to-School Flash Sale (15% OFF)",
    "Mid-Year Runner Promo" => "🏃 Mid-Year Runner Promo (20% OFF)",
    "Hoops Season Exclusive" => "🏀 Hoops Season Exclusive (10% OFF)",
    "Black Friday Mega Markdown" => "🔥 Black Friday Mega Markdown (35% OFF)",
    "Holiday Season Clearance" => "🎄 Holiday Season Clearance (50% OFF)",
    "Summer Splash Sale" => "☀️ Summer Splash Sale (25% OFF)",
    "Flash Midnight Deal" => "⚡ Flash Midnight Deal (30% OFF)",
    "End of Season Sale" => "🏷️ End of Season Clearance (40% OFF)",
    "VIP Member Exclusive" => "🌟 VIP Member Exclusive (15% OFF)",
    "New Shoe Launch Special" => "👟 New Shoe Launch Special (10% OFF)"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketing Campaigns - Shoe Store System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <?php include 'includes/sidebar.php'; ?>
    <div class="container-fluid px-4 pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Marketing Campaigns & Promotions</h1>
                <p class="text-muted mb-0">Select campaign title choices, discount rates, and target shoes.</p>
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
                            <i class="bi bi-<?= $editCampaign ? 'pencil-square' : 'plus-circle-fill' ?> me-2 text-primary"></i>
                            <?= $editCampaign ? 'Edit Campaign' : 'Create New Campaign' ?>
                        </h2>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="campaigns.php" id="campaignForm">
                            <input type="hidden" name="action" value="<?= $editCampaign ? 'update' : 'create' ?>">
                            <?php if ($editCampaign): ?>
                                <input type="hidden" name="campaign_id" value="<?= $editCampaign['campaign_id'] ?>">
                            <?php endif; ?>

                            <?php if (!$editCampaign): ?>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Target Scope Choice <span class="text-danger">*</span></label>
                                    <div class="btn-group w-100" role="group">
                                        <input type="radio" class="btn-check" name="apply_type" id="scopeProduct" value="product" checked>
                                        <label class="btn btn-outline-primary btn-sm" for="scopeProduct">Single Shoe</label>

                                        <input type="radio" class="btn-check" name="apply_type" id="scopeBrand" value="brand">
                                        <label class="btn btn-outline-primary btn-sm" for="scopeBrand">By Brand</label>

                                        <input type="radio" class="btn-check" name="apply_type" id="scopeCategory" value="category">
                                        <label class="btn btn-outline-primary btn-sm" for="scopeCategory">By Category</label>

                                        <input type="radio" class="btn-check" name="apply_type" id="scopeAll" value="all">
                                        <label class="btn btn-outline-primary btn-sm" for="scopeAll">Storewide</label>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Target Product Choice -->
                            <div class="mb-3" id="productGroup">
                                <label class="form-label fw-semibold">Target Product <span class="text-danger">*</span></label>
                                <select name="product_id" id="productSelect" class="form-select">
                                    <option value="">-- Choose Product --</option>
                                    <?php foreach ($products as $p): ?>
                                        <option value="<?= $p['product_id'] ?>" <?= ($editCampaign['product_id'] ?? '') == $p['product_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($p['product_name']) ?> (₱<?= number_format($p['price'], 2) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Target Brand Choice -->
                            <div class="mb-3 d-none" id="brandGroup">
                                <label class="form-label fw-semibold">Target Brand <span class="text-danger">*</span></label>
                                <select name="brand_id" id="brandSelect" class="form-select">
                                    <option value="">-- Choose Brand --</option>
                                    <?php foreach ($brands as $b): ?>
                                        <option value="<?= $b['brand_id'] ?>"><?= htmlspecialchars($b['brand_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Target Category Choice -->
                            <div class="mb-3 d-none" id="categoryGroup">
                                <label class="form-label fw-semibold">Target Category <span class="text-danger">*</span></label>
                                <select name="category_id" id="categorySelect" class="form-select">
                                    <option value="">-- Choose Category --</option>
                                    <?php foreach ($categories as $c): ?>
                                        <option value="<?= $c['category_id'] ?>"><?= htmlspecialchars($c['category_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Campaign Title Dropdown Choice -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Campaign Title Choice <span class="text-danger">*</span></label>
                                <select name="campaign_name_choice" id="campaignTitleSelectChoice" class="form-select" required>
                                    <option value="">-- Choose Campaign Title --</option>
                                    <?php foreach ($campaign_title_options as $c_title => $c_label): ?>
                                        <option value="<?= htmlspecialchars($c_title) ?>" <?= ($editCampaign['campaign_name'] ?? '') === $c_title ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($c_label) ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <option value="CUSTOM" <?= ($editCampaign && !array_key_exists($editCampaign['campaign_name'], $campaign_title_options)) ? 'selected' : '' ?>>➕ Other Custom Campaign Title...</option>
                                </select>
                            </div>

                            <!-- Custom Campaign Title Input (Hidden unless Custom selected) -->
                            <div class="mb-3 d-none" id="customCampaignTitleGroup">
                                <label class="form-label fw-semibold">Enter Custom Campaign Title</label>
                                <input type="text" name="custom_campaign_name" id="customCampaignNameInput" class="form-control" placeholder="e.g. Summer Clearance Sale" value="<?= htmlspecialchars($editCampaign['campaign_name'] ?? '') ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Discount Percentage (%) <span class="text-danger">*</span></label>
                                <div class="input-group mb-2">
                                    <input type="number" step="0.01" min="0" max="100" name="discount_percentage" id="discountInput" class="form-control" placeholder="15" value="<?= htmlspecialchars($editCampaign['discount_percentage'] ?? '') ?>" required>
                                    <span class="input-group-text">% OFF</span>
                                </div>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-xs btn-outline-secondary flex-fill discount-btn" data-val="10">10%</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary flex-fill discount-btn" data-val="15">15%</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary flex-fill discount-btn" data-val="20">20%</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary flex-fill discount-btn" data-val="25">25%</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary flex-fill discount-btn" data-val="30">30%</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary flex-fill discount-btn" data-val="50">50%</button>
                                </div>
                            </div>

                            <div class="row g-2 mb-4">
                                <div class="col-6">
                                    <label class="form-label fw-semibold small">Start Date</label>
                                    <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($editCampaign['start_date'] ?? '') ?>">
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold small">End Date</label>
                                    <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($editCampaign['end_date'] ?? '') ?>">
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                                    <i class="bi bi-check-lg me-1"></i> <?= $editCampaign ? 'Update Campaign' : 'Launch Campaign Choice' ?>
                                </button>
                                <?php if ($editCampaign): ?>
                                    <a href="campaigns.php" class="btn btn-outline-secondary">Cancel</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h2 class="h5 fw-bold mb-0"><i class="bi bi-megaphone me-2"></i>Active Promotional Campaigns</h2>
                        <span class="badge bg-success rounded-pill"><?= count($campaigns) ?> Campaigns</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Campaign Choice Title</th>
                                        <th>Product & Brand</th>
                                        <th>Discount</th>
                                        <th>Discounted Price</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($campaigns) > 0): ?>
                                        <?php foreach ($campaigns as $c): ?>
                                            <?php 
                                            $discountedPrice = $c['price'] * (1 - ($c['discount_percentage'] / 100));
                                            ?>
                                            <tr>
                                                <td class="fw-bold">
                                                    <i class="bi bi-tag-fill text-primary me-1"></i><?= htmlspecialchars($c['campaign_name']) ?>
                                                </td>
                                                <td>
                                                    <?= htmlspecialchars($c['product_name']) ?><br>
                                                    <small class="text-muted"><?= htmlspecialchars($c['brand_name'] ?? 'N/A') ?> (<?= htmlspecialchars($c['category_name'] ?? 'N/A') ?>)</small>
                                                </td>
                                                <td><span class="badge bg-success fs-6"><?= number_format($c['discount_percentage'], 0) ?>% OFF</span></td>
                                                <td>
                                                    <span class="text-decoration-line-through text-muted small">₱<?= number_format($c['price'], 2) ?></span><br>
                                                    <span class="fw-bold text-success">₱<?= number_format($discountedPrice, 2) ?></span>
                                                </td>
                                                <td class="text-end">
                                                    <a href="campaigns.php?edit=<?= $c['campaign_id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                                        <i class="bi bi-pencil me-1"></i> Edit
                                                    </a>
                                                    <form method="POST" action="campaigns.php" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this campaign?')">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="campaign_id" value="<?= $c['campaign_id'] ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="bi bi-trash me-1"></i> Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">No campaigns created yet.</td>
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
        const campaignTitleSelectChoice = document.getElementById('campaignTitleSelectChoice');
        const customCampaignTitleGroup = document.getElementById('customCampaignTitleGroup');
        const discountInput = document.getElementById('discountInput');
        const productGroup = document.getElementById('productGroup');
        const brandGroup = document.getElementById('brandGroup');
        const categoryGroup = document.getElementById('categoryGroup');
        const scopeRadios = document.querySelectorAll('input[name="apply_type"]');

        function toggleCustomTitle() {
            if (campaignTitleSelectChoice.value === 'CUSTOM') {
                customCampaignTitleGroup.classList.remove('d-none');
            } else {
                customCampaignTitleGroup.classList.add('d-none');
            }
        }

        if (campaignTitleSelectChoice) {
            campaignTitleSelectChoice.addEventListener('change', toggleCustomTitle);
            toggleCustomTitle();
        }

        document.querySelectorAll('.discount-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                discountInput.value = this.getAttribute('data-val');
            });
        });

        if (scopeRadios) {
            scopeRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    productGroup.classList.add('d-none');
                    brandGroup.classList.add('d-none');
                    categoryGroup.classList.add('d-none');

                    if (this.value === 'product') {
                        productGroup.classList.remove('d-none');
                    } else if (this.value === 'brand') {
                        brandGroup.classList.remove('d-none');
                    } else if (this.value === 'category') {
                        categoryGroup.classList.remove('d-none');
                    }
                });
            });
        }
    });
    </script>
</body>
</html>
