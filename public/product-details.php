<?php
require_once '../config/config.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = Product::getById($productId);

if (!$product) {
    setFlashMessage('Product not found', 'danger');
    redirect('index.php');
}

// Handle bidding
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_bid'])) {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        setFlashMessage('Please login to place a bid', 'warning');
        redirect('login.php');
    }

    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('Invalid request', 'danger');
        redirect($_SERVER['PHP_SELF'] . '?id=' . $productId);
    }

    $bidAmount = (float)$_POST['bid_amount'];
    $username = getCurrentUser()['username'];

    if ($product['UserName'] === $username) {
        setFlashMessage('You cannot bid on your own product', 'warning');
    } elseif ($bidAmount <= $product['Price']) {
        setFlashMessage('Your bid must be higher than the current price', 'warning');
    } elseif (isProductExpired($product['EndDate'])) {
        setFlashMessage('Bidding has ended for this product', 'danger');
    } else {
        if (Product::placeBid($productId, $username, $bidAmount)) {
            setFlashMessage('Bid placed successfully!', 'success');
        } else {
            setFlashMessage('Failed to place bid. Please try again.', 'danger');
        }
    }
    redirect($_SERVER['PHP_SELF'] . '?id=' . $productId);
}

$bidHistory = Product::getBidHistory($productId);
$daysLeft = daysRemaining($product['EndDate']);
$isExpired = isProductExpired($product['EndDate']);
$isOwner = isLoggedIn() && getCurrentUser()['username'] === $product['UserName'];
$isWinner = isLoggedIn() && getCurrentUser()['username'] === ($product['Buyer'] ?? '');
$paymentStatus = $product['PaymentStatus'] ?? 'Pending';
$paymentGatewayAvailable = isPaymentGatewayAvailable();
$endedWithoutBids = $isExpired && (($product['Buyer'] ?? 'Null') === 'Null') && $product['ProductStatus'] !== 'Yes';
$winnerNeedsPayment = $product['ProductStatus'] === 'Yes' && $isWinner && $paymentStatus !== 'Paid';
$winnerAlreadyPaid = $product['ProductStatus'] === 'Yes' && $isWinner && $paymentStatus === 'Paid';
$auctionEndTs = strtotime($product['EndDate']);
$auctionEndIso = $auctionEndTs ? gmdate('Y-m-d\TH:i:s\Z', $auctionEndTs) : '';
$auctionEndDisplay = $auctionEndTs ? formatDate($product['EndDate'], 'F j, Y h:i:s A') . ' ' . DISPLAY_TIMEZONE_SHORT : 'N/A';

