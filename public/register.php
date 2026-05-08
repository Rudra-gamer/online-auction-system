<?php
require_once '../config/config.php';

if (isLoggedIn()) {
    redirect('../user/profile.php');
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please refresh and try again.';
    } else {
        $name = sanitize($_POST['name']);
        $username = sanitize($_POST['username']);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone']);
        $gender = $_POST['gender'] ?? '';
        $dob = $_POST['dob'];
        $address = sanitize($_POST['address']);

        if (empty($name)) $errors[] = 'Name is required';
        elseif (!preg_match('/^[a-zA-Z\s]+$/', $name)) $errors[] = 'Name can only contain letters and spaces';

        if (empty($username)) $errors[] = 'Username is required';
        elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) $errors[] = 'Username can only contain letters, numbers, and underscores';
        elseif (User::usernameExists($username)) $errors[] = 'Username already taken';

        if (empty($password)) $errors[] = 'Password is required';
        elseif (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters';
        elseif (!preg_match('/[^a-zA-Z0-9]/', $password)) $errors[] = 'Password must contain at least one special character';

        if ($password !== $confirmPassword) $errors[] = 'Passwords do not match';

        if (empty($email)) $errors[] = 'Email is required';
        elseif (!isValidEmail($email)) $errors[] = 'Invalid email format';
        elseif (User::emailExists($email)) $errors[] = 'Email already registered';

        if (empty($phone)) $errors[] = 'Phone number is required';
        elseif (!preg_match('/^\d{10}$/', $phone)) $errors[] = 'Phone number must be exactly 10 digits';
        elseif (preg_match('/^(\d)\1{9}$/', $phone)) $errors[] = 'Phone number cannot consist of the same repeated digit';

        if (empty($gender)) $errors[] = 'Please select gender';
        if (empty($dob)) $errors[] = 'Date of birth is required';
        if (empty($address)) $errors[] = 'Address is required';

        $photoPath = 'uploads/users/default.jpg';
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploadedPath = uploadFile($_FILES['photo'], USER_UPLOAD_PATH);
            if ($uploadedPath) $photoPath = $uploadedPath;
            else $errors[] = 'Invalid image file. Please upload JPG, PNG, or GIF under 5MB';
        }

        if (empty($errors)) {
            $data = [
                'name' => $name, 'username' => $username, 'password' => $password,
                'email' => $email, 'phone' => $phone, 'gender' => $gender,
                'dob' => $dob, 'address' => $address, 'photo' => $photoPath
            ];

            if (User::register($data)) {
                setFlashMessage('Registration successful! Please login.', 'success');
                redirect('login.php');
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}

$pageTitle = 'Register - ' . SITE_NAME;
$pageType = 'public';
$activeNav = '';
$minimalFooter = true;
include '../includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">

            <div class="auth-card" data-aos="fade-up" data-aos-duration="800">
                <div class="auth-header">
                    <div class="mb-2"><i class="fas fa-user-plus fa-2x"></i></div>
                    <h3 class="fw-bold mb-1">Create Account</h3>
                    <p class="mb-0 small text-white-50">Join our bidding community today!</p>
                </div>

                <div class="card-body p-4 p-md-5">

                    <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger rounded-3" data-aos="shake">
                        <h6 class="fw-bold mb-2"><i class="fas fa-exclamation-triangle me-2"></i>Please fix:</h6>
                        <ul class="mb-0 ps-3 small">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--brand);"><i class="fas fa-user me-2"></i>Personal Details</h6>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" name="name" class="form-control" placeholder="John Doe"
                                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Username <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-at"></i></span>
                                    <input type="text" name="username" class="form-control" placeholder="johndoe123"
                                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    <input type="date" name="dob" class="form-control"
                                           value="<?php echo isset($_POST['dob']) ? htmlspecialchars($_POST['dob']) : ''; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gender <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                                    <select class="form-select" name="gender" required>
                                        <option value="" disabled selected>Select Gender</option>
                                        <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                                        <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                                        <option value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--brand);"><i class="fas fa-address-card me-2"></i>Contact Information</h6>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="name@example.com"
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    <input type="tel" name="phone" class="form-control" placeholder="01XXXXXXXXX"
                                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required pattern="\d{10}" title="Must be exactly 10 digits">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Address <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                <textarea name="address" class="form-control" rows="2" placeholder="Street, City, Zip" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                            </div>
                        </div>

                        <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--brand);"><i class="fas fa-shield-alt me-2"></i>Security & Profile</h6>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Min. 8 chars, 1 special" required minlength="8" pattern=".*[^a-zA-Z0-9].*" title="Must contain at least one special character">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-check-double"></i></span>
                                    <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Profile Photo (Optional)</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                            <div class="form-text small">Allowed: JPG, PNG, GIF (Max 5MB)</div>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="terms" required>
                            <label class="form-check-label small" for="terms">
                                I agree to the <a href="terms.php" class="text-decoration-none fw-bold">Terms & Conditions</a>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            Create Account <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="mb-1 small text-muted">Already have an account?</p>
                        <a href="login.php" class="fw-bold text-decoration-none">Sign In Here</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
