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
$razorpayOrderId = trim((string) ($data['razorpay_order_id'] ?? ''));
$razorpayPaymentId = trim((string) ($data['razorpay_payment_id'] ?? ''));
$razorpaySignature = trim((string) ($data['razorpay_signature'] ?? ''));

if (
    $productId <= 0 ||
    $razorpayOrderId === '' ||
    $razorpayPaymentId === '' ||
    $razorpaySignature === ''
) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing payment verification data']);
    exit;
}

if (!isPaymentGatewayAvailable()) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Payment gateway is not available on this server']);
    exit;
}

try {
    $api = new Razorpay(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);
    $valid = $api->verifySignature([
        'razorpay_order_id' => $razorpayOrderId,
        'razorpay_payment_id' => $razorpayPaymentId,
        'razorpay_signature' => $razorpaySignature
    ]);

    if (!$valid) {
        throw new Exception('Invalid payment signature');
    }

    $db = getDB();
    $currentUser = getCurrentUser();
    $db->beginTransaction();

    $stmt = $db->prepare("SELECT * FROM Product WHERE ProductID = :id LIMIT 1 FOR UPDATE");
    $stmt->execute([':id' => $productId]);
    $product = $stmt->fetch();

    if (!$product) {
        throw new Exception('Product not found');
    }

    if (!array_key_exists('PaymentStatus', $product)) {
        throw new Exception('Payment is not enabled yet. Run db_update.php first.');
    }

    if ($product['Buyer'] !== $currentUser['username']) {
        throw new Exception('You are not authorized for this payment');
    }

    if ($product['ProductStatus'] !== 'Yes') {
        throw new Exception('Auction not completed for this product');
    }

    if ($product['PaymentStatus'] === 'Paid') {
        throw new Exception('This product has already been paid for');
    }

    $insertSql = "INSERT INTO payments (user_id, product_id, amount, razorpay_order_id, razorpay_payment_id, status)
                  VALUES (:uid, :pid, :amt, :roid, :rpid, 'success')";
    $insertStmt = $db->prepare($insertSql);
    $insertStmt->execute([
        ':uid' => $currentUser['user_id'],
        ':pid' => $productId,
        ':amt' => $product['Price'],
        ':roid' => $razorpayOrderId,
        ':rpid' => $razorpayPaymentId
    ]);

    $updateSql = "UPDATE Product SET PaymentStatus = 'Paid' WHERE ProductID = :pid";
    $updateStmt = $db->prepare($updateSql);
    $updateStmt->execute([':pid' => $productId]);

    $db->commit();
    echo json_encode(['success' => true, 'message' => 'Payment successful']);
} catch (Exception $e) {
    if (isset($db) && $db instanceof PDO && $db->inTransaction()) {
        $db->rollBack();
    }
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
