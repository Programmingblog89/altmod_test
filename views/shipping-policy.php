<?php 
$pageCss = ['style', 'policy'];
ob_start(); 
?>

<section class="policy-section">
    <div class="py-5">

        <div class="text-center mb-4">
            <h1 class="policy-title">Shipping &amp; Delivery Policy</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="policy-content">

                    <p>
                        Thank you for shopping with ALTMOD. This Shipping &amp; Delivery Policy explains how orders
                        are processed, shipped, and delivered through our platform.
                    </p>

                    <h3>1. Order Processing</h3>
                    <ul>
                        <li>Orders are processed after successful payment confirmation.</li>
                        <li>Ready-to-ship products are generally processed within 1–3 business days.</li>
                        <li>Customized, made-to-order, designer, or handcrafted products may require additional production time before dispatch.</li>
                        <li>Processing timelines may vary depending on product availability and seller requirements.</li>
                    </ul>

                    <h3>2. Shipping Coverage</h3>
                    <p>
                        ALTMOD currently ships across India through trusted courier and logistics partners.
                    </p>
                    <p>
                        For international shipping inquiries, customers may contact our support team before placing
                        an order.
                    </p>

                    <h3>3. Delivery Timeline</h3>
                    <p>Estimated delivery timelines:</p>

                    <div class="table-responsive mb-3">
                        <table class="table table-bordered policy-table">
                            <thead>
                                <tr>
                                    <th>Location</th>
                                    <th>Estimated Delivery Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Within Bihar</td>
                                    <td>2–5 Business Days</td>
                                </tr>
                                <tr>
                                    <td>Major Indian Cities</td>
                                    <td>3–7 Business Days</td>
                                </tr>
                                <tr>
                                    <td>Remote Locations</td>
                                    <td>5–10 Business Days</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p>
                        Delivery timelines are estimates and may vary due to logistics, weather conditions, public
                        holidays, government restrictions, or unforeseen circumstances.
                    </p>

                    <h3>4. Shipping Charges</h3>
                    <ul>
                        <li>Shipping charges, if applicable, will be displayed during checkout.</li>
                        <li>Free shipping offers may be available on selected products, orders, or promotional campaigns.</li>
                        <li>Additional charges may apply for expedited delivery or special handling requirements.</li>
                    </ul>

                    <h3>5. Order Tracking</h3>
                    <p>Once an order is dispatched:</p>
                    <ul>
                        <li>Customers will receive tracking details via email, SMS, or WhatsApp (where applicable).</li>
                        <li>Tracking information may take up to 24 hours to become active after shipment.</li>
                    </ul>

                    <h3>6. Delivery Attempts</h3>
                    <p>Courier partners may make multiple delivery attempts.</p>
                    <p>If delivery cannot be completed due to:</p>
                    <ul>
                        <li>Incorrect address</li>
                        <li>Unavailability of recipient</li>
                        <li>Refusal to accept delivery</li>
                    </ul>
                    <p>
                        the shipment may be returned to the seller or ALTMOD. Additional shipping charges may apply
                        for re-dispatch.
                    </p>

                    <h3>7. Address Accuracy</h3>
                    <p>
                        Customers are responsible for providing complete and accurate shipping information.
                    </p>
                    <p>
                        ALTMOD shall not be liable for delays, losses, or failed deliveries caused by incorrect or
                        incomplete addresses provided by the customer.
                    </p>

                    <h3>8. Customized &amp; Made-to-Order Products</h3>
                    <ul>
                        <li>Customized and made-to-order products may require additional production time.</li>
                        <li>Estimated production timelines will be communicated on the product page or during order confirmation.</li>
                        <li>Delivery timelines begin after production is completed.</li>
                    </ul>

                    <h3>9. Delayed Deliveries</h3>
                    <p>While we strive to deliver orders on time, delays may occur due to:</p>
                    <ul>
                        <li>Weather conditions</li>
                        <li>Natural disasters</li>
                        <li>Transportation disruptions</li>
                        <li>Government regulations</li>
                        <li>Public holidays</li>
                        <li>Courier service interruptions</li>
                        <li>Force majeure events</li>
                    </ul>
                    <p>ALTMOD shall not be held responsible for delays caused by such circumstances.</p>

                    <h3>10. Damaged or Missing Packages</h3>
                    <p>If your package arrives damaged or appears tampered with:</p>
                    <ul>
                        <li>Take photographs of the package immediately.</li>
                        <li>Contact ALTMOD within 48 hours of delivery.</li>
                        <li>Retain all packaging materials for verification purposes.</li>
                    </ul>
                    <p>Claims made after the specified period may not be eligible for review.</p>

                    <h3>11. Undeliverable Packages</h3>
                    <p>
                        Orders returned due to incorrect address details, repeated failed delivery attempts, or
                        customer refusal may be subject to additional shipping charges before re-shipment.
                    </p>

                    <h3>12. Delivery Confirmation</h3>
                    <p>
                        Once a package is marked as delivered by the courier partner, ALTMOD's responsibility for
                        delivery shall be considered fulfilled.
                    </p>
                    <p>
                        Customers are advised to ensure that someone is available to receive the shipment.
                    </p>

                    <h3>13. Contact Us</h3>
                    <p>For shipping-related assistance, please contact:</p>
                    <p>
                        <strong>ALTMOD</strong><br>
                        Website: <a href="https://www.altmod.in" target="_blank" rel="noopener">https://www.altmod.in</a><br>
                        Email: <a href="mailto:web.altmod@gmail.com">web.altmod@gmail.com</a><br>
                        Phone: <a href="tel:+919229261113">+91 92292 61113</a>
                    </p>

                    <p class="policy-acknowledgement">
                        By placing an order on ALTMOD, you agree to this Shipping &amp; Delivery Policy.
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