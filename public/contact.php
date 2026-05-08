<?php
require_once '../config/config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']);
        $subject = sanitize($_POST['subject']);
        $message = sanitize($_POST['message']);

        if (empty($name) || empty($email) || empty($subject) || empty($message)) {
            $error = 'All fields are required';
        } elseif (!isValidEmail($email)) {
            $error = 'Please enter a valid email address';
        } else {
            try {
                $adminMessage = "Subject: {$subject}\n\n{$message}";
                if (!Notification::createAdminNotification($name, $adminMessage, $email, null)) {
                    throw new Exception('Failed to save contact request');
                }
                $success = 'Thank you for contacting us! We will get back to you soon.';
                $_POST = [];
            } catch (Exception $e) {
                error_log("Contact Form Error: " . $e->getMessage());
                $error = 'An error occurred. Please try again later.';
            }
        }
    }
}

$pageTitle = 'Contact Us - ' . SITE_NAME;
$pageType = 'public';
$activeNav = 'contact';
include '../includes/header.php';
?>

<section class="contact-hero text-center" data-aos="fade-down">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">Get in Touch</h1>
                <p class="lead fs-5 text-white-50">Have questions or need support? We're here to help.</p>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-7" data-aos="fade-right">
            <div class="card p-4 p-md-5">
                <h3 class="fw-bold mb-4" style="color:var(--brand);"><i class="fas fa-paper-plane me-2"></i>Send Message</h3>

                <?php if ($success): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="John Doe"
                                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="name@example.com"
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control" placeholder="How can we help?"
                               value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="Write your message..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                        Submit Inquiry <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="d-flex flex-column gap-3 mb-4" data-aos="fade-left">
                <div class="card p-4 d-flex flex-row align-items-center">
                    <div class="icon-box me-3" style="background:var(--brand-light);color:var(--brand);"><i class="fas fa-envelope"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Email Support</h6>
                        <p class="text-muted mb-0 small"><?php echo ADMIN_EMAIL; ?></p>
                    </div>
                </div>
                <div class="card p-4 d-flex flex-row align-items-center">
                    <div class="icon-box me-3" style="background:#ecfdf5;color:var(--success);"><i class="fas fa-phone-alt"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Phone Line</h6>
                        <p class="text-muted mb-0 small">+91 98765 43210</p>
                    </div>
                </div>
                <div class="card p-4 d-flex flex-row align-items-center">
                    <div class="icon-box me-3" style="background:var(--accent-soft);color:var(--accent);"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Location</h6>
                        <p class="text-muted mb-0 small">Global Support, Online 24/7</p>
                    </div>
                </div>
            </div>

            <div class="card p-4" data-aos="fade-up" data-aos-delay="200">
                <h5 class="fw-bold mb-3">Common Questions</h5>
                <div class="accordion accordion-flush" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">How do I start bidding?</button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body small text-muted">Create an account, browse active auctions, and place your bid on the product page. You'll be notified if you're outbid.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">Is my data secure?</button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body small text-muted">Yes, we use industry-standard encryption to protect all data and transactions.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">Can I sell my own items?</button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body small text-muted">Absolutely! Once logged in, go to your dashboard and click "Post Product" to list an item.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
