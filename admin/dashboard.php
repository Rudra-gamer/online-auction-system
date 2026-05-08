<?php
require_once '../config/config.php';
requireAdminLogin();

$totalUsers = fetchOne("SELECT COUNT(*) as count FROM User WHERE Status = 'Active'")['count'];
$totalProducts = fetchOne("SELECT COUNT(*) as count FROM Product")['count'];
$activeProducts = fetchOne("SELECT COUNT(*) as count FROM Product WHERE ProductStatus = 'No'")['count'];
$soldProducts = fetchOne("SELECT COUNT(*) as count FROM Product WHERE ProductStatus = 'Yes'")['count'];
$recentProducts = fetchAll("SELECT * FROM Product ORDER BY PostedDate DESC LIMIT 5");
$recentUsers = fetchAll("SELECT * FROM User ORDER BY RegistrationDate DESC LIMIT 5");

$pageTitle = 'Admin Dashboard';
$activeNav = 'dashboard';
include '../includes/admin_header.php';
?>

<div class="container-fluid py-4">
    <!-- Stats -->
    <div class="row g-4 mb-5" data-aos="fade-up">
        <div class="col-6 col-lg-3">
            <div class="stat-card bg-gradient-primary p-4 rounded-4">
                <small class="text-white-50">Total Users</small>
                <h3 class="fw-bold mb-0"><?php echo $totalUsers; ?></h3>
                <span class="stat-icon"><i class="fas fa-users"></i></span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card bg-gradient-success p-4 rounded-4">
                <small class="text-white-50">Products</small>
                <h3 class="fw-bold mb-0"><?php echo $totalProducts; ?></h3>
                <span class="stat-icon"><i class="fas fa-box"></i></span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card bg-gradient-warning p-4 rounded-4">
                <small class="text-white-50">Active</small>
                <h3 class="fw-bold mb-0"><?php echo $activeProducts; ?></h3>
                <span class="stat-icon"><i class="fas fa-clock"></i></span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card bg-gradient-info p-4 rounded-4">
                <small class="text-white-50">Sold</small>
                <h3 class="fw-bold mb-0"><?php echo $soldProducts; ?></h3>
                <span class="stat-icon"><i class="fas fa-check-circle"></i></span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Products -->
        <div class="col-lg-7" data-aos="fade-up">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center bg-white py-3 px-4">
                    <h6 class="m-0 fw-bold"><i class="fas fa-box me-2 text-primary"></i>Recent Products</h6>
                    <a href="manage-products.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Product</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($recentProducts as $p): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-semibold"><?php echo htmlspecialchars($p['ProductName']); ?></div>
                                        <small class="text-muted">by <?php echo htmlspecialchars($p['UserName']); ?></small>
                                    </td>
                                    <td class="fw-bold"><?php echo formatCurrency($p['Price']); ?></td>
                                    <td>
                                        <?php if ($p['ProductStatus'] === 'No'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3">Sold</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted small"><?php echo formatDate($p['PostedDate']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentProducts)): ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted">No products yet</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Users -->
        <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center bg-white py-3 px-4">
                    <h6 class="m-0 fw-bold"><i class="fas fa-users me-2 text-primary"></i>Recent Users</h6>
                    <a href="manage-users.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">User</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($recentUsers as $u):
                                $initial = strtoupper(substr($u['Name'], 0, 1));
                            ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar shadow-sm me-2" style="width:32px;height:32px;font-size:0.75rem;"><?php echo $initial; ?></div>
                                            <div>
                                                <div class="fw-semibold small"><?php echo htmlspecialchars($u['Name']); ?></div>
                                                <small class="text-muted">@<?php echo htmlspecialchars($u['UserName']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $u['Status'] === 'Active' ? 'success' : 'danger'; ?> bg-opacity-10 text-<?php echo $u['Status'] === 'Active' ? 'success' : 'danger'; ?> rounded-pill px-2"><?php echo $u['Status']; ?></span>
                                    </td>
                                    <td class="text-muted small"><?php echo formatDate($u['RegistrationDate']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentUsers)): ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">No users yet</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mt-3" data-aos="fade-up" data-aos-delay="200">
        <div class="col-md-4">
            <a href="generate-report.php" class="text-decoration-none">
                <div class="card p-4 text-center h-100">
                    <i class="fas fa-file-csv fa-2x mb-2 text-success"></i>
                    <h6 class="fw-bold mb-1">Generate Report</h6>
                    <small class="text-muted">Download CSV data export</small>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="add-admin.php" class="text-decoration-none">
                <div class="card p-4 text-center h-100">
                    <i class="fas fa-user-shield fa-2x mb-2 text-primary"></i>
                    <h6 class="fw-bold mb-1">Add Admin</h6>
                    <small class="text-muted">Create new admin account</small>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="manage-notifications.php" class="text-decoration-none">
                <div class="card p-4 text-center h-100">
                    <i class="fas fa-bell fa-2x mb-2 text-warning"></i>
                    <h6 class="fw-bold mb-1">Notifications</h6>
                    <small class="text-muted">Send alerts to users</small>
                </div>
            </a>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>
