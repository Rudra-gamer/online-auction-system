<?php
require_once '../config/config.php';

if (!isset($_SESSION['verified_otp']) || !isset($_SESSION['reset_email'])) {
    redirect('forgot-password.php');
}

$email = $_SESSION['reset_email'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please refresh and try again.';
    } else {
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match';
        } else {
            if (User::resetPassword($email, $password)) {
                unset($_SESSION['verified_otp']);
                unset($_SESSION['reset_email']);

                $db = getDB();
                $stmt = $db->prepare("DELETE FROM password_resets WHERE email = :email");
                $stmt->execute([':email' => $email]);

                setFlashMessage('Password reset successfully! You can now login.', 'success');
                redirect('login.php');
            } else {
                $error = 'Failed to reset password. Please try again.';
            }
        }
    }
}

$pageTitle = 'Reset Password - ' . SITE_NAME;
$pageType = 'public';
$activeNav = '';
$footerType = 'minimal';
include '../includes/header.php';
?>

<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-xl-4">
                <div class="auth-card" data-aos="fade-up">
                    <div class="auth-header">
                        <div class="mb-2"><i class="fas fa-key fa-2x"></i></div>
                        <h3 class="fw-bold mb-1">Set New Password</h3>
                        <p class="mb-0 small text-white-50">Create a strong password</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <?php if ($error): ?>
                        <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-shield-halved"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-check-double"></i></span>
                                    <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold"><i class="fas fa-key me-2"></i>Reset Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
