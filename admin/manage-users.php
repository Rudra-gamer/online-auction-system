<?php
require_once '../config/config.php';
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete' && isset($_POST['id'])) {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('Invalid request token', 'danger');
    } elseif (User::deleteUser((int) $_POST['id'])) {
        setFlashMessage('User deleted successfully', 'success');
    } else {
        setFlashMessage('Failed to delete user', 'danger');
    }
    redirect('manage-users.php');
}

$users = User::getAllUsers();
$pageTitle = 'Manage Users';
$activeNav = 'users';
include '../includes/admin_header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-right">
        <div>
            <h2 class="h3 mb-0 fw-bold">User Management</h2>
            <p class="text-muted mb-0">View, manage and delete users</p>
        </div>
        <span class="badge bg-light text-dark border fs-6"><?php echo count($users); ?> users</span>
    </div>

    <div class="card" data-aos="fade-up">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">User Details</th>
                            <th>Contact Info</th>
                            <th>Status</th>
                            <th>Joined Date</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $user):
                        $initial = strtoupper(substr($user['Name'], 0, 1));
                        $statusClass = $user['Status'] === 'Active' ? 'success' : 'danger';
                    ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar shadow-sm me-3"><?php echo $initial; ?></div>
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($user['Name']); ?></div>
                                        <small class="text-muted">@<?php echo htmlspecialchars($user['UserName']); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small"><i class="fas fa-envelope text-muted me-2"></i><?php echo htmlspecialchars($user['Email']); ?></div>
                                <div class="small text-muted"><i class="fas fa-phone text-muted me-2"></i><?php echo htmlspecialchars($user['Phone']); ?></div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-<?php echo $statusClass; ?> bg-opacity-10 text-<?php echo $statusClass; ?> px-3">
                                    <i class="fas fa-circle small me-1"></i><?php echo $user['Status']; ?>
                                </span>
                            </td>
                            <td class="text-muted small"><i class="far fa-calendar-alt me-1"></i><?php echo formatDate($user['RegistrationDate']); ?></td>
                            <td class="text-end pe-4">
                                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this user?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int) $user['UserID']; ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill" title="Delete"><i class="fas fa-trash-alt"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted"><i class="fas fa-users-slash fa-3x mb-3 opacity-25"></i><p>No users found</p></td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>
