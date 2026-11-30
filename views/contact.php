<?php 
$pageCss = ['style', 'contact'];
ob_start(); 
?>

<section class="contact-section">
    <div class="contact-section-container py-5">

        <div class="text-center mb-5">
            <h1 class="contact-title">Contact Us</h1>
            <p class="contact-subtitle">Have a question or feedback? We'd love to hear from you.</p>
        </div>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success text-center">
                <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger text-center">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Contact Form (Left) -->
            <div class="col-lg-8">
                <form action="<?= BASE_URL ?>/contact-us/submit" method="POST" class="contact-form">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control" 
                                   id="full_name" 
                                   name="full_name" 
                                   placeholder="Enter your full name" 
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" 
                                   class="form-control" 
                                   id="email" 
                                   name="email" 
                                   placeholder="Enter your email" 
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" 
                                   class="form-control" 
                                   id="phone" 
                                   name="phone" 
                                   placeholder="Enter your phone number" 
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control" 
                                   id="city" 
                                   name="city" 
                                   placeholder="Enter your city" 
                                   required>
                        </div>

                        <div class="col-12">
                            <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control" 
                                   id="subject" 
                                   name="subject" 
                                   placeholder="Enter subject" 
                                   required>
                        </div>

                        <div class="col-12">
                            <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control" 
                                      id="message" 
                                      name="message" 
                                      rows="5" 
                                      placeholder="Write your message here..." 
                                      required></textarea>
                        </div>

                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn cta-btn">
                                Send Message
                            </button>
                        </div>

                    </div>

                </form>

                <hr class="contact-divider">

                <div class="contact-alt-reach text-center">
                    <p class="mb-1">You can also reach us directly through:</p>
                    <p class="mb-1">
                        <a href="https://wa.me/919229261113" target="_blank" rel="noopener" class="contact-alt-link">
                            📱 WhatsApp: +91 9229261113
                        </a>
                        &nbsp;&nbsp;|&nbsp;&nbsp;
                        <a href="mailto:web.altmod@gmail.com" class="contact-alt-link">
                            📧 Email: web.altmod@gmail.com
                        </a>
                    </p>
                    <p class="text-muted small mb-0">
                        Our support team typically responds within 24–48 business hours.
                    </p>
                </div>
            </div>

            <!-- FAQs (Right) -->
            <div class="col-lg-4">
                <div class="faq-sidebar">
                    <h3 class="faq-sidebar-title">Frequently Asked <span>Questions</span></h3>

                    <div class="faq-accordion" id="contactFaq">

                        <div class="faq-item">
                            <button type="button" class="faq-question" aria-expanded="false">
                                <span>How long does a custom order take?</span>
                                <i class="bi bi-chevron-down faq-icon"></i>
                            </button>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">
                                    Most custom pieces are ready within 7–14 business days depending on the design complexity and fabric availability. You’ll receive updates via email/WhatsApp.
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button type="button" class="faq-question" aria-expanded="false">
                                <span>Can I cancel or modify my order?</span>
                                <i class="bi bi-chevron-down faq-icon"></i>
                            </button>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">
                                    Orders can be modified or cancelled within 24 hours of placement. Once production starts, changes may not be possible. Contact us immediately if you need help.
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button type="button" class="faq-question" aria-expanded="false">
                                <span>Do you ship pan-India?</span>
                                <i class="bi bi-chevron-down faq-icon"></i>
                            </button>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">
                                    Yes, we deliver across India. Shipping charges and estimated delivery time are calculated at checkout based on your location.
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button type="button" class="faq-question" aria-expanded="false">
                                <span>How do I become a designer on AltMOD?</span>
                                <i class="bi bi-chevron-down faq-icon"></i>
                            </button>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">
                                    Register through the Designer section on our website. After a short review of your portfolio, you’ll get access to list your designs and manage your label.
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button type="button" class="faq-question" aria-expanded="false">
                                <span>What is your return policy?</span>
                                <i class="bi bi-chevron-down faq-icon"></i>
                            </button>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">
                                    Ready-to-wear items can be returned within 7 days if unused and in original condition. Custom/made-to-order pieces are non-returnable unless there’s a manufacturing defect.
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button type="button" class="faq-question" aria-expanded="false">
                                <span>How can I track my order?</span>
                                <i class="bi bi-chevron-down faq-icon"></i>
                            </button>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">
                                    Once shipped, you’ll receive a tracking link via email and WhatsApp. You can also check status from your account dashboard under Orders.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</section>



<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var accordion = document.getElementById('contactFaq');
    if (!accordion) return;

    accordion.querySelectorAll('.faq-question').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var item = btn.closest('.faq-item');
            var isOpen = item.classList.contains('is-open');

            // Close all others for single-open behavior
            accordion.querySelectorAll('.faq-item').forEach(function (el) {
                el.classList.remove('is-open');
                el.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
            });

            if (!isOpen) {
                item.classList.add('is-open');
                btn.setAttribute('aria-expanded', 'true');
            }
        });
    });
});
</script>