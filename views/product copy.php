<?php ob_start(); ?>

<!-- Banner Section -->
<section class="banner-section">
    <div class="container">
        <div class="banner-content text-center">
            <h1 class="banner-title">Our Collection</h1>
            <p class="banner-subtitle">Discover unique pieces handcrafted with love</p>
        </div>
    </div>
</section>

<!-- Shop by Brand - Circular Design -->
<?php if (!empty($allBrands)): ?>
<section class="brand-section py-5">
    <div class="container">
        <h2 class="section-title text-center mb-4 fw-bold text-dark fs-3">Shop by Brand</h2>

        <!-- Scroll Controls -->
        <div class="d-flex justify-content-end gap-2 mb-3">
            <button class="btn btn-outline-primary rounded-circle brand-scroll-left" 
                    id="brandScrollLeft"
                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button class="btn btn-outline-primary rounded-circle brand-scroll-right" 
                    id="brandScrollRight"
                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>

        <!-- Scrollable Brand Grid -->
        <div class="brand-scroll-wrapper">
            <div class="brand-scroll-container" id="brandScrollContainer">
                <div class="brand-grid">
                    <?php foreach ($allBrands as $brand): ?>
                        <a href="<?= BASE_URL ?>/brand/<?= urlencode($brand['slug'] ?? strtolower(str_replace(' ', '-', $brand['name']))) ?>"
                           class="brand-item">
                            <div class="brand-circle">
                                <?php if (!empty($brand['image'])): ?>
                                    <img src="<?= BASE_URL ?>/public/images/brands/<?= htmlspecialchars($brand['image']) ?>" 
                                         alt="<?= htmlspecialchars($brand['name']) ?>">
                                <?php else: ?>
                                    <div class="brand-placeholder">
                                        <span><?= strtoupper(substr($brand['name'], 0, 2)) ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="brand-overlay">
                                    <i class="bi bi-arrow-right-circle"></i>
                                </div>
                            </div>
                            <div class="brand-name">
                                <?= htmlspecialchars($brand['name']) ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Filter Section -->
<section class="filter-section">
    <div class="container">
        <div class="filter-container">
            <button class="filter-btn" onclick="toggleFilterSidebar()">
                <i class="bi bi-funnel"></i>
                <span>FILTERS</span>
            </button>
            <div class="sort-dropdown">
                <button class="filter-btn" onclick="toggleDropdown()">
                    <i class="bi bi-sort-down"></i>
                    <span>SORT BY: <strong id="currentSort"><?= ucfirst(str_replace('-', ' ', $currentSort)) ?></strong></span>
                </button>
                <div class="dropdown-content" id="sortDropdown">
                    <div class="dropdown-item" onclick="sortProducts('relevance')">Relevance</div>
                    <div class="dropdown-item" onclick="sortProducts('price-low')">Price: Low to High</div>
                    <div class="dropdown-item" onclick="sortProducts('price-high')">Price: High to Low</div>
                    <div class="dropdown-item" onclick="sortProducts('newest')">Newest First</div>
                    <div class="dropdown-item" onclick="sortProducts('discount')">Discount</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Section -->
<section class="product-section">
    <div class="container">
        <?php if (!empty($products)): ?>
            <div class="row g-4" id="productGrid">
                <?php foreach ($products as $product): ?>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <?php include BASE_PATH . '/views/components/product-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                <h3 class="mt-3">No Products Found</h3>
                <p class="text-muted">Try adjusting your filters or search criteria</p>
                <a href="<?= BASE_URL ?>/product" class="btn btn-dark mt-3">Clear All Filters</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Filter Sidebar -->
