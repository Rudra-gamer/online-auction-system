<?php
require_once '../config/config.php';

// Finalize any expired auctions on homepage visit
Product::finalizeExpiredAuctions();

// Get featured products (latest 6 active)
$featuredProducts = Product::getActiveProducts(null, 6, 0, 'newest');
$pageTitle = SITE_NAME . ' — Your Trusted Online Bidding Platform';
$pageType = 'public';
$activeNav = 'home';
include '../includes/header.php';
?>

<!-- ========== HERO CAROUSEL ========== -->
<section class="hero-section">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="w-100 h-100" style="background: linear-gradient(135deg, #0a1628 0%, #0e73cc 100%);"></div>
                <div class="carousel-caption hero-caption d-flex flex-column justify-content-center align-items-center h-100 top-0">
                    <h1 class="display-4 fw-bold mb-3" data-aos="fade-up">Find Your <span style="color: var(--accent);">Perfect Deal</span></h1>
                    <p class="fs-5 mb-4 text-white-50" data-aos="fade-up" data-aos-delay="100">Bid on premium products with confidence. Secure, transparent, and exciting.</p>
                    <div data-aos="fade-up" data-aos-delay="200">
                        <a href="products.php" class="btn btn-accent btn-lg px-5 me-2 shadow"><i class="fas fa-gavel me-2"></i>Start Bidding</a>
                        <a href="register.php" class="btn btn-glass btn-lg px-4">Join Free <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="w-100 h-100" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);"></div>
                <div class="carousel-caption hero-caption d-flex flex-column justify-content-center align-items-center h-100 top-0">
                    <h1 class="display-4 fw-bold mb-3">Exclusive <span style="color: var(--accent);">Live Auctions</span></h1>
                    <p class="fs-5 mb-4 text-white-50">Cars, Electronics, Gadgets — bid in real-time with live countdown timers.</p>
                    <a href="products.php" class="btn btn-accent btn-lg px-5 shadow"><i class="fas fa-bolt me-2"></i>Browse Auctions</a>
                </div>
            </div>
            <div class="carousel-item">
                <div class="w-100 h-100" style="background: linear-gradient(135deg, #0e2f44 0%, #1a7bb5 50%, #38bdf8 100%);"></div>
                <div class="carousel-caption hero-caption d-flex flex-column justify-content-center align-items-center h-100 top-0">
                    <h1 class="display-4 fw-bold mb-3">Sell Your Items <span style="color: var(--accent);">Today</span></h1>
                    <p class="fs-5 mb-4 text-white-50">List your products and reach thousands of eager buyers worldwide.</p>
                    <?php if (!isLoggedIn()): ?>
                        <a href="register.php" class="btn btn-accent btn-lg px-5 shadow"><i class="fas fa-user-plus me-2"></i>Create Account</a>
                    <?php else: ?>
                        <a href="../user/post-product.php" class="btn btn-accent btn-lg px-5 shadow"><i class="fas fa-plus-circle me-2"></i>Post Product</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== FEATURED AUCTIONS ========== -->
