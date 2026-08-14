<?php
require_once 'includes/auth_check.php';

// Fetch existing products from database for dropdown selection
$products = $pdo->query("SELECT product_id, product_name, price FROM products ORDER BY product_name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 5 - Quick Preview & Calculator</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <style>
        .result-card {
            display: none;
            transition: all 0.3s ease-in-out;
        }
        .summary-badge {
            font-size: 0.9rem;
        }
    </style>
</head>
<body class="bg-light">
    <?php include 'includes/sidebar.php'; ?>

    <div class="container-fluid px-4 pb-5">
        <div class="mb-4">
            <h1 class="h3 fw-bold mb-1"><i class="bi bi-calculator text-primary me-2"></i>Task 5: Order Preview & Calculator</h1>
            <p class="text-muted mb-0">Fill in the fields below and click Process Preview to calculate totals and view dynamically updated results without reloading the page.</p>
        </div>

        <div class="row g-4">
            <!-- Form Input Section -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h2 class="h5 fw-bold mb-0 text-dark">
                            <i class="bi bi-pencil-square me-2 text-primary"></i>Customer Order Input Form
                        </h2>
                    </div>
                    <div class="card-body p-4">
                        <!-- Validation Alert Box -->
                        <div id="errorAlert" class="alert alert-danger d-none align-items-center mb-3" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                            <div id="errorMessage">Please complete all required fields correctly.</div>
                        </div>

                        <form id="calculatorForm" onsubmit="return false;">
                            <!-- Field 1: Customer Name -->
                            <div class="mb-3">
                                <label for="customerName" class="form-label fw-semibold">Customer / Student Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-person text-muted"></i></span>
                                    <input type="text" id="customerName" class="form-control" placeholder="e.g. Juan Dela Cruz" required>
                                </div>
                            </div>

                            <!-- Field 2: Select Product / Shoe Model -->
                            <div class="mb-3">
                                <label for="shoeProduct" class="form-label fw-semibold">Select Product / Model <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-tag text-muted"></i></span>
                                    <select id="shoeProduct" class="form-select" required>
                                        <option value="">-- Choose Item --</option>
                                        <?php if (!empty($products)): ?>
                                            <?php foreach ($products as $prod): ?>
                                                <option value="<?= htmlspecialchars($prod['product_name']) ?>" data-price="<?= $prod['price'] ?>">
                                                    <?= htmlspecialchars($prod['product_name']) ?> (₱<?= number_format($prod['price'], 2) ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <option value="Air Zoom Pegasus 40" data-price="6495.00">Air Zoom Pegasus 40 (₱6,495.00)</option>
                                            <option value="UltraBoost Light" data-price="8995.00">UltraBoost Light (₱8,995.00)</option>
                                            <option value="Classic Chuck Taylor" data-price="3500.00">Classic Chuck Taylor (₱3,500.00)</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Field 3: Order Quantity -->
                            <div class="mb-3">
                                <label for="orderQuantity" class="form-label fw-semibold">Quantity (Pairs) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-boxes text-muted"></i></span>
                                    <input type="number" id="orderQuantity" class="form-control" min="1" max="100" value="1" placeholder="Enter quantity" required>
                                </div>
                            </div>

                            <!-- Field 4: Discount Membership Tier -->
                            <div class="mb-4">
                                <label for="discountTier" class="form-label fw-semibold">Customer / Discount Tier</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-award text-muted"></i></span>
                                    <select id="discountTier" class="form-select">
                                        <option value="0">Regular Customer (No Discount)</option>
                                        <option value="0.10">VIP Member (10% Discount)</option>
                                        <option value="0.15">Student Promo (15% Discount)</option>
                                        <option value="0.20">Store Partner (20% Discount)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex gap-2">
                                <button type="button" id="btnProcess" class="btn btn-primary flex-grow-1 py-2 fw-semibold">
                                    <i class="bi bi-play-circle me-1"></i> Process Preview
                                </button>
                                <button type="button" id="btnReset" class="btn btn-outline-secondary py-2 px-3">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Dynamic Result Preview Section (Displayed via JavaScript) -->
            <div class="col-lg-6">
                <div id="previewCard" class="card border-0 shadow-sm result-card">
                    <div class="card-header bg-success text-white py-3 d-flex justify-content-between align-items-center">
                        <h2 class="h5 fw-bold mb-0"><i class="bi bi-check-circle-fill me-2"></i>Order Preview & Calculation Result</h2>
                        <span class="badge bg-white text-success summary-badge" id="resTimestamp">Ready</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="alert alert-success d-flex align-items-center mb-4">
                            <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                            <div>Data processed dynamically using client-side JavaScript without page reload.</div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <tbody>
                                    <tr>
                                        <th class="table-light text-muted w-40">Customer Name:</th>
                                        <td class="fw-bold fs-5 text-primary" id="resCustomerName">-</td>
                                    </tr>
                                    <tr>
                                        <th class="table-light text-muted">Selected Item:</th>
                                        <td class="fw-semibold" id="resItemName">-</td>
                                    </tr>
                                    <tr>
                                        <th class="table-light text-muted">Unit Price:</th>
                                        <td id="resUnitPrice">₱0.00</td>
                                    </tr>
                                    <tr>
                                        <th class="table-light text-muted">Quantity Ordered:</th>
                                        <td><span class="badge bg-secondary fs-6" id="resQuantity">0</span></td>
                                    </tr>
                                    <tr>
                                        <th class="table-light text-muted">Subtotal Amount:</th>
                                        <td class="fw-semibold" id="resSubtotal">₱0.00</td>
                                    </tr>
                                    <tr>
                                        <th class="table-light text-muted">Discount Applied:</th>
                                        <td class="text-danger fw-semibold" id="resDiscount">-₱0.00</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <th class="fw-bold text-dark fs-5">Final Payable Total:</th>
                                        <td class="fw-bold text-success fs-4" id="resTotal">₱0.00</td>
                                    </tr>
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
            const btnProcess = document.getElementById('btnProcess');
            const btnReset = document.getElementById('btnReset');
            const errorAlert = document.getElementById('errorAlert');
            const errorMessage = document.getElementById('errorMessage');
            const previewCard = document.getElementById('previewCard');

            btnProcess.addEventListener('click', () => {
                // 1. Retrieve Form Inputs
                const nameInput = document.getElementById('customerName').value.trim();
                const productSelect = document.getElementById('shoeProduct');
                const quantityInput = parseInt(document.getElementById('orderQuantity').value, 10);
                const discountRate = parseFloat(document.getElementById('discountTier').value);

                // 2. Validate Required Fields (Requirement 4: Field Validation)
                if (nameInput === '') {
                    showError('Please enter the customer / student name.');
                    document.getElementById('customerName').focus();
                    return;
                }

                if (productSelect.selectedIndex <= 0 || productSelect.value === '') {
                    showError('Please select a product or shoe model from the list.');
                    productSelect.focus();
                    return;
                }

                if (isNaN(quantityInput) || quantityInput < 1) {
                    showError('Please enter a valid quantity of 1 or more.');
                    document.getElementById('orderQuantity').focus();
                    return;
                }

                // Hide Error Box if inputs are valid
                errorAlert.classList.add('d-none');

                // 3. Compute Values (Requirement 4: Compute value based on user input)
                const selectedOption = productSelect.options[productSelect.selectedIndex];
                const unitPrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;
                const subtotal = unitPrice * quantityInput;
                const discountAmount = subtotal * discountRate;
                const finalTotal = subtotal - discountAmount;

                // 4. Update Page Content Dynamically (Requirement 4: Change content dynamically & Display result on same page)
                document.getElementById('resCustomerName').textContent = nameInput;
                document.getElementById('resItemName').textContent = selectedOption.value;
                document.getElementById('resUnitPrice').textContent = '₱' + unitPrice.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                document.getElementById('resQuantity').textContent = quantityInput + ' pair(s)';
                document.getElementById('resSubtotal').textContent = '₱' + subtotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                
                const discountPercent = (discountRate * 100).toFixed(0);
                document.getElementById('resDiscount').textContent = '-₱' + discountAmount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' (' + discountPercent + '% Off)';
                document.getElementById('resTotal').textContent = '₱' + finalTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

                const now = new Date();
                document.getElementById('resTimestamp').textContent = 'Calculated at ' + now.toLocaleTimeString();

                // 5. Show Element Dynamically (Requirement 4: Show element)
                previewCard.style.display = 'block';
                previewCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });

            // Reset Button Event Handler
            btnReset.addEventListener('click', () => {
                document.getElementById('calculatorForm').reset();
                errorAlert.classList.add('d-none');
                previewCard.style.display = 'none';
            });

            function showError(msg) {
                errorMessage.textContent = msg;
                errorAlert.classList.remove('d-none');
                errorAlert.classList.add('d-flex');
                previewCard.style.display = 'none';
            }
        });
    </script>
</body>
</html>
