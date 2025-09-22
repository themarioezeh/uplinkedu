<?php
$page_title = "Register";
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$error_message = '';
$success_message = '';
$username = '';
$email = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $error_message = _t('csrf_token_invalid');
    } else {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $password_confirm = $_POST['password_confirm'];

        if ($password !== $password_confirm) {
            $error_message = _t('passwords_do_not_match');
        } else {
            $registration_result = register_user($username, $email, $password);
            if ($registration_result['success']) {
                $success_message = $registration_result['message'];
                // Clear form fields on success
                $username = '';
                $email = '';
            } else {
                $error_message = $registration_result['message'];
            }
        }
    }
}
$csrf_token = generate_csrf_token();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card mt-5">
            <div class="card-body">
                <h1 class="card-title text-center mb-4"><?php echo _t('register'); ?></h1>
                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo sanitize_output($error_message); ?></div>
                <?php endif; ?>
                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo sanitize_output($success_message); ?></div>
                <?php endif; ?>

                <form action="register.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="mb-3">
                        <label for="username" class="form-label"><?php echo _t('username'); ?></label>
                        <input type="text" class="form-control" id="username" name="username" value="<?php echo sanitize_output($username); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label"><?php echo _t('email_address'); ?></label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo sanitize_output($email); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label"><?php echo _t('password'); ?></label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirm" class="form-label"><?php echo _t('confirm_password'); ?></label>
                        <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary"><?php echo _t('register'); ?></button>
                    </div>
                </form>
                <div class="mt-3 text-center">
                    <p><?php echo _t('already_have_account'); ?> <a href="login.php"><?php echo _t('login_here'); ?></a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>