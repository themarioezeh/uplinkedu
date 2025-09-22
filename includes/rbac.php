<?php
require_once __DIR__ . '/auth.php'; // For get_current_user_role()

/**
 * Checks if the current user has the required role or higher.
 * For simplicity, 'admin' can do anything a 'user' can.
 * @param string|array $required_role The role(s) required for access.
 * @param bool $redirect_if_denied If true, redirects to login or an unauthorized page.
 * @return bool True if access granted, false otherwise.
 */
function check_permission($required_role, $redirect_if_denied = true) {
    if (!is_logged_in()) {
        if ($redirect_if_denied) redirect('login.php?auth_required=true');
        return false;
    }

    $current_role = get_current_user_role();
    $has_permission = false;

    if (is_array($required_role)) {
        if (in_array($current_role, $required_role)) {
            $has_permission = true;
        }
    } else {
        if ($current_role === $required_role) {
            $has_permission = true;
        }
    }

    // Admin override: Admins can access anything
    if ($current_role === 'admin') {
        $has_permission = true;
    }

    if (!$has_permission && $redirect_if_denied) {
        // Redirect to a dashboard or an "unauthorized" page
        $_SESSION['error_message'] = _t('unauthorized_access');
        redirect('dashboard.php'); // Or a specific unauthorized.php page
    }
    return $has_permission;
}
?>