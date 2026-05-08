<?php
/**
 * Main Configuration File
 * Contains all application-wide settings and constants
 */

// Define application access constant
define('APP_ACCESS', true);

// Load environment variables
require_once dirname(__FILE__) . '/env.php';

// Start session with secure settings
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 86400, // 24 hours
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax' // Lax is required for Razorpay redirects to keep session
    ]);
    session_start();
}

// Error reporting
$appEnv = getenv('APP_ENV') ?: 'development';
if ($appEnv === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Timezone
date_default_timezone_set('UTC');
define('DISPLAY_TIMEZONE', 'Asia/Kolkata');
define('DISPLAY_TIMEZONE_SHORT', 'IST');

// Application Settings
define('SITE_NAME', env('SITE_NAME', 'Tech Pavilion'));
// Build site URL dynamically from the current request path or use environment value
$envSiteUrl = env('SITE_URL', '');
if ($envSiteUrl !== '') {
    define('SITE_URL', $envSiteUrl);
} else {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $projectPath = rtrim(str_replace('\\', '/', dirname(dirname($scriptName))), '/');
    define('SITE_URL', $scheme . '://' . $host . ($projectPath === '' ? '' : $projectPath));
}
define('ADMIN_EMAIL', env('ADMIN_EMAIL', 'admin@example.com'));
// Currency symbol used across the site.
// Avoid the global PHP intl CURRENCY_SYMBOL constant name collision.
if (!defined('APP_CURRENCY_SYMBOL')) {
    define('APP_CURRENCY_SYMBOL', env('CURRENCY_SYMBOL', 'INR '));
}

// Payment gateway settings
define('RAZORPAY_KEY_ID', env('RAZORPAY_KEY_ID', ''));
define('RAZORPAY_KEY_SECRET', env('RAZORPAY_KEY_SECRET', ''));

// SMTP Settings for PHPMailer
define('SMTP_HOST', env('SMTP_HOST', 'smtp.gmail.com'));
define('SMTP_USER', env('SMTP_USER', ''));
define('SMTP_PASS', env('SMTP_PASS', ''));
define('SMTP_PORT', (int)env('SMTP_PORT', 587));
define('ENABLE_EMAIL_DELIVERY', filter_var(env('ENABLE_EMAIL_DELIVERY', '1'), FILTER_VALIDATE_BOOLEAN));
define('ENABLE_PAYMENTS', filter_var(env('ENABLE_PAYMENTS', '1'), FILTER_VALIDATE_BOOLEAN));

// Directory paths
define('ROOT_PATH', dirname(__DIR__));
define('CONFIG_PATH', ROOT_PATH . '/config');
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');
define('ASSETS_PATH', ROOT_PATH . '/assets');

// Automatic asset versioning (cache busting)
define('ASSET_VERSION', file_exists(ASSETS_PATH . '/css/style.css') ? filemtime(ASSETS_PATH . '/css/style.css') : time());

// Upload settings
define('PRODUCT_UPLOAD_PATH', UPLOADS_PATH . '/products/');
define('USER_UPLOAD_PATH', UPLOADS_PATH . '/users/');
define('MAX_FILE_SIZE', (int)env('MAX_FILE_SIZE', 100 * 1024 * 1024)); // File size in bytes
define('ALLOWED_IMAGE_TYPES', [
    // Image formats
    'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/bmp', 'image/svg+xml', 'image/tiff', 'image/x-icon',
    // Video formats
    'video/mp4', 'video/webm', 'video/ogg', 'video/x-msvideo', 'video/quicktime', 'video/x-ms-wmv', 'video/mpeg'
]);

// Pagination
define('PRODUCTS_PER_PAGE', 12);

// Product categories
define('PRODUCT_CATEGORIES', [
    'Car' => 'Automobiles',
    'Mobile' => 'Mobile Phones',
    'Computer' => 'Computers & Laptops',
    'Other' => 'Other Items'
]);

// Require database configuration
require_once CONFIG_PATH . '/database.php';

/**
 * Autoload function for includes
 */
spl_autoload_register(function ($class) {
    $file = INCLUDES_PATH . '/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

/**
 * Sanitize input data
 * @param mixed $data
 * @return mixed
 */
function sanitize($data)
{
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 * @param string $email
 * @return bool
 */
function isValidEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Send HTML email using PHP mail()
 * @param string $to
 * @param string $subject
 * @param string $htmlBody
 * @return bool
 */
function sendHtmlEmail($to, $subject, $htmlBody)
{
    if (!ENABLE_EMAIL_DELIVERY) {
        error_log('Email delivery is disabled by configuration.');
        return false;
    }

    $to = filter_var((string) $to, FILTER_SANITIZE_EMAIL);
    if (!isValidEmail($to)) {
        return false;
    }

    $subject = trim(preg_replace('/[\r\n]+/', ' ', (string) $subject));
    if ($subject === '') {
        return false;
    }

    // Try to load PHPMailer classes if they were downloaded
    $phpmailerPath = ROOT_PATH . '/vendor/phpmailer';
    if (file_exists($phpmailerPath . '/PHPMailer.php')) {
        require_once $phpmailerPath . '/Exception.php';
        require_once $phpmailerPath . '/PHPMailer.php';
        require_once $phpmailerPath . '/SMTP.php';

        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USER;
            // Gmail app passwords are often stored with spaces for readability.
            $mail->Password   = preg_replace('/\s+/', '', SMTP_PASS);
            // Use STARTTLS for 587, SMTPS for 465
            $mail->SMTPSecure = (SMTP_PORT == 465) ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = SMTP_PORT;

            // Recipients
            // Fallback sender if SMTP_USER is just placeholder
            $fromEmail = filter_var(SMTP_USER, FILTER_VALIDATE_EMAIL) ? SMTP_USER : 'no-reply@' . ($_SERVER['SERVER_NAME'] ?? 'localhost');
            $mail->setFrom($fromEmail, SITE_NAME);
            $mail->addAddress($to);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $htmlBody;
            $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<p>'], "\n", $htmlBody));

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("PHPMailer Error: {$mail->ErrorInfo}");
            return false;
        }
    } else {
        // Fallback to PHP native mail() if PHPMailer isn't found
        $serverName = $_SERVER['SERVER_NAME'] ?? 'localhost';
        $fromDomain = preg_replace('/[^a-zA-Z0-9\.\-]/', '', $serverName);
        if ($fromDomain === '') {
            $fromDomain = 'localhost';
        }

        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8\r\n";
        $headers .= 'From: ' . SITE_NAME . ' <no-reply@' . $fromDomain . ">\r\n";

        return mail($to, $subject, $htmlBody, $headers);
    }
}

/**
 * Whether email delivery is configured well enough to attempt sending.
 * @return bool
 */
function isEmailDeliveryAvailable()
{
    if (!ENABLE_EMAIL_DELIVERY) {
        return false;
    }

    $phpmailerPath = ROOT_PATH . '/vendor/phpmailer';
    if (file_exists($phpmailerPath . '/PHPMailer.php')) {
        return SMTP_HOST !== '' && SMTP_USER !== '' && SMTP_PASS !== '' && SMTP_PORT > 0;
    }

    return function_exists('mail');
}

/**
 * Whether payments are enabled and dependencies are present.
 * @return bool
 */
function isPaymentGatewayAvailable()
{
    if (!ENABLE_PAYMENTS) {
        return false;
    }

    if (empty(RAZORPAY_KEY_ID) || empty(RAZORPAY_KEY_SECRET)) {
        return false;
    }

    return function_exists('curl_init');
}

/**
 * Redirect to URL
 * @param string $url
 */
function redirect($url)
{
    header("Location: " . $url);
    exit;
}

/**
 * Check whether the current request is running from CLI.
 * @return bool
 */
function isCliRequest()
{
    return PHP_SAPI === 'cli' || PHP_SAPI === 'phpdbg';
}

/**
 * Prevent web access to maintenance/debug scripts.
 * @return void
 */
function requireCli()
{
    if (!isCliRequest()) {
        http_response_code(403);
        exit('Forbidden');
    }
}

/**
 * Regenerate session ID only when it is safe to do so.
 * @return bool
 */
function safeSessionRegenerateId()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return false;
    }

    if (headers_sent()) {
        return false;
    }

    return session_regenerate_id(true);
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn()
{
    return isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
}

/**
 * Check if admin is logged in
 * @return bool
 */
function isAdminLoggedIn()
{
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Backward-compatible alias for legacy checks.
 * @return bool
 */
function admin_logged_in()
{
    return isAdminLoggedIn();
}

/**
 * Get current user info
 * @return array|null
 */
function getCurrentUser()
{
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'username' => $_SESSION['username'] ?? null,
        'name' => $_SESSION['name'] ?? null,
        'user_id' => $_SESSION['user_id'] ?? null
    ];
}

/**
 * Require login (redirect if not logged in)
 */
function requireLogin()
{
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        redirect('../public/login.php');
    }
    // Prevent browser caching of protected pages
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Cache-Control: post-check=0, pre-check=0', false);
    header('Pragma: no-cache');
}

/**
 * Require admin login
 */
function requireAdminLogin()
{
    if (!isAdminLoggedIn()) {
        redirect('../admin/admin-login.php');
    }
    // Prevent browser caching of protected admin pages
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Cache-Control: post-check=0, pre-check=0', false);
    header('Pragma: no-cache');
}

/**
 * Hash password
 * @param string $password
 * @return string
 */
function hashPassword($password)
{
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Verify password
 * @param string $password
 * @param string $hash
 * @return bool
 */
function verifyPassword($password, $hash)
{
    return password_verify($password, $hash);
}

/**
 * Generate CSRF token
 * @return string
 */
function generateCSRFToken()
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * @param string $token
 * @return bool
 */
function verifyCSRFToken($token)
{
    if (empty($token) || !isset($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Format currency
 * @param float $amount
 * @return string
 */
function formatCurrency($amount)
{
    return getCurrencyPrefix() . number_format((float) $amount, 2);
}

/**
 * Return the configured currency symbol/prefix.
 * @return string
 */
function getCurrencySymbol()
{
    return APP_CURRENCY_SYMBOL;
}

/**
 * Return currency prefix with spacing normalized for display before amounts.
 * @return string
 */
function getCurrencyPrefix()
{
    $symbol = trim((string) APP_CURRENCY_SYMBOL);
    if ($symbol === '') {
        return '';
    }

    return preg_match('/[A-Za-z0-9]$/', $symbol) ? $symbol . ' ' : $symbol;
}

/**
 * Format date
 * @param string $date
 * @param string $format
 * @return string
 */
function toDisplayDateTime($date)
{
    if (empty($date)) {
        return null;
    }

    try {
        if ($date instanceof DateTimeInterface) {
            $dt = DateTimeImmutable::createFromInterface($date);
        } else {
            // DB timestamps are stored in UTC; convert to display timezone.
            $dt = new DateTimeImmutable((string) $date, new DateTimeZone('UTC'));
        }
        return $dt->setTimezone(new DateTimeZone(DISPLAY_TIMEZONE));
    } catch (Exception $e) {
        return null;
    }
}

function formatDate($date, $format = 'F j, Y')
{
    $dt = toDisplayDateTime($date);
    if (!$dt) {
        return 'Invalid date';
    }
    return $dt->format($format);
}

/**
 * Upload file with validation
 * @param array $file $_FILES array element
 * @param string $destination Directory path
 * @return string|false File path or false on failure
 */
function uploadFile($file, $destination)
{
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        error_log("Upload error code: " . $file['error']);
        return false;
    }

    // Validate file size
    if ($file['size'] > MAX_FILE_SIZE) {
        error_log("File size exceeds limit: " . $file['size'] . " > " . MAX_FILE_SIZE);
        return false;
    }

    // Validate file type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
        error_log("Invalid MIME type: " . $mimeType . ". Allowed: " . implode(', ', ALLOWED_IMAGE_TYPES));
        return false;
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;

    // Ensure destination directory exists with proper permissions
    if (!is_dir($destination)) {
        if (!mkdir($destination, 0777, true)) {
            error_log("Failed to create directory: " . $destination);
            return false;
        }
    }
    
    // Ensure directory is writable
    if (!is_writable($destination)) {
        error_log("Directory is not writable: " . $destination . " (permissions: " . substr(sprintf('%o', fileperms($destination)), -4) . ")");
        // Try to fix permissions but suppress warnings
        @chmod($destination, 0777);
        if (!is_writable($destination)) {
            error_log("Failed to make directory writable: " . $destination);
            return false;
        }
    }

    // Build absolute filesystem path for moving file
    $filepath = rtrim($destination, '\/\\') . DIRECTORY_SEPARATOR . $filename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        // Convert filesystem path to web-relative path (relative to project root)
        $normalizedFilepath = str_replace('\\', '/', $filepath);
        $rootNormalized = str_replace('\\', '/', ROOT_PATH);
        if (strpos($normalizedFilepath, $rootNormalized) === 0) {
            $publicPath = ltrim(substr($normalizedFilepath, strlen($rootNormalized)), '/');
        } else {
            // Fallback: return uploads path with filename
            $publicPath = 'uploads/' . basename(dirname($destination)) . '/' . $filename;
        }
        return $publicPath;
    }
    
    error_log("Failed to move uploaded file from " . $file['tmp_name'] . " to " . $filepath);
    return false;
}

/**
 * Delete file safely
 * @param string $filepath
 * @return bool
 */
function deleteFile($filepath)
{
    if (empty($filepath))
        return false;

    // Try direct path
    if (file_exists($filepath) && is_file($filepath)) {
        return unlink($filepath);
    }

    // Try from project root (relative path stored in DB like 'uploads/users/...')
    $fromRoot = ROOT_PATH . DIRECTORY_SEPARATOR . ltrim($filepath, '\/');
    if (file_exists($fromRoot) && is_file($fromRoot)) {
        return unlink($fromRoot);
    }

    // Normalize slashes and try again (Windows path edge cases)
    $normalized = str_replace('\\', '/', $filepath);
    $fromRootNormalized = str_replace('\\', '/', ROOT_PATH) . '/' . ltrim($normalized, '/');
    if (file_exists($fromRootNormalized) && is_file($fromRootNormalized)) {
        return unlink($fromRootNormalized);
    }

    return false;
}

/**
 * Get public (web) path for an uploaded file
 * @param string $path Absolute or relative filesystem path
 * @return string Web relative path (e.g., 'uploads/users/abc.jpg')
 */
function getPublicPath($path)
{
    if (empty($path))
        return 'uploads/users/default.jpg';

    // If already an absolute URL, return as-is
    if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
        return $path;
    }

    // Normalize slashes
    $normalized = str_replace('\\', '/', $path);
    $rootNormalized = str_replace('\\', '/', ROOT_PATH);

    // If the path contains root path, strip it to get a relative path
    if (strpos($normalized, $rootNormalized) === 0) {
        return ltrim(substr($normalized, strlen($rootNormalized)), '/');
    }

    // Otherwise return the normalized trimmed path
    return ltrim($normalized, '/');
}

/**
 * Display flash message
 * @param string $message
 * @param string $type (success, danger, warning, info)
 */
function setFlashMessage($message, $type = 'info')
{
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

/**
 * Get and clear flash message
 * @return array|null
 */
function getFlashMessage()
{
    if (isset($_SESSION['flash_message'])) {
        $message = [
            'message' => $_SESSION['flash_message'],
            'type' => $_SESSION['flash_type'] ?? 'info'
        ];
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        return $message;
    }
    return null;
}

/**
 * Get time ago string
 * @param string $datetime
 * @return string
 */
function timeAgo($datetime)
{
    $dt = toDisplayDateTime($datetime);
    if (!$dt) {
        return 'unknown time';
    }

    $now = new DateTimeImmutable('now', new DateTimeZone(DISPLAY_TIMEZONE));
    $diff = $now->getTimestamp() - $dt->getTimestamp();

    // Handle future timestamps (usually timezone/session mismatch or clock skew).
    if ($diff < 0) {
        $future = abs($diff);
        if ($future < 60) {
            return $future . ' second' . ($future > 1 ? 's' : '') . ' from now';
        } elseif ($future < 3600) {
            $mins = floor($future / 60);
            return $mins . ' minute' . ($mins > 1 ? 's' : '') . ' from now';
        } elseif ($future < 86400) {
            $hours = floor($future / 3600);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' from now';
        }

        return $dt->format('M j, Y h:i:s A') . ' ' . DISPLAY_TIMEZONE_SHORT;
    }

    if ($diff < 60) {
        return $diff . ' second' . ($diff > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' minute' . ($mins > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return $dt->format('M j, Y');
    }
}

/**
 * Calculate days remaining
 * @param string $endDate
 * @return int
 */
function daysRemaining($endDate)
{
    $end = strtotime($endDate);
    $now = time();
    $diff = $end - $now;
    return max(0, floor($diff / 86400));
}

/**
 * Check if product is expired
 * @param string $endDate
 * @return bool
 */
function isProductExpired($endDate)
{
    return strtotime($endDate) < time();
}

/**
 * Finalize expired auctions and trigger sale notifications.
 * This runs once per web request in small batches.
 */
function autoFinalizeExpiredAuctions()
{
    static $hasRun = false;
    if ($hasRun) {
        return;
    }
    $hasRun = true;

    // Avoid running auction finalization during CLI maintenance scripts.
    if (PHP_SAPI === 'cli') {
        return;
    }

    try {
        if (class_exists('Product')) {
            Product::finalizeExpiredAuctions(25);
        }
    } catch (Throwable $e) {
        error_log("Auto Finalize Auctions Error: " . $e->getMessage());
    }
}

autoFinalizeExpiredAuctions();
