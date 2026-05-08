<?php
require_once '../config/config.php';
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete' && isset($_POST['id'])) {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('Invalid request token', 'danger');
    } elseif (Product::delete((int) $_POST['id'], null, true)) {
        setFlashMessage('Product deleted successfully', 'success');
    } else {
        setFlashMessage('Failed to delete product', 'danger');
    }
    redirect('manage-products.php');
}

$products = Product::getAll();
$pageTitle = 'Manage Products';
$activeNav = 'products';
include '../includes/admin_header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-right">
        <div>
            <h2 class="h3 mb-0 fw-bold">Product Inventory</h2>
            <p class="text-muted mb-0">Manage active auctions and sold items</p>
        </div>
        <span class="badge bg-light text-dark border fs-6"><?php echo count($products); ?> products</span>
    </div>

    <div class="card" data-aos="fade-up">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Product</th>
                            <th>Category</th>
                            <th>Seller</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>End Date</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($products as $p):
                        $statusClass = $p['ProductStatus'] === 'No' ? 'success' : 'secondary';
                        $statusText = $p['ProductStatus'] === 'No' ? 'Active' : 'Sold';
                    ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold"><?php echo htmlspecialchars($p['ProductName']); ?></div>
                                <small class="text-muted">ID: #<?php echo $p['ProductID']; ?></small>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($p['CatagoryName']); ?></span></td>
                            <td class="small"><i class="fas fa-user-circle text-muted me-1"></i><?php echo htmlspecialchars($p['UserName']); ?></td>
                            <td class="fw-bold"><?php echo formatCurrency($p['Price']); ?></td>
                            <td>
                                <span class="badge rounded-pill bg-<?php echo $statusClass; ?> bg-opacity-10 text-<?php echo $statusClass; ?> px-3"><?php echo $statusText; ?></span>
                            </td>
                            <td class="text-muted small"><?php echo formatDate($p['EndDate']); ?></td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="../public/product-details.php?id=<?php echo $p['ProductID']; ?>" target="_blank" class="btn btn-outline-info btn-sm rounded-pill" title="View"><i class="fas fa-external-link-alt"></i></a>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete this product?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo (int) $p['ProductID']; ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill ms-1" title="Delete"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($products)): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted"><i class="fas fa-box-open fa-3x mb-3 opacity-25"></i><p>No products found</p></td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>
