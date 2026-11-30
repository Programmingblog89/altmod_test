<!-- Customer Reviews Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4 fw-bold">Customer Reviews</h2>
            </div>
        </div>

        <div class="row">
            <!-- Rating Overview -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <h1 class="display-3 fw-bold mb-0"><?= isset($averageRating) ? $averageRating : 0 ?></h1>
                            <div class="mb-2">
                                <?php 
                                $avgRating = isset($averageRating) ? $averageRating : 0;
                                for($i = 1; $i <= 5; $i++): 
                                ?>
                                    <i class="bi <?= $i <= floor($avgRating) ? 'bi-star-fill' : 'bi-star' ?> <?= $i <= floor($avgRating) ? 'text-warning' : 'text-muted' ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="text-muted mb-0">
                                <?php 
                                $total = isset($totalReviews) ? $totalReviews : 0;
                                echo $total . ' ' . ($total == 1 ? 'Review' : 'Reviews');
                                ?>
                            </p>
                        </div>

                        <hr class="my-4">

                        <!-- Rating Distribution -->
                        <div class="rating-distribution">
                            <?php 
                            $distribution = isset($ratingDistribution) ? $ratingDistribution : [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
                            $totalRev = isset($totalReviews) ? $totalReviews : 0;
                            for($i = 5; $i >= 1; $i--): 
                                $count = isset($distribution[$i]) ? $distribution[$i] : 0;
                                $percentage = $totalRev > 0 ? ($count / $totalRev) * 100 : 0;
                            ?>
                                <div class="d-flex align-items-center mb-2">
                                    <span class="me-2" style="min-width: 60px;"><?= $i ?> <i class="bi bi-star-fill text-warning small"></i></span>
                                    <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: <?= $percentage ?>%"></div>
                                    </div>
                                    <span class="text-muted small" style="min-width: 35px;"><?= $count ?></span>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Write Review Form -->
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <?php if(isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])): ?>
                            <?php 
                            // Check if user has reviewed - with fallback
                            $userReviewed = isset($hasUserReviewed) ? $hasUserReviewed : false;
                            
                            if($userReviewed): 
                            ?>
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle me-2"></i>
                                    You have already reviewed this product.
                                </div>
                            <?php else: ?>
                                <h4 class="mb-4 fw-bold">Write Your Review</h4>
                                
                                <form id="reviewForm">
                                    <!-- ✅ CRITICAL FIX: Use correct variable name -->
                                    <input type="hidden" name="product_id" id="reviewProductId" value="<?= isset($reviewProductId) ? (int)$reviewProductId : 0 ?>">
                                    
                                    <!-- Rating Selection -->
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">
                                            Your Rating <span class="text-danger">*</span>
                                        </label>
                                        <div class="star-rating d-flex gap-2">
                                            <input type="radio" name="rating" value="1" id="star1" required>
                                            <label for="star1" class="star-label">
                                                <i class="bi bi-star"></i>
                                            </label>
                                            
                                            <input type="radio" name="rating" value="2" id="star2">
                                            <label for="star2" class="star-label">
                                                <i class="bi bi-star"></i>
                                            </label>
                                            
                                            <input type="radio" name="rating" value="3" id="star3">
                                            <label for="star3" class="star-label">
                                                <i class="bi bi-star"></i>
                                            </label>
                                            
                                            <input type="radio" name="rating" value="4" id="star4">
                                            <label for="star4" class="star-label">
                                                <i class="bi bi-star"></i>
                                            </label>
                                            
                                            <input type="radio" name="rating" value="5" id="star5">
                                            <label for="star5" class="star-label">
                                                <i class="bi bi-star"></i>
                                            </label>
                                        </div>
                                        
                                    </div>

                                    <!-- Review Text -->
                                    <div class="mb-4">
                                        <label for="reviewComment" class="form-label fw-semibold">
                                            Your Review <span class="text-danger">*</span>
                                        </label>
                                        <textarea 
                                            class="form-control" 
                                            id="reviewComment" 
                                            name="comment" 
                                            rows="5" 
                                            placeholder="Share your experience with this product..."
                                            required
                                            minlength="10"
                                            maxlength="1000"
                                        ></textarea>
                                        <small class="text-muted">Minimum 10 characters</small>
                                    </div>

                                    <!-- Alert Messages -->
                                    <div id="reviewAlert" class="alert" style="display: none;"></div>

                                    <!-- Submit Button -->
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-dark px-4 submitReviewbtn" id="submitReviewBtn">
                                            <i class="bi bi-send me-2"></i>Submit Review
                                        </button>
                                        <button type="reset" class="btn btn-danger submitReviewbtn px-4">
                                            <i class="bi bi-arrow-clockwise me-2"></i>Reset
                                        </button>
                                    </div>
                                </form>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="bi bi-box-arrow-in-right display-4 text-muted mb-3"></i>
                                <h5 class="mb-3">Please Login to Write a Review</h5>
                                <p class="text-muted mb-4">Share your experience with other customers</p>
                                <a href="<?= BASE_URL ?>/login" class="btn btn-primary px-4">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Login Now
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews List -->
        <div class="row mt-4">
            <div class="col-12">
                <h4 class="mb-4 fw-bold">Customer Feedback</h4>
                
                <?php 
                $reviewsList = isset($reviews) ? $reviews : [];
                if(empty($reviewsList)): 
                ?>
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-chat-dots display-3 text-muted mb-3"></i>
                            <h5 class="text-muted">No reviews yet</h5>
                            <p class="text-muted mb-0">Be the first to share your experience!</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="reviews-container">
                        <?php foreach($reviewsList as $review): ?>
                            <div class="card shadow-sm border-0 mb-3">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h6 class="mb-1 fw-bold"><?= htmlspecialchars($review['user_name'] ?? 'Anonymous') ?></h6>
                                            <div class="mb-2">
                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                    <i class="bi <?= $i <= ($review['rating'] ?? 0) ? 'bi-star-fill' : 'bi-star' ?> <?= $i <= ($review['rating'] ?? 0) ? 'text-warning' : 'text-muted' ?> small"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>
                                            <?= isset($review['created_at']) ? date('M d, Y', strtotime($review['created_at'])) : '' ?>
                                        </small>
                                    </div>
                                    <p class="mb-0 text-muted"><?= nl2br(htmlspecialchars($review['comment'] ?? '')) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>