<?php
require_once '../config/config.php';
requireLogin();

$currentUser = getCurrentUser();
$userDetails = User::getByUsername($currentUser['username']);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request';
    } else {
        $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone']);
        $address = sanitize($_POST['address']);
        $photo = $userDetails['Photo'];

        if (empty($name) || empty($email) || empty($phone) || empty($address)) {
            $error = 'All fields are required';
        } elseif (!isValidEmail($email)) {
            $error = 'Invalid email address';
        } else {
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $uploadedPhoto = uploadFile($_FILES['photo'], USER_UPLOAD_PATH);
                if ($uploadedPhoto) {
                    if ($userDetails['Photo'] && $userDetails['Photo'] !== 'uploads/users/default.jpg') {
                        deleteFile($userDetails['Photo']);
                    }
                    $photo = $uploadedPhoto;
                } else {
                    $error = 'Failed to upload photo. Check file size and type.';
                }
            }

            if (empty($error)) {
                $data = ['name' => $name, 'email' => $email, 'phone' => $phone, 'address' => $address, 'photo' => $photo];
                if (User::updateProfile($currentUser['username'], $data)) {
                    $_SESSION['name'] = $name;
                    setFlashMessage('Profile updated successfully!', 'success');
                    redirect('profile.php');
                } else {
                    $error = 'Failed to update profile';
                }
            }
        }
    }
}

$pageTitle = 'Edit Profile - ' . SITE_NAME;
$pageType = 'user';
$activeNav = 'profile';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card" data-aos="fade-up">
                <div class="card-header-custom p-4">
                    <h4 class="mb-0 text-white"><i class="fas fa-user-edit me-2"></i>Edit Profile</h4>
                </div>
                <div class="card-body p-4 p-md-5">

                    <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <div class="text-center mb-4">
                            <img src="../<?php echo htmlspecialchars(getPublicPath($userDetails['Photo'] ?? 'uploads/users/default.jpg')); ?>"
                                 class="rounded-circle profile-avatar upload-preview" id="photoPreview" alt="Profile">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Profile Photo</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                            <div class="form-text small">Max 5MB. Formats: JPG, PNG, GIF, WEBP</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($userDetails['Name']); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($userDetails['Email']); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($userDetails['Phone']); ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Address <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                <textarea name="address" class="form-control" rows="3" required><?php echo htmlspecialchars($userDetails['Address']); ?></textarea>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1"><i class="fas fa-check me-2"></i>Update Profile</button>
                            <a href="profile.php" class="btn btn-outline-secondary"><i class="fas fa-times me-2"></i>Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
