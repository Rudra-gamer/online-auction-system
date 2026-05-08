<?php
require_once '../config/config.php';

if (isAdminLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please refresh and try again.';
    } else {
        $username = sanitize($_POST['username']);
        $password = $_POST['password'];

        if (empty($username) || empty($password)) {
            $error = 'Please enter both username and password';
        } else {
            $sql = "SELECT * FROM Admin WHERE AdminName = :username AND Status = 'Active' LIMIT 1";
            $admin = fetchOne($sql, [':username' => $username]);

            if ($admin && verifyPassword($password, $admin['AdminPassword'])) {
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['AdminName'];
                $_SESSION['admin_id'] = $admin['AdminID'];
                $_SESSION['admin_role'] = $admin['AdminRole'];

                $sql = "UPDATE Admin SET LastLogin = NOW() WHERE AdminID = :id";
                executeQuery($sql, [':id' => $admin['AdminID']]);

                setFlashMessage('Welcome back, Admin!', 'success');
                redirect('dashboard.php');
            } else {
                $error = 'Invalid credentials';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="../assets/css/style.css?v=<?php echo ASSET_VERSION; ?>" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a1c2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .admin-login-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(10px);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
        }
        .login-header {
            background: linear-gradient(135deg, #1a1c2e, #16213e);
            padding: 35px 30px;
            text-align: center;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="d-flex flex-column align-items-center">
            <div class="admin-login-card" data-aos="zoom-in">
                <div class="login-header">
                    <i class="fas fa-shield-halved fa-3x mb-3" style="opacity:0.9;"></i>
                    <h4 class="fw-bold mb-1">Admin Portal</h4>
                    <p class="mb-0 small text-white-50">Secure Access Only</p>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                    <div class="alert alert-danger py-2 small"><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase text-secondary">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="username" class="form-control" placeholder="Admin ID" required autofocus>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase text-secondary">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Secret Key" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 py-2 fw-bold">
                            AUTHENTICATE <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div class="mt-4">
                <a href="../public/index.php" class="text-white-50 text-decoration-none small"><i class="fas fa-arrow-left me-2"></i>Back to Public Site</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ once: true, duration: 800 });</script>
</body>
</html>
