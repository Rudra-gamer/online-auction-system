<?php
/**
 * Shared Footer Component
 * Usage: Set $minimalFooter = true for auth pages (login/register).
 */
$minimalFooter = $minimalFooter ?? false;
$basePublic = isset($pageType) && ($pageType === 'user' || $pageType === 'admin') ? '../public/' : '';
$baseAssets = '../';
?>

<?php if ($minimalFooter): ?>
<!-- Minimal Footer -->
<footer class="site-footer mt-auto">
    <div class="container text-center py-4">
        <p class="mb-0 small text-white-50">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
    </div>
</footer>
<?php else: ?>
<!-- Full Footer -->
<footer class="site-footer mt-auto">
    <div class="container">
        <div class="row g-4 py-5">
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold mb-3 footer-brand">
                    <i class="fas fa-gavel me-2"></i><?php echo SITE_NAME; ?>
                </h5>
                <p class="text-white-50 small mb-3">Your trusted online bidding platform for exclusive auctions and great deals on premium products.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="footer-social" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="footer-social" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="footer-social" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="footer-social" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold mb-3 text-white">Quick Links</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?php echo $basePublic; ?>products.php">All Auctions</a></li>
                    <li><a href="<?php echo $basePublic; ?>products.php?category=Car">Cars</a></li>
                    <li><a href="<?php echo $basePublic; ?>products.php?category=Mobile">Mobiles</a></li>
                    <li><a href="<?php echo $basePublic; ?>products.php?category=Computer">Computers</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold mb-3 text-white">Company</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?php echo $basePublic; ?>about.php">About Us</a></li>
                    <li><a href="<?php echo $basePublic; ?>contact.php">Contact Us</a></li>
                    <li><a href="<?php echo $basePublic; ?>terms.php">Terms & Conditions</a></li>
                    <li><a href="<?php echo $basePublic; ?>privacy.php">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold mb-3 text-white">Get in Touch</h6>
                <ul class="list-unstyled footer-contact">
                    <li><i class="fas fa-envelope me-2"></i><?php echo ADMIN_EMAIL; ?></li>
                    <li><i class="fas fa-phone me-2"></i>+91 98765 43210</li>
                    <li><i class="fas fa-map-marker-alt me-2"></i>Global Online Marketplace</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-0">
        <div class="text-center py-3">
            <p class="mb-0 small text-white-50">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved. Built with <i class="fas fa-heart text-danger"></i></p>
        </div>
    </div>
</footer>
<?php endif; ?>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="<?php echo $baseAssets; ?>assets/js/main.js?v=<?php echo ASSET_VERSION; ?>"></script>
</body>
</html>
