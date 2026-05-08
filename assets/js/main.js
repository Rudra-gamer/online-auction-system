/**
 * Main Application JavaScript
 * Handles: AOS init, countdown timers, form validation, toast notifications, image preview
 */

// ============================================================
// Initialize AOS (Animate on Scroll)
// ============================================================
document.addEventListener('DOMContentLoaded', function () {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            once: true,
            duration: 700,
            offset: 50,
            easing: 'ease-out-cubic'
        });
    }

    initCountdownTimers();
    initImagePreviews();
    initPasswordToggles();
    initNavbarScroll();
    initFormValidation();
    autoHideAlerts();
});

// ============================================================
// Auction Countdown Timers
// ============================================================
function initCountdownTimers() {
    const countdownNodes = document.querySelectorAll('.auction-countdown');
    const detailCountdown = document.getElementById('auctionCountdown');

    if (!countdownNodes.length && !detailCountdown) return;

    function pad(num) {
        return String(num).padStart(2, '0');
    }

    function formatCountdown(diffSeconds) {
        if (diffSeconds <= 0) return null;

        const days = Math.floor(diffSeconds / 86400);
        const hours = Math.floor((diffSeconds % 86400) / 3600);
        const minutes = Math.floor((diffSeconds % 3600) / 60);
        const seconds = diffSeconds % 60;

        if (days > 0) {
            return days + 'd ' + pad(hours) + ':' + pad(minutes) + ':' + pad(seconds);
        }
        return pad(hours) + ':' + pad(minutes) + ':' + pad(seconds);
    }

    function updateNode(node) {
        var endRaw = node.dataset.end || '';
        var endMs = Date.parse(endRaw);

        if (isNaN(endMs)) {
            node.textContent = 'N/A';
            return;
        }

        var diffSeconds = Math.floor((endMs - Date.now()) / 1000);

        if (diffSeconds <= 0) {
            // Expired
            var expiredText = node.dataset.expiredText || 'Ended';
            if (node.id === 'auctionCountdown') {
                node.textContent = expiredText;
            } else {
                node.innerHTML = '<i class="far fa-clock me-1"></i>' + expiredText;
                node.classList.remove('bg-danger');
                node.classList.add('bg-secondary');
            }
            return;
        }

        var text = formatCountdown(diffSeconds);
        if (node.id === 'auctionCountdown') {
            node.textContent = text;
        } else {
            node.innerHTML = '<i class="far fa-clock me-1"></i>' + text + ' left';
        }

        // Urgency coloring
        if (diffSeconds < 3600) {
            node.classList.remove('bg-danger', 'bg-warning');
            node.classList.add('bg-danger');
        } else if (diffSeconds < 86400) {
            node.classList.remove('bg-danger', 'bg-warning');
            node.classList.add('bg-warning', 'text-dark');
        }
    }

    function tickAll() {
        countdownNodes.forEach(updateNode);
        if (detailCountdown) updateNode(detailCountdown);
    }

    tickAll();
    setInterval(tickAll, 1000);
}

