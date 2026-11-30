// Toggle Filter Sidebar
function toggleFilterSidebar() {
    const sidebar = document.getElementById('filterSidebar');
    const overlay = document.getElementById('overlay');
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
}

// Toggle Sort Dropdown
function toggleDropdown() {
    const dropdown = document.getElementById('sortDropdown');
    dropdown.classList.toggle('show');
}

// Close dropdown when clicking outside
window.onclick = function(event) {
    if (!event.target.matches('.filter-btn') && !event.target.matches('.filter-btn *')) {
        const dropdown = document.getElementById('sortDropdown');
        if (dropdown && dropdown.classList.contains('show')) {
            dropdown.classList.remove('show');
        }
    }
}

// Sort Products
function sortProducts(type) {
    const sortNames = {
        'relevance': 'Relevance',
        'price-low': 'Price: Low to High',
        'price-high': 'Price: High to Low',
        'rating': 'Customer Rating',
        'discount': 'Discount'
    };
    
    document.getElementById('currentSort').textContent = sortNames[type];
    document.getElementById('sortDropdown').classList.remove('show');
    
    // Here you would implement actual sorting logic
    console.log('Sorting by:', type);
}

// Toggle Wishlist
// function toggleWishlist(element) {
//     element.classList.toggle('active');
//     const icon = element.querySelector('i');
//     if (element.classList.contains('active')) {
//         icon.classList.remove('bi-heart');
//         icon.classList.add('bi-heart-fill');
//     } else {
//         icon.classList.remove('bi-heart-fill');
//         icon.classList.add('bi-heart');
//     }
// }

// Apply Filters
function applyFilters() {
    // Here you would implement filter logic
    console.log('Applying filters...');
    toggleFilterSidebar();
}

// Load More Products
function loadMore() {
    // Here you would implement pagination logic
    console.log('Loading more products...');
    alert('Loading more products...');
}