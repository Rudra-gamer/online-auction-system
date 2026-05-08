<?php
require_once '../config/config.php';
requireLogin();

$currentUser = getCurrentUser();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request';
    } else {
        $productName = sanitize($_POST['product_name']);
        $category = sanitize($_POST['category']);
        $initialPrice = floatval($_POST['initial_price']);
        $description = sanitize($_POST['description']);
        $quantity = intval($_POST['quantity']);
        $startDateInput = trim((string) ($_POST['start_date'] ?? ''));
        $endDateInput = trim((string) ($_POST['end_date'] ?? ''));
        $startDateTs = strtotime($startDateInput);
        $endDateTs = strtotime($endDateInput);
        $startDate = $startDateTs ? date('Y-m-d H:i:s', $startDateTs) : '';
        $endDate = $endDateTs ? date('Y-m-d H:i:s', $endDateTs) : '';

        if (empty($productName) || empty($category) || $initialPrice <= 0 || empty($description)) {
            $error = 'All required fields must be filled';
        } elseif ($startDateTs === false || $endDateTs === false) {
            $error = 'Please provide valid start and end date-time values';
        } elseif ($endDateTs <= $startDateTs) {
            $error = 'End date-time must be after start date-time';
        } else {
            $imagePath = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $imagePath = uploadFile($_FILES['image'], PRODUCT_UPLOAD_PATH);
                if (!$imagePath) $error = 'Failed to upload image';
            }

            if (empty($error)) {
                $data = [
                    'product_name' => $productName, 'category' => $category,
                    'username' => $currentUser['username'], 'initial_price' => $initialPrice,
                    'description' => $description, 'quantity' => $quantity,
                    'start_date' => $startDate, 'end_date' => $endDate, 'image' => $imagePath
                ];

                if (Product::create($data)) {
                    setFlashMessage('Product posted successfully!', 'success');
                    redirect('my-posts.php');
                } else {
                    $error = 'Failed to post product';
                }
            }
        }
    }
}

$pageTitle = 'Post Product - ' . SITE_NAME;
$pageType = 'user';
$activeNav = '';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card" data-aos="fade-up">
                <div class="card-header-custom p-4">
                    <h4 class="mb-0 text-white"><i class="fas fa-plus-circle me-2"></i>Post New Product</h4>
                    <p class="mb-0 mt-1 small text-white-50">List your item for auction</p>
                </div>
                <div class="card-body p-4 p-md-5">

                    <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color:var(--brand);"><i class="fas fa-box me-2"></i>Product Details</h6>

                        <div class="mb-3">
                            <label class="form-label">Product Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                <input type="text" name="product_name" class="form-control" placeholder="e.g. iPhone 15 Pro Max"
                                       value="<?php echo isset($_POST['product_name']) ? htmlspecialchars($_POST['product_name']) : ''; ?>" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-folder"></i></span>
                                    <select name="category" class="form-select" required>
                                        <option value="" disabled selected>Select Category</option>
                                        <option value="Car" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Car') ? 'selected' : ''; ?>>Car</option>
                                        <option value="Mobile" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Mobile') ? 'selected' : ''; ?>>Mobile</option>
                                        <option value="Computer" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Computer') ? 'selected' : ''; ?>>Computer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                                    <input type="number" name="quantity" class="form-control" min="1"
                                           value="<?php echo isset($_POST['quantity']) ? htmlspecialchars($_POST['quantity']) : '1'; ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Starting Bid Price (<?php echo getCurrencySymbol(); ?>) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-rupee-sign"></i></span>
                                <input type="number" name="initial_price" class="form-control" min="1" step="0.01" placeholder="e.g., 100, 500.50, 1000"
                                       value="<?php echo isset($_POST['initial_price']) ? htmlspecialchars($_POST['initial_price']) : ''; ?>" required>
                            </div>
                            <small class="text-muted d-block mt-2"><i class="fas fa-info-circle me-1"></i>This is the starting bid. Buyers will bid amounts higher than this.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Describe your product in detail..." required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                        </div>

                        <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color:var(--brand);"><i class="fas fa-calendar me-2"></i>Auction Schedule</h6>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Start Date & Time <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-play-circle"></i></span>
                                    <input type="datetime-local" name="start_date" id="startDateInput" class="form-control"
                                           value="<?php echo isset($_POST['start_date']) ? htmlspecialchars($_POST['start_date']) : ''; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">End Date & Time <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-stop-circle"></i></span>
                                    <input type="datetime-local" name="end_date" id="endDateInput" class="form-control"
                                           value="<?php echo isset($_POST['end_date']) ? htmlspecialchars($_POST['end_date']) : ''; ?>" required>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color:var(--brand);"><i class="fas fa-image me-2"></i>Product Image</h6>

                        <div class="mb-4">
                            <div class="upload-area" onclick="document.getElementById('imageInput').click();">
                                <i class="fas fa-cloud-upload-alt fa-3x mb-2" style="color:var(--text-muted);"></i>
                                <p class="mb-0 fw-semibold">Click to upload product image</p>
                                <small class="text-muted">Allowed: JPG, PNG, GIF, WEBP (Max 5MB)</small>
                            </div>
                            <input type="file" name="image" class="form-control d-none" accept="image/*" id="imageInput">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="fas fa-rocket me-2"></i>Post Product for Auction
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
