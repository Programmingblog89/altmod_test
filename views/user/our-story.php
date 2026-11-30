<?php 
$pageCss = ['style', 'product'];
ob_start(); 
?>

<section class="hero-banner">
  <img src="<?= BASE_URL ?>/public/Assests/our-story-main-banner.webp" alt="Our story inspiration" class="hero-image">
</section>

<!-- ═══════ OUR JOURNEY ═══════ -->
<section class="journey-section">
  <div class="container">
    <div class="section-divider"><span>Our Journey</span></div>
    <div class="row justify-content-center position-relative g-4">
      <div class="col-12 col-md-4 journey-step">
        <!-- FIX 1: journey-line top is now 52px — aligns with vertical center of the 54px icon -->
        <div class="journey-line d-none d-md-block"></div>
        <div class="step-num">01</div>
        <div class="step-icon">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/></svg>
        </div>
        <div class="timeline-dot"></div>
        <div class="step-title">A Need We Saw</div>
        <div class="step-desc">Talented designers lacked opportunities to showcase their creativity.</div>
      </div>
      <div class="col-12 col-md-4 journey-step">
        <div class="journey-line d-none d-md-block"></div>
        <div class="step-num">02</div>
        <div class="step-icon">
          <svg viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        </div>
        <div class="timeline-dot"></div>
        <div class="step-title">A Desire We Heard</div>
        <div class="step-desc">Customers wanted affordable, personalized designer wear with meaning.</div>
      </div>
      <div class="col-12 col-md-4 journey-step">
        <div class="step-num">03</div>
        <div class="step-icon">
          <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </div>
        <div class="timeline-dot"></div>
        <div class="step-title">A Vision We Built</div>
        <div class="step-desc">AltMod was born to connect creators and customers in a meaningful way.</div>
      </div>
    </div>
  </div>
</section>


<!-- ═══════ MISSION / CENTER IMAGE / VISION ═══════ -->
<section class="mv-section">
  <div class="row g-0">
    <div class="col-lg-4 mission-col">
      <div class="mv-label">Our Mission</div>
      <div class="mv-label-border"></div>
      <div class="mission-item">
        <div class="mission-icon">
          <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
        </div>
        <div class="mission-text">To empower emerging designers</div>
      </div>
      <div class="mission-item">
        <div class="mission-icon">
          <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="mission-text">To make designer fashion more accessible</div>
      </div>
      <div class="mission-item">
        <div class="mission-icon">
          <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <div class="mission-text">To connect creativity with real market opportunities</div>
      </div>
      <div class="mission-item">
        <div class="mission-icon">
          <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </div>
        <div class="mission-text">To redefine personalized fashion experiences</div>
      </div>
    </div>
    <div class="col-lg-4 center-image-col">
      <div class="inner">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 300" fill="none" style="width:78%;opacity:0.6;">
          <path d="M100 60 Q120 40 150 38 Q180 40 200 60 L220 120 Q200 100 150 100 Q100 100 80 120Z" stroke="#c9a84c" stroke-width="1.2" fill="none"/>
          <path d="M80 120 Q70 160 75 220 L225 220 Q230 160 220 120" stroke="#c9a84c" stroke-width="1.2" fill="none"/>
          <path d="M100 60 L70 100" stroke="#c9a84c" stroke-width="1" stroke-dasharray="3,3"/>
          <path d="M200 60 L230 100" stroke="#c9a84c" stroke-width="1" stroke-dasharray="3,3"/>
          <path d="M120 220 Q130 260 150 270 Q170 260 180 220" stroke="#c9a84c" stroke-width="1.2" fill="none"/>
          <path d="M130 80 Q150 70 170 80" stroke="#a08030" stroke-width="0.8"/>
          <path d="M115 140 Q150 130 185 140" stroke="#a08030" stroke-width="0.8"/>
          <line x1="220" y1="40" x2="180" y2="95" stroke="#d4b86a" stroke-width="2"/>
          <polygon points="180,95 175,110 190,100" fill="#d4b86a"/>
        </svg>
      </div>
    </div>
    <div class="col-lg-4 vision-col">
      <div class="mv-label">Our Vision</div>
      <div class="mv-label-border"></div>
      <p class="vision-body">At AltMod, every garment tells a story of creativity, individuality, and craftsmanship. We aim to shape the future of fashion by nurturing talent and making custom designer wear accessible to everyone.</p>
      <div class="vision-deco">
        <svg xmlns="http://www.w3.org/2000/svg" width="90" height="145" viewBox="0 0 100 160" fill="none">
          <path d="M50 20 Q65 15 75 25 L85 55 Q70 45 50 45 Q30 45 15 55 L25 25 Q35 15 50 20Z" stroke="#333" stroke-width="2" fill="#333"/>
          <path d="M15 55 Q10 90 12 140 L88 140 Q90 90 85 55" stroke="#333" stroke-width="2" fill="#333"/>
          <path d="M35 140 Q40 155 50 158 Q60 155 65 140" stroke="#333" stroke-width="2"/>
        </svg>
      </div>
    </div>
  </div>
