<?php
require_once '../config/config.php';

if (isLoggedIn()) {
    redirect('../user/profile.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please refresh and try again.';
    } else {
        $username = sanitize($_POST['username']);
        $password = $_POST['password'];

        if (empty($username) || empty($password)) {
            $error = 'Please enter both username and password.';
        } else {
            $result = User::login($username, $password);
            if ($result) {
                $redirect = $_SESSION['redirect_after_login'] ?? '../user/profile.php';
                unset($_SESSION['redirect_after_login']);
                redirect($redirect);
            } else {
                $error = 'Invalid username or password';
            }
        }
    }
}

$pageTitle = 'Login - ' . SITE_NAME;
$pageType = 'public';
$activeNav = 'login';
$minimalFooter = true;
include '../includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-xl-4">

            <div class="auth-card" data-aos="fade-up" data-aos-duration="800">
                <div class="auth-header">
                    <div class="mb-2"><i class="fas fa-sign-in-alt fa-2x"></i></div>
                    <h3 class="fw-bold mb-1">Welcome Back</h3>
                    <p class="mb-0 small text-white-50">Sign in to your account</p>
                </div>

                <div class="card-body p-4 p-md-5">

                    <?php if ($error): ?>
                    <div class="alert alert-danger rounded-3" data-aos="shake">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <div class="mb-4">
                            <label class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="username" class="form-control" placeholder="Enter username"
                                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember">
                                <label class="form-check-label small" for="remember">Remember me</label>
                            </div>
                            <a href="forgot-password.php" class="small text-decoration-none">Forgot Password?</a>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="fas fa-sign-in-alt me-2"></i>Sign In
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="mb-1 small text-muted">Don't have an account?</p>
                        <a href="register.php" class="fw-bold text-decoration-none">Create Account <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>

                    <div class="text-center mt-3">
                        <a href="../admin/admin-login.php" class="small text-muted text-decoration-none">
                            <i class="fas fa-shield-halved me-1"></i>Admin Login
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
