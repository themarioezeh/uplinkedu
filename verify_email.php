<?php
$page_title = "Email Verification";
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$message = '';
$alert_type = 'danger';

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $verification_result = verify_email_token($token);

    if ($verification_result['success']) {
        $message = $verification_result['message'];
        $alert_type = 'success';
    } else {
        $message = $verification_result['message'];
    }
} else {
    $message = _t('no_verification_token_provided');
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card mt-5">
            <div class="card-body text-center">
                <h1 class="card-title mb-4"><?php echo _t('email_verification_status'); ?></h1>
                <div class="alert alert-<?php echo $alert_type; ?>">
                    <?php echo sanitize_output($message); ?>
                </div>
                <?php if ($alert_type === 'success'): ?>
                    <a href="login.php?verified=true" class="btn btn-primary"><?php echo _t('proceed_to_login'); ?></a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-secondary"><?php echo _t('try_register_again'); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>