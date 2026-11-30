<?php 
$pageCss = ['style', 'product'];
ob_start(); 
?>

<!-- Banner Section -->
<section class="banner-section">
    <?php if (!empty($productPageBanners)): ?>
        <?php foreach ($productPageBanners as $banner): ?>
            <a href="<?= htmlspecialchars($banner['computed_link']) ?>" class="banner-link d-block">
                <img src="<?= BASE_URL ?>/public/images/banners/<?= htmlspecialchars($banner['banner_image']) ?>" 
                        alt="<?= htmlspecialchars($banner['banner_title']) ?>" 
                        class="img-fluid w-100 banner-img">
            </a>
        <?php endforeach; ?>
    <?php else: ?>
        
    <?php endif; ?>
</section>

<!-- Filter Bar -->
<section class="filter-section">
    
        <div class="filter-container">
            <button class="filter-btn" onclick="toggleFilterSidebar()">
                <i class="bi bi-funnel"></i>
                <span>FILTERS</span>
                <?php
                $activeFiltersCount = count($selectedCategories)
                                    + count($selectedSubcats)
                                    + count($selectedBrands)
                                    + count($selectedPriceRanges)
                                    + count($selectedDiscounts)
                                    + count($selectedRatings);
                if (!empty($activeGarmentSub)) $activeFiltersCount++;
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
                    if ($cat['id'] == $catId) { $catName = $cat['category_name']; break; }
                }
                ?>
                <span class="filter-tag">
                    <?= htmlspecialchars($catName) ?>
                    <i class="bi bi-x" onclick="removeFilter('categories[]', <?= $catId ?>)"></i>
                </span>
            <?php endforeach; ?>

            <?php foreach ($selectedSubcats as $subId): ?>
                <?php
                $subName = '';
                foreach ($allSubcategories as $sub) {
                    if ($sub['id'] == $subId) { $subName = $sub['sub_category_name']; break; }
                }
                ?>
                <span class="filter-tag subcat-tag">
                    <i class="bi bi-diagram-2" style="font-size:11px;"></i>
                    <?= htmlspecialchars($subName) ?>
                    <i class="bi bi-x" onclick="removeFilter('subcategories[]', <?= $subId ?>)"></i>
                </span>
            <?php endforeach; ?>

            <?php foreach ($selectedBrands as $brandId): ?>
                <?php
                $brandName = '';
                foreach ($allBrands as $brand) {
                    if ($brand['id'] == $brandId) { $brandName = $brand['name']; break; }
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
   
</section>

<!-- Products Grid -->
<section class="product-section">
   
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

            <!-- ── CATEGORY + inline SUBCATEGORIES ── -->
            <?php if (!empty($allCategories)): ?>
            <div class="filter-group">
                <h6 class="filter-group-title">CATEGORY</h6>

                <?php foreach ($allCategories as $category):
                    // collect subcats for this parent
                    $thisSubcats = array_filter(
                        $allSubcategories,
                        fn($s) => $s['category_id'] == $category['id']
                    );
                    $isCatChecked = in_array($category['id'], $selectedCategories);
                ?>

                    <!-- Parent category row -->
                    <div class="filter-option">
                        <input type="checkbox"
                               name="categories[]"
                               value="<?= $category['id'] ?>"
                               id="cat<?= $category['id'] ?>"
                               <?= $isCatChecked ? 'checked' : '' ?>
                               onchange="handleCategoryChange(<?= $category['id'] ?>)">
                        <label for="cat<?= $category['id'] ?>">
                            <?= htmlspecialchars($category['category_name']) ?>
                            <?php if (!empty($thisSubcats)): ?>
                                <span class="subcat-count-badge"><?= count($thisSubcats) ?></span>
                            <?php endif; ?>
                        </label>
                    </div>

                    <!-- Subcategories — visible only when parent is checked -->
                    <?php if (!empty($thisSubcats)): ?>
                        <div class="subcategory-group"
                             id="subgroup-<?= $category['id'] ?>"
                             style="<?= $isCatChecked ? '' : 'display:none;' ?>">
                            <?php foreach ($thisSubcats as $sub): ?>
                                <div class="filter-option subcategory-option">
                                    <input type="checkbox"
                                           name="subcategories[]"
                                           value="<?= $sub['id'] ?>"
                                           id="subcat<?= $sub['id'] ?>"
                                           data-cat="<?= $category['id'] ?>"
                                           <?= in_array($sub['id'], $selectedSubcats) ? 'checked' : '' ?>>
                                    <label for="subcat<?= $sub['id'] ?>">
                                        <?= htmlspecialchars($sub['sub_category_name']) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- ── BRAND ── -->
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

            <!-- ── PRICE ── -->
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
                    <label for="price2">₹1,000 – ₹2,000</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" name="price[]" value="2000-3000" id="price3"
                           <?= in_array('2000-3000', $selectedPriceRanges) ? 'checked' : '' ?>>
                    <label for="price3">₹2,000 – ₹3,000</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" name="price[]" value="3000-5000" id="price4"
                           <?= in_array('3000-5000', $selectedPriceRanges) ? 'checked' : '' ?>>
                    <label for="price4">₹3,000 – ₹5,000</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" name="price[]" value="above-5000" id="price5"
                           <?= in_array('above-5000', $selectedPriceRanges) ? 'checked' : '' ?>>
                    <label for="price5">Above ₹5,000</label>
                </div>
            </div>

            <!-- ── DISCOUNT ── -->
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

                <?php if (!empty($activeGarmentSub)): ?>
                    <span class="filter-tag mt-1">
                        <?= htmlspecialchars($activeGarmentSub['name']) ?>
                        <i class="bi bi-x" onclick="window.location.href='<?= BASE_URL ?>/product'"></i>
                    </span>
                <?php endif; ?>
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
/* ── Filter Badge ── */
.filter-badge {
    background: #ff6b6b;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 700;
    margin-left: 5px;
}

/* ── Active Filters Bar ── */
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
    gap: 6px;
}

