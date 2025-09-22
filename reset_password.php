<?php
$page_title = "Reset Password";
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php'; // Needs verify_password_reset_token() & update_password_by_user_id()
require_once __DIR__ . '/../includes/functions.php';

$error_message = '';
$success_message = '';
$token = $_GET['token'] ?? '';
$user_id_for_reset = null;

// ** THESE FUNCTIONS NEED TO BE IMPLEMENTED IN includes/auth.php **
if (empty($token) || !function_exists('verify_password_reset_token')) {
    $_SESSION['error_message'] = _t('invalid_or_missing_reset_token');
    redirect('login.php');
}

if (function_exists('verify_password_reset_token')) {
    $user_id_for_reset = verify_password_reset_token($token);
    if (!$user_id_for_reset) {
        $_SESSION['error_message'] = _t('invalid_or_expired_reset_token');
        redirect('login.php');
    }
} else {
    $_SESSION['error_message'] = "Password reset token verification is not yet implemented.";
    redirect('login.php');
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && $user_id_for_reset) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $error_message = _t('csrf_token_invalid');
    } else {
        $password = $_POST['password'];
        $password_confirm = $_POST['password_confirm'];

        if (empty($password) || $password !== $password_confirm) {
            $error_message = _t('passwords_do_not_match_or_empty');
        } else {
            // ** THIS FUNCTION NEEDS TO BE IMPLEMENTED IN includes/auth.php **
            // It should:
            // 1. Hash the new password.
            // 2. Update the user's password in the database.
            // 3. Invalidate the reset token.
            if (function_exists('update_password_by_user_id')) {
                if (update_password_by_user_id($user_id_for_reset, $password)) {
                    $_SESSION['success_message'] = _t('password_reset_successful_login');
                    redirect('login.php?reset_success=true');
                } else {
                    $error_message = _t('password_update_failed');
                }
            } else {
                 $error_message = "Password update functionality is not yet implemented.";
            }
        }
    }
}
$csrf_token = generate_csrf_token();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card mt-5">
            <div class="card-body">
                <h1 class="card-title text-center mb-4"><?php echo _t('reset_password'); ?></h1>
                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo sanitize_output($error_message); ?></div>
                <?php endif; ?>

                <form action="reset_password.php?token=<?php echo sanitize_output($token); ?>" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="mb-3">
                        <label for="password" class="form-label"><?php echo _t('new_password'); ?></label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirm" class="form-label"><?php echo _t('confirm_new_password'); ?></label>
                        <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary"><?php echo _t('reset_password_submit'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>