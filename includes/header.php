<?php
/**
 * Shared Header Component
 * Usage: Set $pageTitle, $pageType ('public'|'user'), $activeNav before including.
 */
if (!defined('APP_ACCESS')) {
    die('Direct access not permitted');
}

$pageTitle = $pageTitle ?? SITE_NAME;
$pageType = $pageType ?? 'public';
$activeNav = $activeNav ?? '';
$bodyClass = $bodyClass ?? '';
$currentUser = isLoggedIn() ? getCurrentUser() : null;
$unreadCount = $currentUser ? Notification::getUnreadCount($currentUser['username']) : 0;
// Base URL helper — works from both /public/ and /user/ subdirectories.
$basePublic = ($pageType === 'user' || $pageType === 'admin') ? '../public/' : '';
$baseUser   = ($pageType === 'public') ? '../user/' : '';
$baseAdmin  = ($pageType !== 'admin') ? '../admin/' : '';
$baseAssets = ($pageType === 'public') ? '../' : '../';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo SITE_NAME; ?> — Your trusted online bidding platform for great deals on amazing products.">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- AOS Animations -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- App Stylesheet -->
    <link href="<?php echo $baseAssets; ?>assets/css/style.css?v=<?php echo ASSET_VERSION; ?>" rel="stylesheet">
</head>
<body class="<?php echo htmlspecialchars($bodyClass); ?>">

<!-- ========== NAVBAR ========== -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo $basePublic; ?>index.php">
            <i class="fas fa-gavel me-2"></i><?php echo SITE_NAME; ?>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link <?php echo $activeNav === 'home' ? 'active' : ''; ?>" href="<?php echo $basePublic; ?>index.php">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo $activeNav === 'products' ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-th-large me-1"></i>Categories
                    </a>
                    <ul class="dropdown-menu dropdown-menu-modern">
                        <li><a class="dropdown-item" href="<?php echo $basePublic; ?>products.php"><i class="fas fa-border-all me-2 text-primary"></i>All Products</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?php echo $basePublic; ?>products.php?category=Car"><i class="fas fa-car me-2 text-danger"></i>Cars</a></li>
                        <li><a class="dropdown-item" href="<?php echo $basePublic; ?>products.php?category=Mobile"><i class="fas fa-mobile-alt me-2 text-success"></i>Mobiles</a></li>
                        <li><a class="dropdown-item" href="<?php echo $basePublic; ?>products.php?category=Computer"><i class="fas fa-laptop me-2 text-info"></i>Computers</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $activeNav === 'about' ? 'active' : ''; ?>" href="<?php echo $basePublic; ?>about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $activeNav === 'contact' ? 'active' : ''; ?>" href="<?php echo $basePublic; ?>contact.php">Contact</a>
                </li>
            </ul>

            <!-- Search -->
            <form class="d-flex me-lg-3 my-2 my-lg-0 nav-search-form" action="<?php echo $basePublic; ?>search.php" method="GET">
                <div class="input-group input-group-sm">
                    <input class="form-control border-0 bg-white bg-opacity-15 text-white" type="search" name="q" placeholder="Search auctions..." required>
                    <button class="btn btn-light btn-sm" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </form>

            <!-- User Menu -->
            <ul class="navbar-nav">
                <?php if ($currentUser): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?php echo $activeNav === 'profile' ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i><?php echo htmlspecialchars($currentUser['name']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-modern">
                            <li><a class="dropdown-item" href="<?php echo $baseUser; ?>profile.php"><i class="fas fa-id-badge me-2"></i>My Profile</a></li>
                            <li><a class="dropdown-item" href="<?php echo $baseUser; ?>post-product.php"><i class="fas fa-plus-circle me-2"></i>Post Product</a></li>
                            <li><a class="dropdown-item" href="<?php echo $baseUser; ?>my-posts.php"><i class="fas fa-box me-2"></i>My Products</a></li>
                            <li><a class="dropdown-item" href="<?php echo $baseUser; ?>my-bids.php"><i class="fas fa-gavel me-2"></i>My Bids</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo $baseUser; ?>change-password.php"><i class="fas fa-key me-2"></i>Change Password</a></li>
                            <li><a class="dropdown-item text-danger" href="<?php echo $baseUser; ?>logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative <?php echo $activeNav === 'notifications' ? 'active' : ''; ?>" href="<?php echo $baseUser; ?>notifications.php" title="Notifications">
                            <i class="fas fa-bell"></i>
                            <?php if ($unreadCount > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notification-badge">
                                    <?php echo $unreadCount > 9 ? '9+' : $unreadCount; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $activeNav === 'login' ? 'active' : ''; ?>" href="<?php echo $basePublic; ?>login.php">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-accent btn-sm fw-bold px-3" href="<?php echo $basePublic; ?>register.php">
                            <i class="fas fa-user-plus me-1"></i>Sign Up
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- ========== FLASH MESSAGES ========== -->
<?php $flash = getFlashMessage(); if ($flash): ?>
<div class="container mt-3">
    <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?> alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert" data-aos="fade-down">
        <i class="fas fa-<?php echo $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'danger' ? 'exclamation-circle' : 'info-circle'); ?> me-2"></i>
        <?php echo htmlspecialchars($flash['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>
