<?php
require_once __DIR__ . '/db_connect.php'; // For $pdo
require_once __DIR__ . '/functions.php';  // For send_email, _t

// Add a users table to your SQL schema:
/*
CREATE TABLE `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user',
  `is_active` BOOLEAN NOT NULL DEFAULT FALSE,
  `verification_token` VARCHAR(100) NULL,
  `verification_token_expires_at` TIMESTAMP NULL,
  `password_reset_token` VARCHAR(100) NULL,
  `password_reset_token_expires_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
*/

function register_user($username, $email, $password) {
    global $pdo;
    if (empty($username) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => _t('all_fields_required')];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => _t('invalid_email_format')];
    }
    // Check if username or email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => _t('username_or_email_exists')];
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $verification_token = bin2hex(random_bytes(32));
    $verification_token_expires_at = date('Y-m-d H:i:s', time() + EMAIL_VERIFICATION_TOKEN_EXPIRY);

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, verification_token, verification_token_expires_at) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$username, $email, $password_hash, $verification_token, $verification_token_expires_at])) {
        // Send verification email
        $verification_link = SITE_URL . "/verify_email.php?token=" . $verification_token;
        // You'd use a template for the email body
        $email_subject = _t('email_verification_subject');
        $email_body = sprintf(_t('email_verification_body'), $username, $verification_link, $verification_link);
        
        if(send_email($email, $email_subject, $email_body)) {
            return ['success' => true, 'message' => _t('registration_successful_check_email')];
        } else {
            // Optionally: Log error, rollback user creation or mark for manual verification
            return ['success' => false, 'message' => _t('registration_successful_email_failed')];
        }
    }
    return ['success' => false, 'message' => _t('registration_failed')];
}

function verify_email_token($token) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id FROM users WHERE verification_token = ? AND verification_token_expires_at > NOW() AND is_active = FALSE");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if ($user) {
        $stmt_activate = $pdo->prepare("UPDATE users SET is_active = TRUE, verification_token = NULL, verification_token_expires_at = NULL WHERE id = ?");
        if ($stmt_activate->execute([$user['id']])) {
            return ['success' => true, 'message' => _t('email_verified_can_login')];
        }
    }
    return ['success' => false, 'message' => _t('invalid_or_expired_token')];
}

function login_user($email_or_username, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, username, email, password_hash, role, is_active FROM users WHERE email = :identifier OR username = :identifier");
    $stmt->execute([':identifier' => $email_or_username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        if (!$user['is_active']) {
            return ['success' => false, 'message' => _t('account_not_verified')];
        }
        // Regenerate session ID for security
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];
        return ['success' => true, 'message' => _t('login_successful')];
    }
    return ['success' => false, 'message' => _t('invalid_credentials')];
}

function logout_user() {
    $_SESSION = array(); // Unset all session variables
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    redirect('login.php');
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function get_current_user_id() {
    return $_SESSION['user_id'] ?? null;
}
function get_current_user_role() {
    return $_SESSION['user_role'] ?? null;
}

// Placeholder for password reset functions (request_password_reset, verify_reset_token, update_password)
// These would be similar to email verification flow: generate token, store in DB, send email, verify on link click.
?>