<?php
$page_title = _t('parents_management');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/rbac.php';

check_permission('user');

$email_filter = $_GET['email_filter'] ?? '';
$name_filter = $_GET['name_filter'] ?? '';

$sql = "SELECT p.*, COUNT(s.id) as scholar_count, SUM(s.total_earned_amount) as total_scholarship_amount
        FROM parents p
        LEFT JOIN scholars s ON p.id = s.parent_id
        WHERE 1=1";
$params = [];

if (!empty($email_filter)) {
    $sql .= " AND p.primary_email LIKE ?";
    $params[] = "%" . $email_filter . "%";
}
if (!empty($name_filter)) {
    $sql .= " AND (p.primary_contact_fn LIKE ? OR p.primary_contact_ln LIKE ?)";
    $params[] = "%" . $name_filter . "%";
    $params[] = "%" . $name_filter . "%";
}
$sql .= " GROUP BY p.id ORDER BY p.primary_contact_ln ASC, p.primary_contact_fn ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$parents = $stmt->fetchAll();
?>

<h1><?php echo _t('parents_management'); ?></h1>

<form method="GET" action="parents.php" class="row g-3 mb-4 p-3 border rounded bg-light">
    <div class="col-md-4">
        <label for="name_filter" class="form-label"><?php echo _t('filter_by_parent_name'); ?></label>
        <input type="text" class="form-control" id="name_filter" name="name_filter" value="<?php echo sanitize_output($name_filter); ?>">
    </div>
    <div class="col-md-4">
        <label for="email_filter" class="form-label"><?php echo _t('filter_by_parent_email'); ?></label>
        <input type="email" class="form-control" id="email_filter" name="email_filter" value="<?php echo sanitize_output($email_filter); ?>">
    </div>
    <div class="col-md-auto align-self-end">
        <button type="submit" class="btn btn-primary me-2"><?php echo _t('apply_filters'); ?></button>
        <a href="parents.php" class="btn btn-secondary"><?php echo _t('reset_filters'); ?></a>
    </div>
</form>

<div class="mb-3 d-flex justify-content-between">
    <div>
        <a href="export.php?type=csv&entity=parents<?php echo http_build_query(['email_filter'=>$email_filter, 'name_filter'=>$name_filter]); ?>" class="btn btn-success btn-sm"><?php echo _t('export_csv'); ?></a>
        <a href="export.php?type=pdf&entity=parents<?php echo http_build_query(['email_filter'=>$email_filter, 'name_filter'=>$name_filter]); ?>" class="btn btn-danger btn-sm"><?php echo _t('export_pdf'); ?></a>
    </div>
    <?php if (get_current_user_role() === 'admin'): ?>
        <a href="edit_parent.php" class="btn btn-info btn-sm"><?php echo _t('add_new_parent'); ?></a>
    <?php endif; ?>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th><?php echo _t('parent_name_primary'); ?></th>
                <th><?php echo _t('primary_email'); ?></th>
                <th><?php echo _t('mailing_address'); ?></th>
                <th><?php echo _t('number_of_scholars'); ?></th>
                <th><?php echo _t('total_family_scholarship'); ?></th>
                <th><?php echo _t('actions'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($parents) > 0): ?>
                <?php foreach ($parents as $parent): ?>
                    <tr>
                        <td><?php echo sanitize_output($parent['primary_contact_fn'] . ' ' . $parent['primary_contact_ln']); ?></td>
                        <td><?php echo sanitize_output($parent['primary_email']); ?></td>
                        <td>
                            <?php
                            $address_parts = array_filter([$parent['mailing_street'], $parent['mailing_city'], $parent['mailing_state'], $parent['mailing_zip']]);
                            echo sanitize_output(implode(', ', $address_parts));
                            ?>
                        </td>
                        <td><?php echo $parent['scholar_count']; ?></td>
                        <td>$<?php echo number_format($parent['total_scholarship_amount'] ?? 0, 2); ?></td>
                        <td>
                            <?php
                            // To get a public page link for a parent, we'd need one of their scholar's PIDs
                            // This requires an additional query or different logic. For now, linking to edit.
                            // If you have scholar_public_page.php?parent_id=... you could use that.
                            ?>
                            <?php if (get_current_user_role() === 'admin'): ?>
                                <a href="edit_parent.php?id=<?php echo $parent['id']; ?>" class="btn btn-primary btn-sm" title="<?php echo _t('edit'); ?>">✏️</a>
                                 <a href="delete_parent.php?id=<?php echo $parent['id']; ?>&csrf_token=<?php echo generate_csrf_token(); ?>"
                                   class="btn btn-danger btn-sm" title="<?php echo _t('delete'); ?>"
                                   onclick="return confirm('<?php echo _t('confirm_delete_parent_q'); ?>');">🗑️</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center"><?php echo _t('no_parents_found'); ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>