document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchInput');
    const brandFilter = document.getElementById('brandFilter');
    const categoryFilter = document.getElementById('categoryFilter');

    function filterTable() {
        const searchText = searchInput ? searchInput.value.toLowerCase() : '';
        const selectedBrand = brandFilter ? brandFilter.value.toLowerCase() : '';
        const selectedCategory = categoryFilter ? categoryFilter.value.toLowerCase() : '';

        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const rowText = row.textContent.toLowerCase();
            const rowBrand = (row.getAttribute('data-brand') || '').toLowerCase();
            const rowCategory = (row.getAttribute('data-category') || '').toLowerCase();

            const matchesSearch = !searchText || rowText.includes(searchText);
            const matchesBrand = !selectedBrand || rowBrand === selectedBrand;
            const matchesCategory = !selectedCategory || rowCategory === selectedCategory;

            if (matchesSearch && matchesBrand && matchesCategory) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    if (searchInput) searchInput.addEventListener('input', filterTable);
    if (brandFilter) brandFilter.addEventListener('change', filterTable);
    if (categoryFilter) categoryFilter.addEventListener('change', filterTable);
});