# CHAPTER 9: CODE SAMPLES

## 9.1 Introduction
This chapter presents selected source code used in the Online Bidding System. The complete project contains many PHP, CSS, JavaScript, configuration, and database files; therefore, only the most important code segments are included in this chapter. These samples represent the core working logic of the system, including database connection, configuration, authentication, registration, product posting, bidding, notifications, payment verification, and admin access.

The selected code samples are taken from the actual project files. Each section first mentions the file name and purpose, followed by a concise code snippet. Full source code can be submitted separately with the project folder during final evaluation.

Important source folders:
    • config - configuration, session, security, and database setup.
    • includes - reusable PHP classes.
    • public - public-facing pages.
    • user - authenticated user dashboard pages.
    • admin - administrator pages.
    • assets - CSS, JavaScript, and images.

## 9.2 Configuration Files
File: `config/config.php`  
Purpose: This file initializes application access, starts sessions with secure cookie settings, loads environment variables, defines constants, and provides common helper functions.

```php
define('APP_ACCESS', true);
require_once dirname(__FILE__) . '/env.php';

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 86400,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

define('SITE_NAME', env('SITE_NAME', 'Tech Pavilion'));
define('RAZORPAY_KEY_ID', env('RAZORPAY_KEY_ID', ''));
define('RAZORPAY_KEY_SECRET', env('RAZORPAY_KEY_SECRET', ''));
define('PRODUCT_UPLOAD_PATH', UPLOADS_PATH . '/products/');
define('USER_UPLOAD_PATH', UPLOADS_PATH . '/users/');
```

This configuration code is important because it applies secure session settings and centralizes values used across the project.

## 9.3 Database Connection
File: `config/database.php`  
Purpose: This file connects PHP with MySQL using PDO. The project uses the Singleton pattern so that a single reusable database connection can be shared across the application.

```php
class Database {
    private static $instance = null;
    private $connection;

    private function __construct() {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];
        $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        $this->connection->exec("SET time_zone = '+00:00'");
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }
}
```

Prepared query helper:

```php
function executeQuery($sql, $params = []) {
    $db = getDB();
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
```

## 9.4 User Class
File: `includes/User.php`  
Purpose: The `User` class handles registration, login, profile update, password change, password reset, and admin-side user listing.

Registration code:

```php
public static function register($data) {
    if (self::usernameExists($data['username'])) {
        throw new Exception("Username already exists");
    }
    if (self::emailExists($data['email'])) {
        throw new Exception("Email already exists");
    }

    $hashedPassword = hashPassword($data['password']);
    $sql = "INSERT INTO User
            (Name, UserName, Password, Email, Phone, Gender, DOB, Address, Photo, Status)
            VALUES
            (:name, :username, :password, :email, :phone, :gender, :dob, :address, :photo, 'Active')";

    executeQuery($sql, [
        ':name' => $data['name'],
        ':username' => $data['username'],
        ':password' => $hashedPassword,
        ':email' => $data['email'],
        ':phone' => $data['phone'],
        ':gender' => $data['gender'],
        ':dob' => $data['dob'],
        ':address' => $data['address'],
        ':photo' => $data['photo'] ?? 'uploads/users/default.jpg'
    ]);
    return lastInsertId();
}
```

Login code:

```php
public static function login($username, $password) {
    $sql = "SELECT * FROM User WHERE UserName = :username AND Status = 'Active' LIMIT 1";
    $user = fetchOne($sql, [':username' => $username]);

    if ($user && verifyPassword($password, $user['Password'])) {
        self::updateLastLogin($username);
        safeSessionRegenerateId();
        $_SESSION['user_logged_in'] = true;
        $_SESSION['username'] = $user['UserName'];
        $_SESSION['name'] = $user['Name'];
        $_SESSION['user_id'] = $user['UserID'];
        $_SESSION['last_activity'] = time();
        return $user;
    }
    return false;
}
```

## 9.5 Product Class
File: `includes/Product.php`  
Purpose: The `Product` class handles product creation, product search, active listing retrieval, bid placement, user bids, bid history, and product sale status.

Product creation code:

