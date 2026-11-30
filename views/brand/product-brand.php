<?php
$pageCss = ['style', 'product'];
ob_start();

$totalProducts = count($products);
?>

<!-- ══ BRAND HERO -->
<section class="dp-hero">
    <a href="<?= BASE_URL ?>/label" class="dp-back-link">
        <i class="bi bi-arrow-left"></i> All Label
    </a>
    <div class="dp-hero-inner">

        <!-- Brand Logo -->
        <div class="dp-avatar-wrap">
            <?php if (!empty($brand['brand_logo'])): ?>
                <img src="<?= BASE_URL ?>/public/images/brands/<?= htmlspecialchars($brand['brand_logo']) ?>"
                        alt="<?= htmlspecialchars($brand['name']) ?>"
                        class="dp-avatar dp-avatar-logo">
            <?php else: ?>
                <div class="dp-avatar-placeholder">
                    <i class="bi bi-shop"></i>
                </div>
            <?php endif; ?>
        </div>

         <!-- Brand Info (right of logo) -->
        <div class="dp-hero-info">

            <?php if (!empty($brand['brand_description'])): ?>
            <p class="dp-hero-bio">
                <?= nl2br(htmlspecialchars($brand['brand_description'])) ?>
            </p>
            <?php endif; ?>

            <?php if (!empty($brand['about_brand'])): ?>
            <div class="dp-hero-about">
                <h3 class="dp-hero-about-heading">
                    <i class="bi bi-quote"></i> About <?= htmlspecialchars($brand['name']) ?>
                </h3>
                <div class="dp-hero-about-text">
                    <?php foreach (preg_split('/\r?\n\r?\n/', trim($brand['about_brand'])) as $para): ?>
                        <?php if (trim($para) === '') continue; ?>
                        <p><?= nl2br(htmlspecialchars(trim($para))) ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        </div>
        
    </div>
</section>

<section class="filter-section">
    <div class="filter-container">
        <button class="filter-btn" onclick="toggleFilterSidebar()">
            <i class="bi bi-funnel"></i>
            <span>FILTERS</span>
            <?php
            $activeFiltersCount = count($selectedCategories)
                                + count($selectedSubcats)
                                + count($selectedPriceRanges)
                                + count($selectedDiscounts);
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

        <?php foreach ($selectedDiscounts as $disc): ?>
            <span class="filter-tag">
                <?= htmlspecialchars($disc) ?>% or more OFF
                <i class="bi bi-x" onclick="removeFilter('discount[]', <?= htmlspecialchars($disc) ?>)"></i>
            </span>
        <?php endforeach; ?>

        <a href="<?= BASE_URL ?>/label/<?= htmlspecialchars($brand['slug']) ?>" class="clear-all-btn">Clear All</a>
    </div>
    <?php endif; ?>
   
</section>

<!-- ══ PRODUCTS GRID — reuses the real product-card component ═══ -->
<section class="product-section-brand-section">
    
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
                <h3 class="mt-3"><?= $totalProducts === 0 ? 'No Products Yet' : 'No Products Found' ?></h3>
                <?php if ($totalProducts === 0): ?>
                    <p class="text-muted">This brand hasn't published any products yet. Check back soon.</p>
                <?php else: ?>
                    <p class="text-muted">Try adjusting your filters</p>
                    <a href="<?= BASE_URL ?>/label/<?= htmlspecialchars($brand['slug']) ?>" class="btn btn-dark mt-3">Clear All Filters</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    
</section>

