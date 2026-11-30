<?php

$pageTitle = 'Edit Our Story Page';
ob_start();
?>

<div class="admin-content-wrapper">

  <!-- Page Header -->
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
      <h4 class="mb-0 fw-bold">Our Story — Page Editor</h4>
      <small class="text-muted">Update content displayed on the public Our Story page</small>
    </div>
    <a href="/admin/our-story" class="btn btn-sm btn-outline-secondary">← Back</a>
  </div>

  <?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($_SESSION['success']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
  <?php endif; ?>

  <?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($_SESSION['error']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
  <?php endif; ?>

  <form method="POST" action="/admin/our-story/update" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

    <!-- ══════════════════════════════════════════════════════════════
         SECTION: PAGE IMAGES (4 slots)
    ══════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
      <div class="card-header bg-black text-white fw-semibold">
        Page Images
      </div>
      <div class="card-body">
        <div class="row g-4">

          <!-- 1. Hero / Top Banner -->
          <div class="col-md-6">
            <div class="border rounded p-3 h-100">
              <div class="fw-semibold text-danger mb-1">① Hero Banner <small class="text-muted fw-normal">(full-width, top of page)</small></div>
              <small class="text-muted d-block mb-2">Recommended: 1920×600 px · JPG/PNG/WebP · max 3 MB</small>
              <?php if (!empty($story['img_hero'])): ?>
                <img src="<?= BASE_URL ?>/public/images/our-story/<?= htmlspecialchars($story['img_hero']) ?>"
                     alt="Hero" class="img-fluid rounded mb-2" style="max-height:90px;object-fit:cover;width:100%;">
              <?php else: ?>
                <div class="bg-light rounded d-flex align-items-center justify-content-center mb-2" style="height:60px;">
                  <small class="text-muted">No image yet</small>
                </div>
              <?php endif; ?>
              <input type="file" class="form-control form-control-sm" name="img_hero" accept="image/*">
            </div>
          </div>

          <!-- 2. Mission / Vision Center Square -->
          <div class="col-md-6">
            <div class="border rounded p-3 h-100">
              <div class="fw-semibold text-danger mb-1">② Mission &amp; Vision — Center Square</div>
              <small class="text-muted d-block mb-2">Recommended: 500×500 px · JPG/PNG/WebP · max 3 MB</small>
              <?php if (!empty($story['img_mv_center'])): ?>
                <img src="<?= BASE_URL ?>/public/images/our-story/<?= htmlspecialchars($story['img_mv_center']) ?>"
                     alt="MV Center" class="rounded mb-2" style="height:90px;object-fit:cover;width:100%;">
              <?php else: ?>
                <div class="bg-light rounded d-flex align-items-center justify-content-center mb-2" style="height:60px;">
                  <small class="text-muted">No image yet</small>
                </div>
              <?php endif; ?>
              <input type="file" class="form-control form-control-sm" name="img_mv_center" accept="image/*">
            </div>
          </div>

          <!-- 3. What Inspires Us — Rectangle -->
          <div class="col-md-6">
            <div class="border rounded p-3 h-100">
              <div class="fw-semibold text-danger mb-1">③ "What Inspires Us" — Rectangle <small class="text-muted fw-normal">(left side)</small></div>
              <small class="text-muted d-block mb-2">Recommended: 600×400 px · JPG/PNG/WebP · max 3 MB</small>
              <?php if (!empty($story['img_inspires'])): ?>
                <img src="<?= BASE_URL ?>/public/images/our-story/<?= htmlspecialchars($story['img_inspires']) ?>"
                     alt="Inspires" class="rounded mb-2" style="height:90px;object-fit:cover;width:100%;">
              <?php else: ?>
                <div class="bg-light rounded d-flex align-items-center justify-content-center mb-2" style="height:60px;">
                  <small class="text-muted">No image yet</small>
                </div>
              <?php endif; ?>
              <input type="file" class="form-control form-control-sm" name="img_inspires" accept="image/*">
            </div>
          </div>

          <!-- 4. CTA Banner — Portrait Right Side -->
          <div class="col-md-6">
            <div class="border rounded p-3 h-100">
              <div class="fw-semibold text-danger mb-1">④ CTA Banner — Portrait <small class="text-muted fw-normal">(right side)</small></div>
              <small class="text-muted d-block mb-2">Recommended: 500×700 px · JPG/PNG/WebP · max 3 MB</small>
              <?php if (!empty($story['img_cta_side'])): ?>
                <img src="<?= BASE_URL ?>/public/images/our-story/<?= htmlspecialchars($story['img_cta_side']) ?>"
                     alt="CTA Side" class="rounded mb-2" style="height:90px;object-fit:cover;width:100%;">
              <?php else: ?>
                <div class="bg-light rounded d-flex align-items-center justify-content-center mb-2" style="height:60px;">
                  <small class="text-muted">No image yet</small>
                </div>
              <?php endif; ?>
              <input type="file" class="form-control form-control-sm" name="img_cta_side" accept="image/*">
            </div>
          </div>

        </div><!-- /.row -->
      </div><!-- /.card-body -->
    </div>

    <!-- ══════════════════════════════════════════════════════════════
         SECTION: OUR JOURNEY — 3 Steps
    ══════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
      <div class="card-header bg-black text-white fw-semibold">
        Our Journey — 3 Steps
      </div>
      <div class="card-body">
        <?php foreach ([1,2,3] as $i):
          $step = $story['journey_steps'][$i - 1] ?? [];
        ?>
          <div class="border rounded p-3 mb-3">
            <div class="fw-semibold mb-2 text-danger">Step <?= $i ?></div>
            <div class="row g-3">
              <div class="col-md-2">
                <label class="form-label">Number Label</label>
                <input type="text" class="form-control" name="journey_step_num[<?= $i ?>]"
                       value="<?= htmlspecialchars($step['step_num'] ?? '0'.$i) ?>" maxlength="10">
              </div>
              <div class="col-md-4">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" name="journey_step_title[<?= $i ?>]"
                       value="<?= htmlspecialchars($step['title'] ?? '') ?>" maxlength="100" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Description</label>
                <input type="text" class="form-control" name="journey_step_desc[<?= $i ?>]"
                       value="<?= htmlspecialchars($step['description'] ?? '') ?>" maxlength="255">
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════
         SECTION: MISSION
    ══════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
      <div class="card-header bg-black text-white fw-semibold">
        Our Mission — 4 Items
      </div>
      <div class="card-body p-3">
        <?php foreach ([1,2,3,4] as $i):
          $item = $story['mission_items'][$i - 1] ?? [];
        ?>
          <div class="mb-3">
            <label class="form-label fw-semibold">Mission Item <?= $i ?></label>
            <input type="text" class="form-control" name="mission_item[<?= $i ?>]"
                   value="<?= htmlspecialchars($item['text'] ?? '') ?>" maxlength="255">
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════
         SECTION: VISION
    ══════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
      <div class="card-header bg-black text-white fw-semibold">
        Our Vision
      </div>
      <div class="card-body p-3">
        <label class="form-label">Vision Body Text</label>
        <textarea class="form-control" name="vision_body" rows="4" maxlength="600"><?= htmlspecialchars($story['vision_body'] ?? '') ?></textarea>
      </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════
         SECTION: WHAT WE CREATE
    ══════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
      <div class="card-header bg-black text-white fw-semibold">
        What We Create
      </div>
      <div class="card-body p-3">
        <div class="row g-3 mb-3">
          <div class="col-md-3">
            <label class="form-label">Section Label</label>
            <input type="text" class="form-control" name="create_label"
                   value="<?= htmlspecialchars($story['create_label'] ?? 'What We Create') ?>" maxlength="100">
          </div>
          <div class="col-md-4">
            <label class="form-label">Title <small class="text-muted">(\n = line break)</small></label>
            <input type="text" class="form-control" name="create_title"
                   value="<?= htmlspecialchars($story['create_title'] ?? '') ?>" maxlength="150">
          </div>
          <div class="col-md-5">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="create_desc" rows="3" maxlength="400"><?= htmlspecialchars($story['create_desc'] ?? '') ?></textarea>
          </div>
        </div>
        <div class="fw-semibold mb-2">4 Feature Badges</div>
        <div class="row g-3">
          <?php foreach ([1,2,3,4] as $i):
            $feat = $story['create_features'][$i - 1] ?? [];
          ?>
            <div class="col-md-3">
              <label class="form-label">Feature <?= $i ?></label>
              <input type="text" class="form-control" name="create_feature[<?= $i ?>]"
                     value="<?= htmlspecialchars($feat['label'] ?? '') ?>" maxlength="60">
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════
         SECTION: MORE THAN A MARKETPLACE
    ══════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
      <div class="card-header bg-black text-white fw-semibold">
        More Than a Marketplace — 4 Cards
      </div>
      <div class="card-body p-3">
        <?php foreach ([1,2,3,4] as $i):
          $card = $story['market_cards'][$i - 1] ?? [];
        ?>
          <div class="border rounded p-3 mb-3">
            <div class="fw-semibold text-danger mb-2">Card <?= $i ?></div>
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" name="market_card_title[<?= $i ?>]"
                       value="<?= htmlspecialchars($card['title'] ?? '') ?>" maxlength="80">
              </div>
              <div class="col-md-8">
                <label class="form-label">Description</label>
                <input type="text" class="form-control" name="market_card_desc[<?= $i ?>]"
                       value="<?= htmlspecialchars($card['description'] ?? '') ?>" maxlength="200">
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════
         SECTION: DESIGN INCUBATION
    ══════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
      <div class="card-header bg-black text-white fw-semibold">
        Design Incubation — 6 Items
      </div>
      <div class="card-body p-3">
        <div class="row g-3">
          <?php foreach ([1,2,3,4,5,6] as $i):
            $inc = $story['incubation_items'][$i - 1] ?? [];
          ?>
            <div class="col-md-4">
              <label class="form-label">Item <?= $i ?></label>
              <input type="text" class="form-control" name="incubation_item[<?= $i ?>]"
                     value="<?= htmlspecialchars($inc['label'] ?? '') ?>" maxlength="80">
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════
         SECTION: WHAT INSPIRES US
    ══════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
      <div class="card-header bg-black text-white fw-semibold">
        What Inspires Us — Quote
      </div>
      <div class="card-body p-3">
        <label class="form-label">Inspiration Quote</label>
        <textarea class="form-control" name="inspires_quote" rows="3" maxlength="400"><?= htmlspecialchars($story['inspires_quote'] ?? '') ?></textarea>
      </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════
         SECTION: OUR MILESTONES
    ══════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
      <div class="card-header bg-black text-white fw-semibold">
        Our Milestones — 5 Items
      </div>
      <div class="card-body p-3">
        <div class="row g-3">
          <?php foreach ([1,2,3,4,5] as $i):
            $ms = $story['milestones'][$i - 1] ?? [];
          ?>
            <div class="col-md-4">
              <label class="form-label">Milestone <?= $i ?></label>
              <input type="text" class="form-control" name="milestone[<?= $i ?>]"
                     value="<?= htmlspecialchars($ms['label'] ?? '') ?>" maxlength="80">
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════
         SECTION: CTA BANNER
    ══════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
      <div class="card-header bg-black text-white fw-semibold">
        CTA Banner — Text &amp; Buttons
      </div>
      <div class="card-body p-3">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Eyebrow / Sup Text</label>
            <input type="text" class="form-control" name="cta_sup"
                   value="<?= htmlspecialchars($story['cta_sup'] ?? '') ?>" maxlength="100">
          </div>
          <div class="col-md-8">
            <label class="form-label">Main Title <small class="text-muted">(\n = line break)</small></label>
            <input type="text" class="form-control" name="cta_title"
                   value="<?= htmlspecialchars($story['cta_title'] ?? '') ?>" maxlength="200">
          </div>
          <div class="col-md-3">
            <label class="form-label">Button 1 — Label</label>
            <input type="text" class="form-control" name="cta_btn1_label"
                   value="<?= htmlspecialchars($story['cta_btn1_label'] ?? 'Explore Collections') ?>" maxlength="60">
          </div>
          <div class="col-md-3">
            <label class="form-label">Button 1 — URL</label>
            <input type="text" class="form-control" name="cta_btn1_url"
                   value="<?= htmlspecialchars($story['cta_btn1_url'] ?? '#') ?>" maxlength="255">
          </div>
          <div class="col-md-3">
            <label class="form-label">Button 2 — Label</label>
            <input type="text" class="form-control" name="cta_btn2_label"
                   value="<?= htmlspecialchars($story['cta_btn2_label'] ?? 'Become a Designer') ?>" maxlength="60">
          </div>
          <div class="col-md-3">
            <label class="form-label">Button 2 — URL</label>
            <input type="text" class="form-control" name="cta_btn2_url"
                   value="<?= htmlspecialchars($story['cta_btn2_url'] ?? '#') ?>" maxlength="255">
          </div>
        </div>
      </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════
         SECTION: FOOTER BAR
    ══════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
      <div class="card-header bg-black text-white fw-semibold">
        Footer Bar — 4 Items
      </div>
      <div class="card-body p-3">
        <div class="row g-3">
          <?php foreach ([1,2,3,4] as $i):
            $fi = $story['footer_items'][$i - 1] ?? [];
          ?>
            <div class="col-md-3">
              <label class="form-label">Footer Item <?= $i ?></label>
              <input type="text" class="form-control" name="footer_item[<?= $i ?>]"
                     value="<?= htmlspecialchars($fi['label'] ?? '') ?>" maxlength="80">
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Submit -->
    <div class="d-flex gap-2 mb-5">
      <button type="submit" class="btn btn-danger px-4">Save Changes</button>
      <a href="/admin/our-story" class="btn btn-outline-secondary">Cancel</a>
    </div>

  </form>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>