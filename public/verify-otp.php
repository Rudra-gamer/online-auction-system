<?php
require_once '../config/config.php';

// Validate session before processing
if (!isset($_SESSION['reset_email']) || empty($_SESSION['reset_email'])) {
    redirect('forgot-password.php');
}

$email = $_SESSION['reset_email'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please refresh and try again.';
    } else {
        $otpDigits = isset($_POST['otp']) && is_array($_POST['otp']) ? $_POST['otp'] : [];
        $otp = implode('', array_map('trim', $otpDigits));

        if (strlen($otp) !== 6 || !ctype_digit($otp)) {
            $error = 'Please enter a valid 6-digit code';
        } else {
            try {
                $db = getDB();
                $stmt = $db->prepare("SELECT * FROM password_resets WHERE email = :email AND token = :token AND expiry > NOW()");
                $stmt->execute([':email' => $email, ':token' => $otp]);
                $reset = $stmt->fetch();

                if ($reset) {
                    $_SESSION['verified_otp'] = true;
                    redirect('reset-password.php');
                } else {
                    $error = 'Invalid or expired code';
                }
            } catch (Exception $e) {
                error_log("Verify OTP Error: " . $e->getMessage());
                $error = 'Something went wrong';
            }
        }
    }
}

$pageTitle = 'Verify Code - ' . SITE_NAME;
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
                        <div class="mb-2"><i class="fas fa-shield-halved fa-2x"></i></div>
                        <h3 class="fw-bold mb-1">Verify It's You</h3>
                        <p class="mb-0 small text-white-50">Code sent to <strong><?php echo htmlspecialchars($email); ?></strong></p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <?php $flash = getFlashMessage(); if ($flash): ?>
                        <div class="alert alert-<?php echo $flash['type']; ?>"><?php echo $flash['message']; ?></div>
                        <?php endif; ?>

                        <?php if ($error): ?>
                        <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>

                        <form method="POST" id="otpForm">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <div class="otp-group d-flex gap-2 justify-content-center mb-4">
                                <?php for($i=0; $i<6; $i++): ?>
                                <input type="text" name="otp[]" class="otp-input form-control text-center fw-bold" style="width:48px;height:52px;font-size:1.3rem;" maxlength="1" pattern="\d*" required onkeyup="moveFocus(this, <?php echo $i; ?>)">
                                <?php endfor; ?>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold"><i class="fas fa-check me-2"></i>Verify Code</button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="text-muted small mb-1">Didn't receive code?</p>
                            <a href="forgot-password.php" class="text-decoration-none">Resend Code</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function moveFocus(current, index) {
    if (current.value.length >= 1) {
        const next = document.getElementsByClassName('otp-input')[index + 1];
        if (next) next.focus();
    }
    if (current.value.length === 0) {
        const prev = document.getElementsByClassName('otp-input')[index - 1];
        if (prev) prev.focus();
    }
}
</script>

<?php include '../includes/footer.php'; ?>
