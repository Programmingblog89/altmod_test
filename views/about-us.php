<?php 
$pageCss = ['style', 'policy'];
ob_start(); 
?>

<section class="policy-section about-section">
    <div class="py-5">

        <div class="text-center mb-4">
            <h1 class="policy-title">About Us</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="policy-content">

                    <p>
                        ALTMOD is a fashion and lifestyle marketplace dedicated to connecting talented designers,
                        emerging brands, artisans, manufacturers, and customers on a single platform. Our mission is
                        to make unique, designer-driven fashion more accessible while creating meaningful
                        opportunities for creative professionals to showcase and sell their work.
                    </p>
                    <p>
                        At ALTMOD, we believe fashion is more than clothing—it is a form of self-expression,
                        creativity, culture, and entrepreneurship.
                    </p>

                    <h3>Our Vision</h3>
                    <p>
                        To build a platform where fashion designers, artisans, and creative entrepreneurs can
                        transform their ideas into successful businesses while providing customers with distinctive,
                        affordable, and customizable fashion products.
                    </p>

                    <h3>Our Mission</h3>
                    <ul>
                        <li>Empower emerging and independent fashion designers.</li>
                        <li>Promote local craftsmanship, traditional arts, and sustainable fashion.</li>
                        <li>Provide customers with unique and customizable fashion choices.</li>
                        <li>Create employment and entrepreneurship opportunities through the fashion industry.</li>
                        <li>Bridge the gap between fashion education, design talent, and market demand.</li>
                    </ul>

                    <h3>What We Offer</h3>

                    <div class="about-offer-grid">

                        <div class="about-offer-card">
                            <div class="about-offer-icon"><i class="bi bi-shop"></i></div>
                            <h5>Designer Marketplace</h5>
                            <p>
                                A platform where designers and brands can showcase and sell their collections
                                directly to customers.
                            </p>
                        </div>

                        <div class="about-offer-card">
                            <div class="about-offer-icon"><i class="bi bi-scissors"></i></div>
                            <h5>Custom Clothing</h5>
                            <p>
                                Customers can request personalized garments, alterations, and made-to-order fashion
                                products tailored to their preferences.
                            </p>
                        </div>

                        <div class="about-offer-card">
                            <div class="about-offer-icon"><i class="bi bi-bag-heart"></i></div>
                            <h5>Fashion Accessories</h5>
                            <p>
                                A curated selection of fashion accessories, lifestyle products, and creative designs.
                            </p>
                        </div>

                        <div class="about-offer-card">
                            <div class="about-offer-icon"><i class="bi bi-stars"></i></div>
                            <h5>Emerging Talent Promotion</h5>
                            <p>
                                We actively support students, fresh designers, and young entrepreneurs by providing
                                them with visibility and market access.
                            </p>
                        </div>

                    </div>

                    <h3>Supporting Local Art &amp; Innovation</h3>
                    <p>
                        ALTMOD is committed to promoting India's rich textile and craft heritage. We encourage the
                        integration of traditional art forms such as Madhubani, Sujni, hand embroidery, and regional
                        textile crafts into contemporary fashion products, helping local artisans and designers reach
                        wider audiences.
                    </p>

                    <h3>Why Choose ALTMOD?</h3>
                    <ul>
                        <li>Unique designer products</li>
                        <li>Customization options</li>
                        <li>Support for emerging designers</li>
                        <li>Focus on creativity and craftsmanship</li>
                        <li>Secure shopping experience</li>
                        <li>Dedicated customer support</li>
                    </ul>

                    <h3>Our Commitment</h3>
                    <p>
                        We are committed to creating a fair, transparent, and growth-oriented ecosystem for
                        designers, sellers, artisans, and customers. Through innovation, technology, and creativity,
                        ALTMOD aims to become a trusted destination for fashion discovery and designer
                        entrepreneurship.
                    </p>

                    <h3>Contact Us</h3>
                    <p>
                        <strong>ALTMOD</strong><br>
                        Website: <a href="https://www.altmod.in" target="_blank" rel="noopener">https://www.altmod.in</a><br>
                        Email: <a href="mailto:web.altmod@gmail.com">web.altmod@gmail.com</a><br>
                        Phone: <a href="tel:+919229261113">+91 92292 61113</a>
                    </p>

                    <p class="policy-acknowledgement about-tagline">
                        ALTMOD – Where Creativity Meets Commerce.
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