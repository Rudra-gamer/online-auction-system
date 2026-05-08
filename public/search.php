<?php
require_once '../config/config.php';

$searchQuery = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$results = [];
if (!empty($searchQuery)) {
    $results = Product::search($searchQuery);
}

$pageTitle = 'Search Results - ' . SITE_NAME;
$pageType = 'public';
$activeNav = '';
include '../includes/header.php';
?>

<header class="page-header" data-aos="fade-down">
    <div class="container">
        <h1 class="fw-bold mb-2"><i class="fas fa-search me-2" style="color:var(--brand);"></i>Search Results</h1>
        <p class="text-muted mb-0">
            <?php if (!empty($searchQuery)): ?>
                Found <strong><?php echo count($results); ?></strong> result(s) for "<strong><?php echo htmlspecialchars($searchQuery); ?></strong>"
            <?php else: ?>
                Enter a search term to find products
            <?php endif; ?>
        </p>
    </div>
</header>

<section class="pb-5">
    <div class="container">
        <!-- Search Form -->
        <div class="row justify-content-center mb-5" data-aos="fade-up">
            <div class="col-lg-6">
                <form action="search.php" method="GET">
                    <div class="input-group input-group-lg">
                        <input class="form-control" type="search" name="q" placeholder="Search for products..." value="<?php echo htmlspecialchars($searchQuery); ?>" required>
                        <button class="btn btn-primary px-4" type="submit"><i class="fas fa-search me-2"></i>Search</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if (!empty($results)): ?>
        <div class="row g-4">
            <?php foreach ($results as $index => $product):
                $delay = ($index % 3) * 100;
            ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                <div class="product-card">
                    <div class="position-relative overflow-hidden">
                        <?php if ($product['Image']): ?>
                            <img src="../<?php echo htmlspecialchars($product['Image']); ?>" class="card-img-top product-image" alt="Product">
                        <?php else: ?>
                            <div class="card-img-top product-image d-flex align-items-center justify-content-center" style="background:var(--surface-dim);">
                                <i class="fas fa-image fa-3x" style="color:var(--text-muted);"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-4">
                        <span class="badge badge-category rounded-pill px-3 py-2 mb-2"><?php echo htmlspecialchars($product['CatagoryName']); ?></span>
                        <h5 class="fw-bold text-truncate mb-2"><?php echo htmlspecialchars($product['ProductName']); ?></h5>
                        <h4 class="fw-bold mb-3" style="color:var(--brand);"><?php echo formatCurrency($product['Price']); ?></h4>
                        <a href="product-details.php?id=<?php echo $product['ProductID']; ?>" class="btn btn-primary w-100 rounded-pill">
                            View Details <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php elseif (!empty($searchQuery)): ?>
        <div class="text-center py-5" data-aos="zoom-in">
            <i class="fas fa-search fa-4x mb-3" style="color:var(--text-muted);opacity:0.3;"></i>
            <h3 class="fw-bold">No Results Found</h3>
            <p class="text-muted mb-4">Try different keywords or browse all products.</p>
            <a href="products.php" class="btn btn-primary rounded-pill px-4"><i class="fas fa-th-large me-2"></i>Browse All</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
