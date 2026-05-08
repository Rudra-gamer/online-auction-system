<?php
require_once '../config/config.php';
requireAdminLogin();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $adminName = sanitize($_POST['admin_name']);
        $adminEmail = sanitize($_POST['admin_email']);
        $adminPassword = $_POST['admin_password'];
        $adminRole = sanitize($_POST['admin_role']);

        if (empty($adminName) || empty($adminEmail) || empty($adminPassword)) {
            $error = 'All fields required';
        } elseif (!isValidEmail($adminEmail)) {
            $error = 'Please enter a valid email address';
        } elseif (strlen($adminPassword) < 8) {
            $error = 'Password must be at least 8 characters';
        } else {
            $exists = fetchOne(
                "SELECT AdminID FROM Admin WHERE AdminName = :name OR AdminEmail = :email LIMIT 1",
                [':name' => $adminName, ':email' => $adminEmail]
            );

            if ($exists) {
                $error = 'Admin name or email is already in use';
            } else {
                $hashedPassword = hashPassword($adminPassword);
                $sql = "INSERT INTO Admin (AdminName, AdminPassword, AdminEmail, AdminRole) VALUES (:name, :password, :email, :role)";
                if (executeQuery($sql, [':name' => $adminName, ':password' => $hashedPassword, ':email' => $adminEmail, ':role' => $adminRole])) {
                    setFlashMessage('Admin added successfully', 'success');
                    redirect('dashboard.php');
                } else {
                    $error = 'Failed to add admin';
                }
            }
        }
    } else {
        $error = 'Invalid request token';
    }
}

$pageTitle = 'Add Admin';
$activeNav = 'add-admin';
include '../includes/admin_header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card" data-aos="fade-up">
                <div class="card-header-custom p-4 text-center" style="background:linear-gradient(135deg,#4e73df,#224abe);color:white;">
                    <i class="fas fa-user-shield fa-2x mb-2"></i>
                    <h4 class="fw-bold mb-0">Create New Admin</h4>
                    <p class="mb-0 small text-white-50">Grant system access to new staff</p>
                </div>
                <div class="card-body p-4 p-md-5">

                    <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase text-secondary">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="admin_name" class="form-control" placeholder="Enter username" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase text-secondary">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="admin_email" class="form-control" placeholder="admin@example.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase text-secondary">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="admin_password" class="form-control" placeholder="Min 8 characters" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase text-secondary">Role</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                <select name="admin_role" class="form-select" required>
                                    <option value="" disabled selected>Select Access Level</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Moderator">Moderator</option>
                                    <option value="SuperAdmin">SuperAdmin</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="fas fa-plus-circle me-2"></i>Create Account</button>
                        <a href="dashboard.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>
