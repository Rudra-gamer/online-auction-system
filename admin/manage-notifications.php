<?php
require_once '../config/config.php';
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $username = sanitize($_POST['username']);
        $message = sanitize($_POST['message']);
        $type = sanitize($_POST['type']);

        if (empty($username) || empty($message)) {
            setFlashMessage('Recipient and message are required', 'danger');
        } elseif (Notification::create($username, $message, $type)) {
            setFlashMessage('Notification sent successfully', 'success');
        } else {
            setFlashMessage('Failed to send notification', 'danger');
        }
    } else {
        setFlashMessage('Invalid request token', 'danger');
    }
    redirect('manage-notifications.php');
}

$allNotifications = fetchAll("SELECT * FROM Notification ORDER BY CreatedDate DESC LIMIT 50");
$users = User::getAllUsers();

$pageTitle = 'Manage Notifications';
$activeNav = 'notifications';
include '../includes/admin_header.php';
?>

<div class="container-fluid py-4">
    <div class="mb-4" data-aos="fade-right">
        <h2 class="h3 fw-bold mb-0">Notification Center</h2>
        <p class="text-muted">Broadcast alerts and manage user messages</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-4" data-aos="fade-up">
            <div class="card h-100">
                <div class="card-header bg-white px-4 py-3">
                    <h6 class="m-0 fw-bold"><i class="fas fa-paper-plane me-2 text-primary"></i>Send New Alert</h6>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase text-secondary">Recipient</label>
                            <select name="username" class="form-select" required>
                                <option value="" disabled selected>Select User...</option>
                                <?php foreach ($users as $u): ?>
                                <option value="<?php echo $u['UserName']; ?>"><?php echo htmlspecialchars($u['Name']); ?> (@<?php echo $u['UserName']; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase text-secondary">Alert Type</label>
                            <select name="type" class="form-select" required>
                                <option value="System">System Update</option>
                                <option value="Product">Product Alert</option>
                                <option value="Bid">Bid Status</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase text-secondary">Message</label>
                            <textarea name="message" class="form-control" rows="5" placeholder="Type your message..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="fas fa-paper-plane me-2"></i>Send Notification</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100">
                <div class="card-header bg-white px-4 py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold"><i class="fas fa-history me-2"></i>Recent Logs</h6>
                    <span class="badge bg-light text-dark border">Last 50</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Recipient</th>
                                    <th>Content</th>
                                    <th>Type</th>
                                    <th class="text-end pe-4">Time</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($allNotifications as $n):
                                $typeColors = ['System' => 'info', 'Product' => 'success', 'Bid' => 'warning'];
                                $typeIcons  = ['System' => 'fa-info', 'Product' => 'fa-box', 'Bid' => 'fa-gavel'];
                                $tc = $typeColors[$n['NotificationType']] ?? 'secondary';
                                $ti = $typeIcons[$n['NotificationType']] ?? 'fa-bell';
                            ?>
                                <tr>
                                    <td class="ps-4 fw-semibold small"><i class="fas fa-user-circle text-muted me-2"></i><?php echo htmlspecialchars($n['UserName']); ?></td>
                                    <td class="small text-muted" style="max-width:300px;"><?php echo htmlspecialchars($n['Message']); ?></td>
                                    <td>
                                        <span class="badge rounded-pill bg-<?php echo $tc; ?> bg-opacity-10 text-<?php echo $tc; ?> px-3">
                                            <i class="fas <?php echo $ti; ?> me-1"></i><?php echo $n['NotificationType']; ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4 text-muted small" title="<?php echo formatDate($n['CreatedDate']); ?>"><?php echo timeAgo($n['CreatedDate']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($allNotifications)): ?>
                                <tr><td colspan="4" class="text-center py-5 text-muted"><i class="fas fa-bell-slash fa-3x mb-3 opacity-25"></i><p>No notifications</p></td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>
