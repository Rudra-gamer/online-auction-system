<?php
require_once '../config/config.php';
require_once '../includes/Razorpay.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON payload']);
    exit;
}

$csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($data['csrf_token'] ?? '');
if (!verifyCSRFToken($csrfToken)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
    exit;
}

$productId = isset($data['product_id']) ? (int) $data['product_id'] : 0;
if ($productId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid Product ID']);
    exit;
}

if (!isPaymentGatewayAvailable()) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Payment gateway is not available on this server']);
    exit;
}

try {
    $db = getDB();
    $currentUser = getCurrentUser();

    $stmt = $db->prepare("SELECT * FROM Product WHERE ProductID = :id LIMIT 1");
    $stmt->execute([':id' => $productId]);
    $product = $stmt->fetch();

    if (!$product) {
        throw new Exception('Product not found');
    }

    if (!array_key_exists('PaymentStatus', $product)) {
        throw new Exception('Payment is not enabled yet. Run db_update.php first.');
    }

    if ($product['Buyer'] !== $currentUser['username']) {
        throw new Exception('You are not the winner of this product');
    }

    if ($product['ProductStatus'] !== 'Yes') {
        throw new Exception('Auction not yet completed');
    }

    if ($product['PaymentStatus'] === 'Paid') {
        throw new Exception('Product already paid for');
    }

    $amount = (int) round(((float) $product['Price']) * 100);
    if ($amount <= 0) {
        throw new Exception('Invalid payment amount');
    }

    $buyer = User::getByUsername($currentUser['username']);
    if (!$buyer) {
        throw new Exception('Buyer account not found');
    }

    $api = new Razorpay(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);
    $receipt = 'prod_' . $productId . '_uid_' . $currentUser['user_id'] . '_' . time();
    $order = $api->createOrder($amount, $receipt, 'INR');

    if (empty($order['id'])) {
        throw new Exception('Failed to create payment order');
    }

    echo json_encode([
        'success' => true,
        'order_id' => $order['id'],
        'amount' => $amount,
        'key_id' => RAZORPAY_KEY_ID,
        'product_name' => $product['ProductName'],
        'description' => 'Payment for Product #' . $productId,
        'user_name' => $buyer['Name'],
        'user_email' => $buyer['Email'],
        'user_contact' => $buyer['Phone']
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
