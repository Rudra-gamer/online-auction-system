<?php
require_once '../config/config.php';
requireLogin();

$currentUser = getCurrentUser();
$notifications = Notification::getUserNotifications($currentUser['username']);
Notification::markAllAsRead($currentUser['username']);

$pageTitle = 'Notifications - ' . SITE_NAME;
$pageType = 'user';
$activeNav = 'notifications';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
                <div>
                    <h2 class="fw-bold mb-1"><i class="fas fa-bell me-2" style="color:var(--brand);"></i>Notifications</h2>
                    <p class="text-muted mb-0"><?php echo count($notifications); ?> notification(s)</p>
                </div>
                <a href="profile.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3"><i class="fas fa-arrow-left me-1"></i>Back</a>
            </div>

            <?php if (!empty($notifications)): ?>
                <?php foreach ($notifications as $index => $notif): ?>
                <div class="notification-item <?php echo isset($notif['IsRead']) && !$notif['IsRead'] ? 'unread' : ''; ?>" data-aos="fade-up" data-aos-delay="<?php echo $index * 50; ?>">
                    <div class="d-flex align-items-start gap-3">
                        <div class="icon-box flex-shrink-0" style="background:var(--brand-light);color:var(--brand);width:44px;height:44px;">
                            <?php
                            $icon = 'fa-bell';
                            $msg = strtolower($notif['Message'] ?? '');
                            if (strpos($msg, 'bid') !== false) $icon = 'fa-gavel';
                            elseif (strpos($msg, 'sold') !== false || strpos($msg, 'won') !== false) $icon = 'fa-trophy';
                            elseif (strpos($msg, 'pay') !== false) $icon = 'fa-credit-card';
                            elseif (strpos($msg, 'outbid') !== false) $icon = 'fa-exclamation-triangle';
                            ?>
                            <i class="fas <?php echo $icon; ?>"></i>
                        </div>
                        <div class="flex-grow-1">
                            <p class="mb-1"><?php echo htmlspecialchars($notif['Message']); ?></p>
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>
                                <?php echo isset($notif['CreatedAt']) ? timeAgo($notif['CreatedAt']) : 'Just now'; ?>
                            </small>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5" data-aos="zoom-in">
                    <i class="fas fa-bell-slash fa-4x mb-3" style="color:var(--text-muted);opacity:0.3;"></i>
                    <h4 class="fw-bold">No Notifications</h4>
                    <p class="text-muted">You're all caught up! Check back later for updates.</p>
                    <a href="../public/products.php" class="btn btn-primary rounded-pill px-4">Browse Auctions</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
