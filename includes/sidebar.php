<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$username = $_SESSION['username'] ?? 'Admin';
?>
<!-- Custom Google Fonts for Modern Typography -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">

<nav class="navbar navbar-expand-xl navbar-dark custom-navbar sticky-top mb-4 shadow">
    <div class="container-fluid px-3 px-lg-4">
        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center me-3" href="index.php">
            <span class="brand-icon-wrapper me-2">👟</span>
            <span class="brand-text">ShoeStore <span class="brand-accent">Pro</span></span>
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-xl-0 gap-1">
                <li class="nav-item">
                    <a class="nav-link nav-pill <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill <?= $currentPage === 'inventory.php' ? 'active' : '' ?>" href="inventory.php">
                        <i class="bi bi-box-seam me-1"></i> Inventory
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill <?= $currentPage === 'add_product.php' ? 'active' : '' ?>" href="add_product.php">
                        <i class="bi bi-plus-circle me-1"></i> Add Product
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill <?= $currentPage === 'brands.php' ? 'active' : '' ?>" href="brands.php">
                        <i class="bi bi-building me-1"></i> Brands & Suppliers
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill <?= $currentPage === 'categories.php' ? 'active' : '' ?>" href="categories.php">
                        <i class="bi bi-grid me-1"></i> Categories
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill <?= $currentPage === 'campaigns.php' ? 'active' : '' ?>" href="campaigns.php">
                        <i class="bi bi-megaphone me-1"></i> Campaigns
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill <?= $currentPage === 'defects.php' ? 'active' : '' ?>" href="defects.php">
                        <i class="bi bi-exclamation-triangle me-1"></i> Defect Logs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill <?= $currentPage === 'export.php' ? 'active' : '' ?>" href="export.php">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Reports
                    </a>
                </li>
            </ul>

            <!-- Right-Side Account Controls -->
            <div class="d-flex align-items-center gap-2 mt-3 mt-xl-0">
                <a href="change_password.php" class="user-profile-badge text-decoration-none <?= $currentPage === 'change_password.php' ? 'active-profile' : '' ?>">
                    <span class="online-indicator me-2"></span>
                    <i class="bi bi-person-circle me-1"></i>
                    <span class="fw-semibold text-light me-1"><?= htmlspecialchars($username) ?></span>
                    <i class="bi bi-gear-fill text-muted small"></i>
                </a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm logout-btn">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </div>
    </div>
</nav>