$pageTitle = htmlspecialchars($product['ProductName']) . ' - ' . SITE_NAME;
$pageType = 'public';
$activeNav = 'products';
include '../includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Product Image -->
            <div class="col-lg-6 mb-4" data-aos="fade-right">
                <div class="card overflow-hidden" style="border-radius: var(--radius-xl) !important;">
                    <?php if ($product['Image']): ?>
                        <img src="../<?php echo htmlspecialchars($product['Image']); ?>"
                             class="img-fluid"
                             alt="<?php echo htmlspecialchars($product['ProductName']); ?>"
                             style="width:100%;height:500px;object-fit:cover;">
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center" style="height:500px;background:var(--surface-dim);">
                            <i class="fas fa-image fa-5x" style="color:var(--text-muted);opacity:0.3;"></i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="mb-3">
                    <span class="badge bg-primary fs-6 rounded-pill px-3 py-2"><?php echo htmlspecialchars($product['CatagoryName']); ?></span>
                    <?php if ($product['ProductStatus'] === 'Yes'): ?>
                        <span class="badge bg-danger fs-6 ms-2 rounded-pill px-3 py-2">SOLD</span>
                    <?php elseif ($isExpired): ?>
                        <span class="badge bg-warning text-dark fs-6 ms-2 rounded-pill px-3 py-2">EXPIRED</span>
                    <?php endif; ?>
                </div>

                <h1 class="fw-bold mb-3"><?php echo htmlspecialchars($product['ProductName']); ?></h1>

                <!-- Current Bid Card -->
                <div class="card mb-4" style="background: var(--surface-dim);">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <small class="text-muted d-block text-uppercase" style="font-size:0.75rem;">Current Highest Bid</small>
                                <h2 class="fw-bold mb-2" style="color:var(--brand);"><?php echo formatCurrency($product['Price']); ?></h2>
                                <small class="text-muted">Started at: <?php echo formatCurrency($product['InitialPrice']); ?></small>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <?php if (!$isExpired && $product['ProductStatus'] === 'No'): ?>
                                    <small class="text-muted d-block">Time Remaining</small>
                                    <h4 class="fw-bold mb-0">
                                        <i class="fas fa-clock" style="color:var(--warning);"></i>
                                        <span id="auctionCountdown" data-end="<?php echo htmlspecialchars($auctionEndIso); ?>" data-expired-text="Bidding Ended">
                                            <?php echo $daysLeft; ?> day<?php echo $daysLeft != 1 ? 's' : ''; ?>
                                        </span>
                                    </h4>
                                    <small class="text-muted d-block mt-1">Ends: <?php echo htmlspecialchars($auctionEndDisplay); ?></small>
                                <?php else: ?>
                                    <h4 class="fw-bold mb-0" style="color:var(--danger);">Bidding Ended</h4>
                                    <small class="text-muted d-block mt-1">Ended: <?php echo htmlspecialchars($auctionEndDisplay); ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bid Form -->
                <?php if (isLoggedIn() && !$isExpired && $product['ProductStatus'] === 'No' && !$isOwner): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3"><i class="fas fa-gavel me-2" style="color:var(--brand);"></i>Place Your Bid</h5>
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <div class="input-group input-group-lg mb-3">
                                <span class="input-group-text fw-bold"><?php echo getCurrencySymbol(); ?></span>
                                <input type="number" name="bid_amount" class="form-control" min="<?php echo $product['Price'] + 1; ?>" step="0.01" placeholder="Enter amount" required>
                                <button type="submit" name="place_bid" class="btn btn-primary px-4">
                                    <i class="fas fa-gavel me-2"></i>Place Bid
                                </button>
                            </div>
                            <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Minimum: <?php echo formatCurrency($product['Price'] + 1); ?></small>
                        </form>
                    </div>
                </div>
                <?php elseif ($winnerNeedsPayment): ?>
                <div class="card shadow-sm mb-4 border-warning">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                            <div>
                                <h5 class="fw-bold mb-2"><i class="fas fa-trophy me-2 text-warning"></i>You won this auction</h5>
                                <p class="mb-2 text-muted">Complete the payment to finish the purchase and confirm the order.</p>
                                <div class="small text-muted">
                                    <div><strong>Winning Bid:</strong> <?php echo formatCurrency($product['Price']); ?></div>
                                    <div><strong>Seller:</strong> <?php echo htmlspecialchars($product['SellerName']); ?></div>
                                    <div><strong>Status:</strong> Awaiting payment</div>
                                </div>
                            </div>
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Payment Pending</span>
                        </div>

                        <div class="mt-3 p-3 rounded-3" style="background:var(--surface-dim);">
                            <div class="fw-semibold mb-2">Next steps</div>
                            <div class="small text-muted">1. Review the winning amount and item details.</div>
                            <div class="small text-muted">2. Pay securely to confirm your purchase.</div>
                            <div class="small text-muted">3. Return here to see the payment confirmation.</div>
                        </div>

                        <div class="d-flex gap-2 flex-wrap mt-3">
                            <?php if ($paymentGatewayAvailable): ?>
                            <button
                                type="button"
                                class="btn btn-primary js-pay-now"
                                data-product-id="<?php echo (int) $product['ProductID']; ?>"
                                data-csrf-token="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                                <i class="fas fa-credit-card me-2"></i>Pay Now
                            </button>
                            <?php else: ?>
                            <button type="button" class="btn btn-secondary" disabled>
                                <i class="fas fa-ban me-2"></i>Payment Unavailable
                            </button>
                            <span class="small text-muted align-self-center">Payment gateway is not configured right now. Please contact support or the seller.</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php elseif ($winnerAlreadyPaid): ?>
                <div class="card shadow-sm mb-4 border-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                            <div>
                                <h5 class="fw-bold mb-2"><i class="fas fa-check-circle me-2 text-success"></i>Payment completed</h5>
                                <p class="mb-2 text-muted">Your winning bid has been paid successfully.</p>
                                <div class="small text-muted">
                                    <div><strong>Paid Amount:</strong> <?php echo formatCurrency($product['Price']); ?></div>
                                    <div><strong>Seller:</strong> <?php echo htmlspecialchars($product['SellerName']); ?></div>
                                    <div><strong>Status:</strong> Order confirmed</div>
                                </div>
                            </div>
                            <span class="badge bg-success rounded-pill px-3 py-2">Paid</span>
                        </div>
                    </div>
                </div>
                <?php elseif ($isOwner && $product['ProductStatus'] === 'Yes'): ?>
                <div class="card shadow-sm mb-4 border-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                            <div>
                                <h5 class="fw-bold mb-2"><i class="fas fa-handshake me-2 text-success"></i>Your auction has a winner</h5>
                                <p class="mb-2 text-muted">The auction ended with a winning bidder.</p>
                                <div class="small text-muted">
                                    <div><strong>Winner:</strong> <?php echo htmlspecialchars($product['Buyer']); ?></div>
                                    <div><strong>Winning Bid:</strong> <?php echo formatCurrency($product['Price']); ?></div>
                                    <div><strong>Payment:</strong> <?php echo $paymentStatus === 'Paid' ? 'Completed' : 'Awaiting buyer payment'; ?></div>
                                </div>
                            </div>
                            <span class="badge <?php echo $paymentStatus === 'Paid' ? 'bg-success' : 'bg-warning text-dark'; ?> rounded-pill px-3 py-2">
                                <?php echo $paymentStatus === 'Paid' ? 'Paid' : 'Awaiting Payment'; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php elseif ($endedWithoutBids): ?>
                <div class="alert alert-secondary">
                    <i class="fas fa-hourglass-end me-2"></i>This auction ended without any bids. The item expired and was not sold.
                </div>
                <?php elseif (!isLoggedIn() && !$isExpired && $product['ProductStatus'] === 'No'): ?>
                <div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i><a href="login.php" class="alert-link">Login</a> to place a bid</div>
                <?php elseif ($isOwner): ?>
                <div class="alert alert-info"><i class="fas fa-info-circle me-2"></i>This is your product listing</div>
                <?php elseif ($product['ProductStatus'] === 'Yes'): ?>
                <div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>This auction has ended and the item has been sold.</div>
                <?php else: ?>
                <div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>Bidding has ended for this product</div>
                <?php endif; ?>

                <!-- Product Details -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Product Details</h5>
                        <div class="mb-3">
                            <h6 class="fw-semibold">Description:</h6>
                            <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($product['Description'])); ?></p>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <small class="text-muted d-block">Seller</small>
                                <strong><?php echo htmlspecialchars($product['SellerName']); ?></strong>
                            </div>
                            <div class="col-6 mb-3">
                                <small class="text-muted d-block">Quantity</small>
                                <strong><?php echo $product['Quantity']; ?></strong>
                            </div>
                            <div class="col-6 mb-3">
                                <small class="text-muted d-block">Start Date</small>
                                <strong><?php echo formatDate($product['StartDate']); ?></strong>
                            </div>
                            <div class="col-6 mb-3">
                                <small class="text-muted d-block">End Date</small>
                                <strong><?php echo htmlspecialchars($auctionEndDisplay); ?></strong>
                            </div>
                            <?php if ($product['Buyer'] !== 'Null'): ?>
                            <div class="col-12">
                                <small class="text-muted d-block">Highest Bidder</small>
                                <strong><?php echo htmlspecialchars($product['Buyer']); ?></strong>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bid History -->
        <?php if (!empty($bidHistory)): ?>
        <div class="row mt-5" data-aos="fade-up">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="fw-bold mb-4"><i class="fas fa-history me-2" style="color:var(--brand);"></i>Bid History</h4>
                        <div class="timeline">
                            <?php foreach ($bidHistory as $bid): ?>
                            <div class="timeline-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?php echo htmlspecialchars($bid['BidderName']); ?></strong>
                                        <span class="text-muted">bid</span>
                                        <strong style="color:var(--brand);"><?php echo formatCurrency($bid['BidAmount']); ?></strong>
                                    </div>
                                    <small class="text-muted" title="<?php echo htmlspecialchars(formatDate($bid['BidDate'], 'M j, Y h:i:s A')); ?> <?php echo DISPLAY_TIMEZONE_SHORT; ?>">
                                        <?php echo timeAgo($bid['BidDate']); ?>
                                    </small>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>

