<?php
require_once '../config/config.php';

$category = isset($_GET['category']) ? sanitize($_GET['category']) : null;

$allowedSorts = ['newest', 'price_asc', 'price_desc', 'ending_soon'];
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'newest';
if (!in_array($sort, $allowedSorts, true)) $sort = 'newest';
$sortLabels = ['newest' => 'Newest', 'price_asc' => 'Price: Low to High', 'price_desc' => 'Price: High to Low', 'ending_soon' => 'Ending Soon'];
$currentSortLabel = $sortLabels[$sort];

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = PRODUCTS_PER_PAGE;
$offset = ($page - 1) * $limit;

$products = Product::getActiveProducts($category, $limit, $offset, $sort);

if ($category) {
    $countResult = fetchOne("SELECT COUNT(*) as total FROM Product WHERE ProductStatus = 'No' AND CatagoryName = :category AND EndDate >= NOW()", [':category' => $category]);
} else {
    $countResult = fetchOne("SELECT COUNT(*) as total FROM Product WHERE ProductStatus = 'No' AND EndDate >= NOW()");
}
$totalProducts = $countResult['total'];
$totalPages = ceil($totalProducts / $limit);

$buildPageUrl = function ($targetPage) use ($category, $sort) {
    $params = ['page' => $targetPage];
    if ($category) $params['category'] = $category;
    if ($sort !== 'newest') $params['sort'] = $sort;
    return '?' . http_build_query($params);
};

$buildSortUrl = function ($sortValue) use ($category) {
    $params = [];
    if ($category) $params['category'] = $category;
    if ($sortValue !== 'newest') $params['sort'] = $sortValue;
    return 'products.php' . (!empty($params) ? '?' . http_build_query($params) : '');
};

$pageTitleText = $category ? htmlspecialchars($category) . ' Products' : 'All Auctions';
$pageTitle = $pageTitleText . ' - ' . SITE_NAME;
$pageType = 'public';
$activeNav = 'products';
include '../includes/header.php';
?>

<header class="page-header" data-aos="fade-down">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="fw-bold mb-0">
                    <?php if ($category): ?>
                        <i class="fas fa-<?php echo $category === 'Car' ? 'car' : ($category === 'Mobile' ? 'mobile-alt' : 'laptop'); ?> me-2" style="color: var(--brand);"></i>
                    <?php endif; ?>
                    <?php echo $pageTitleText; ?>
                </h1>
                <p class="text-muted mt-2 mb-0"><i class="fas fa-layer-group me-1"></i> Showing <?php echo count($products); ?> of <?php echo $totalProducts; ?> active listings</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <div class="dropdown d-inline-block">
                    <button class="btn btn-outline-secondary dropdown-toggle rounded-pill px-4" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-sort me-1"></i>Sort: <?php echo htmlspecialchars($currentSortLabel); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-modern">
                        <?php foreach ($sortLabels as $sortValue => $sortLabel): ?>
                        <li>
                            <a class="dropdown-item <?php echo $sort === $sortValue ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($buildSortUrl($sortValue)); ?>">
                                <?php echo htmlspecialchars($sortLabel); ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="pb-5">
    <div class="container">
        <?php if (!empty($products)): ?>
        <div class="row g-4">
            <?php foreach ($products as $index => $product):
                $daysLeft = daysRemaining($product['EndDate']);
                $auctionEndTs = strtotime($product['EndDate']);
                $auctionEndIso = $auctionEndTs ? gmdate('Y-m-d\TH:i:s\Z', $auctionEndTs) : '';
                $auctionEndDisplay = $auctionEndTs ? formatDate($product['EndDate'], 'F j, Y h:i:s A') . ' ' . DISPLAY_TIMEZONE_SHORT : 'N/A';
                $delay = ($index % 3) * 100;
            ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                <div class="product-card position-relative">
                    <div class="position-relative overflow-hidden">
                        <?php if ($product['Image']): ?>
                            <img src="../<?php echo htmlspecialchars($product['Image']); ?>" class="card-img-top product-image" alt="Product">
                        <?php else: ?>
                            <div class="card-img-top product-image d-flex align-items-center justify-content-center" style="background: var(--surface-dim);">
                                <i class="fas fa-image fa-3x" style="color: var(--text-muted);"></i>
                            </div>
                        <?php endif; ?>
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-danger rounded-pill shadow-sm auction-countdown"
                                  data-end="<?php echo htmlspecialchars($auctionEndIso); ?>"
                                  data-expired-text="Ended"
                                  title="Ends <?php echo htmlspecialchars($auctionEndDisplay); ?>">
                                <i class="far fa-clock me-1"></i><?php echo $daysLeft; ?>d left
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge badge-category rounded-pill px-3 py-2"><?php echo htmlspecialchars($product['CatagoryName']); ?></span>
                        </div>
                        <h5 class="fw-bold text-truncate mb-2"><?php echo htmlspecialchars($product['ProductName']); ?></h5>
                        <p class="text-muted small mb-3"><?php echo htmlspecialchars(substr($product['Description'], 0, 90)); ?>...</p>
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width:30px;height:30px;background:var(--brand-light);">
                                <i class="fas fa-user small" style="color:var(--brand);"></i>
                            </div>
                            <small class="text-muted">Seller: <strong><?php echo htmlspecialchars($product['SellerName']); ?></strong></small>
                        </div>
                        <hr class="opacity-10">
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <small class="text-muted d-block" style="font-size:0.75rem;text-transform:uppercase;">Current Bid</small>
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

        <?php if ($totalPages > 1): ?>
        <div class="mt-5" data-aos="fade-up">
            <nav>
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                    <li class="page-item"><a class="page-link" href="<?php echo htmlspecialchars($buildPageUrl($page - 1)); ?>"><i class="fas fa-chevron-left"></i></a></li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                        <a class="page-link" href="<?php echo htmlspecialchars($buildPageUrl($i)); ?>"><?php echo $i; ?></a>
                    </li>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                    <li class="page-item"><a class="page-link" href="<?php echo htmlspecialchars($buildPageUrl($page + 1)); ?>"><i class="fas fa-chevron-right"></i></a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <div class="text-center py-5" data-aos="zoom-in">
            <i class="fas fa-box-open fa-4x mb-3" style="color: var(--text-muted); opacity: 0.3;"></i>
            <h3 class="fw-bold">No Active Auctions</h3>
            <p class="text-muted mb-4">There are currently no products listed in this category.</p>
            <a href="index.php" class="btn btn-primary rounded-pill px-4"><i class="fas fa-arrow-left me-2"></i>Back to Home</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