<div class="overlay" id="overlay" onclick="toggleFilterSidebar()"></div>
<div class="filter-sidebar" id="filterSidebar">
    <div class="filter-sidebar-header">
        <h5 class="mb-0">FILTERS</h5>
        <i class="bi bi-x-lg" style="cursor: pointer;" onclick="toggleFilterSidebar()"></i>
    </div>
    <div class="filter-sidebar-content">
        <form id="filterForm" method="GET" action="<?= BASE_URL ?>/product">
            
            <!-- Category Filter -->
            <?php if (!empty($allCategories)): ?>
            <div class="filter-group">
                <h6 class="filter-group-title">CATEGORY</h6>
                <?php foreach ($allCategories as $category): ?>
                    <div class="filter-option">
                        <input type="checkbox" 
                               name="categories[]" 
                               value="<?= $category['id'] ?>" 
                               id="cat<?= $category['id'] ?>"
                               <?= in_array($category['id'], $selectedCategories) ? 'checked' : '' ?>>
                        <label for="cat<?= $category['id'] ?>">
                            <?= htmlspecialchars($category['category_name']) ?>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Brand Filter -->
            <?php if (!empty($allBrands)): ?>
            <div class="filter-group">
                <h6 class="filter-group-title">BRAND</h6>
                <?php foreach ($allBrands as $brand): ?>
                    <div class="filter-option">
                        <input type="checkbox" 
                               name="brands[]" 
                               value="<?= $brand['id'] ?>" 
                               id="brand<?= $brand['id'] ?>"
                               <?= in_array($brand['id'], $selectedBrands) ? 'checked' : '' ?>>
                        <label for="brand<?= $brand['id'] ?>">
                            <?= htmlspecialchars($brand['name']) ?>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Price Filter -->
            <div class="filter-group">
                <h6 class="filter-group-title">PRICE</h6>
                <div class="filter-option">
                    <input type="checkbox" name="price[]" value="under-1000" id="price1"
                           <?= in_array('under-1000', $selectedPriceRanges) ? 'checked' : '' ?>>
                    <label for="price1">Under ₹1,000</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" name="price[]" value="1000-2000" id="price2"
                           <?= in_array('1000-2000', $selectedPriceRanges) ? 'checked' : '' ?>>
                    <label for="price2">₹1,000 - ₹2,000</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" name="price[]" value="2000-3000" id="price3"
                           <?= in_array('2000-3000', $selectedPriceRanges) ? 'checked' : '' ?>>
                    <label for="price3">₹2,000 - ₹3,000</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" name="price[]" value="3000-5000" id="price4"
                           <?= in_array('3000-5000', $selectedPriceRanges) ? 'checked' : '' ?>>
                    <label for="price4">₹3,000 - ₹5,000</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" name="price[]" value="above-5000" id="price5"
                           <?= in_array('above-5000', $selectedPriceRanges) ? 'checked' : '' ?>>
                    <label for="price5">Above ₹5,000</label>
                </div>
            </div>

            <!-- Discount Filter -->
            <div class="filter-group">
                <h6 class="filter-group-title">DISCOUNT</h6>
                <div class="filter-option">
                    <input type="checkbox" name="discount[]" value="50" id="disc1"
                           <?= in_array('50', $selectedDiscounts) ? 'checked' : '' ?>>
                    <label for="disc1">50% or more</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" name="discount[]" value="40" id="disc2"
                           <?= in_array('40', $selectedDiscounts) ? 'checked' : '' ?>>
                    <label for="disc2">40% or more</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" name="discount[]" value="30" id="disc3"
                           <?= in_array('30', $selectedDiscounts) ? 'checked' : '' ?>>
                    <label for="disc3">30% or more</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" name="discount[]" value="20" id="disc4"
                           <?= in_array('20', $selectedDiscounts) ? 'checked' : '' ?>>
                    <label for="disc4">20% or more</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" name="discount[]" value="10" id="disc5"
                           <?= in_array('10', $selectedDiscounts) ? 'checked' : '' ?>>
                    <label for="disc5">10% or more</label>
                </div>
            </div>

            <!-- Hidden sort field -->
            <input type="hidden" name="sort" id="sortField" value="<?= htmlspecialchars($currentSort) ?>">

            <!-- Apply Filters Button -->
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="load-more-btn flex-fill">Apply Filters</button>
                <a href="<?= BASE_URL ?>/product" class="btn btn-outline-secondary flex-fill">Clear All</a>
            </div>
        </form>
    </div>
</div>

<style>
/* ============================================
   CIRCULAR BRAND SCROLL STYLES
   ============================================ */

.brand-scroll-wrapper {
    overflow: hidden;
    position: relative;
}

.brand-scroll-container {
    overflow-x: auto;
    overflow-y: hidden;
    scroll-behavior: smooth;
    scrollbar-width: none;
    -ms-overflow-style: none;
    padding: 15px 0;
}

.brand-scroll-container::-webkit-scrollbar {
    display: none;
}