<?php if ($winnerNeedsPayment && $paymentGatewayAvailable): ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var payButton = document.querySelector('.js-pay-now');
    if (!payButton) return;

    payButton.addEventListener('click', async function () {
        var originalHtml = payButton.innerHTML;
        payButton.disabled = true;
        payButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Preparing payment...';

        try {
            var createResponse = await fetch('create-payment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': payButton.dataset.csrfToken
                },
                body: JSON.stringify({
                    product_id: parseInt(payButton.dataset.productId, 10)
                })
            });

            var createData = await createResponse.json();
            if (!createResponse.ok || !createData.success) {
                throw new Error(createData.message || 'Unable to start payment');
            }

            var options = {
                key: createData.key_id,
                amount: createData.amount,
                currency: 'INR',
                name: <?php echo json_encode(SITE_NAME); ?>,
                description: createData.description,
                order_id: createData.order_id,
                handler: async function (response) {
                    try {
                        var verifyResponse = await fetch('verify-payment.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-Token': payButton.dataset.csrfToken
                            },
                            body: JSON.stringify({
                                product_id: parseInt(payButton.dataset.productId, 10),
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_signature: response.razorpay_signature
                            })
                        });

                        var verifyData = await verifyResponse.json();
                        if (!verifyResponse.ok || !verifyData.success) {
                            throw new Error(verifyData.message || 'Payment verification failed');
                        }

                        window.location.reload();
                    } catch (error) {
                        alert(error.message);
                        payButton.disabled = false;
                        payButton.innerHTML = originalHtml;
                    }
                },
                prefill: {
                    name: createData.user_name,
                    email: createData.user_email,
                    contact: createData.user_contact
                },
                theme: {
                    color: '#0d6efd'
                },
                modal: {
                    ondismiss: function () {
                        payButton.disabled = false;
                        payButton.innerHTML = originalHtml;
                    }
                }
            };

            var razorpay = new Razorpay(options);
            razorpay.open();
        } catch (error) {
            alert(error.message);
            payButton.disabled = false;
            payButton.innerHTML = originalHtml;
        }
    });
});
</script>
<?php endif; ?>
