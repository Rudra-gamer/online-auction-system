<?php
/**
 * Admin Shared Header Component
 * Usage: Set $pageTitle, $activeAdminNav before including.
 */
if (!defined('APP_ACCESS')) {
    die('Direct access not permitted');
}

$pageTitle = $pageTitle ?? 'Admin Panel - ' . SITE_NAME;
$activeAdminNav = $activeAdminNav ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="../assets/css/style.css?v=<?php echo ASSET_VERSION; ?>" rel="stylesheet">
</head>
<body class="admin-body">

<!-- Admin Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-admin sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <i class="fas fa-shield-halved me-2"></i>Admin Panel
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav me-auto ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link <?php echo $activeAdminNav === 'dashboard' ? 'active' : ''; ?>" href="dashboard.php">
                        <i class="fas fa-chart-pie me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $activeAdminNav === 'users' ? 'active' : ''; ?>" href="manage-users.php">
                        <i class="fas fa-users me-1"></i>Users
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $activeAdminNav === 'products' ? 'active' : ''; ?>" href="manage-products.php">
                        <i class="fas fa-box-open me-1"></i>Products
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $activeAdminNav === 'notifications' ? 'active' : ''; ?>" href="manage-notifications.php">
                        <i class="fas fa-bell me-1"></i>Alerts
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $activeAdminNav === 'add-admin' ? 'active' : ''; ?>" href="add-admin.php">
                        <i class="fas fa-user-plus me-1"></i>Add Admin
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="../public/index.php" target="_blank" title="View Site">
                        <i class="fas fa-external-link-alt me-1"></i>View Site
                    </a>
                </li>
                <li class="nav-item ms-2">
                    <a class="btn btn-outline-light btn-sm" href="admin-logout.php">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
<?php $flash = getFlashMessage(); if ($flash): ?>
<div class="container-fluid px-4 mt-3">
    <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?> alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
        <?php echo htmlspecialchars($flash['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>
