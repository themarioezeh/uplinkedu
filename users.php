<?php
$page_title = _t('manage_system_users');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/rbac.php';

check_permission('admin'); // Only admins can access this page

// Fetch users
$stmt = $pdo->query("SELECT id, username, email, role, is_active, created_at FROM users ORDER BY username ASC");
$users = $stmt->fetchAll();
?>

<h1><?php echo _t('manage_system_users'); ?></h1>

<div class="mb-3">
    <a href="edit_user.php" class="btn btn-info btn-sm"><?php echo _t('add_new_user'); ?></a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th><?php echo _t('username'); ?></th>
                <th><?php echo _t('email_address'); ?></th>
                <th><?php echo _t('role'); ?></th>
                <th><?php echo _t('status'); ?></th>
                <th><?php echo _t('member_since'); ?></th>
                <th><?php echo _t('actions'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($users) > 0): ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo sanitize_output($user['username']); ?></td>
                        <td><?php echo sanitize_output($user['email']); ?></td>
                        <td><?php echo sanitize_output(ucfirst($user['role'])); ?></td>
                        <td>
                            <?php if ($user['is_active']): ?>
                                <span class="badge bg-success"><?php echo _t('active'); ?></span>
                            <?php else: ?>
                                <span class="badge bg-warning"><?php echo _t('inactive_pending_verification'); ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date_format(date_create($user['created_at']), 'Y-m-d H:i'); ?></td>
                        <td>
                            <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-primary btn-sm" title="<?php echo _t('edit_user'); ?>">✏️</a>
                            <?php if ($user['id'] != get_current_user_id()): // Admin cannot delete self ?>
                            <a href="delete_user.php?id=<?php echo $user['id']; ?>&csrf_token=<?php echo generate_csrf_token(); ?>"
                               class="btn btn-danger btn-sm" title="<?php echo _t('delete_user'); ?>"
                               onclick="return confirm('<?php echo _t('confirm_delete_user_q'); ?>');">🗑️</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center"><?php echo _t('no_users_found'); ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>