</section>


<!-- ═══════ WHAT WE CREATE ═══════ -->
<section class="create-section">
  <div class="row g-0">
    <div class="col-lg-6 create-content">
      <div class="create-label">What We Create</div>
      <div class="create-label-border"></div>
      <h2 class="create-title">Bespoke. Personal.<br>Timeless.</h2>
      <p class="create-desc">We specialize in bespoke and custom-made garments tailored to your unique preferences. Every piece is crafted with attention to detail, creativity, and customer satisfaction.</p>
      <div class="row g-3 mt-2">
        <div class="col-3">
          <div class="create-feature">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="5" r="3"/><line x1="12" y1="8" x2="12" y2="21"/><line x1="8" y1="14" x2="16" y2="14"/></svg>
            <span>Custom Fit</span>
          </div>
        </div>
        <div class="col-3">
          <div class="create-feature">
            <svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            <span>Premium Fabrics</span>
          </div>
        </div>
        <div class="col-3">
          <div class="create-feature">
            <svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            <span>Handcrafted Details</span>
          </div>
        </div>
        <div class="col-3">
          <div class="create-feature">
            <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            <span>Personalized Designs</span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-6 create-img-wrap">
      <div class="inner">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 350" fill="none" style="width:88%;opacity:0.5;">
          <circle cx="200" cy="175" r="80" stroke="#c9a84c" stroke-width="0.8"/>
          <circle cx="200" cy="175" r="60" stroke="#c9a84c" stroke-width="0.5" stroke-dasharray="4,4"/>
          <ellipse cx="200" cy="105" rx="18" ry="30" stroke="#c9a84c" stroke-width="1" fill="none"/>
          <ellipse cx="200" cy="245" rx="18" ry="30" stroke="#c9a84c" stroke-width="1" fill="none"/>
          <ellipse cx="130" cy="175" rx="30" ry="18" stroke="#c9a84c" stroke-width="1" fill="none"/>
          <ellipse cx="270" cy="175" rx="30" ry="18" stroke="#c9a84c" stroke-width="1" fill="none"/>
          <ellipse cx="150" cy="125" rx="18" ry="30" transform="rotate(-45 150 125)" stroke="#c9a84c" stroke-width="0.8" fill="none"/>
          <ellipse cx="250" cy="225" rx="18" ry="30" transform="rotate(-45 250 225)" stroke="#c9a84c" stroke-width="0.8" fill="none"/>
          <ellipse cx="250" cy="125" rx="18" ry="30" transform="rotate(45 250 125)" stroke="#c9a84c" stroke-width="0.8" fill="none"/>
          <ellipse cx="150" cy="225" rx="18" ry="30" transform="rotate(45 150 225)" stroke="#c9a84c" stroke-width="0.8" fill="none"/>
          <circle cx="200" cy="175" r="20" stroke="#c9a84c" stroke-width="1"/>
          <circle cx="200" cy="175" r="8" fill="#c9a84c" opacity="0.3"/>
          <circle cx="200" cy="60" r="5" stroke="#d4b86a" stroke-width="1" fill="none"/>
          <circle cx="200" cy="290" r="5" stroke="#d4b86a" stroke-width="1" fill="none"/>
          <circle cx="80" cy="175" r="5" stroke="#d4b86a" stroke-width="1" fill="none"/>
          <circle cx="320" cy="175" r="5" stroke="#d4b86a" stroke-width="1" fill="none"/>
        </svg>
        <div class="brand-tag">altmod<small>made for you</small></div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════ MORE THAN A MARKETPLACE ═══════ -->
