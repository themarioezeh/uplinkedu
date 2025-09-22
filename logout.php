<?php
require_once __DIR__ . '/../config/config.php'; // For session_start and SITE_URL
require_once __DIR__ . '/../includes/auth.php'; // For logout_user()
require_once __DIR__ . '/../includes/functions.php'; // For _t(), redirect()

logout_user();
// Optional: Set a logged out message if needed, though logout_user() redirects
// $_SESSION['success_message'] = _t('logged_out_successfully');
// redirect('login.php'); // logout_user already redirects
?>