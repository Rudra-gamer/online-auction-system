<?php
require_once '../config/config.php';
requireLogin();

$currentUser = getCurrentUser();
$myBids = Product::getUserBids($currentUser['username']);
$paymentGatewayAvailable = isPaymentGatewayAvailable();

$pageTitle = 'My Bids - ' . SITE_NAME;
$pageType = 'user';
$activeNav = '';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
        <div>
            <h2 class="fw-bold mb-1"><i class="fas fa-gavel me-2" style="color:var(--brand);"></i>My Bids</h2>
            <p class="text-muted mb-0"><?php echo count($myBids); ?> bid(s)</p>
        </div>
        <a href="../public/products.php" class="btn btn-outline-primary rounded-pill px-4"><i class="fas fa-search me-1"></i>Browse Auctions</a>
    </div>

    <?php if (!empty($myBids)): ?>
    <div class="row g-4">
        <?php foreach ($myBids as $index => $bid):
            $status = $bid['bid_status'] ?? 'active';
            $statusConfig = [
                'active' => ['class' => 'bg-gradient-primary text-white', 'icon' => 'fa-clock', 'text' => 'Winning'],
                'outbid' => ['class' => 'bg-warning text-dark', 'icon' => 'fa-exclamation-triangle', 'text' => 'Outbid'],
                'won'    => ['class' => 'bg-gradient-success', 'icon' => 'fa-trophy', 'text' => 'Won - Pay Now'],
                'paid'   => ['class' => 'bg-gradient-info', 'icon' => 'fa-check-circle', 'text' => 'Paid'],
                'lost'   => ['class' => 'bg-secondary text-white', 'icon' => 'fa-times-circle', 'text' => 'Lost'],
            ];
            $statusInfo = $statusConfig[$status] ?? $statusConfig['active'];
            $auctionEndTs = strtotime($bid['EndDate']);
            $auctionEndIso = $auctionEndTs ? gmdate('Y-m-d\TH:i:s\Z', $auctionEndTs) : '';
        ?>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo ($index % 3) * 100; ?>">
            <div class="product-card h-100">
                <div class="position-relative overflow-hidden">
                    <?php if ($bid['Image']): ?>
                        <img src="../<?php echo htmlspecialchars($bid['Image']); ?>" class="card-img-top product-image" alt="Product">
                    <?php else: ?>
                        <div class="card-img-top product-image d-flex align-items-center justify-content-center" style="background:var(--surface-dim);">
                            <i class="fas fa-image fa-3x" style="color:var(--text-muted);"></i>
                        </div>
                    <?php endif; ?>
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge <?php echo $statusInfo['class']; ?> rounded-pill shadow-sm px-3 py-2">
                            <i class="fas <?php echo $statusInfo['icon']; ?> me-1"></i><?php echo $statusInfo['text']; ?>
                        </span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold text-truncate mb-2"><?php echo htmlspecialchars($bid['ProductName']); ?></h5>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <small class="text-muted">Your Max Bid</small>
                            <h5 class="fw-bold mb-0" style="color:var(--brand);"><?php echo formatCurrency($bid['MyBidAmount']); ?></h5>
                        </div>
                        <div class="text-end">
                            <small class="text-muted">Current Highest</small>
                            <h5 class="fw-bold mb-0 text-<?php echo ($status === 'outbid') ? 'danger' : 'dark'; ?>"><?php echo formatCurrency($bid['Price']); ?></h5>
                        </div>
                    </div>

                    <?php if ($status === 'active'): ?>
                    <div class="mb-3">
                        <span class="badge bg-danger rounded-pill auction-countdown small"
                              data-end="<?php echo htmlspecialchars($auctionEndIso); ?>" data-expired-text="Ended">
                            <i class="far fa-clock me-1"></i>Loading...
                        </span>
                    </div>
                    <?php elseif ($status === 'won'): ?>
                    <div class="alert alert-warning py-2 small mb-3">
                        <i class="fas fa-credit-card me-1"></i>You won this auction. Open the item to complete payment.
                    </div>
                    <?php elseif ($status === 'paid'): ?>
                    <div class="alert alert-success py-2 small mb-3">
                        <i class="fas fa-check-circle me-1"></i>Your payment is complete for this item.
                    </div>
                    <?php endif; ?>

                    <div class="d-flex gap-2 mt-auto">
                        <a href="../public/product-details.php?id=<?php echo $bid['ProductID']; ?>" class="btn btn-outline-primary btn-sm flex-grow-1 rounded-pill">
                            <i class="fas fa-eye me-1"></i>View
                        </a>
                        <?php if ($status === 'won' && $paymentGatewayAvailable && (($bid['PaymentStatus'] ?? 'Pending') !== 'Paid')): ?>
                        <a href="../public/product-details.php?id=<?php echo $bid['ProductID']; ?>" class="btn btn-accent btn-sm flex-grow-1 rounded-pill">
                            <i class="fas fa-credit-card me-1"></i>Pay Now
                        </a>
                        <?php elseif ($status === 'paid'): ?>
                        <a href="../public/product-details.php?id=<?php echo $bid['ProductID']; ?>" class="btn btn-success btn-sm flex-grow-1 rounded-pill">
                            <i class="fas fa-receipt me-1"></i>View Receipt
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-5" data-aos="zoom-in">
        <i class="fas fa-gavel fa-4x mb-3" style="color:var(--text-muted);opacity:0.3;"></i>
        <h3 class="fw-bold">No Bids Yet</h3>
        <p class="text-muted mb-4">Start exploring auctions and place your first bid!</p>
        <a href="../public/products.php" class="btn btn-primary rounded-pill px-4"><i class="fas fa-search me-2"></i>Browse Auctions</a>
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
