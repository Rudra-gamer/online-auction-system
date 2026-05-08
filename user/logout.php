<?php
require_once '../config/config.php';
requireLogin();

// Clear only user session keys so flash messaging still works
unset($_SESSION['user_logged_in'], $_SESSION['username'], $_SESSION['name'], $_SESSION['user_id'], $_SESSION['last_activity']);

setFlashMessage('You have been logged out successfully', 'success');
redirect('../public/index.php');