<section class="marketplace-section">
  <div class="container-fluid px-4">
    <div class="section-divider"><span>More Than a Marketplace</span></div>
    <div class="row g-0 justify-content-center">
      <div class="col-12 col-sm-6 col-md-3">
        <div class="market-card">
          <div class="market-icon">
            <svg viewBox="0 0 24 24"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4-4h4"/><path d="M16 11l2 2 4-4"/></svg>
          </div>
          <div class="market-title">For Designers</div>
          <div class="market-desc">Showcase your creations, reach new audiences and grow your brand.</div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-md-3">
        <div class="market-card">
          <div class="market-icon">
            <svg viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          </div>
          <div class="market-title">For Customers</div>
          <div class="market-desc">Experience personalized fashion made for you with care.</div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-md-3">
        <div class="market-card">
          <div class="market-icon">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <div class="market-title">For Innovation</div>
          <div class="market-desc">Collaborate, experiment and bring new ideas to life.</div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-md-3">
        <div class="market-card">
          <div class="market-icon">
            <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          </div>
          <div class="market-title">For Excellence</div>
          <div class="market-desc">Committed to quality, craftsmanship and customer delight.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════ DESIGN INCUBATION ═══════ -->
<section class="incubation-section">
  <div class="row g-0">
    <div class="col-lg-4 col-12 incubation-img-col">
      <div class="inner">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 250" fill="none" style="width:78%;opacity:0.5;">
          <circle cx="100" cy="70" r="22" fill="#7a6050"/>
          <path d="M78 92 Q60 110 65 180 L135 180 Q140 110 122 92" fill="#6a5040"/>
          <circle cx="200" cy="80" r="22" fill="#8a7060"/>
          <path d="M178 102 Q160 120 165 180 L235 180 Q240 120 222 102" fill="#7a6050"/>
          <rect x="50" y="180" width="200" height="8" rx="2" fill="#5a4535" opacity="0.6"/>
          <rect x="80" y="150" width="60" height="35" rx="2" fill="#fff" opacity="0.3"/>
          <rect x="160" y="145" width="60" height="38" rx="2" fill="#fff" opacity="0.3"/>
          <line x1="88" y1="160" x2="132" y2="160" stroke="#c9a84c" stroke-width="1" opacity="0.5"/>
          <line x1="88" y1="168" x2="125" y2="168" stroke="#c9a84c" stroke-width="1" opacity="0.5"/>
          <line x1="168" y1="155" x2="212" y2="155" stroke="#c9a84c" stroke-width="1" opacity="0.5"/>
        </svg>
      </div>
    </div>
    <div class="col-lg-8 col-12 incubation-content">
      <div class="d-flex align-items-center gap-3 mb-4">
        <span class="sec-title">Design Incubation &amp; Mentorship</span>
        <div style="flex:1;max-width:60px;height:1px;background:var(--gold);"></div>
      </div>
      <div class="row g-3 mt-1 row-cols-3 row-cols-sm-3 row-cols-md-6">
        <div class="col">
          <div class="incub-item">
            <div class="incub-icon">
              <svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </div>
            <div class="incub-label">Internship<br>Opportunities</div>
          </div>
        </div>
        <div class="col">
          <div class="incub-item">
            <div class="incub-icon">
              <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div class="incub-label">Mentorship<br>Programs</div>
          </div>
        </div>
        <div class="col">
          <div class="incub-item">
            <div class="incub-icon">
              <svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            </div>
            <div class="incub-label">Industry-Oriented<br>Guidance</div>
          </div>
        </div>
        <div class="col">
          <div class="incub-item">
            <div class="incub-icon">
              <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            </div>
            <div class="incub-label">Creative<br>Development Support</div>
          </div>
        </div>
        <div class="col">
          <div class="incub-item">
            <div class="incub-icon">
              <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </div>
            <div class="incub-label">Exposure to Real<br>Market Experiences</div>
          </div>
        </div>
        <div class="col">
          <div class="incub-item">
            <div class="incub-icon">
              <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            </div>
            <div class="incub-label">Networking &amp;<br>Growth</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════ WHAT INSPIRES US ═══════ -->
<section class="inspires-section">
  <div class="container">
    <div class="section-divider"><span>What Inspires Us</span></div>
    <div style="max-width:640px;margin:0 auto;padding:16px 32px;">
      <span class="quote-mark open">"</span>
      <p class="inspires-quote">Our inspiration comes from the challenges faced by budding designers and the growing demand for unique, custom-made fashion.</p>
      <span class="quote-mark close">"</span>
    </div>
  </div>
</section>