```php
public static function create($data) {
    $startTs = strtotime((string) ($data['start_date'] ?? ''));
    $endTs = strtotime((string) ($data['end_date'] ?? ''));
    if ($startTs === false || $endTs === false) {
        throw new Exception("Invalid auction start/end date-time");
    }

    $sql = "INSERT INTO Product
            (ProductName, CatagoryName, UserName, Price, InitialPrice, Description,
             ProductStatus, Quantity, StartDate, EndDate, Image)
            VALUES
            (:product_name, :category, :username, :price, :initial_price, :description,
             'No', :quantity, :start_date, :end_date, :image)";

    executeQuery($sql, [
        ':product_name' => $data['product_name'],
        ':category' => $data['category'],
        ':username' => $data['username'],
        ':price' => $data['initial_price'],
        ':initial_price' => $data['initial_price'],
        ':description' => $data['description'],
        ':quantity' => $data['quantity'] ?? 1,
        ':start_date' => date('Y-m-d H:i:s', $startTs),
        ':end_date' => date('Y-m-d H:i:s', $endTs),
        ':image' => $data['image'] ?? null
    ]);
    return (int) lastInsertId();
}
```

Search products code:

```php
public static function search($searchTerm) {
    $sql = "SELECT p.*, u.Name AS SellerName
            FROM Product p
            INNER JOIN User u ON p.UserName = u.UserName
            WHERE p.ProductStatus = 'No'
              AND p.EndDate >= NOW()
              AND (p.ProductName LIKE :search1
                   OR p.Description LIKE :search2
                   OR p.CatagoryName LIKE :search3)
            ORDER BY p.PostedDate DESC";

    $like = '%' . $searchTerm . '%';
    return fetchAll($sql, [
        ':search1' => $like,
        ':search2' => $like,
        ':search3' => $like
    ]);
}
```

## 9.6 Notification Class
File: `includes/Notification.php`  
Purpose: The `Notification` class manages user notifications and admin contact notifications.

Create notification:

```php
public static function create($username, $message, $type = 'System') {
    $sql = "INSERT INTO Notification (UserName, Message, NotificationType, Seen)
            VALUES (:username, :message, :type, 'No')";
    executeQuery($sql, [
        ':username' => $username,
        ':message' => $message,
        ':type' => $type
    ]);
    return true;
}
```

Fetch unread notification count:

```php
public static function getUnreadCount($username) {
    $sql = "SELECT COUNT(*) as count FROM Notification
            WHERE UserName = :username AND Seen = 'No'";
    $result = fetchOne($sql, [':username' => $username]);
    return (int)$result['count'];
}
```

Create admin notification:

```php
public static function createAdminNotification($name, $message, $email = null, $phone = null) {
    $sql = "INSERT INTO ANotification (Name, Message, Email, Phone, Status)
            VALUES (:name, :message, :email, :phone, 'Pending')";
    executeQuery($sql, [
        ':name' => $name,
        ':message' => $message,
        ':email' => $email,
        ':phone' => $phone
    ]);
    return true;
}
```

## 9.7 Razorpay Class
File: `includes/Razorpay.php`  
Purpose: This class communicates with the Razorpay API and verifies payment signatures after payment completion.

Create payment order:

```php
public function createOrder($amount, $receipt, $currency = 'INR') {
    $data = [
        'amount' => $amount,
        'currency' => $currency,
        'receipt' => $receipt,
        'payment_capture' => 1
    ];
    return $this->request('POST', '/orders', $data);
}
```

Verify payment signature:

```php
public function verifySignature($attributes) {
    $actualSignature = $attributes['razorpay_signature'];
    $orderId = $attributes['razorpay_order_id'];
    $paymentId = $attributes['razorpay_payment_id'];

    $expectedSignature = hash_hmac(
        'sha256',
        $orderId . '|' . $paymentId,
        $this->keySecret
    );

    return hash_equals($expectedSignature, $actualSignature);
}
```

## 9.8 Public Pages
File: `public/login.php`  
Purpose: This page allows registered users to log in. It validates the CSRF token, sanitizes input, checks credentials using the `User` class, and redirects the user after successful login.

```php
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
```

File: `public/register.php`  
Purpose: This page validates user input and calls `User::register()` to create a new user account.

```php
if (empty($username)) {
    $errors[] = 'Username is required';
} elseif (User::usernameExists($username)) {
    $errors[] = 'Username already taken';
}

if (empty($email)) {
    $errors[] = 'Email is required';
} elseif (!isValidEmail($email)) {
    $errors[] = 'Invalid email format';
} elseif (User::emailExists($email)) {
    $errors[] = 'Email already registered';
}

if (empty($errors)) {
    $data = [
        'name' => $name,
        'username' => $username,
        'password' => $password,
        'email' => $email,
        'phone' => $phone,
        'gender' => $gender,
        'dob' => $dob,
        'address' => $address,
        'photo' => $photoPath
    ];
    User::register($data);
}
```