<section class="py-5 bg-pattern">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3">
                <i class="fas fa-fire me-1"></i>Hot Auctions
            </span>
            <h2 class="fw-bold">Featured Live Auctions</h2>
            <p class="text-muted">Discover amazing deals on premium products</p>
        </div>

        <?php if (!empty($featuredProducts)): ?>
        <div class="row g-4">
            <?php foreach ($featuredProducts as $index => $product):
                $daysLeft = daysRemaining($product['EndDate']);
                $auctionEndTs = strtotime($product['EndDate']);
                $auctionEndIso = $auctionEndTs ? gmdate('Y-m-d\TH:i:s\Z', $auctionEndTs) : '';
                $delay = ($index % 3) * 100;
            ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                <div class="product-card position-relative">
                    <div class="position-relative overflow-hidden">
                        <?php if ($product['Image']): ?>
                            <img src="../<?php echo htmlspecialchars($product['Image']); ?>" class="card-img-top product-image" alt="<?php echo htmlspecialchars($product['ProductName']); ?>">
                        <?php else: ?>
                            <div class="card-img-top product-image d-flex align-items-center justify-content-center" style="background: var(--surface-dim);">
                                <i class="fas fa-image fa-3x" style="color: var(--text-muted);"></i>
                            </div>
                        <?php endif; ?>

                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-danger rounded-pill shadow-sm auction-countdown"
                                  data-end="<?php echo htmlspecialchars($auctionEndIso); ?>"
                                  data-expired-text="Ended">
                                <i class="far fa-clock me-1"></i><?php echo $daysLeft; ?>d left
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge badge-category rounded-pill px-3 py-2">
                                <?php echo htmlspecialchars($product['CatagoryName']); ?>
                            </span>
                            <small class="text-muted"><i class="fas fa-user me-1"></i><?php echo htmlspecialchars($product['SellerName']); ?></small>
                        </div>

                        <h5 class="fw-bold text-truncate mb-2"><?php echo htmlspecialchars($product['ProductName']); ?></h5>
                        <p class="text-muted small mb-3"><?php echo htmlspecialchars(substr($product['Description'], 0, 80)); ?>...</p>

                        <hr class="opacity-10">

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block" style="font-size: 0.75rem; text-transform: uppercase;">Current Bid</small>
                                <h4 class="fw-bold mb-0" style="color: var(--brand);"><?php echo formatCurrency($product['Price']); ?></h4>
                            </div>
                            <a href="product-details.php?id=<?php echo $product['ProductID']; ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
                                Bid Now <i class="fas fa-gavel ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="products.php" class="btn btn-outline-primary btn-lg rounded-pill px-5">
                View All Auctions <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-box-open fa-4x mb-3" style="color: var(--text-muted); opacity: 0.3;"></i>
            <h4 class="fw-bold">No Active Auctions</h4>
            <p class="text-muted">Check back soon for exciting new listings!</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ========== WHY CHOOSE US ========== -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold">Why Choose <?php echo SITE_NAME; ?>?</h2>
            <p class="text-muted">Industry-leading features for the best bidding experience</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-shield-halved"></i></div>
                    <h5 class="fw-bold mb-2">Secure Bids</h5>
                    <p class="small text-muted mb-0">End-to-end encrypted transactions with Razorpay integration.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-clock"></i></div>
                    <h5 class="fw-bold mb-2">Real-Time Bidding</h5>
                    <p class="small text-muted mb-0">Live countdown timers and instant bid updates.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-bell"></i></div>
                    <h5 class="fw-bold mb-2">Smart Alerts</h5>
                    <p class="small text-muted mb-0">Get notified when you're outbid or win an auction.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-headset"></i></div>
                    <h5 class="fw-bold mb-2">24/7 Support</h5>
                    <p class="small text-muted mb-0">Dedicated support team for seamless experience.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== CATEGORIES ========== -->
<section class="py-5" style="background: var(--surface-dim);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold">Browse by Category</h2>
            <p class="text-muted">Find exactly what you're looking for</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <a href="products.php?category=Car" class="text-decoration-none">
                    <div class="cat-card position-relative overflow-hidden rounded-4" style="height: 220px; background: linear-gradient(135deg, #1a1a2e, #16213e);">
                        <div class="cat-overlay position-absolute w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white">
                            <i class="fas fa-car fa-3x mb-3"></i>
                            <h4 class="fw-bold">Cars</h4>
                            <p class="small text-white-50">Luxury & Classic Automobiles</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <a href="products.php?category=Mobile" class="text-decoration-none">
                    <div class="cat-card position-relative overflow-hidden rounded-4" style="height: 220px; background: linear-gradient(135deg, #0e2f44, #1a7bb5);">
                        <div class="cat-overlay position-absolute w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white">
                            <i class="fas fa-mobile-alt fa-3x mb-3"></i>
                            <h4 class="fw-bold">Mobiles</h4>
                            <p class="small text-white-50">Smartphones & Tablets</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <a href="products.php?category=Computer" class="text-decoration-none">
                    <div class="cat-card position-relative overflow-hidden rounded-4" style="height: 220px; background: linear-gradient(135deg, #0a4d7a, #38bdf8);">
                        <div class="cat-overlay position-absolute w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white">
                            <i class="fas fa-laptop fa-3x mb-3"></i>
                            <h4 class="fw-bold">Computers</h4>
                            <p class="small text-white-50">Laptops, Desktops & More</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ========== CTA ========== -->
<?php if (!isLoggedIn()): ?>
<section class="py-5" style="background: linear-gradient(135deg, #0a1628 0%, #0e73cc 100%);">
    <div class="container text-center" data-aos="fade-up">
        <h2 class="fw-bold text-white mb-3">Ready to Start Bidding?</h2>
        <p class="text-white-50 mb-4 fs-5">Join thousands of users and find your next great deal today.</p>
        <a href="register.php" class="btn btn-accent btn-lg px-5 shadow me-2"><i class="fas fa-user-plus me-2"></i>Create Free Account</a>
        <a href="login.php" class="btn btn-glass btn-lg px-4">Sign In <i class="fas fa-arrow-right ms-2"></i></a>
    </div>
</section>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