<!-- ══ FILTER SIDEBAR — same pattern as product.php, scoped to this brand ══ -->
<div class="overlay" id="overlay" onclick="toggleFilterSidebar()"></div>
<div class="filter-sidebar" id="filterSidebar">
    <div class="filter-sidebar-header">
        <h5 class="mb-0">FILTERS</h5>
        <i class="bi bi-x-lg" style="cursor: pointer;" onclick="toggleFilterSidebar()"></i>
    </div>
    <div class="filter-sidebar-content">
        <form id="filterForm" method="GET" action="<?= BASE_URL ?>/label/<?= htmlspecialchars($brand['slug']) ?>">

            <!-- CATEGORY + inline SUBCATEGORIES (only categories this brand sells in) -->
            <?php if (!empty($allCategories)): ?>
            <div class="filter-group">
                <h6 class="filter-group-title">CATEGORY</h6>

                <?php foreach ($allCategories as $category):
                    $thisSubcats = array_filter(
                        $allSubcategories,
                        fn($s) => $s['category_id'] == $category['id']
                    );
                    $isCatChecked = in_array($category['id'], $selectedCategories);
                ?>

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

            <!-- PRICE -->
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

            <!-- DISCOUNT -->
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
                <a href="<?= BASE_URL ?>/label/<?= htmlspecialchars($brand['slug']) ?>" class="btn btn-outline-secondary flex-fill">Clear All</a>
            </div>
        </form>
    </div>
</div>

<!-- ══ OTHER BRANDS ═══════════════════════════════════════════ -->
<?php if (!empty($otherBrands)): ?>
<section class="brand-section" style="padding:48px 0;background:#fdf8f4;">
    <div class="container">
        <div class="brand-section-header">
            <h2 class="brand-section-title" style="font-size:1.5rem;">Other Brands</h2>
            <div class="brand-nav-arrows">
                <button class="brand-nav-btn" id="otherBrandsPrev" type="button">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button class="brand-nav-btn" id="otherBrandsNext" type="button">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>
        <div class="brand-scroll-wrapper">
            <div class="brand-scroll-container" id="otherBrandsScroll">
                <div class="brand-grid">
                    <?php foreach ($otherBrands as $ob): ?>
                        <a href="<?= BASE_URL ?>/label/<?= htmlspecialchars($ob['slug']) ?>" class="brand-item">
                            <div class="brand-circle">
                                <?php if (!empty($ob['brand_logo'])): ?>
                                    <img src="<?= BASE_URL ?>/public/images/brands/<?= htmlspecialchars($ob['brand_logo']) ?>"
                                         alt="<?= htmlspecialchars($ob['name']) ?>">
                                <?php else: ?>
                                    <div class="brand-placeholder"><?= htmlspecialchars(strtoupper(substr($ob['name'], 0, 1))) ?></div>
                                <?php endif; ?>
                                <div class="brand-overlay"><i class="bi bi-arrow-right"></i></div>
                            </div>
                            <span class="dp-other-brand-name"><?= htmlspecialchars($ob['name']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="text-center mt-3">
            <a href="<?= BASE_URL ?>/label" class="btn btn-outline-dark">View All Brands</a>
        </div>
    </div>
</section>
<?php endif; ?>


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

    /* ── Other Brands horizontal scroller arrows ── */
    (function () {
        var scrollEl = document.getElementById('otherBrandsScroll');
        var prevBtn  = document.getElementById('otherBrandsPrev');
        var nextBtn  = document.getElementById('otherBrandsNext');
        if (!scrollEl || !prevBtn || !nextBtn) return;

        var step = 260;
        prevBtn.addEventListener('click', function () {
            scrollEl.scrollBy({ left: -step, behavior: 'smooth' });
        });
        nextBtn.addEventListener('click', function () {
            scrollEl.scrollBy({ left: step, behavior: 'smooth' });
        });
    })();

    /* ── Show / hide subcategories inline below their parent category ── */
    window.handleCategoryChange = function (catId) {
        const checkbox = document.getElementById('cat' + catId);
        const subgroup = document.getElementById('subgroup-' + catId);
        if (!subgroup) return;

        if (checkbox.checked) {
            subgroup.style.display = '';
        } else {
            subgroup.style.display = 'none';
            subgroup.querySelectorAll('input[type="checkbox"]').forEach(function (cb) {
                cb.checked = false;
            });
        }
    };

});
</script>