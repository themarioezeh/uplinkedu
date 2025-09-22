<?php
$page_title = "Forgot Password";
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php'; // Needs request_password_reset()
require_once __DIR__ . '/../includes/functions.php';

$error_message = '';
$success_message = '';
$email = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $error_message = _t('csrf_token_invalid');
    } else {
        $email = trim($_POST['email']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = _t('invalid_email_format');
        } else {
            // ** THIS FUNCTION NEEDS TO BE IMPLEMENTED IN includes/auth.php **
            // It should:
            // 1. Check if email exists.
            // 2. Generate a unique, time-limited token.
            // 3. Store token and expiry in users table.
            // 4. Send email with link: reset_password.php?token=THE_TOKEN
            if (function_exists('request_password_reset')) {
                $reset_request_result = request_password_reset($email);
                if ($reset_request_result['success']) {
                    $success_message = $reset_request_result['message'];
                    $email = ''; // Clear field on success
                } else {
                    $error_message = $reset_request_result['message'];
                }
            } else {
                 $error_message = "Password reset functionality is not yet implemented by the administrator.";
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
                <h1 class="card-title text-center mb-4"><?php echo _t('forgot_password'); ?></h1>
                <p class="text-muted text-center mb-4"><?php echo _t('forgot_password_instructions'); ?></p>
                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo sanitize_output($error_message); ?></div>
                <?php endif; ?>
                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo sanitize_output($success_message); ?></div>
                <?php endif; ?>

                <form action="forgot_password.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="mb-3">
                        <label for="email" class="form-label"><?php echo _t('email_address'); ?></label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo sanitize_output($email); ?>" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary"><?php echo _t('send_reset_link'); ?></button>
                    </div>
                </form>
                <div class="mt-3 text-center">
                    <p><a href="login.php"><?php echo _t('back_to_login'); ?></a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>