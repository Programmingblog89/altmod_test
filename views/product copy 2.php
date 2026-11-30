<?php ob_start(); ?>

<!-- No special banner discount banner needed - using standard filter -->

<!-- Banner Section -->
<section class="banner-section">
    <div class="container">
        <div class="banner-content text-center">
            <h1 class="banner-title">Our Collection</h1>
            <p class="banner-subtitle">Discover unique pieces handcrafted with love</p>
            <?php if ($productCount > 0): ?>
                <p class="text-muted mt-2"><?= $productCount ?> products found</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Shop by Brand - Circular Design -->
<?php if (!empty($allBrands)): ?>
<section class="brand-section py-5">
    <div class="container">
        <!-- Section Header with Arrows -->
        <div class="brand-section-header">
            <h2 class="brand-section-title">Shop by Brand</h2>
            
            <!-- Navigation Arrows (Top Right) -->
            <div class="brand-nav-arrows">
                <button type="button" class="brand-nav-btn brand-scroll-left" id="brandScrollLeft">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button type="button" class="brand-nav-btn brand-scroll-right" id="brandScrollRight">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>

        <!-- Scrollable Brand Grid -->
        <div class="brand-scroll-wrapper">
            <div class="brand-scroll-container" id="brandScrollContainer">
                <div class="brand-grid" id="brandGrid">
                    <?php foreach ($allBrands as $brand): ?>
                        <a href="javascript:void(0);" 
                           onclick="filterByBrand(<?= $brand['id'] ?>)"
                           class="brand-item <?= in_array($brand['id'], $selectedBrands) ? 'active' : '' ?>">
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
                <?php 
                $activeFiltersCount = count($selectedCategories) + count($selectedBrands) + count($selectedPriceRanges) + count($selectedDiscounts) + count($selectedRatings);
                // Don't count banner discount in active filters (it's shown separately)
                if ($activeFiltersCount > 0): 
                ?>
                    <span class="filter-badge"><?= $activeFiltersCount ?></span>
                <?php endif; ?>
            </button>
            <div class="sort-dropdown">
                <button class="filter-btn" onclick="toggleDropdown()">
                    <i class="bi bi-sort-down"></i>
                    <span>SORT BY: <strong><?= ucfirst(str_replace('-', ' ', $currentSort)) ?></strong></span>
                </button>
                <div class="dropdown-content" id="sortDropdown">
                    <div class="dropdown-item" onclick="sortProducts('relevance')">Relevance</div>
                    <div class="dropdown-item" onclick="sortProducts('price-low')">Price: Low to High</div>
                    <div class="dropdown-item" onclick="sortProducts('price-high')">Price: High to Low</div>
                    <div class="dropdown-item" onclick="sortProducts('newest')">Newest First</div>
                    <div class="dropdown-item" onclick="sortProducts('discount')">Highest Discount</div>
                    <div class="dropdown-item" onclick="sortProducts('rating')">Customer Rating</div>
                </div>
            </div>
        </div>
        
        <!-- Active Filters -->
        <?php if ($activeFiltersCount > 0): ?>
        <div class="active-filters mt-3">
            <span class="me-2"><strong>Active Filters:</strong></span>
            
            <?php foreach ($selectedCategories as $catId): ?>
                <?php 
                $catName = '';
                foreach ($allCategories as $cat) {
                    if ($cat['id'] == $catId) {
                        $catName = $cat['category_name'];
                        break;
                    }
                }
                ?>
                <span class="filter-tag">
                    <?= htmlspecialchars($catName) ?>
                    <i class="bi bi-x" onclick="removeFilter('categories[]', <?= $catId ?>)"></i>
                </span>
            <?php endforeach; ?>
            
            <?php foreach ($selectedBrands as $brandId): ?>
                <?php 
                $brandName = '';
                foreach ($allBrands as $brand) {
                    if ($brand['id'] == $brandId) {
                        $brandName = $brand['name'];
                        break;
                    }
                }
                ?>
                <span class="filter-tag">
                    <?= htmlspecialchars($brandName) ?>
                    <i class="bi bi-x" onclick="removeFilter('brands[]', <?= $brandId ?>)"></i>
                </span>
            <?php endforeach; ?>
            
            <?php foreach ($selectedDiscounts as $disc): ?>
                <span class="filter-tag">
                    <?= $disc ?>% or more OFF
                    <i class="bi bi-x" onclick="removeFilter('discount[]', <?= $disc ?>)"></i>
                </span>
            <?php endforeach; ?>
            
            <a href="<?= BASE_URL ?>/product" class="clear-all-btn">Clear All</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Products -->
