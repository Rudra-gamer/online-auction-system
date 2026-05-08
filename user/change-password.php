<?php
require_once '../config/config.php';
requireLogin();
$currentUser = getCurrentUser();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request';
    } else {
        $oldPassword = $_POST['old_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];

        if (empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {
            $error = 'All fields are required';
        } elseif ($newPassword !== $confirmPassword) {
            $error = 'New passwords do not match';
        } elseif (strlen($newPassword) < 6) {
            $error = 'Password must be at least 6 characters';
        } else {
            if (User::changePassword($currentUser['username'], $oldPassword, $newPassword)) {
                setFlashMessage('Password changed successfully!', 'success');
                redirect('profile.php');
            } else {
                $error = 'Incorrect current password';
            }
        }
    }
}

$pageTitle = 'Change Password - ' . SITE_NAME;
$pageType = 'user';
$activeNav = 'profile';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-xl-4">
            <div class="auth-card" data-aos="fade-up">
                <div class="auth-header">
                    <div class="mb-2"><i class="fas fa-key fa-2x"></i></div>
                    <h3 class="fw-bold mb-1">Change Password</h3>
                    <p class="mb-0 small text-white-50">Update your account security</p>
                </div>
                <div class="card-body p-4 p-md-5">

                    <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <div class="mb-4">
                            <label class="form-label">Current Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="old_password" class="form-control" placeholder="Enter current password" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">New Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-shield-halved"></i></span>
                                <input type="password" name="new_password" class="form-control" placeholder="Min 6 characters" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Confirm New Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-check-double"></i></span>
                                <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter new password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold"><i class="fas fa-key me-2"></i>Change Password</button>
                        <a href="profile.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
