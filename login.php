<?php
$page_title = "Login"; // Set before including header
require_once __DIR__ . '/../config/config.php'; // Needs to be first for session_start
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$error_message = '';
$email_or_username = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $error_message = _t('csrf_token_invalid');
    } else {
        $email_or_username = trim($_POST['email_or_username']);
        $password = $_POST['password'];

        $login_result = login_user($email_or_username, $password);

        if ($login_result['success']) {
            $_SESSION['success_message'] = $login_result['message'];
            redirect('dashboard.php');
        } else {
            $error_message = $login_result['message'];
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
                <h1 class="card-title text-center mb-4"><?php echo _t('login'); ?></h1>
                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo sanitize_output($error_message); ?></div>
                <?php endif; ?>
                <?php if (isset($_GET['verified'])): ?>
                    <div class="alert alert-success"><?php echo _t('email_verified_can_login'); ?></div>
                <?php endif; ?>
                <?php if (isset($_GET['reset_success'])): ?>
                    <div class="alert alert-success"><?php echo _t('password_reset_successful_login'); ?></div>
                <?php endif; ?>
                 <?php if (isset($_GET['auth_required'])): ?>
                    <div class="alert alert-warning"><?php echo _t('login_required_to_access'); ?></div>
                <?php endif; ?>


                <form action="login.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="mb-3">
                        <label for="email_or_username" class="form-label"><?php echo _t('email_or_username'); ?></label>
                        <input type="text" class="form-control" id="email_or_username" name="email_or_username" value="<?php echo sanitize_output($email_or_username); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label"><?php echo _t('password'); ?></label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary"><?php echo _t('login'); ?></button>
                    </div>
                </form>
                <div class="mt-3 text-center">
                    <p><?php echo _t('no_account_yet'); ?> <a href="register.php"><?php echo _t('register_here'); ?></a></p>
                    <p><a href="forgot_password.php"><?php echo _t('forgot_password_q'); ?></a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>