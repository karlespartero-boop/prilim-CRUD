<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$username = $_SESSION['username'] ?? 'User';
?>
<!-- Include CSS for Minimizable Sidebar -->
<link rel="stylesheet" href="css/style.css">

<!-- Inline Script to set saved sidebar state instantly before page render -->
<script>
    (function() {
        if (localStorage.getItem('shoe_store_sidebar_minimized') === 'true' && window.innerWidth >= 992) {
            document.documentElement.classList.add('sidebar-minimized');
            document.body && document.body.classList.add('sidebar-minimized');
        }
    })();

    function toggleSidebarNav() {
        document.body.classList.toggle('sidebar-minimized');
        document.documentElement.classList.toggle('sidebar-minimized');
        const isMinimized = document.body.classList.contains('sidebar-minimized');
        localStorage.setItem('shoe_store_sidebar_minimized', isMinimized ? 'true' : 'false');
    }
</script>

<!-- Mobile Top Header Bar (Visible on screens < 992px) -->
<div class="mobile-topbar d-lg-none no-print">
    <div class="d-flex align-items-center justify-content-between px-3 py-2 bg-dark text-white shadow-sm">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-dark p-1 border-0" id="mobileMenuBtn" aria-label="Toggle Mobile Navigation">
                <i class="bi bi-list fs-3 text-light"></i>
            </button>
            <span class="fw-bold text-info fs-6">👟 Shoe Store</span>
        </div>
        <div class="small text-white-50">
            <i class="bi bi-person-circle me-1 text-info"></i> <?= htmlspecialchars($username) ?>
        </div>
    </div>
</div>

<!-- Mobile Sidebar Backdrop Overlay -->
<div class="sidebar-backdrop no-print" id="sidebarBackdrop"></div>

<!-- Minimizable Vertical Sidebar Container -->
<aside class="sidebar-nav no-print" id="sidebarNav">
    
    <!-- Floating Minimize Toggle Button on Right Border -->
    <button type="button" class="minimize-toggle-btn" id="sidebarToggleBtn" onclick="toggleSidebarNav()" aria-label="Minimize or Expand Sidebar" title="Minimize / Expand Sidebar">
        <i class="bi bi-chevron-left toggle-arrow-icon" id="toggleIcon"></i>
    </button>

    <!-- Sidebar Header & Brand Logo -->
    <div class="sidebar-header">
        <a href="index.php" class="brand-link" title="Shoe Store System">
            <span class="brand-icon">👟</span>
            <span class="brand-text fw-bold text-info">Shoe Store</span>
        </a>
    </div>

    <!-- Navigation Menu Items -->
    <div class="sidebar-menu-wrapper">
        <ul class="sidebar-menu">
            
            <li class="sidebar-item-container">
                <a href="index.php" class="sidebar-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" data-tooltip="Dashboard">
                    <i class="bi bi-speedometer2 sidebar-icon"></i>
                    <span class="sidebar-text">Dashboard</span>
                </a>
            </li>

            <li class="sidebar-item-container">
                <a href="inventory.php" class="sidebar-link <?= $currentPage === 'inventory.php' ? 'active' : '' ?>" data-tooltip="Inventory List">
                    <i class="bi bi-box-seam sidebar-icon"></i>
                    <span class="sidebar-text">Inventory List</span>
                </a>
            </li>

            <li class="sidebar-item-container">
                <a href="add_product.php" class="sidebar-link <?= $currentPage === 'add_product.php' ? 'active' : '' ?>" data-tooltip="Add / Edit Product">
                    <i class="bi bi-plus-circle sidebar-icon"></i>
                    <span class="sidebar-text">Add / Edit Product</span>
                </a>
            </li>

            <li class="sidebar-item-container">
                <a href="defects.php" class="sidebar-link <?= $currentPage === 'defects.php' ? 'active' : '' ?>" data-tooltip="Issues & Defect Logs">
                    <i class="bi bi-exclamation-triangle sidebar-icon"></i>
                    <span class="sidebar-text">Issues & Defects</span>
                </a>
            </li>

            <li class="sidebar-item-container">
                <a href="export.php" class="sidebar-link <?= $currentPage === 'export.php' ? 'active' : '' ?>" data-tooltip="Export / Reports">
                    <i class="bi bi-file-earmark-spreadsheet sidebar-icon"></i>
                    <span class="sidebar-text">Export / Reports</span>
                </a>
            </li>

            <li class="sidebar-item-container">
                <a href="task5.php" class="sidebar-link <?= $currentPage === 'task5.php' ? 'active' : '' ?>" data-tooltip="Task 5 Preview">
                    <i class="bi bi-calculator sidebar-icon"></i>
                    <span class="sidebar-text">Task 5 Preview</span>
                </a>
            </li>

            <li class="sidebar-item-container">
                <a href="node_services.php" class="sidebar-link <?= $currentPage === 'node_services.php' ? 'active' : '' ?>" data-tooltip="Node.js Services">
                    <i class="bi bi-hexagon-fill sidebar-icon text-success"></i>
                    <span class="sidebar-text">Node.js Hub</span>
                </a>
            </li>

        </ul>

        <!-- Bottom Menu Section (Account Settings & Logout) -->
        <ul class="sidebar-menu sidebar-footer-menu mt-auto pt-3 border-top border-secondary border-opacity-25">
            <li class="sidebar-item-container">
                <a href="change_password.php" class="sidebar-link <?= $currentPage === 'change_password.php' ? 'active' : '' ?>" data-tooltip="Account Settings">
                    <i class="bi bi-person-gear sidebar-icon"></i>
                    <span class="sidebar-text">Account Settings</span>
                </a>
            </li>

            <li class="sidebar-item-container">
                <a href="logout.php" class="sidebar-link text-danger fw-bold" data-tooltip="Logout">
                    <i class="bi bi-box-arrow-right sidebar-icon text-danger"></i>
                    <span class="sidebar-text text-danger">Logout</span>
                </a>
            </li>
        </ul>
    </div>

</aside>

<!-- Ensure main.js is loaded on every page -->
<script src="js/main.js"></script>
