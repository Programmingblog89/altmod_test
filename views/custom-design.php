<?php
$pageTitle = 'Customize Now';
$pageCss = ['style', 'customizeNow'];
ob_start();
?>


<div class="cd-wrapper">

    <div class="cd-header">
        <h1>Start Custom Design</h1>
        <p>Tell us what you're dreaming up — our design team will bring it to life.</p>
    </div>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="cd-card">
            <div class="cd-success">
                <div class="cd-success-icon"><i class="fas fa-check-circle"></i></div>
                <h3>Request Received!</h3>
                <p><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></p>
            </div>
        </div>
    <?php else: ?>

    <?php if (!empty($contextProduct)): ?>
        <div class="cd-context-banner">
            <i class="fas fa-magic"></i>
            <span>
                Customizing <strong><?= htmlspecialchars($contextProduct['name']) ?></strong>
                <?php if (!empty($contextProduct['style_no'])): ?>
                    (Style: <?= htmlspecialchars($contextProduct['style_no']) ?>)
                <?php endif; ?>
                — its category is pre-selected below, feel free to adjust anything.
            </span>
        </div>
    <?php endif; ?>

    <div class="cd-card">
        <form id="cdForm" action="<?= BASE_URL ?>/custom-design/submit" method="POST" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            <?php if (!empty($contextProduct)): ?>
                <input type="hidden" name="product_id" value="<?= (int) $contextProduct['id'] ?>">
                <input type="hidden" name="style_no" value="<?= htmlspecialchars($contextProduct['style_no'] ?? '') ?>">
            <?php endif; ?>

            <div id="cdErrorBox" class="cd-error-msg"></div>

            <!-- ══════════ Customer Details ══════════ -->
            <div class="cd-section">
                <div class="cd-section-title">Your Details</div>
                <div class="cd-section-sub">So we know who to reach out to</div>

                <div class="cd-field">
                    <label class="cd-label">Full Name <span style="color:var(--red)">*</span></label>
                    <input type="text" name="full_name" class="cd-input" required maxlength="150">
                </div>
                <div class="cd-field">
                    <label class="cd-label">Mobile Number (WhatsApp) <span style="color:var(--red)">*</span></label>
                    <input type="tel" name="phone_number" class="cd-input" required maxlength="20" placeholder="e.g. 9876543210">
                </div>
                <div class="cd-field">
                    <label class="cd-label">Email <span class="cd-hint" style="display:inline">(optional)</span></label>
                    <input type="email" name="email" class="cd-input" maxlength="150">
                </div>
                <div class="cd-field">
                    <label class="cd-label">City <span style="color:var(--red)">*</span></label>
                    <input type="text" name="city" class="cd-input" required maxlength="100">
                </div>
            </div>

            <?php
                // When arriving from a product's "Request Customization"
                // button, the category shouldn't be changeable — show it
                // locked/read-only instead of the normal picker. Falls back
                // to the normal editable picker if the product's category
                // couldn't be resolved (e.g. no active category linked to
                // it), so the user is never stuck with no way to proceed.
                $isCategoryLocked   = !empty($contextProduct);
                $lockedCategoryName = null;
                if ($isCategoryLocked && !empty($preselectedCategory)) {
                    foreach ($categories as $c) {
                        if ((int) $c['id'] === (int) $preselectedCategory) {
                            $lockedCategoryName = $c['category_name'];
                            break;
                        }
                    }
                }
                $isCategoryLocked = $isCategoryLocked && $lockedCategoryName !== null;
            ?>

            <!-- ══════════ What to customize (from categories table) ══════════ -->
            <div class="cd-section">
                <div class="cd-section-title">What do you want to customize?</div>

                <?php if ($isCategoryLocked): ?>

                    <div class="cd-section-sub">Set by the product you came from — can't be changed here</div>

                    <div class="cd-locked-category">
                        <i class="fas fa-lock"></i>
                        <span><?= htmlspecialchars($lockedCategoryName) ?></span>
                    </div>
                    <input type="hidden" name="category_id" value="<?= (int) $preselectedCategory ?>">

                <?php else: ?>

                    <div class="cd-section-sub">
                        <?= !empty($preselectedCategory) ? 'Pre-selected based on the product you came from — change it if needed' : 'Pick the closest match — we\'ll fine-tune the details below' ?>
                    </div>

                    <div class="cd-choice-grid">
                        <?php foreach ($categories as $cat): ?>
                            <div class="cd-choice">
                                <input type="radio" name="category_id" id="cat_<?= $cat['id'] ?>"
                                       value="<?= $cat['id'] ?>" class="cd-category-radio"
                                       <?= (!empty($preselectedCategory) && (int)$preselectedCategory === (int)$cat['id']) ? 'checked' : '' ?>>
                                <label for="cat_<?= $cat['id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></label>
                            </div>
                        <?php endforeach; ?>
                        <div class="cd-choice">
                            <input type="radio" name="category_id" id="cat_other" value="" class="cd-category-radio" data-other="1">
                            <label for="cat_other">Other</label>
                        </div>
                    </div>

                    <div class="cd-field" id="cdOtherCategoryWrap" style="display:none;">
                        <label class="cd-label">Please specify</label>
                        <input type="text" name="other_category_text" class="cd-input" maxlength="150" placeholder="e.g. Sangeet Outfit">
                    </div>

                <?php endif; ?>
            </div>


            <!-- ══════════ Upload Reference ══════════ -->
            <div class="cd-section">
                <div class="cd-section-title">Upload Reference</div>
                <div class="cd-section-sub">Optional, but it helps our designers understand your vision</div>

                <div class="cd-field">
                    <label class="cd-label">Inspiration Images <span class="cd-hint" style="display:inline">(up to 5)</span></label>
                    <div class="cd-file-wrap" id="cdFileWrap">
                        <input type="file" name="reference_images[]" id="cdFileInput" accept="image/*" multiple>
                        <div class="cd-file-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                        <div class="cd-file-label">Click or drag &amp; drop images here</div>
                        <div class="cd-file-hint">JPG, PNG, WebP — max 5MB each, up to 5 images</div>
                    </div>
                    <div class="cd-file-preview" id="cdFilePreview"></div>
                </div>

                <div class="cd-field">
                    <label class="cd-label">Pinterest / Instagram Link <span class="cd-hint" style="display:inline">(optional)</span></label>
                    <input type="url" name="reference_link" class="cd-input" maxlength="500" placeholder="https://pinterest.com/...">
                </div>
            </div>

            <!-- ══════════ Design Preferences ══════════ -->
            <div class="cd-section">
                <div class="cd-section-title">Design Preferences</div>
                <div class="cd-section-sub">The more detail, the better the first draft</div>

                <div class="cd-field">
                    <label class="cd-label">Fabric Preference</label>
                    <input type="text" name="fabric_preference" class="cd-input" maxlength="150" placeholder="e.g. Silk, Georgette, Cotton">
                </div>
                <div class="cd-field">
                    <label class="cd-label">Color Preference</label>
                    <input type="text" name="color_preference" class="cd-input" maxlength="150" placeholder="e.g. Wine red, Ivory">
                </div>
                <div class="cd-field">
                    <label class="cd-label">Embroidery</label>
                    <select name="embroidery" class="cd-select">
                        <option value="">No preference</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <div class="cd-field">
                    <label class="cd-label">Print</label>
                    <input type="text" name="print_preference" class="cd-input" maxlength="150" placeholder="e.g. Floral, Geometric, None">
                </div>
                <div class="cd-field">
                    <label class="cd-label">Occasion</label>
                    <input type="text" name="occasion" class="cd-input" maxlength="150" placeholder="e.g. Wedding, Reception, Sangeet">
                </div>

                <div class="cd-field">
                    <label class="cd-label">Budget Range</label>
                    <div class="cd-pill-group">
                        <div class="cd-pill">
                            <input type="radio" name="budget_range" id="budget_1" value="under_2000">
                            <label for="budget_1">Under ₹2,000</label>
                        </div>
                        <div class="cd-pill">
                            <input type="radio" name="budget_range" id="budget_2" value="2000_5000">
                            <label for="budget_2">₹2,000 – ₹5,000</label>
                        </div>
                        <div class="cd-pill">
                            <input type="radio" name="budget_range" id="budget_3" value="5000_10000">
                            <label for="budget_3">₹5,000 – ₹10,000</label>
                        </div>
                        <div class="cd-pill">
                            <input type="radio" name="budget_range" id="budget_4" value="10000_plus">
                            <label for="budget_4">₹10,000+</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ══════════ Measurements ══════════ -->
            <div class="cd-section">
                <div class="cd-section-title">Measurements</div>
                <div class="cd-section-sub">Pick whichever applies to you</div>

                <div class="cd-pill-group">
                    <div class="cd-pill">
                        <input type="radio" name="measurement_type" id="meas_standard" value="standard_size" checked>
                        <label for="meas_standard">Standard Size (XS – XXXL)</label>
                    </div>
                    <div class="cd-pill">
                        <input type="radio" name="measurement_type" id="meas_later" value="provide_later">
                        <label for="meas_later">I'll provide measurements later</label>
                    </div>
                    <div class="cd-pill">
                        <input type="radio" name="measurement_type" id="meas_help" value="need_assistance">
                        <label for="meas_help">Need measurement assistance</label>
                    </div>
                </div>

                <div class="cd-field" id="cdStandardSizeWrap">
                    <label class="cd-label">Standard Size</label>
                    <select name="standard_size" class="cd-select">
                        <option value="">Select a size</option>
                        <?php foreach (['XS','S','M','L','XL','XXL','XXXL'] as $sz): ?>
                            <option value="<?= $sz ?>"><?= $sz ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- ══════════ Delivery ══════════ -->
            <div class="cd-section">
                <div class="cd-section-title">Delivery</div>
                <div class="cd-section-sub">When and where should it reach you?</div>

                <div class="cd-field">
                    <label class="cd-label">Required Delivery Date</label>
                    <input type="date" name="delivery_date" class="cd-input" min="<?= date('Y-m-d', strtotime('+7 days')) ?>">
                    <div class="cd-hint">Custom pieces typically need at least 7 days to craft</div>
                </div>

                <div class="cd-field">
                    <label class="cd-label">Address Line 1 <span style="color:var(--red)">*</span></label>
                    <input type="text" name="delivery_address_line1" class="cd-input" required maxlength="500" placeholder="House/Flat No., Building, Street">
                </div>

                <div class="cd-field">
                    <label class="cd-label">Address Line 2 <span class="cd-hint" style="display:inline">(optional)</span></label>
                    <input type="text" name="delivery_address_line2" class="cd-input" maxlength="500" placeholder="Area, Colony, Locality">
                </div>

                <div class="cd-field">
                    <label class="cd-label">Landmark <span class="cd-hint" style="display:inline">(optional)</span></label>
                    <input type="text" name="delivery_landmark" class="cd-input" maxlength="255" placeholder="e.g. Near City Hospital">
                </div>

                <div class="cd-field">
                    <label class="cd-label">City <span style="color:var(--red)">*</span></label>
                    <input type="text" name="delivery_city" class="cd-input" required maxlength="100">
                </div>

                <div class="cd-field">
                    <label class="cd-label">State <span style="color:var(--red)">*</span></label>
                    <input type="text" name="delivery_state" class="cd-input" required maxlength="100">
                </div>

                <div class="cd-field">
                    <label class="cd-label">Pincode <span style="color:var(--red)">*</span></label>
                    <input type="text" name="delivery_pincode" class="cd-input" required maxlength="6" inputmode="numeric" pattern="\d{6}" placeholder="6-digit pincode">
                </div>
            </div>

            <!-- ══════════ Additional Instructions ══════════ -->
            <div class="cd-section">
                <div class="cd-section-title">Additional Instructions</div>
                <div class="cd-section-sub">Anything else our designers should know?</div>


                <div class="cd-field">
                    <label class="cd-label">Tell us exactly what you want to create</label>
                    <textarea name="additional_instructions" class="cd-textarea" maxlength="2000"
                              placeholder="Describe the look, fit, inspiration, or anything specific you have in mind..."></textarea>
                </div>
            </div>

            <div class="cd-submit-row">
                <button type="submit" class="btn-cd-submit" id="cdSubmitBtn">
                    Get My Design Consultation
                </button>
            </div>

        </form>
    </div>

    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form       = document.getElementById('cdForm');
    const errorBox   = document.getElementById('cdErrorBox');
    const submitBtn  = document.getElementById('cdSubmitBtn');

    function showError(msg) {
        errorBox.textContent = msg;
        errorBox.style.display = 'block';
        window.scrollTo({ top: errorBox.offsetTop - 100, behavior: 'smooth' });
    }

    function validate() {
        const name  = form.querySelector('[name="full_name"]').value.trim();
        const phone = form.querySelector('[name="phone_number"]').value.trim();
        const city  = form.querySelector('[name="city"]').value.trim();
        const email = form.querySelector('[name="email"]').value.trim();

        if (name.length < 2) { showError('Please enter your full name.'); return false; }
        if (!/^[0-9+\-\s]{7,20}$/.test(phone)) { showError('Please enter a valid mobile number.'); return false; }
        if (email !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { showError('Please enter a valid email, or leave it blank.'); return false; }
        if (city === '') { showError('Please enter your city.'); return false; }

        // Category: when locked (arrived from a product page), a hidden
        // input carries the value and there's no radio to check against —
        // only validate the picker when it's actually rendered as options.
        const categoryRadios = form.querySelectorAll('input[name="category_id"][type="radio"]');
        if (categoryRadios.length > 0) {
            const picked = form.querySelector('input[name="category_id"]:checked');
            if (!picked) { showError('Please select what you want to customize.'); return false; }
            if (picked.dataset.other === '1') {
                const other = form.querySelector('[name="other_category_text"]').value.trim();
                if (other === '') { showError('Please specify what you want to customize.'); return false; }
            }
        }

        // Delivery address
        const addr1    = form.querySelector('[name="delivery_address_line1"]').value.trim();
        const delCity  = form.querySelector('[name="delivery_city"]').value.trim();
        const delState = form.querySelector('[name="delivery_state"]').value.trim();
        const pincode  = form.querySelector('[name="delivery_pincode"]').value.trim();

        if (addr1 === '') { showError('Please enter your delivery address (line 1).'); return false; }
        if (delCity === '') { showError('Please enter your delivery city.'); return false; }
        if (delState === '') { showError('Please enter your delivery state.'); return false; }
        if (!/^\d{6}$/.test(pincode)) { showError('Please enter a valid 6-digit pincode.'); return false; }

        return true;
    }

    // ── "Other" category reveals free-text field ──────────────────────
    const otherWrap = document.getElementById('cdOtherCategoryWrap');
    function syncOtherWrap() {
        const checked = form.querySelector('input[name="category_id"]:checked');
        otherWrap.style.display = (checked && checked.dataset.other === '1') ? 'block' : 'none';
    }
    document.querySelectorAll('.cd-category-radio').forEach(r => r.addEventListener('change', syncOtherWrap));
    syncOtherWrap(); // run on load too — respects the server-side pre-selection

    // ── Standard size field only relevant when "Standard Size" chosen ──
    const sizeWrap = document.getElementById('cdStandardSizeWrap');
    function syncSizeWrap() {
        const checked = form.querySelector('input[name="measurement_type"]:checked');
        sizeWrap.style.display = (checked && checked.value === 'standard_size') ? 'block' : 'none';
    }
    document.querySelectorAll('input[name="measurement_type"]').forEach(r => r.addEventListener('change', syncSizeWrap));
    syncSizeWrap();

    // ── File preview (max 5) ────────────────────────────────────────────
    const fileInput   = document.getElementById('cdFileInput');
    const filePreview = document.getElementById('cdFilePreview');
    fileInput.addEventListener('change', function () {
        filePreview.innerHTML = '';
        const files = Array.from(this.files).slice(0, 5);
        files.forEach(file => {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.createElement('img');
                img.src = e.target.result;
                filePreview.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
        if (this.files.length > 5) {
            showError('Only the first 5 images will be uploaded.');
        }
    });

    // ── Submit via AJAX so we can show the success message inline ─────
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        errorBox.style.display = 'none';
        if (!validate()) return;

        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting…';

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.querySelector('.cd-card').innerHTML = `
                    <div class="cd-success">
                        <div class="cd-success-icon"><i class="fas fa-check-circle"></i></div>
                        <h3>Request Received!</h3>
                        <p>${data.message}</p>
                    </div>`;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                showError(data.message || 'Something went wrong. Please try again.');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Get My Design Consultation';
            }
        })
        .catch(() => {
            showError('Network error. Please check your connection and try again.');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Get My Design Consultation';
        });
    });
});
</script>