<?php
require_once '../config/config.php';
requireLogin();

if (!isset($_GET['id'])) {
    redirect('../public/products.php');
}

$productId = intval($_GET['id']);
$product = Product::getById($productId);

if (!$product || $product['ProductStatus'] === 'Yes') {
    setFlashMessage('Product not available', 'danger');
    redirect('../public/products.php');
}

$currentUser = getCurrentUser();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request';
    } else {
        $bidAmount = floatval($_POST['bid_amount']);
        if ($bidAmount <= $product['Price']) {
            $error = 'Bid must be higher than current price';
        } else {
            $bidResult = Product::placeBid($productId, $currentUser['username'], $bidAmount);
            if ($bidResult === true) {
                setFlashMessage('Bid placed successfully!', 'success');
                redirect('../public/product-details.php?id=' . $productId);
            } else {
                $error = is_string($bidResult) ? $bidResult : 'Failed to place bid';
            }
        }
    }
}

$pageTitle = 'Place Bid - ' . SITE_NAME;
$pageType = 'user';
$activeNav = '';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-xl-4">
            <div class="auth-card" data-aos="fade-up">
                <div class="auth-header">
                    <div class="mb-2"><i class="fas fa-gavel fa-2x"></i></div>
                    <h3 class="fw-bold mb-1">Place Your Bid</h3>
                    <p class="mb-0 small text-white-50"><?php echo htmlspecialchars($product['ProductName']); ?></p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <small class="text-muted d-block text-uppercase" style="font-size:0.75rem;">Current Price</small>
                        <h2 class="fw-bold" style="color:var(--brand);"><?php echo formatCurrency($product['Price']); ?></h2>
                    </div>

                    <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <div class="mb-4">
                            <label class="form-label">Your Bid Amount (<?php echo getCurrencySymbol(); ?>)</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text"><i class="fas fa-rupee-sign"></i></span>
                                <input type="number" name="bid_amount" class="form-control" min="<?php echo $product['Price'] + 1; ?>" step="0.01" placeholder="Enter amount" required>
                            </div>
                            <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Minimum: <?php echo formatCurrency($product['Price'] + 1); ?></small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold"><i class="fas fa-gavel me-2"></i>Place Bid</button>
                        <a href="../public/product-details.php?id=<?php echo $productId; ?>" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