<section class="product-section">
    <div class="container">
        <?php if (!empty($products)): ?>
            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <?php include BASE_PATH . '/views/components/product-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                <h3 class="mt-3">No Products Found</h3>
                <?php if (!empty($bannerDiscount)): ?>
                    <p class="text-muted">No products available for this discount offer</p>
                    <a href="<?= BASE_URL ?>/product" class="btn btn-dark mt-3">Browse All Products</a>
                <?php else: ?>
                    <p class="text-muted">Try adjusting your filters</p>
                    <a href="<?= BASE_URL ?>/product" class="btn btn-dark mt-3">Clear All Filters</a>
                <?php endif; ?>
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
                        <input type="checkbox" name="categories[]" value="<?= $category['id'] ?>" 
                               id="cat<?= $category['id'] ?>"
                               <?= in_array($category['id'], $selectedCategories) ? 'checked' : '' ?>>
                        <label for="cat<?= $category['id'] ?>"><?= htmlspecialchars($category['category_name']) ?></label>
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
                        <input type="checkbox" name="brands[]" value="<?= $brand['id'] ?>" 
                               id="brand<?= $brand['id'] ?>"
                               <?= in_array($brand['id'], $selectedBrands) ? 'checked' : '' ?>>
                        <label for="brand<?= $brand['id'] ?>"><?= htmlspecialchars($brand['name']) ?></label>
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

            <input type="hidden" name="sort" id="sortField" value="<?= htmlspecialchars($currentSort) ?>">

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="load-more-btn flex-fill">Apply Filters</button>
                <a href="<?= BASE_URL ?>/product" class="btn btn-outline-secondary flex-fill">Clear All</a>
            </div>
        </form>
    </div>
</div>

<style>
/* ========== EXISTING STYLES ========== */
.filter-badge {
    background: #ff6b6b;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 700;
    margin-left: 5px;
}

.active-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}

.filter-tag {
    background: #f0f0f0;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.filter-tag i {
    cursor: pointer;
    font-size: 12px;
    color: #666;
}

.filter-tag i:hover {
    color: #ff6b6b;
}

.clear-all-btn {
    color: #ff6b6b;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
}

.clear-all-btn:hover {
    text-decoration: underline;
}

.brand-section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}
.brand-section-title {
    font-size: 2rem;
    font-weight: 800;
    color: #000;
    margin: 0;
}
.brand-nav-arrows {
    display: flex;
    gap: 10px;
}
.brand-nav-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 2px solid #000;
    background: white;
    color: #000;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 0;
}
.brand-nav-btn:hover:not(:disabled) {
    background: #000;
    color: white;
    transform: scale(1.1);
}

.brand-nav-btn:disabled {
    opacity: 0.3;
    cursor: not-allowed;
    border-color: #ccc;
    color: #ccc;
}

.brand-nav-btn i {
    font-size: 0.9rem;
}
.brand-item.active .brand-circle {
    border-color: red;
}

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
    cursor: grab;
}
.brand-scroll-container:active {
    cursor: grabbing;
}
.brand-scroll-container::-webkit-scrollbar {
    display: none;
}

.brand-grid {
    display: flex;
    gap: 20px;
    padding: 0;
}

.brand-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    flex-shrink: 0;
    width: 110px;
    transition: transform 0.3s ease;
    cursor: pointer;
}

.brand-circle {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid #dee2e6;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.4s ease;
    position: relative;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.brand-item:hover .brand-circle {
    border-color: #000;
    transform: scale(1.08);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}


.brand-circle img {
    width: 100%;
    height: 100%;
    object-fit: cover;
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
}

.brand-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(18, 17, 17, 0.85);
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
    font-size: 2.1rem;
}
.brand-scroll-left, .brand-scroll-right{
    width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;
    border:0.1rem solid #000;
    cursor:pointer;
}

