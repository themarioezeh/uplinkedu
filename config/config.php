<?php
// General Application Configuration
define('SITE_URL', 'http://localhost/scholarship_cms/public'); // Adjust to your dev URL
define('APP_NAME', 'Scholarship CMS');
define('ADMIN_EMAIL', 'admin@example.com'); // For system notifications

// Security
define('SESSION_NAME', 'ScholarshipCMSSession');
define('CSRF_TOKEN_NAME', 'csrf_token');
define('PASSWORD_RESET_TOKEN_EXPIRY', 3600); // 1 hour in seconds
define('EMAIL_VERIFICATION_TOKEN_EXPIRY', 86400); // 24 hours

// Email Configuration (for PHPMailer)
define('SMTP_HOST', 'smtp.example.com');
define('SMTP_PORT', 587); // Or 465 for SSL
define('SMTP_USER', 'your_email@example.com');
define('SMTP_PASS', 'your_email_password');
define('SMTP_FROM_EMAIL', 'noreply@example.com');
define('SMTP_FROM_NAME', APP_NAME);

// Language
define('DEFAULT_LANG', 'en');
$AVAILABLE_LANGS = ['en' => 'English', 'es' => 'Español'];

// Hashing Salt/Secret (for PIDs - ensure this is strong and unique)
define('PID_SECRET_KEY', 'YourSuperStrongAndRandomSecretKeyForPIDs');

// Error reporting (for development)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_name(SESSION_NAME);
session_start();

// Load language based on session/cookie or default
if (isset($_SESSION['lang']) && array_key_exists($_SESSION['lang'], $AVAILABLE_LANGS)) {
    define('CURRENT_LANG', $_SESSION['lang']);
} elseif (isset($_COOKIE['lang']) && array_key_exists($_COOKIE['lang'], $AVAILABLE_LANGS)) {
    define('CURRENT_LANG', $_COOKIE['lang']);
    $_SESSION['lang'] = CURRENT_LANG;
} else {
    define('CURRENT_LANG', DEFAULT_LANG);
    $_SESSION['lang'] = CURRENT_LANG;
}

// Load language file
$lang_file = __DIR__ . '/../lang/' . CURRENT_LANG . '.json';
if (file_exists($lang_file)) {
    $GLOBALS['translations'] = json_decode(file_get_contents($lang_file), true);
} else {
    $GLOBALS['translations'] = []; // Fallback or load English by default
    // Potentially load English if current lang file not found and not English
    if (CURRENT_LANG !== 'en') {
        $fallback_lang_file = __DIR__ . '/../lang/en.json';
        if (file_exists($fallback_lang_file)) {
            $GLOBALS['translations'] = json_decode(file_get_contents($fallback_lang_file), true);
        }
    }
}
?>