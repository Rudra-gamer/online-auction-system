<?php
require_once '../config/config.php';
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_username']);
unset($_SESSION['admin_id']);
unset($_SESSION['admin_role']);
setFlashMessage('Logged out successfully', 'info');
redirect('admin-login.php');
