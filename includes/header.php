<?php
require_once __DIR__ . '/../config/config.php'; // For SITE_URL, APP_NAME, $AVAILABLE_LANGS, CURRENT_LANG
require_once __DIR__ . '/functions.php';     // For _t(), generate_csrf_token()
require_once __DIR__ . '/auth.php';           // For is_logged_in(), get_current_user_role()
?>
<!DOCTYPE html>
<html lang="<?php echo CURRENT_LANG; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo sanitize_output($page_title ?? APP_NAME); ?></title>
    <link href="<?php echo SITE_URL; ?>/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/css/style.css" rel="stylesheet">
    <!-- Add links for chart libraries like Chart.js if needed -->
</head>
<body>
    <?php include __DIR__ . '/navigation.php'; ?>
    <div class="container mt-4">
        <?php
        // Display session messages (success/error)
        if (isset($_SESSION['success_message'])) {
            echo '<div class="alert alert-success" role="alert">' . sanitize_output($_SESSION['success_message']) . '</div>';
            unset($_SESSION['success_message']);
        }
        if (isset($_SESSION['error_message'])) {
            echo '<div class="alert alert-danger" role="alert">' . sanitize_output($_SESSION['error_message']) . '</div>';
            unset($_SESSION['error_message']);
        }
        ?>
        <!-- Main content starts here -->