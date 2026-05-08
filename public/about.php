<?php
require_once '../config/config.php';
$pageTitle = 'About Us - ' . SITE_NAME;
$pageType = 'public';
$activeNav = 'about';
include '../includes/header.php';
?>

<section class="about-hero text-center" data-aos="fade-down">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">About <?php echo SITE_NAME; ?></h1>
                <p class="lead fs-5 text-white-50">Your trusted online bidding platform connecting buyers and sellers in a secure marketplace.</p>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row mb-5 justify-content-center" data-aos="fade-up">
        <div class="col-lg-10">
            <div class="card p-5 text-center">
                <span class="badge rounded-pill px-3 py-2 mb-3 mx-auto" style="background:var(--brand-light);color:var(--brand);width:fit-content;">
                    <i class="fas fa-star me-1"></i>Our Story
                </span>
                <h2 class="fw-bold mb-4">Who We Are</h2>
                <div class="text-muted">
                    <p class="mb-3"><?php echo SITE_NAME; ?> was founded with a simple mission: to create a transparent, secure, and user-friendly online bidding platform that connects buyers and sellers.</p>
                    <p class="mb-3">We believe that everyone should have access to a fair marketplace where they can discover unique items, participate in exciting auctions, and get the best deals possible.</p>
                    <p class="mb-0">Since our inception, we've grown into a trusted community of thousands of users who rely on our platform for their buying and selling needs.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-12 text-center mb-3" data-aos="fade-up">
            <h2 class="fw-bold">Why Choose Us?</h2>
            <p class="text-muted">Experience the best in online auctions</p>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
            <div class="feature-box">
                <div class="feature-icon"><i class="fas fa-shield-halved"></i></div>
                <h5 class="fw-bold mb-2">Secure Platform</h5>
                <p class="small text-muted mb-0">Advanced encryption and security measures protect your data and transactions.</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="feature-box">
                <div class="feature-icon"><i class="fas fa-users"></i></div>
                <h5 class="fw-bold mb-2">Trusted Community</h5>
                <p class="small text-muted mb-0">Thousands of satisfied users trust our platform daily.</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="feature-box">
                <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                <h5 class="fw-bold mb-2">Fast & Easy</h5>
                <p class="small text-muted mb-0">Intuitive interface makes buying and selling effortless.</p>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5" data-aos="fade-up">
        <div class="col-12 text-center mb-3">
            <h2 class="fw-bold">How It Works</h2>
        </div>
        <div class="col-md-6">
            <div class="card h-100" style="background:var(--surface-dim);">
                <div class="card-body p-5">
                    <h4 class="fw-bold mb-4" style="color:var(--brand);"><i class="fas fa-store me-2"></i>For Sellers</h4>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle me-3" style="color:var(--success);"></i>Create your verified account</li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle me-3" style="color:var(--success);"></i>List your product with details</li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle me-3" style="color:var(--success);"></i>Set your bidding period</li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle me-3" style="color:var(--success);"></i>Watch real-time bids come in</li>
                        <li class="mb-0 d-flex align-items-center"><i class="fas fa-check-circle me-3" style="color:var(--success);"></i>Sell to the highest bidder</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100" style="background:var(--surface-dim);">
                <div class="card-body p-5">
                    <h4 class="fw-bold mb-4" style="color:var(--brand);"><i class="fas fa-shopping-cart me-2"></i>For Buyers</h4>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle me-3" style="color:var(--success);"></i>Browse available products</li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle me-3" style="color:var(--success);"></i>Find items you want</li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle me-3" style="color:var(--success);"></i>Place your competitive bid</li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle me-3" style="color:var(--success);"></i>Monitor the auction live</li>
                        <li class="mb-0 d-flex align-items-center"><i class="fas fa-check-circle me-3" style="color:var(--success);"></i>Win and purchase securely</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?php if (!isLoggedIn()): ?>
    <div class="row justify-content-center" data-aos="zoom-in">
        <div class="col-lg-10">
            <div class="text-center p-5 rounded-4" style="background:linear-gradient(135deg,#0a4d7a,var(--brand));color:#fff;">
                <h2 class="fw-bold mb-3">Ready to Start Bidding?</h2>
                <p class="mb-4 text-white-50">Join our community today and discover amazing deals!</p>
                <a href="register.php" class="btn btn-accent btn-lg px-5 me-2 shadow">Sign Up Now</a>
                <a href="products.php" class="btn btn-glass btn-lg px-4">Browse Products</a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
