<?php 
$pageCss = ['style', 'policy'];
ob_start(); 
?>

<section class="policy-section">
    <div class="py-5">

        <div class="text-center mb-4">
            <h1 class="policy-title">Return &amp; Refund Policy</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="policy-content">

                    <p>
                        At ALTMOD, we strive to provide quality products and a satisfactory shopping experience.
                        This Return &amp; Refund Policy outlines the conditions under which returns, exchanges, and
                        refunds may be accepted.
                    </p>

                    <h3>1. Eligibility for Returns</h3>
                    <p>Customers may request a return if:</p>
                    <ul>
                        <li>The product received is damaged.</li>
                        <li>The product received is defective.</li>
                        <li>The wrong item has been delivered.</li>
                        <li>The product significantly differs from its description.</li>
                    </ul>
                    <p>Return requests must be submitted within 7 days of delivery.</p>

                    <h3>2. Non-Returnable Products</h3>
                    <p>The following items are generally not eligible for return, exchange, or refund:</p>
                    <ul>
                        <li>Customized or personalized products.</li>
                        <li>Made-to-order garments.</li>
                        <li>Altered products.</li>
                        <li>Products damaged due to customer misuse.</li>
                        <li>Products without original tags, packaging, or accessories.</li>
                        <li>Clearance, sale, or promotional items unless received damaged or defective.</li>
                    </ul>

                    <h3>3. Return Conditions</h3>
                    <p>To qualify for a return:</p>
                    <ul>
                        <li>The product must be unused and unwashed.</li>
                        <li>Original tags and labels must remain attached.</li>
                        <li>Original packaging should be retained.</li>
                        <li>Proof of purchase must be provided.</li>
                    </ul>
                    <p>ALTMOD reserves the right to reject returns that do not meet these conditions.</p>

                    <h3>4. Return Request Process</h3>
                    <p>To initiate a return:</p>
                    <ul>
                        <li>Contact ALTMOD customer support.</li>
                        <li>
                            Provide:
                            <ul>
                                <li>Order Number</li>
                                <li>Product Images</li>
                                <li>Reason for Return</li>
                            </ul>
                        </li>
                        <li>Our team will review the request and provide further instructions.</li>
                    </ul>
                    <p>Approval of a return request does not automatically guarantee a refund.</p>

                    <h3>5. Refunds</h3>
                    <p>Once the returned product is received and inspected:</p>
                    <ul>
                        <li>Approved refunds will be processed to the original payment method.</li>
                        <li>Refund processing may take 5–10 business days, depending on the payment provider or bank.</li>
                    </ul>
                    <p>
                        Shipping charges, convenience fees, and payment gateway charges may be non-refundable unless
                        the error occurred on our side.
                    </p>

                    <h3>6. Exchanges</h3>
                    <p>Exchanges may be offered subject to:</p>
                    <ul>
                        <li>Product availability.</li>
                        <li>Seller approval (for marketplace products).</li>
                        <li>Compliance with return eligibility requirements.</li>
                    </ul>
                    <p>If the requested replacement is unavailable, a refund or store credit may be offered.</p>

                    <h3>7. Customized &amp; Designer Products</h3>
                    <p>
                        Since many products on ALTMOD are created by independent designers and may involve
                        customization:
                    </p>
                    <ul>
                        <li>Minor variations in color, embroidery, print placement, texture, stitching, or handcrafted detailing shall not be considered defects.</li>
                        <li>Such variations are part of the unique nature of designer and handmade products.</li>
                    </ul>
                    <p>Refunds or returns will not be granted for these reasons.</p>

                    <h3>8. Damaged or Defective Products</h3>
                    <p>If a product arrives damaged or defective:</p>
                    <ul>
                        <li>Notify us within 48 hours of delivery.</li>
                        <li>Share clear photographs and relevant details.</li>
                    </ul>
                    <p>Claims submitted after this period may not be accepted.</p>

                    <h3>9. Cancellation Before Shipment</h3>
                    <ul>
                        <li>Orders may be cancelled before shipment.</li>
                        <li>If the order has already been dispatched or production has begun for a customized product, cancellation may not be possible.</li>
                    </ul>

                    <h3>10. Refund Rejection</h3>
                    <p>Refunds may be denied if:</p>
                    <ul>
                        <li>The returned item is used, washed, altered, or damaged by the customer.</li>
                        <li>The return request is made beyond the eligible period.</li>
                        <li>The product falls under the non-returnable category.</li>
                        <li>Evidence provided does not support the claim.</li>
                    </ul>

                    <h3>11. Marketplace Products</h3>
                    <p>
                        ALTMOD may act as a marketplace connecting customers with independent designers, brands, and
                        sellers.
                    </p>
                    <p>In such cases:</p>
                    <ul>
                        <li>Return and refund approvals may require seller verification.</li>
                        <li>Resolution timelines may vary depending on the seller's response.</li>
                    </ul>

                    <h3>12. Limitation of Liability</h3>
                    <p>
                        ALTMOD's maximum liability shall be limited to the amount paid for the product in question.
                    </p>
                    <p>
                        Under no circumstances shall ALTMOD be liable for indirect, incidental, or consequential
                        damages arising from the use of products purchased through the platform.
                    </p>

                    <h3>13. Contact Us</h3>
                    <p>For return or refund assistance, contact:</p>
                    <p>
                        <strong>ALTMOD</strong><br>
                        Website: <a href="https://www.altmod.in" target="_blank" rel="noopener">https://www.altmod.in</a><br>
                        Email: <a href="mailto:web.altmod@gmail.com">web.altmod@gmail.com</a><br>
                        Phone: <a href="tel:+919229261113">+91 92292 61113</a>
                    </p>

                    <p class="policy-acknowledgement">
                        By placing an order on ALTMOD, you acknowledge and agree to this Return &amp; Refund Policy.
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