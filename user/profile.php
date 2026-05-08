<?php
require_once '../config/config.php';
requireLogin();

$currentUser = getCurrentUser();
$userDetails = User::getByUsername($currentUser['username']);
$myProducts = Product::getUserProducts($currentUser['username']);
$myBids = Product::getUserBids($currentUser['username']);

$totalProducts = is_array($myProducts) ? count($myProducts) : 0;
$soldCount = 0;
if (is_array($myProducts)) {
    foreach ($myProducts as $p) {
        if ($p['ProductStatus'] === 'Yes') $soldCount++;
    }
}
$activeBids = 0;
$wonBids = 0;
if (is_array($myBids)) {
    foreach ($myBids as $b) {
        if (isset($b['bid_status'])) {
            if ($b['bid_status'] === 'active') $activeBids++;
            if ($b['bid_status'] === 'won') $wonBids++;
        }
    }
}

$pageTitle = 'My Profile - ' . SITE_NAME;
$pageType = 'user';
$activeNav = 'profile';
include '../includes/header.php';
?>

<div class="container py-5">
    <!-- Profile Card -->
    <div class="card overflow-hidden mb-5" data-aos="fade-up">
        <div class="profile-cover"></div>
        <div class="card-body text-center pb-4">
            <div class="profile-avatar-container">
                <img src="../<?php echo htmlspecialchars(getPublicPath($userDetails['Photo'] ?? 'uploads/users/default.jpg')); ?>"
                     class="rounded-circle profile-avatar" alt="Profile">
            </div>
            <h3 class="fw-bold mt-3 mb-1"><?php echo htmlspecialchars($userDetails['Name']); ?></h3>
            <p class="text-muted mb-3">@<?php echo htmlspecialchars($userDetails['UserName']); ?></p>
            <div class="d-flex justify-content-center gap-2">
                <a href="edit-profile.php" class="btn btn-primary btn-sm rounded-pill px-3"><i class="fas fa-edit me-1"></i>Edit Profile</a>
                <a href="change-password.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3"><i class="fas fa-key me-1"></i>Password</a>
            </div>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-5" data-aos="fade-up">
        <div class="col-6 col-md-3">
            <div class="stat-card bg-gradient-primary p-4 rounded-4">
                <div><small class="text-white-50">Products</small></div>
                <h3 class="fw-bold mb-0"><?php echo $totalProducts; ?></h3>
                <span class="stat-icon"><i class="fas fa-box"></i></span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card bg-gradient-success p-4 rounded-4">
                <div><small class="text-white-50">Sold</small></div>
                <h3 class="fw-bold mb-0"><?php echo $soldCount; ?></h3>
                <span class="stat-icon"><i class="fas fa-check-circle"></i></span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card bg-gradient-warning p-4 rounded-4">
                <div><small class="text-white-50">Active Bids</small></div>
                <h3 class="fw-bold mb-0"><?php echo $activeBids; ?></h3>
                <span class="stat-icon"><i class="fas fa-gavel"></i></span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card bg-gradient-info p-4 rounded-4">
                <div><small class="text-white-50">Won</small></div>
                <h3 class="fw-bold mb-0"><?php echo $wonBids; ?></h3>
                <span class="stat-icon"><i class="fas fa-trophy"></i></span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Personal Info -->
        <div class="col-lg-6" data-aos="fade-right">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-id-card me-2" style="color:var(--brand);"></i>Personal Information</h5>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="info-label">Full Name</div>
                            <p class="fw-semibold mb-0"><?php echo htmlspecialchars($userDetails['Name']); ?></p>
                        </div>
                        <div class="col-6">
                            <div class="info-label">Username</div>
                            <p class="fw-semibold mb-0"><?php echo htmlspecialchars($userDetails['UserName']); ?></p>
                        </div>
                        <div class="col-6">
                            <div class="info-label">Email</div>
                            <p class="fw-semibold mb-0"><?php echo htmlspecialchars($userDetails['Email']); ?></p>
                        </div>
                        <div class="col-6">
                            <div class="info-label">Phone</div>
                            <p class="fw-semibold mb-0"><?php echo htmlspecialchars($userDetails['Phone']); ?></p>
                        </div>
                        <div class="col-6">
                            <div class="info-label">Gender</div>
                            <p class="fw-semibold mb-0"><?php echo htmlspecialchars($userDetails['Gender'] ?? 'Not specified'); ?></p>
                        </div>
                        <div class="col-6">
                            <div class="info-label">Date of Birth</div>
                            <p class="fw-semibold mb-0"><?php echo htmlspecialchars($userDetails['DOB'] ?? 'Not specified'); ?></p>
                        </div>
                        <div class="col-12">
                            <div class="info-label">Address</div>
                            <p class="fw-semibold mb-0"><?php echo htmlspecialchars($userDetails['Address']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-6" data-aos="fade-left">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-bolt me-2" style="color:var(--accent);"></i>Quick Actions</h5>
                    <div class="row g-3">
                        <div class="col-6">
                            <a href="post-product.php" class="text-decoration-none">
                                <div class="action-card p-3 text-center">
                                    <i class="fas fa-plus-circle fa-2x mb-2" style="color:var(--brand);"></i>
                                    <h6 class="fw-bold mb-0">Post Product</h6>
                                    <small class="text-muted">List new item</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="my-posts.php" class="text-decoration-none">
                                <div class="action-card p-3 text-center">
                                    <i class="fas fa-box fa-2x mb-2" style="color:var(--success);"></i>
                                    <h6 class="fw-bold mb-0">My Products</h6>
                                    <small class="text-muted">Manage listings</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="my-bids.php" class="text-decoration-none">
                                <div class="action-card p-3 text-center">
                                    <i class="fas fa-gavel fa-2x mb-2" style="color:var(--warning);"></i>
                                    <h6 class="fw-bold mb-0">My Bids</h6>
                                    <small class="text-muted">Track auctions</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="notifications.php" class="text-decoration-none">
                                <div class="action-card p-3 text-center">
                                    <i class="fas fa-bell fa-2x mb-2" style="color:var(--info);"></i>
                                    <h6 class="fw-bold mb-0">Notifications</h6>
                                    <small class="text-muted">View alerts</small>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