// ============================================================
// Image Upload Preview
// ============================================================
function initImagePreviews() {
    var fileInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
    fileInputs.forEach(function (input) {
        input.addEventListener('change', function (e) {
            var file = e.target.files[0];
            if (!file) return;

            // Validate size
            if (file.size > 5 * 1024 * 1024) {
                showToast('File too large. Max 5MB.', 'warning');
                e.target.value = '';
                return;
            }

            var reader = new FileReader();
            reader.onload = function (ev) {
                // Find or create preview element
                var preview = input.closest('.upload-area, .mb-4, .mb-5')
                    ?.querySelector('.upload-preview');

                if (!preview) {
                    preview = document.createElement('img');
                    preview.className = 'upload-preview img-fluid rounded mt-2';
                    preview.style.maxHeight = '200px';
                    preview.style.objectFit = 'cover';
                    input.parentElement.appendChild(preview);
                }

                preview.src = ev.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    });
}

// ============================================================
// Password Visibility Toggle
// ============================================================
function initPasswordToggles() {
    var passwordInputs = document.querySelectorAll('input[type="password"]');
    passwordInputs.forEach(function (input) {
        var wrapper = input.parentElement;
        if (!wrapper || wrapper.querySelector('.password-toggle')) return;

        var toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'btn btn-outline-secondary password-toggle';
        toggle.innerHTML = '<i class="fas fa-eye"></i>';
        toggle.style.borderRadius = '0 12px 12px 0';
        toggle.addEventListener('click', function () {
            if (input.type === 'password') {
                input.type = 'text';
                toggle.innerHTML = '<i class="fas fa-eye-slash"></i>';
            } else {
                input.type = 'password';
                toggle.innerHTML = '<i class="fas fa-eye"></i>';
            }
        });

        if (wrapper.classList.contains('input-group')) {
            wrapper.appendChild(toggle);
        }
    });
}

// ============================================================
// Navbar Scroll Effect
// ============================================================
function initNavbarScroll() {
    var navbar = document.getElementById('mainNav');
    if (!navbar) return;

    var scrollThreshold = 50;

    function onScroll() {
        if (window.scrollY > scrollThreshold) {
            navbar.style.boxShadow = '0 4px 30px rgba(0,0,0,0.25)';
        } else {
            navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,0.2)';
        }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
}

// ============================================================
// Basic Client Form Validation
// ============================================================
function initFormValidation() {
    var forms = document.querySelectorAll('form[method="POST"]');
    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var btn = form.querySelector('button[type="submit"]');
            if (btn && !btn.disabled) {
                var originalText = btn.innerHTML;
                
                // Use a short timeout so the browser captures the submit button's name/value 
                // in the POST payload BEFORE we disable it!
                setTimeout(function() {
                    btn.disabled = true;
                    // Show spinner
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
                }, 10);

                // Re-enable after 5 seconds (safety net)
                setTimeout(function () {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }, 5000);
            }
        });
    });

    // Date sync for post product
    var startInput = document.getElementById('startDateInput');
    var endInput = document.getElementById('endDateInput');

    if (startInput && endInput) {
        function syncEndMin() {
            endInput.min = startInput.value;
            if (endInput.value && endInput.value <= startInput.value) {
                endInput.value = '';
            }
        }
        syncEndMin();
        startInput.addEventListener('change', syncEndMin);
    }
}

// ============================================================
// Auto-hide Alerts
// ============================================================
function autoHideAlerts() {
    var alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) {
                alert.classList.remove('show');
                setTimeout(function () { bsAlert.close(); }, 300);
            }
        }, 6000);
    });
}

// ============================================================
// Toast Notification Helper
// ============================================================
function showToast(message, type) {
    type = type || 'info';

    var container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'position-fixed top-0 end-0 p-3';
        container.style.zIndex = '1080';
        document.body.appendChild(container);
    }

    var icons = {
        success: 'fa-check-circle text-success',
        danger: 'fa-exclamation-circle text-danger',
        warning: 'fa-exclamation-triangle text-warning',
        info: 'fa-info-circle text-info'
    };

    var toast = document.createElement('div');
    toast.className = 'toast show shadow-lg border-0';
    toast.setAttribute('role', 'alert');
    toast.innerHTML =
        '<div class="toast-body d-flex align-items-center gap-2">' +
        '<i class="fas ' + (icons[type] || icons.info) + '"></i>' +
        '<span>' + message + '</span>' +
        '<button type="button" class="btn-close btn-close-sm ms-auto" data-bs-dismiss="toast"></button>' +
        '</div>';

    container.appendChild(toast);

    setTimeout(function () {
        toast.classList.remove('show');
        setTimeout(function () { toast.remove(); }, 300);
    }, 4000);
}