/* ========== RESPONSIVE DESIGN ========== */
@media (max-width: 768px) {
    .discount-heading {
        font-size: 1.2rem;
    }
    
    .discount-description {
        font-size: 1rem;
    }
    
    .discount-badge {
        padding: 12px 25px;
        font-size: 1.2rem;
    }
    
    .discount-badge-wrapper {
        text-align: center !important;
    }
    


    .brand-section {
        padding: 30px 0 !important;
    }
    
    .brand-section-header {
        margin-bottom: 20px;
    }
    
    .brand-section-title {
        font-size: 1.5rem;
    }
    
    .brand-nav-btn {
        width: 36px;
        height: 36px;
    }
    
    .brand-nav-btn i {
        font-size: 0.85rem;
    }
    
    /* Reduce brand circle size */
    .brand-item {
        width: 90px;
    }
    
    .brand-circle {
        width: 85px;
        height: 85px;
    }
    
    /* Reduce gap between brands */
    .brand-grid {
        gap: 15px;
    }
    
    .brand-scroll-container {
        padding: 10px 0;
    }
    
    .brand-placeholder {
        font-size: 1.75rem;
    }
    
    .brand-overlay i {
        font-size: 1.75rem;
    }
}

@media (max-width: 576px) {
    .discount-info-banner {
        padding: 1rem;
    }
    
    .discount-heading {
        font-size: 1.1rem;
    }
    
    .discount-heading i {
        padding: 8px;
    }
    
    .discount-description {
        font-size: 0.9rem;
    }
    
    .discount-badge {
        padding: 10px 20px;
        font-size: 1rem;
    }

    .brand-section {
        padding: 25px 0 !important;
    }
    
    .brand-section-header {
        margin-bottom: 15px;
    }
    
    .brand-section-title {
        font-size: 1.3rem;
    }
    
    .brand-nav-arrows {
        gap: 8px;
    }
    
    .brand-nav-btn {
        width: 34px;
        height: 34px;
    }
    
    /* Further reduce brand size for mobile */
    .brand-item {
        width: 80px;
    }
    
    .brand-circle {
        width: 75px;
        height: 75px;
        border-width: 1.5px;
    }
    
    .brand-item.active .brand-circle {
        border-width: 2.5px;
    }
    
    /* Tighter gap on mobile */
    .brand-grid {
        gap: 12px;
    }
    
    .brand-scroll-container {
        padding: 8px 0;
    }
    
    .brand-placeholder {
        font-size: 1.5rem;
    }
    
    .brand-overlay i {
        font-size: 1.5rem;
    }
}
</style>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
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

    window.sortProducts = function(sortType) {
        const sortField = document.getElementById('sortField');
        if (sortField) sortField.value = sortType;
        document.getElementById('filterForm').submit();
    };
    
    window.removeFilter = function(name, value) {
        const input = document.querySelector(`input[name="${name}"][value="${value}"]`);
        if (input) {
            input.checked = false;
            document.getElementById('filterForm').submit();
        }
    };
    
    window.filterByBrand = function(brandId) {
        const checkbox = document.getElementById(`brand${brandId}`);
        if (checkbox) {
            checkbox.checked = !checkbox.checked;
            document.getElementById('filterForm').submit();
        }
    };
    
    // Brand scroll
     const $brandContainer = $('#brandScrollContainer');
    const $brandLeftBtn = $('#brandScrollLeft');
    const $brandRightBtn = $('#brandScrollRight');
    
    // Exit if elements don't exist
    if ($brandContainer.length === 0) {
        console.log('Brand carousel not found');
        return;
    }
    
    console.log('Brand carousel initialized');
    
    // Configuration
    const scrollAmount = 150;
    let brandAutoInterval = null;
    let brandPaused = false;
    
    // Scroll left function
    function scrollBrandLeft() {
        $brandContainer.animate({
            scrollLeft: $brandContainer.scrollLeft() - scrollAmount
        }, 400, 'swing', function() {
            updateBrandButtons();
        });
    }
    
    // Scroll right function
    function scrollBrandRight() {
        $brandContainer.animate({
            scrollLeft: $brandContainer.scrollLeft() + scrollAmount
        }, 400, 'swing', function() {
            updateBrandButtons();
        });
    }
    
    // Update button states
    function updateBrandButtons() {
        const scrollLeft = $brandContainer.scrollLeft();
        const maxScroll = $brandContainer[0].scrollWidth - $brandContainer[0].clientWidth;
        
        $brandLeftBtn.prop('disabled', scrollLeft <= 0);
        $brandRightBtn.prop('disabled', scrollLeft >= maxScroll - 5);
    }
    
    // Auto scroll function
    function doBrandAutoScroll() {
        if (brandPaused) {
            return;
        }
        
        const currentScroll = $brandContainer.scrollLeft();
        const maxScroll = $brandContainer[0].scrollWidth - $brandContainer[0].clientWidth;
        
        if (currentScroll >= maxScroll - 10) {
            // Reset to start
            $brandContainer.animate({
                scrollLeft: 0
            }, 600, 'swing', function() {
                updateBrandButtons();
            });
        } else {
            // Scroll right
            $brandContainer.animate({
                scrollLeft: currentScroll + scrollAmount
            }, 600, 'swing', function() {
                updateBrandButtons();
            });
        }
    }
    
    // Start auto scroll
    function startBrandAutoScroll() {
        stopBrandAutoScroll();
        brandAutoInterval = setInterval(doBrandAutoScroll, 3000);
        console.log('Brand auto-scroll started');
    }
    
    // Stop auto scroll
    function stopBrandAutoScroll() {
        if (brandAutoInterval) {
            clearInterval(brandAutoInterval);
            brandAutoInterval = null;
            console.log('Brand auto-scroll stopped');
        }
    }
    
    // Restart after manual interaction
    function restartBrandAutoScroll() {
        stopBrandAutoScroll();
        setTimeout(function() {
            startBrandAutoScroll();
        }, 5000);
    }
    
    // Button click events
    $brandLeftBtn.on('click', function(e) {
        e.preventDefault();
        console.log('Left button clicked');
        scrollBrandLeft();
        restartBrandAutoScroll();
    });
    
    $brandRightBtn.on('click', function(e) {
        e.preventDefault();
        console.log('Right button clicked');
        scrollBrandRight();
        restartBrandAutoScroll();
    });
    
    // Pause on hover (desktop only)
    $brandContainer.on('mouseenter', function() {
        brandPaused = true;
        stopBrandAutoScroll();
    });
    
    $brandContainer.on('mouseleave', function() {
        brandPaused = false;
        startBrandAutoScroll();
    });
    
    // Update buttons on scroll
    $brandContainer.on('scroll', function() {
        updateBrandButtons();
    });
    
    // Window resize
    $(window).on('resize', function() {
        updateBrandButtons();
    });
    
    // Touch/Drag support
    let brandIsDragging = false;
    let brandStartX = 0;
    let brandScrollLeftStart = 0;
    
    $brandContainer.on('mousedown touchstart', function(e) {
        brandIsDragging = true;
        brandPaused = true;
        stopBrandAutoScroll();
        
        const pageX = e.type === 'touchstart' ? e.originalEvent.touches[0].pageX : e.pageX;
        brandStartX = pageX - $(this).offset().left;
        brandScrollLeftStart = $(this).scrollLeft();
    });
    
    $(document).on('mousemove touchmove', function(e) {
        if (!brandIsDragging) return;
        
        const pageX = e.type === 'touchmove' ? e.originalEvent.touches[0].pageX : e.pageX;
        const x = pageX - $brandContainer.offset().left;
        const walk = (x - brandStartX) * 2;
        $brandContainer.scrollLeft(brandScrollLeftStart - walk);
    });
    
    $(document).on('mouseup touchend', function() {
        if (brandIsDragging) {
            brandIsDragging = false;
            restartBrandAutoScroll();
        }
    });
    
    // Pause when tab is hidden
    $(document).on('visibilitychange', function() {
        if (document.hidden) {
            stopBrandAutoScroll();
        } else if (!brandPaused) {
            startBrandAutoScroll();
        }
    });
    
    // Initialize after page load
    setTimeout(function() {
        updateBrandButtons();
        
        // Check if scrollable
        const containerWidth = $brandContainer[0].clientWidth;
        const scrollWidth = $brandContainer[0].scrollWidth;
        const hasScroll = scrollWidth > containerWidth;
        
        console.log('Container width:', containerWidth);
        console.log('Scroll width:', scrollWidth);
        console.log('Has scroll:', hasScroll);
        
        if (hasScroll) {
            // Show buttons and start auto-scroll
            $brandLeftBtn.show();
            $brandRightBtn.show();
            startBrandAutoScroll();
        } else {
            // Hide buttons if no scroll
            $brandLeftBtn.hide();
            $brandRightBtn.hide();
            console.log('Not enough brands to scroll');
        }
    }, 500);



    

});
</script>