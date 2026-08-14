// Global Toggle Function for Sidebar Minimization
function toggleSidebarNav() {
    document.body.classList.toggle('sidebar-minimized');
    document.documentElement.classList.toggle('sidebar-minimized');
    const isMinimized = document.body.classList.contains('sidebar-minimized');
    localStorage.setItem('shoe_store_sidebar_minimized', isMinimized ? 'true' : 'false');
}

document.addEventListener('DOMContentLoaded', () => {
    // 1. Live Search Filter for Data Tables
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    }

    // 2. Load Saved Sidebar State from localStorage
    const savedSidebarState = localStorage.getItem('shoe_store_sidebar_minimized');
    if (savedSidebarState === 'true' && window.innerWidth >= 992) {
        document.body.classList.add('sidebar-minimized');
        document.documentElement.classList.add('sidebar-minimized');
    }

    // 3. Desktop Toggle Button Event Listener
    const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
    if (sidebarToggleBtn) {
        sidebarToggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleSidebarNav();
        });
    }

    // 4. Mobile Hamburger Navigation Drawer
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');

    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            document.body.classList.toggle('mobile-sidebar-open');
        });
    }

    if (sidebarBackdrop) {
        sidebarBackdrop.addEventListener('click', () => {
            document.body.classList.remove('mobile-sidebar-open');
        });
    }
});