<?php
require_once '../config/config.php';
requireLogin();

$currentUser = getCurrentUser();
$myProducts = Product::getUserProducts($currentUser['username']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_product'])) {
    if (verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $productId = (int)$_POST['product_id'];
        if (Product::delete($productId, $currentUser['username'])) {
            setFlashMessage('Product deleted successfully', 'success');
        } else {
            setFlashMessage('Failed to delete product', 'danger');
        }
        redirect('my-posts.php');
    }
}

$pageTitle = 'My Products - ' . SITE_NAME;
$pageType = 'user';
$activeNav = '';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
        <div>
            <h2 class="fw-bold mb-1"><i class="fas fa-box me-2" style="color:var(--brand);"></i>My Products</h2>
            <p class="text-muted mb-0"><?php echo count($myProducts); ?> listing(s)</p>
        </div>
        <a href="post-product.php" class="btn btn-primary rounded-pill px-4"><i class="fas fa-plus me-2"></i>Post New</a>
    </div>

    <?php if (!empty($myProducts)): ?>
    <div class="row g-4">
        <?php foreach ($myProducts as $index => $product):
            $isActive = $product['ProductStatus'] === 'No' && !isProductExpired($product['EndDate']);
            $isSold = $product['ProductStatus'] === 'Yes';
            $endedWithoutBids = !$isActive && !$isSold && (($product['Buyer'] ?? 'Null') === 'Null');
            $isAwaitingPayment = $isSold && (($product['PaymentStatus'] ?? 'Pending') !== 'Paid');
            $statusClass = $isSold
                ? (($product['PaymentStatus'] ?? 'Pending') === 'Paid' ? 'bg-gradient-success' : 'bg-warning text-dark')
                : ($isActive ? 'bg-gradient-primary' : 'bg-secondary');
            $statusText = $isSold
                ? (($product['PaymentStatus'] ?? 'Pending') === 'Paid' ? 'Sold' : 'Awaiting Payment')
                : ($isActive ? 'Active' : 'Expired');
        ?>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo ($index % 3) * 100; ?>">
            <div class="product-card position-relative h-100">
                <div class="position-relative overflow-hidden">
                    <?php if ($product['Image']): ?>
                        <img src="../<?php echo htmlspecialchars($product['Image']); ?>" class="card-img-top product-image" alt="Product">
                    <?php else: ?>
                        <div class="card-img-top product-image d-flex align-items-center justify-content-center" style="background:var(--surface-dim);">
                            <i class="fas fa-image fa-3x" style="color:var(--text-muted);"></i>
                        </div>
                    <?php endif; ?>
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge <?php echo $statusClass; ?> rounded-pill shadow-sm px-3 py-2"><?php echo $statusText; ?></span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <span class="badge badge-category rounded-pill px-3 py-2 mb-2"><?php echo htmlspecialchars($product['CatagoryName']); ?></span>
                    <h5 class="fw-bold text-truncate mb-2"><?php echo htmlspecialchars($product['ProductName']); ?></h5>
                    <div class="mb-3">
                        <small class="text-muted d-block">Current Highest Bid</small>
                        <h4 class="fw-bold mb-0" style="color:var(--brand);"><?php echo formatCurrency($product['Price']); ?></h4>
                        <small class="text-muted">Started at: <?php echo formatCurrency($product['InitialPrice']); ?></small>
                    </div>
                    <?php if ($endedWithoutBids): ?>
                    <div class="alert alert-secondary py-2 small mb-3">
                        <i class="fas fa-hourglass-end me-1"></i>This auction expired without any bids.
                    </div>
                    <?php elseif ($isAwaitingPayment): ?>
                    <div class="alert alert-warning py-2 small mb-3">
                        <i class="fas fa-user-clock me-1"></i>Winner: <?php echo htmlspecialchars($product['Buyer']); ?>. Payment is still pending.
                    </div>
                    <?php elseif ($isSold): ?>
                    <div class="alert alert-success py-2 small mb-3">
                        <i class="fas fa-check-circle me-1"></i>Winner: <?php echo htmlspecialchars($product['Buyer']); ?>. Payment completed.
                    </div>
                    <?php endif; ?>
                    <div class="d-flex gap-2">
                        <a href="../public/product-details.php?id=<?php echo $product['ProductID']; ?>" class="btn btn-outline-primary btn-sm flex-grow-1 rounded-pill">
                            <i class="fas fa-eye me-1"></i>View
                        </a>
                        <?php if (!$isSold): ?>
                        <form method="POST" class="d-inline" onsubmit="return confirm('Delete this product?');">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <input type="hidden" name="product_id" value="<?php echo $product['ProductID']; ?>">
                            <button type="submit" name="delete_product" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-5" data-aos="zoom-in">
        <i class="fas fa-box-open fa-4x mb-3" style="color:var(--text-muted);opacity:0.3;"></i>
        <h3 class="fw-bold">No Products Yet</h3>
        <p class="text-muted mb-4">Start selling by posting your first product.</p>
        <a href="post-product.php" class="btn btn-primary rounded-pill px-4"><i class="fas fa-plus me-2"></i>Post Product</a>
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
