<?php 
$pageCss = ['style', 'policy'];
ob_start(); 
?>

<section class="policy-section">
    <div class="py-5">

        <div class="text-center mb-4">
            <h1 class="policy-title">Privacy Policy</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="policy-content">

                    <p>
                        Welcome to ALTMOD. Your privacy is important to us. This Privacy Policy explains how ALTMOD
                        collects, uses, stores, and protects your personal information when you visit our website,
                        use our services, purchase products, or interact with us.
                    </p>

                    <h3>1. About ALTMOD</h3>
                    <p>
                        ALTMOD is an online platform that enables fashion designers, brands, and customers to buy,
                        sell, customize, and showcase fashion products and related services.
                    </p>

                    <h3>2. Information We Collect</h3>
                    <p>We may collect the following information:</p>

                    <h5>Personal Information</h5>
                    <ul>
                        <li>Name</li>
                        <li>Mobile Number</li>
                        <li>Email Address</li>
                        <li>Shipping Address</li>
                        <li>Billing Address</li>
                        <li>Date of Birth (if voluntarily provided)</li>
                    </ul>

                    <h5>Business Information</h5>
                    <ul>
                        <li>Designer/Brand Name</li>
                        <li>GST Details (if applicable)</li>
                        <li>Bank Account Details (for seller payouts)</li>
                    </ul>

                    <h5>Technical Information</h5>
                    <ul>
                        <li>IP Address</li>
                        <li>Browser Type</li>
                        <li>Device Information</li>
                        <li>Cookies and Usage Data</li>
                    </ul>

                    <h5>Transaction Information</h5>
                    <ul>
                        <li>Orders and Purchase History</li>
                        <li>Payment Details (processed securely through third-party payment gateways)</li>
                    </ul>

                    <h3>3. How We Use Your Information</h3>
                    <p>We use the information to:</p>
                    <ul>
                        <li>Process orders and payments</li>
                        <li>Deliver products and services</li>
                        <li>Provide customer support</li>
                        <li>Communicate order updates</li>
                        <li>Improve website functionality</li>
                        <li>Prevent fraud and misuse</li>
                        <li>Comply with legal obligations</li>
                        <li>Send promotional offers and updates (with consent where required)</li>
                    </ul>

                    <h3>4. Information Sharing</h3>
                    <p>ALTMOD does not sell, rent, or trade your personal information.</p>
                    <p>We may share information with:</p>
                    <ul>
                        <li>Shipping and logistics partners</li>
                        <li>Payment gateway providers</li>
                        <li>Technology service providers</li>
                        <li>Government or legal authorities when required by law</li>
                    </ul>
                    <p>
                        All third-party partners are expected to maintain appropriate confidentiality and security
                        measures.
                    </p>

                    <h3>5. Cookies</h3>
                    <p>Our website may use cookies and similar technologies to:</p>
                    <ul>
                        <li>Remember user preferences</li>
                        <li>Improve website performance</li>
                        <li>Analyze website traffic</li>
                        <li>Enhance user experience</li>
                    </ul>
                    <p>
                        Users may disable cookies through their browser settings; however, certain website features
                        may not function properly.
                    </p>

                    <h3>6. Data Security</h3>
                    <p>
                        We implement reasonable technical and organizational measures to protect your information
                        against unauthorized access, alteration, disclosure, or destruction.
                    </p>
                    <p>
                        However, no internet transmission or electronic storage method can be guaranteed to be 100%
                        secure.
                    </p>

                    <h3>7. Seller and Designer Information</h3>
                    <p>
                        Designers and sellers using ALTMOD may provide business-related information for listing
                        products and receiving payments.
                    </p>
                    <p>By registering as a seller, you agree that:</p>
                    <ul>
                        <li>Product information provided is accurate.</li>
                        <li>You have the legal right to sell listed products.</li>
                        <li>You comply with applicable laws and regulations.</li>
                    </ul>

                    <h3>8. Children's Privacy</h3>
                    <p>
                        ALTMOD does not knowingly collect personal information from children under 18 years of age
                        without parental or guardian consent.
                    </p>

                    <h3>9. Your Rights</h3>
                    <p>You may request to:</p>
                    <ul>
                        <li>Access your personal data</li>
                        <li>Correct inaccurate information</li>
                        <li>Delete your account (subject to legal and transactional obligations)</li>
                        <li>Opt out of promotional communications</li>
                    </ul>
                    <p>For such requests, please contact us using the details below.</p>

                    <h3>10. Third-Party Links</h3>
                    <p>
                        Our website may contain links to third-party websites. ALTMOD is not responsible for the
                        privacy practices or content of external websites.
                    </p>

                    <h3>11. Changes to This Policy</h3>
                    <p>
                        We reserve the right to update this Privacy Policy at any time. Updated versions will be
                        posted on this page with the revised effective date.
                    </p>

                    <h3>12. Contact Us</h3>
                    <p>For any privacy-related questions or concerns, please contact:</p>
                    <p>
                        <strong>ALTMOD</strong><br>
                        Email: <a href="mailto:web.altmod@gmail.com">web.altmod@gmail.com</a><br>
                        Phone: <a href="tel:+919229261113">+91 92292 61113</a><br>
                        Website: <a href="https://www.altmod.in" target="_blank" rel="noopener">https://www.altmod.in</a>
                    </p>

                    <p class="policy-acknowledgement">
                        By using ALTMOD, you acknowledge that you have read and understood this Privacy Policy and
                        agree to its terms.
                    </p>

                </div>

            </div>
        </div>

    </div>
</section>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>