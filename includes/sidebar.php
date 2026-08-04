<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-info" href="index.php">
            👟 Shoe Store System
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'index.php' ? 'active fw-semibold text-white' : '' ?>" href="index.php">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'inventory.php' ? 'active fw-semibold text-white' : '' ?>" href="inventory.php">
                        <i class="bi bi-box-seam me-1"></i> Inventory List
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'add_product.php' ? 'active fw-semibold text-white' : '' ?>" href="add_product.php">
                        <i class="bi bi-plus-circle me-1"></i> Add / Edit Product
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'defects.php' ? 'active fw-semibold text-white' : '' ?>" href="defects.php">
                        <i class="bi bi-exclamation-triangle me-1"></i> Issues & Defect Logs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'export.php' ? 'active fw-semibold text-white' : '' ?>" href="export.php">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export / Reports
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'change_password.php' ? 'active fw-semibold text-white' : '' ?>" href="change_password.php">
                        <i class="bi bi-person-gear me-1"></i> Account Settings
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger fw-bold ms-lg-2" href="logout.php">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
