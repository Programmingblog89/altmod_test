<?php 
$pageCss = ['style', 'product'];
ob_start(); 
$pageTitle = htmlspecialchars($designer['first_name'] . ' ' . $designer['last_name']) . ' - Designer Profile';
$designerName = htmlspecialchars($designer['first_name'] . ' ' . $designer['last_name']);
$defaultImage = BASE_URL . '/public/images/default-avatar.png';
$profileImage = !empty($designer['photo_file']) ? BASE_URL . '/public/' . $designer['photo_file'] : $defaultImage;
?>

<style>
.section-designer-title{
    margin-top:24px;
}
/* Responsive */
@media (max-width: 991px) {
    .designer-profile-content {
        flex-direction: column;
        text-align: center;
    }
    
    .designer-details {
        justify-content: center;
    }
    
    .designer-social-links {
        justify-content: center;
    }
    
    .filters-sidebar {
        position: relative;
        top: 0;
        margin-bottom: 30px;
    }
}

@media (max-width: 767px) {
    .designer-profile-card {
        padding: 25px;
    }
    
    .designer-brand-name {
        font-size: 1.8rem;
    }
    
    .designer-profile-img {
        width: 150px;
        height: 200px;
    }
    
    .product-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
}

@media (max-width: 480px) {
    .product-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- Designer Profile Section -->
<div class="designer-profile-section">
    <div class="designer-profile-card">
        <div class="designer-profile-content">
            <img src="<?= $profileImage ?>" alt="<?= $designerName ?>" class="designer-profile-img">
            
            <div class="designer-info-content">
                <h1 class="designer-brand-name"><?= $designerName ?></h1>
                
                <?php if (!empty($designer['industrial_experience']) || !empty($designer['fashion_show_participation'])): ?>
                    <h3 class="designer-vision-title">Experience</h3>
                    <p class="designer-description">
                        <?php if (!empty($designer['industrial_experience'])): ?>
                            <?= htmlspecialchars($designer['industrial_experience']) ?>
                        <?php elseif (!empty($designer['fashion_show_participation'])): ?>
                            <?= htmlspecialchars($designer['fashion_show_participation']) ?>
                        <?php endif; ?>
                    </p>
                <?php endif; ?>
                
                <div class="designer-details">
                    <div class="designer-detail-item">
                        <i class="fas fa-graduation-cap"></i>
                        <span><?= htmlspecialchars(ucfirst($designer['highest_qualification'])) ?></span>
                    </div>
                    
                    <?php if (!empty($designer['college_board_name'])): ?>
                    <div class="designer-detail-item">
                        <i class="fas fa-university"></i>
                        <span><?= htmlspecialchars(ucfirst($designer['college_board_name'])) ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="designer-detail-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>
                            <?php 
                                $location = array_filter([
                                    $designer['city'] ?? '', 
                                    $designer['state'] ?? ''
                                ]);
                                echo htmlspecialchars(implode(', ', $location));
                            ?>
                        </span>
                    </div>
                </div>
                
                <?php if (!empty($designer['work_portfolio'])): ?>
                <div class="designer-social-links">
                    <a href="<?= htmlspecialchars($designer['work_portfolio']) ?>" target="_blank" class="social-link" title="Portfolio">
                        <i class="fas fa-link"></i>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="section-header-designer-profile">
        <h2 class="section-title section-designer-title">Products by <?= $designerName ?></h2>
        <span class="product-count"><?= $totalProducts ?> Products</span>
    </div>
    
    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-lg-3 col-md-4">
            <div class="filters-sidebar">
                <h4 class="filter-title">Filter Products</h4>
                
                <!-- Category Filter -->
                <div class="filter-section">
                    <h5 class="filter-title">Category</h5>
                    <?php
                    $categories = [];
                    foreach ($products as $product) {
                        if (!empty($product['category_name'])) {
                            $catName = $product['category_name'];
                            if (!isset($categories[$catName])) {
                                $categories[$catName] = 0;
                            }
                            $categories[$catName]++;
                        }
                    }
                    foreach ($categories as $catName => $count):
                    ?>
                    <div class="filter-option">
                        <input type="checkbox" id="cat_<?= md5($catName) ?>" class="filter-category" value="<?= htmlspecialchars($catName) ?>">
                        <label for="cat_<?= md5($catName) ?>"><?= htmlspecialchars($catName) ?></label>
                        <span class="filter-count">(<?= $count ?>)</span>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Price Filter -->
                <div class="filter-section">
                    <h5 class="filter-title">Price Range</h5>
                    <div class="filter-option">
                        <input type="checkbox" id="price1" class="filter-price" value="0-1000">
                        <label for="price1">Under ₹1,000</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="price2" class="filter-price" value="1000-2000">
                        <label for="price2">₹1,000 - ₹2,000</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="price3" class="filter-price" value="2000-5000">
                        <label for="price3">₹2,000 - ₹5,000</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="price4" class="filter-price" value="5000-10000">
                        <label for="price4">₹5,000 - ₹10,000</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="price5" class="filter-price" value="10000-999999">
                        <label for="price5">Above ₹10,000</label>
                    </div>
                </div>
                
                <!-- Discount Filter -->
                <div class="filter-section">
                    <h5 class="filter-title">Discount</h5>
                    <div class="filter-option">
                        <input type="checkbox" id="disc1" class="filter-discount" value="10">
                        <label for="disc1">10% and above</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="disc2" class="filter-discount" value="20">
                        <label for="disc2">20% and above</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="disc3" class="filter-discount" value="30">
                        <label for="disc3">30% and above</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="disc4" class="filter-discount" value="50">
                        <label for="disc4">50% and above</label>
                    </div>
                </div>
                
                <button class="clear-filters-btn" onclick="clearAllFilters()">
                    <i class="fas fa-times me-2"></i>Clear All Filters
                </button>
            </div>
        </div>
        
        <!-- Products Grid -->
        <div class="col-lg-9 col-md-8">
            <?php if (empty($products)): ?>
                <div class="no-products">
                    <i class="fas fa-box-open fa-4x mb-3" style="color: #ddd;"></i>
                    <h5>No Products Available</h5>
                    <p>This designer hasn't added any products yet.</p>
                </div>
            <?php else: ?>
                <div class="product-grid" id="productGrid">
                    <?php foreach ($products as $product): ?>
                        <div class="product-item" 
                             data-category="<?= htmlspecialchars($product['category_name'] ?? '') ?>"
                             data-price="<?= $product['discount_price'] ?? $product['product_price'] ?>"
                             data-discount="<?= $product['discount_percentage'] ?? 0 ?>">
                            <?php include BASE_PATH . '/views/components/product-card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>


<script>
// Product Filtering
function filterProducts() {
    const selectedCategories = Array.from(document.querySelectorAll('.filter-category:checked')).map(cb => cb.value);
    const selectedPrices = Array.from(document.querySelectorAll('.filter-price:checked')).map(cb => cb.value);
    const selectedDiscounts = Array.from(document.querySelectorAll('.filter-discount:checked')).map(cb => parseInt(cb.value));
    
    const products = document.querySelectorAll('.product-item');
    let visibleCount = 0;
    
    products.forEach(product => {
        let show = true;
        
        // Category filter
        if (selectedCategories.length > 0) {
            const productCategory = product.dataset.category;
            if (!selectedCategories.includes(productCategory)) {
                show = false;
            }
        }
        
        // Price filter
        if (selectedPrices.length > 0 && show) {
            const productPrice = parseFloat(product.dataset.price);
            let priceMatch = false;
            
            selectedPrices.forEach(range => {
                const [min, max] = range.split('-').map(Number);
                if (productPrice >= min && productPrice <= max) {
                    priceMatch = true;
                }
            });
            
            if (!priceMatch) {
                show = false;
            }
        }
        
        // Discount filter
        if (selectedDiscounts.length > 0 && show) {
            const productDiscount = parseFloat(product.dataset.discount);
            const maxDiscount = Math.max(...selectedDiscounts);
            if (productDiscount < maxDiscount) {
                show = false;
            }
        }
        
        product.style.display = show ? 'block' : 'none';
        if (show) visibleCount++;
    });
    
    // Update product count
    document.querySelector('.product-count').textContent = visibleCount + ' Products';
}

function clearAllFilters() {
    document.querySelectorAll('.filters-sidebar input[type="checkbox"]').forEach(cb => {
        cb.checked = false;
    });
    filterProducts();
}

// Add event listeners
document.querySelectorAll('.filter-category, .filter-price, .filter-discount').forEach(checkbox => {
    checkbox.addEventListener('change', filterProducts);
});
</script>