.filter-tag.subcat-tag {
    background: #e8f0fe;
    color: #1a56db;
}

.filter-tag.subcat-tag .bi-x {
    color: #1a56db;
}

.filter-tag i {
    cursor: pointer;
    font-size: 12px;
    color: #666;
}

.filter-tag i:hover { color: #ff6b6b; }

.clear-all-btn {
    color: #ff6b6b;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
}

.clear-all-btn:hover { text-decoration: underline; }

/* ── Subcategory count badge on parent label ── */
.subcat-count-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #eb2627;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    border-radius: 10px;
    padding: 1px 6px;
    margin-left: 5px;
    vertical-align: middle;
}

/* ── Inline Subcategory Group ── */
.subcategory-group {
    margin-left: 22px;
    margin-top: 2px;
    margin-bottom: 6px;
    padding-left: 10px;
}

.subcategory-option {
    margin-bottom: 2px !important;
}

.subcategory-option label {
    font-size: 13px !important;
    color: #555;
}

.subcategory-option input[type="checkbox"]:checked + label {
    color: #1a56db;
    font-weight: 600;
}

/* ── Brand Section ── */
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

.brand-nav-arrows { display: flex; gap: 10px; }

.brand-nav-btn {
    width: 40px; height: 40px;
    border-radius: 50%;
    border: 2px solid #000;
    background: white; color: #000;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 0;
}

.brand-nav-btn:hover:not(:disabled) {
    background: #000; color: white;
    transform: scale(1.1);
}

.brand-nav-btn:disabled {
    opacity: 0.3; cursor: not-allowed;
    border-color: #ccc; color: #ccc;
}

.brand-nav-btn i { font-size: 0.9rem; }

.brand-item.active .brand-circle { border-color: red; }

.brand-scroll-wrapper { overflow: hidden; position: relative; }

.brand-scroll-container {
    overflow-x: auto; overflow-y: hidden;
    scroll-behavior: smooth;
    scrollbar-width: none; -ms-overflow-style: none;
    padding: 15px 0;
    cursor: grab;
}

.brand-scroll-container:active { cursor: grabbing; }
.brand-scroll-container::-webkit-scrollbar { display: none; }

