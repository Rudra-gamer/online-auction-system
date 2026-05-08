<?php
require_once '../config/config.php';

if (isLoggedIn()) { redirect('../user/profile.php'); }

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please refresh and try again.';
    } else {
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

        if (!isValidEmail($email)) {
            $error = 'Please enter a valid email address';
        } else {
            $user = User::getByEmail($email);

            if ($user) {
                $otp = (string) random_int(100000, 999999);
                try {
                    $db = getDB();
                    $stmt = $db->prepare("DELETE FROM password_resets WHERE email = :email");
                    $stmt->execute([':email' => $email]);

                    $stmt = $db->prepare("INSERT INTO password_resets (email, token, expiry) VALUES (:email, :token, DATE_ADD(NOW(), INTERVAL 15 MINUTE))");
                    $stmt->execute([':email' => $email, ':token' => $otp]);

                    $subject = 'Password Reset OTP - ' . SITE_NAME;
                    $html = "<html><body><div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;padding:20px;border:1px solid #e0e0e0;border-radius:10px;'>
                        <h2 style='color:#0d6efd;text-align:center;'>Password Reset</h2>
                        <p>Hello " . htmlspecialchars($user['Name']) . ",</p>
                        <p>Use the code below to verify your identity:</p>
                        <div style='text-align:center;margin:30px 0;'><span style='font-size:32px;font-weight:bold;letter-spacing:5px;color:#333;background:#f8f9fa;padding:10px 20px;border-radius:5px;'>" . $otp . "</span></div>
                        <p>This code expires in 15 minutes.</p>
                        <hr style='border:0;border-top:1px solid #eee;margin:20px 0;'>
                        <p style='font-size:12px;color:#999;text-align:center;'>&copy; " . date('Y') . " " . SITE_NAME . "</p>
                        </div></body></html>";

                    if (sendHtmlEmail($email, $subject, $html)) {
                        $_SESSION['reset_email'] = $email;
                        setFlashMessage('OTP sent to your email. Check inbox and spam.', 'success');
                        redirect('verify-otp.php');
                    } else {
                        $error = 'Failed to send email. Check SMTP configuration.';
                    }
                } catch (Exception $e) {
                    error_log("Forgot Password Error: " . $e->getMessage());
                    $error = 'Something went wrong. Please try again.';
                }
            } else {
                $error = 'Email not found in our records.';
            }
        }
    }
}

$pageTitle = 'Forgot Password - ' . SITE_NAME;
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
                        <div class="mb-2"><i class="fas fa-lock fa-2x"></i></div>
                        <h3 class="fw-bold mb-1">Forgot Password?</h3>
                        <p class="mb-0 small text-white-50">Enter your email to receive a reset code</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <?php if ($error): ?>
                        <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <div class="mb-4">
                                <label class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required autofocus>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold"><i class="fas fa-paper-plane me-2"></i>Send Reset Code</button>
                        </form>

                        <div class="text-center mt-4">
                            <a href="login.php" class="text-muted"><i class="fas fa-arrow-left me-1"></i>Back to Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