<!-- ═══════ OUR MILESTONES ═══════ -->
<section class="milestones-section">
  <div class="container">
    <div class="section-divider"><span>Our Milestones</span></div>

    <!-- Desktop layout — FIX 2: single class .milestones-row with align-items:center;
         vertical ticks (the <div style="width:1px;height:16px"> elements) are REMOVED;
         .milestone-connector is now a bare 1px tall div, naturally centered by flexbox -->
    <div class="milestones-row d-none d-md-flex">
      <div class="milestone-item">
        <div class="milestone-icon">
          <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <div class="milestone-label">Empowering<br>Designers</div>
      </div>
      <div class="milestone-connector"></div>
      <div class="milestone-item">
        <div class="milestone-icon">
          <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </div>
        <div class="milestone-label">Building a Creative<br>Platform</div>
      </div>
      <div class="milestone-connector"></div>
      <div class="milestone-item">
        <div class="milestone-icon">
          <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="milestone-label">Growing a Design<br>Community</div>
      </div>
      <div class="milestone-connector"></div>
      <div class="milestone-item">
        <div class="milestone-icon">
          <svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
        </div>
        <div class="milestone-label">Delivering Custom<br>Excellence</div>
      </div>
      <div class="milestone-connector"></div>
      <div class="milestone-item">
        <div class="milestone-icon">
          <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
        </div>
        <div class="milestone-label">Shaping the Future<br>of Fashion</div>
      </div>
    </div>

    <!-- Mobile layout -->
    <div class="d-md-none row row-cols-2 row-cols-sm-3 g-4 justify-content-center">
      <div class="col text-center milestone-item">
        <div class="milestone-icon"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
        <div class="milestone-label">Empowering<br>Designers</div>
      </div>
      <div class="col text-center milestone-item">
        <div class="milestone-icon"><svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></div>
        <div class="milestone-label">Building a Creative<br>Platform</div>
      </div>
      <div class="col text-center milestone-item">
        <div class="milestone-icon"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
        <div class="milestone-label">Growing a Design<br>Community</div>
      </div>
      <div class="col text-center milestone-item">
        <div class="milestone-icon"><svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></div>
        <div class="milestone-label">Delivering Custom<br>Excellence</div>
      </div>
      <div class="col text-center milestone-item">
        <div class="milestone-icon"><svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></div>
        <div class="milestone-label">Shaping the Future<br>of Fashion</div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════ CTA BANNER ═══════ -->
<section class="cta-section">
  <div class="cta-bg"></div>
  <svg class="cta-pattern" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 800 320" preserveAspectRatio="xMidYMid slice">
    <defs>
      <pattern id="embroidery" x="0" y="0" width="80" height="80" patternUnits="userSpaceOnUse">
        <circle cx="40" cy="40" r="15" stroke="#c9a84c" stroke-width="0.5" fill="none"/>
        <circle cx="40" cy="40" r="8" stroke="#c9a84c" stroke-width="0.5" fill="none"/>
        <line x1="25" y1="40" x2="55" y2="40" stroke="#c9a84c" stroke-width="0.3"/>
        <line x1="40" y1="25" x2="40" y2="55" stroke="#c9a84c" stroke-width="0.3"/>
        <path d="M28 28 L52 52 M52 28 L28 52" stroke="#c9a84c" stroke-width="0.3"/>
      </pattern>
    </defs>
    <rect width="100%" height="100%" fill="url(#embroidery)"/>
    <path d="M500 0 Q600 80 700 60 Q750 100 800 80 L800 320 Q750 300 700 280 Q600 300 500 320Z" fill="#8b1a1a" opacity="0.4"/>
    <path d="M600 0 Q700 100 800 60 L800 200 Q700 220 620 180 Q580 100 600 0Z" fill="#6b1010" opacity="0.3"/>
  </svg>
  <div class="cta-content">
    <div class="cta-sup">Join the AltMod Journey</div>
    <h2 class="cta-title">Where Creativity Thrives,<br>Innovation Flourishes, and<br>Fashion Knows No Bounds.</h2>
    <div class="d-flex flex-wrap gap-2">
      <a href="#" class="btn-outline-cta">Explore Collections</a>
      <a href="#" class="btn-solid-cta">Become a Designer</a>
    </div>
  </div>
</section>


<!-- ═══════ FOOTER BAR ═══════ -->
<footer class="footer-bar">
  <div class="container-fluid">
    <div class="row justify-content-between align-items-center g-3 flex-wrap">
      <div class="col-auto">
        <div class="footer-item">
          <svg viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          <span>Curated Collections</span>
        </div>
      </div>
      <div class="col-auto">
        <div class="footer-item">
          <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
          <span>Quality Craftsmanship</span>
        </div>
      </div>
      <div class="col-auto">
        <div class="footer-item">
          <svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
          <span>Personalized Experience</span>
        </div>
      </div>
      <div class="col-auto">
        <div class="footer-item">
          <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          <span>Supporting Emerging Talent</span>
        </div>
      </div>
    </div>
  </div>
</footer>

    


<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>