.brand-grid { display: flex; gap: 20px; padding: 0; }

.brand-item {
    display: flex; flex-direction: column; align-items: center;
    text-decoration: none; flex-shrink: 0; width: 110px;
    transition: transform 0.3s ease; cursor: pointer;
}

.brand-circle {
    width: 100px; height: 100px;
    border-radius: 50%; overflow: hidden;
    border: 2px solid #dee2e6;
    background: white;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.4s ease;
    position: relative;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.brand-item:hover .brand-circle {
    border-color: #000;
    transform: scale(1.08);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

.brand-circle img { width: 100%; height: 100%; object-fit: cover; }

.brand-placeholder {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white; font-size: 2.5rem; font-weight: bold;
}

.brand-overlay {
    position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(18,17,17,0.85);
    display: flex; align-items: center; justify-content: center;
    border-radius: 50%; opacity: 0;
    transition: opacity 0.3s ease;
}

.brand-item:hover .brand-overlay { opacity: 1; }
.brand-overlay i { color: white; font-size: 2.1rem; }

/* ── Responsive ── */
@media (max-width: 768px) {
    .brand-section { padding: 30px 0 !important; }
    .brand-section-header { margin-bottom: 20px; }
    .brand-section-title { font-size: 1.5rem; }
    .brand-nav-btn { width: 36px; height: 36px; }
    .brand-nav-btn i { font-size: 0.85rem; }
    .brand-item { width: 90px; }
    .brand-circle { width: 85px; height: 85px; }
    .brand-grid { gap: 15px; }
    .brand-scroll-container { padding: 10px 0; }
    .brand-placeholder { font-size: 1.75rem; }
    .brand-overlay i { font-size: 1.75rem; }
}

@media (max-width: 576px) {
    .brand-section { padding: 25px 0 !important; }
    .brand-section-header { margin-bottom: 15px; }
    .brand-section-title { font-size: 1.3rem; }
    .brand-nav-arrows { gap: 8px; }
    .brand-nav-btn { width: 34px; height: 34px; }
    .brand-item { width: 80px; }
    .brand-circle { width: 75px; height: 75px; border-width: 1.5px; }
    .brand-item.active .brand-circle { border-width: 2.5px; }
    .brand-grid { gap: 12px; }
    .brand-scroll-container { padding: 8px 0; }
    .brand-placeholder { font-size: 1.5rem; }
    .brand-overlay i { font-size: 1.5rem; }
}
</style>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Sidebar toggle ── */
    window.toggleFilterSidebar = function () {
        document.getElementById('filterSidebar').classList.toggle('active');
        document.getElementById('overlay').classList.toggle('active');
        document.body.classList.toggle('filter-open');
    };

    /* ── Sort dropdown ── */
    window.toggleDropdown = function () {
        document.getElementById('sortDropdown').classList.toggle('show');
    };

    window.sortProducts = function (sortType) {
        document.getElementById('sortField').value = sortType;
        document.getElementById('filterForm').submit();
    };

    /* ── Remove a single active-filter tag ── */
    window.removeFilter = function (name, value) {
        const input = document.querySelector('input[name="' + name + '"][value="' + value + '"]');
        if (input) {
            input.checked = false;
            document.getElementById('filterForm').submit();
        }
    };

    /* ── Brand circle click ── */
    window.filterByBrand = function (brandId) {
        const cb = document.getElementById('brand' + brandId);
        if (cb) {
            cb.checked = !cb.checked;
            document.getElementById('filterForm').submit();
        }
    };

    /* ── Show / hide subcategories inline below their parent category ── */
    window.handleCategoryChange = function (catId) {
        const checkbox = document.getElementById('cat' + catId);
        const subgroup = document.getElementById('subgroup-' + catId);
        if (!subgroup) return;

        if (checkbox.checked) {
            subgroup.style.display = '';
        } else {
            subgroup.style.display = 'none';
            // Uncheck all subcats so they don't get submitted silently
            subgroup.querySelectorAll('input[type="checkbox"]').forEach(function (cb) {
                cb.checked = false;
            });
        }
    };

});
</script>