<?php 
$pageCss = ['style', 'policy'];
ob_start(); 
?>

<section class="policy-section">
    <div class="py-5">

        <div class="text-center mb-4">
            <h1 class="policy-title">Custom Order Policy</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="policy-content">

                    <p>
                        At ALTMOD, we offer customized and made-to-order fashion products designed according to
                        customer requirements. Please read this Custom Order Policy carefully before placing a
                        custom order.
                    </p>

                    <h3>1. Definition of Custom Orders</h3>
                    <p>A Custom Order refers to any product that is:</p>
                    <ul>
                        <li>Made according to customer measurements.</li>
                        <li>Personalized with names, logos, artwork, embroidery, prints, or special designs.</li>
                        <li>Modified from standard designs based on customer requirements.</li>
                        <li>Created specifically upon order confirmation.</li>
                    </ul>

                    <h3>2. Customer Responsibility</h3>
                    <p>Customers are responsible for providing accurate:</p>
                    <ul>
                        <li>Measurements</li>
                        <li>Design references</li>
                        <li>Size details</li>
                        <li>Color preferences</li>
                        <li>Fabric selections</li>
                        <li>Customization instructions</li>
                    </ul>
                    <p>
                        ALTMOD shall not be responsible for errors resulting from incorrect information provided by
                        the customer.
                    </p>

                    <h3>3. Design Approval</h3>
                    <p>Where applicable:</p>
                    <ul>
                        <li>Design sketches, digital mockups, samples, or references may be shared for approval.</li>
                        <li>Once approved by the customer, production will begin.</li>
                        <li>Changes requested after approval may result in additional charges and revised delivery timelines.</li>
                    </ul>

                    <h3>4. Production Timeline</h3>
                    <p>Production timelines vary depending on:</p>
                    <ul>
                        <li>Design complexity</li>
                        <li>Fabric availability</li>
                        <li>Embroidery and embellishment requirements</li>
                        <li>Quantity ordered</li>
                    </ul>
                    <p>
                        Estimated completion timelines are provided for reference only and may vary due to
                        unforeseen circumstances.
                    </p>

                    <h3>5. Payment Terms</h3>
                    <ul>
                        <li>Full or partial advance payment may be required before production begins.</li>
                        <li>Production will commence only after payment confirmation.</li>
                        <li>Outstanding balances, if any, must be cleared before dispatch.</li>
                    </ul>

                    <h3>6. Order Modifications</h3>
                    <p>Once production has started:</p>
                    <ul>
                        <li>Cancellation may not be possible.</li>
                        <li>Modification requests may be accepted only if production has not progressed significantly.</li>
                        <li>Additional charges may apply for changes in design, fabric, measurements, or customization details.</li>
                    </ul>

                    <h3>7. Cancellation Policy</h3>
                    <p>Custom and made-to-order products are created specifically for the customer.</p>
                    <p>Therefore:</p>
                    <ul>
                        <li>Orders cannot be cancelled after production has commenced.</li>
                        <li>Advance payments may be non-refundable once work has begun.</li>
                        <li>Cancellation requests will be reviewed on a case-by-case basis.</li>
                    </ul>

                    <h3>8. Return &amp; Refund Policy for Custom Orders</h3>
                    <p>Customized and personalized products are generally non-returnable and non-refundable.</p>
                    <p>Returns or refunds may only be considered if:</p>
                    <ul>
                        <li>The wrong product is delivered.</li>
                        <li>The product is materially different from the approved design.</li>
                        <li>The product arrives damaged due to manufacturing defects.</li>
                    </ul>
                    <p>Minor variations shall not qualify for return or refund.</p>

                    <h3>9. Acceptable Variations</h3>
                    <p>
                        Customers acknowledge that handmade and customized products may contain slight variations
                        in:
                    </p>
                    <ul>
                        <li>Color shade</li>
                        <li>Fabric texture</li>
                        <li>Print placement</li>
                        <li>Embroidery placement</li>
                        <li>Stitching details</li>
                        <li>Handcrafted elements</li>
                    </ul>
                    <p>
                        These variations are a normal part of custom production and do not constitute defects.
                    </p>

                    <h3>10. Intellectual Property</h3>
                    <p>Customers must ensure they have the legal right to use any:</p>
                    <ul>
                        <li>Logos</li>
                        <li>Images</li>
                        <li>Artwork</li>
                        <li>Brand elements</li>
                        <li>Design references</li>
                    </ul>
                    <p>provided for customization.</p>
                    <p>
                        ALTMOD shall not be liable for intellectual property infringement arising from materials
                        supplied by customers.
                    </p>

                    <h3>11. Commercial &amp; Bulk Orders</h3>
                    <p>For bulk, institutional, event, uniform, fashion show, or corporate orders:</p>
                    <ul>
                        <li>Separate quotations and timelines may apply.</li>
                        <li>Production schedules shall be agreed upon before order confirmation.</li>
                        <li>Special payment terms may be applicable.</li>
                    </ul>

                    <h3>12. Limitation of Liability</h3>
                    <p>
                        ALTMOD's liability for any custom order shall not exceed the amount paid for that specific
                        order.
                    </p>
                    <p>
                        ALTMOD shall not be liable for indirect, incidental, or consequential losses arising from
                        delays, customization preferences, or customer-provided specifications.
                    </p>

                    <h3>13. Contact Us</h3>
                    <p>For custom order inquiries, please contact:</p>
                    <p>
                        <strong>ALTMOD</strong><br>
                        Website: <a href="https://www.altmod.in" target="_blank" rel="noopener">https://www.altmod.in</a><br>
                        Email: <a href="mailto:web.altmod@gmail.com">web.altmod@gmail.com</a><br>
                        Phone: <a href="tel:+919229261113">+91 92292 61113</a>
                    </p>

                    <p class="policy-acknowledgement">
                        By placing a custom order through ALTMOD, you acknowledge that you have read, understood,
                        and agreed to this Custom Order Policy.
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