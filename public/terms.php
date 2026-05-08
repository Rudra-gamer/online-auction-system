<?php
require_once '../config/config.php';

$pageTitle = 'Terms & Conditions - ' . SITE_NAME;
$pageType = 'public';
$activeNav = '';
include '../includes/header.php';
?>

<section class="about-hero text-center" data-aos="fade-down">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">Terms & Conditions</h1>
                <p class="lead fs-5 text-white-50">Please read these terms carefully before using <?php echo SITE_NAME; ?>.</p>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card p-4 p-md-5" data-aos="fade-up">
                <div class="mb-4">
                    <span class="badge rounded-pill px-3 py-2" style="background:var(--brand-light);color:var(--brand);">
                        Effective Immediately
                    </span>
                </div>

                <h2 class="fw-bold mb-3">1. Acceptance of Terms</h2>
                <p class="text-muted mb-4">By accessing or using <?php echo SITE_NAME; ?>, you agree to follow these terms and all applicable laws. If you do not agree, please do not use the platform.</p>

                <h2 class="fw-bold mb-3">2. User Accounts</h2>
                <p class="text-muted mb-2">You are responsible for maintaining accurate account information and protecting your login credentials.</p>
                <p class="text-muted mb-4">You must not create fake accounts, impersonate others, or use the platform for fraudulent activity.</p>

                <h2 class="fw-bold mb-3">3. Product Listings</h2>
                <p class="text-muted mb-2">Sellers must provide truthful descriptions, pricing, images, and auction durations for every listing.</p>
                <p class="text-muted mb-4">Prohibited, illegal, misleading, or stolen items must not be listed on the platform.</p>

                <h2 class="fw-bold mb-3">4. Bidding Rules</h2>
                <p class="text-muted mb-2">Bids placed through the platform are considered intentional and binding.</p>
                <p class="text-muted mb-2">Users may not bid on their own products, manipulate auction outcomes, or interfere with fair bidding.</p>
                <p class="text-muted mb-4">When an auction ends with a valid highest bidder, the winning user is expected to complete the next required steps, including payment where applicable.</p>

                <h2 class="fw-bold mb-3">5. Payments</h2>
                <p class="text-muted mb-2">Payments, when enabled, must be completed through the supported payment flow offered by the platform.</p>
                <p class="text-muted mb-4">The platform may mark a transaction as incomplete if payment is not successfully authorized or verified.</p>

                <h2 class="fw-bold mb-3">6. Cancellations and Expired Auctions</h2>
                <p class="text-muted mb-2">Listings may expire without a sale if no valid bids are placed before the auction end time.</p>
                <p class="text-muted mb-4">The platform may remove, suspend, or reject listings or accounts that violate platform rules or create risk for other users.</p>

                <h2 class="fw-bold mb-3">7. Platform Rights</h2>
                <p class="text-muted mb-2"><?php echo SITE_NAME; ?> reserves the right to suspend accounts, remove listings, investigate suspicious behavior, and update platform features when necessary.</p>
                <p class="text-muted mb-4">We may revise these terms at any time by publishing an updated version on this page.</p>

                <h2 class="fw-bold mb-3">8. Limitation of Liability</h2>
                <p class="text-muted mb-4">The platform is provided on an as-is basis. While we work to keep the service reliable and secure, we are not responsible for indirect losses, third-party failures, or user-generated listing inaccuracies.</p>

                <h2 class="fw-bold mb-3">9. Contact</h2>
                <p class="text-muted mb-0">If you have any questions about these terms, please visit the <a href="contact.php" class="text-decoration-none fw-bold">Contact Us</a> page.</p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