.brand-grid {
    display: flex;
    gap: 25px;
    padding: 10px 5px;
}

.brand-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    flex-shrink: 0;
    width: 130px;
    transition: transform 0.3s ease;
    position: relative;
}

.brand-circle {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid #000;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 5px 20px rgba(0, 123, 255, 0.3);
    transition: all 0.4s ease;
    position: relative;
}

.brand-item:hover .brand-circle {
    border-color: #0056b3;
    box-shadow: 0 10px 35px rgba(0, 123, 255, 0.5);
    transform: scale(1.08);
}

.brand-circle img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease, filter 0.4s ease;
}

.brand-item:hover .brand-circle img {
    transform: scale(1.15);
    filter: brightness(1.1);
}

.brand-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-size: 2.5rem;
    font-weight: bold;
    transition: all 0.3s ease;
}

.brand-item:hover .brand-placeholder {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}

.brand-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 123, 255, 0.85);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.brand-item:hover .brand-overlay {
    opacity: 1;
}

.brand-overlay i {
    color: white;
    font-size: 2.5rem;
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
}

.brand-name {
    margin-top: 12px;
    text-align: center;
    font-size: 14px;
    font-weight: 600;
    color: #333;
    line-height: 1.3;
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    transition: color 0.3s ease;
}

.brand-item:hover .brand-name {
    color: #007bff;
}

/* Scroll Buttons */
.brand-scroll-left,
.brand-scroll-right {
    transition: all 0.3s ease;
    border: 2px solid #000;
    box-shadow: 0 2px 10px rgba(0, 123, 255, 0.2);
}

.brand-scroll-left:disabled,
.brand-scroll-right:disabled {
    opacity: 0.3;
    cursor: not-allowed;
    box-shadow: none;
}

.brand-scroll-left:hover:not(:disabled),
.brand-scroll-right:hover:not(:disabled) {
    background-color: #007bff;
    color: white;
    transform: scale(1.15);
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.4);
}

/* Shine Effect on Circles */
.brand-circle::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(
        45deg,
        transparent 30%,
        rgba(255, 255, 255, 0.3) 50%,
        transparent 70%
    );
    transform: rotate(45deg);
    transition: all 0.5s ease;
    opacity: 0;
}

.brand-item:hover .brand-circle::before {
    opacity: 1;
    animation: shine 0.7s ease;
}

@keyframes shine {
    from {
        left: -150%;
    }
    to {
        left: 150%;
    }
}

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 768px) {
    .brand-item {
        width: 100px;
    }
    
    .brand-circle {
        width: 90px;
        height: 90px;
        border-width: 3px;
    }
    
    .brand-name {
        font-size: 12px;
        max-width: 95px;
        margin-top: 8px;
    }
    
    .brand-overlay i {
        font-size: 2rem;
    }
    
    .brand-grid {
        gap: 20px;
    }
}

@media (max-width: 480px) {
    .brand-item {
        width: 85px;
    }
    
    .brand-circle {
        width: 75px;
        height: 75px;
    }
    
    .brand-name {
        font-size: 11px;
        max-width: 80px;
    }
}
</style>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ============================================
    // FILTER & SORT FUNCTIONALITY
    // ============================================
    window.toggleFilterSidebar = function() {
        const sidebar = document.getElementById('filterSidebar');
        const overlay = document.getElementById('overlay');
        const body = document.body;
        
        if (sidebar) sidebar.classList.toggle('active');
        if (overlay) overlay.classList.toggle('active');
        body.classList.toggle('filter-open');
    };

    window.toggleDropdown = function() {
        const dropdown = document.getElementById('sortDropdown');
        if (dropdown) dropdown.classList.toggle('show');
    };

    document.addEventListener('click', function(e) {
        const sortDropdown = document.querySelector('.sort-dropdown');
        const dropdown = document.getElementById('sortDropdown');
        
        if (sortDropdown && dropdown && !sortDropdown.contains(e.target)) {
            dropdown.classList.remove('show');
        }
    });

    window.sortProducts = function(sortType) {
        const sortField = document.getElementById('sortField');
        const filterForm = document.getElementById('filterForm');
        
        if (sortField) sortField.value = sortType;
        if (filterForm) filterForm.submit();
    };
});
</script>