## 9.9 User Pages
File: `user/post-product.php`  
Purpose: This page allows logged-in users to post a new auction product. It validates dates, price, required fields, CSRF token, and image upload before creating the product.

```php
requireLogin();
$currentUser = getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request';
    } else {
        $productName = sanitize($_POST['product_name']);
        $category = sanitize($_POST['category']);
        $initialPrice = floatval($_POST['initial_price']);
        $description = sanitize($_POST['description']);
        $startDateTs = strtotime($_POST['start_date']);
        $endDateTs = strtotime($_POST['end_date']);

        if ($endDateTs <= $startDateTs) {
            $error = 'End date-time must be after start date-time';
        } else {
            $imagePath = uploadFile($_FILES['image'], PRODUCT_UPLOAD_PATH);
            $data = [
                'product_name' => $productName,
                'category' => $category,
                'username' => $currentUser['username'],
                'initial_price' => $initialPrice,
                'description' => $description,
                'start_date' => date('Y-m-d H:i:s', $startDateTs),
                'end_date' => date('Y-m-d H:i:s', $endDateTs),
                'image' => $imagePath
            ];
            Product::create($data);
        }
    }
}
```

File: `public/product-details.php`  
Purpose: This page contains the user-facing bidding logic for an auction product.

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_bid'])) {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        redirect('login.php');
    }

    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('Invalid request', 'danger');
        redirect($_SERVER['PHP_SELF'] . '?id=' . $productId);
    }

    $bidAmount = (float)$_POST['bid_amount'];
    $username = getCurrentUser()['username'];

    if ($product['UserName'] === $username) {
        setFlashMessage('You cannot bid on your own product', 'warning');
    } elseif ($bidAmount <= $product['Price']) {
        setFlashMessage('Your bid must be higher than the current price', 'warning');
    } elseif (isProductExpired($product['EndDate'])) {
        setFlashMessage('Bidding has ended for this product', 'danger');
    } else {
        Product::placeBid($productId, $username, $bidAmount);
    }
}
```

## 9.10 Admin Pages
File: `admin/admin-login.php`  
Purpose: This page authenticates administrators separately from normal users and creates admin session variables after successful login.

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please refresh and try again.';
    } else {
        $username = sanitize($_POST['username']);
        $password = $_POST['password'];

        $sql = "SELECT * FROM Admin
                WHERE AdminName = :username AND Status = 'Active'
                LIMIT 1";
        $admin = fetchOne($sql, [':username' => $username]);

        if ($admin && verifyPassword($password, $admin['AdminPassword'])) {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['AdminName'];
            $_SESSION['admin_id'] = $admin['AdminID'];
            $_SESSION['admin_role'] = $admin['AdminRole'];

            executeQuery(
                "UPDATE Admin SET LastLogin = NOW() WHERE AdminID = :id",
                [':id' => $admin['AdminID']]
            );
            redirect('dashboard.php');
        } else {
            $error = 'Invalid credentials';
        }
    }
}
```

Admin protection helper from `config/config.php`:

```php
function requireAdminLogin()
{
    if (!isAdminLoggedIn()) {
        redirect('../admin/admin-login.php');
    }
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}
```

## 9.11 JavaScript and CSS
File: `config/config.php` and frontend form pages  
Purpose: The project uses helper functions and frontend styling/scripts to support secure interaction, uploads, currency display, and responsive layout.

CSRF token generation and verification:

```php
function generateCSRFToken()
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token)
{
    if (empty($token) || !isset($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}
```

File upload validation:

```php
function uploadFile($file, $destination)
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        return false;
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
        return false;
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    return move_uploaded_file($file['tmp_name'], $destination . $filename)
        ? 'uploads/products/' . $filename
        : false;
}
```

## Chapter Summary
This chapter presented important code samples from the Online Bidding System. The selected snippets show how the project performs configuration, database connection, registration, login, product posting, bidding, notification management, payment verification, admin authentication, CSRF protection, and file upload validation. These code samples demonstrate the practical implementation of the project modules described in earlier chapters.
