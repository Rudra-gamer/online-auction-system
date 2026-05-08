<?php
require_once '../config/config.php';

$pageTitle = 'Privacy Policy - ' . SITE_NAME;
$pageType = 'public';
$activeNav = '';
include '../includes/header.php';
?>

<section class="about-hero text-center" data-aos="fade-down">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">Privacy Policy</h1>
                <p class="lead fs-5 text-white-50">How <?php echo SITE_NAME; ?> collects, uses, and protects your information.</p>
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
                        Updated for Current Platform Use
                    </span>
                </div>

                <h2 class="fw-bold mb-3">1. Information We Collect</h2>
                <p class="text-muted mb-2">We may collect information you provide directly, including your name, email address, phone number, address, login credentials, and product listing details.</p>
                <p class="text-muted mb-4">We may also store platform activity such as bids, notifications, payments, and account actions needed to operate the service.</p>

                <h2 class="fw-bold mb-3">2. How We Use Your Information</h2>
                <p class="text-muted mb-2">Your information is used to create and manage your account, process bids, support transactions, send platform notifications, and improve service reliability.</p>
                <p class="text-muted mb-4">We may also use your contact details to send password reset codes, account alerts, and auction-related messages.</p>

                <h2 class="fw-bold mb-3">3. Payments and Transaction Data</h2>
                <p class="text-muted mb-2">When payments are enabled, transaction details may be processed through supported third-party payment providers.</p>
                <p class="text-muted mb-4">We do not intend to store full sensitive payment card data directly in the platform application.</p>

                <h2 class="fw-bold mb-3">4. Cookies and Sessions</h2>
                <p class="text-muted mb-2">We use session cookies and related technologies to keep you signed in, protect forms, and maintain secure activity during use of the platform.</p>
                <p class="text-muted mb-4">Disabling cookies may affect login, bidding, and account functionality.</p>

                <h2 class="fw-bold mb-3">5. Data Sharing</h2>
                <p class="text-muted mb-2">We do not sell your personal information as part of the normal operation of the platform.</p>
                <p class="text-muted mb-4">Information may be shared only when necessary to process transactions, comply with legal obligations, investigate abuse, or protect platform users and services.</p>

                <h2 class="fw-bold mb-3">6. Data Security</h2>
                <p class="text-muted mb-2"><?php echo SITE_NAME; ?> uses reasonable technical and organizational measures to protect stored data from unauthorized access, misuse, or disclosure.</p>
                <p class="text-muted mb-4">No online system can guarantee absolute security, but we work to reduce risk and improve protection over time.</p>

                <h2 class="fw-bold mb-3">7. Data Retention</h2>
                <p class="text-muted mb-2">We may retain account, listing, bid, and payment-related records for operational, legal, and audit purposes.</p>
                <p class="text-muted mb-4">Retention periods may vary depending on account status, support needs, and platform requirements.</p>

                <h2 class="fw-bold mb-3">8. Your Choices</h2>
                <p class="text-muted mb-2">You may update certain account details from your profile and may contact the platform for help with account-related questions.</p>
                <p class="text-muted mb-4">Use of the platform after policy updates means you accept the revised Privacy Policy.</p>

                <h2 class="fw-bold mb-3">9. Contact</h2>
                <p class="text-muted mb-0">If you have questions about this Privacy Policy, please visit the <a href="contact.php" class="text-decoration-none fw-bold">Contact Us</a> page.</p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
