<?php
$page_title = _t('scholars'); // Set page title before including header
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/rbac.php';

check_permission('user'); // 'user' role is minimum

$school_filter = $_GET['school_name'] ?? '';
$grade_filter = $_GET['grade_level'] ?? '';
$classof_filter = $_GET['classof'] ?? '';

$sql = "SELECT s.*, p.primary_contact_fn, p.primary_contact_ln, p.primary_email
        FROM scholars s
        LEFT JOIN parents p ON s.parent_id = p.id
        WHERE 1=1";
$params = [];

if (!empty($school_filter)) {
    $sql .= " AND s.school_name LIKE ?";
    $params[] = "%" . $school_filter . "%";
}
if (!empty($grade_filter)) {
    $sql .= " AND s.grade_level = ?";
    $params[] = $grade_filter;
}
if (!empty($classof_filter)) {
    $sql .= " AND s.classof = ?";
    $params[] = $classof_filter;
}
$sql .= " ORDER BY s.scholar_ln ASC, s.scholar_fn ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$scholars = $stmt->fetchAll();

$schools_stmt = $pdo->query("SELECT DISTINCT school_name FROM scholars WHERE school_name IS NOT NULL ORDER BY school_name ASC");
$distinct_schools = $schools_stmt->fetchAll(PDO::FETCH_COLUMN);
$grades_stmt = $pdo->query("SELECT DISTINCT grade_level FROM scholars WHERE grade_level IS NOT NULL ORDER BY grade_level ASC");
$distinct_grades = $grades_stmt->fetchAll(PDO::FETCH_COLUMN);
$classof_stmt = $pdo->query("SELECT DISTINCT classof FROM scholars WHERE classof IS NOT NULL ORDER BY classof DESC");
$distinct_classof = $classof_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<h1><?php echo _t('scholars_management'); ?></h1>

<form method="GET" action="scholars.php" class="row g-3 mb-4 p-3 border rounded bg-light">
    <div class="col-md-3">
        <label for="school_name" class="form-label"><?php echo _t('filter_by_school'); ?></label>
        <input type="text" list="school_options" class="form-control" id="school_name" name="school_name" value="<?php echo sanitize_output($school_filter); ?>">
        <datalist id="school_options">
            <?php foreach ($distinct_schools as $school): ?>
                <option value="<?php echo sanitize_output($school); ?>">
            <?php endforeach; ?>
        </datalist>
    </div>
    <div class="col-md-3">
        <label for="grade_level" class="form-label"><?php echo _t('filter_by_grade'); ?></label>
        <select id="grade_level" name="grade_level" class="form-select">
            <option value="">-- <?php echo _t('all_grades'); ?> --</option>
             <?php foreach ($distinct_grades as $grade): ?>
                <option value="<?php echo sanitize_output($grade); ?>" <?php echo ($grade_filter === $grade) ? 'selected' : ''; ?>>
                    <?php echo sanitize_output($grade); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <label for="classof" class="form-label"><?php echo _t('filter_by_classof'); ?></label>
        <select id="classof" name="classof" class="form-select">
            <option value="">-- <?php echo _t('all_classof'); ?> --</option>
             <?php foreach ($distinct_classof as $year): ?>
                <option value="<?php echo sanitize_output($year); ?>" <?php echo ($classof_filter == $year) ? 'selected' : ''; ?>>
                    <?php echo sanitize_output($year); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3 align-self-end">
        <button type="submit" class="btn btn-primary me-2"><?php echo _t('apply_filters'); ?></button>
        <a href="scholars.php" class="btn btn-secondary"><?php echo _t('reset_filters'); ?></a>
    </div>
</form>

<div class="mb-3 d-flex justify-content-between">
    <div>
        <a href="export.php?type=csv&entity=scholars<?php echo http_build_query(['school_name'=>$school_filter, 'grade_level'=>$grade_filter, 'classof'=>$classof_filter]); ?>" class="btn btn-success btn-sm"><?php echo _t('export_csv'); ?></a>
        <a href="export.php?type=pdf&entity=scholars<?php echo http_build_query(['school_name'=>$school_filter, 'grade_level'=>$grade_filter, 'classof'=>$classof_filter]); ?>" class="btn btn-danger btn-sm"><?php echo _t('export_pdf'); ?></a>
    </div>
    <?php if (get_current_user_role() === 'admin'): ?>
        <a href="edit_scholar.php" class="btn btn-info btn-sm"><?php echo _t('add_new_scholar'); ?></a>
    <?php endif; ?>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th><?php echo _t('scholar_name'); ?></th>
                <th><?php echo _t('student_number'); ?></th>
                <th><?php echo _t('school'); ?></th>
                <th><?php echo _t('grade'); ?></th>
                <th><?php echo _t('class_of_short'); ?></th>
                <th><?php echo _t('parent_name'); ?></th>
                <th><?php echo _t('total_earned'); ?></th>
                <th><?php echo _t('actions'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($scholars) > 0): ?>
                <?php foreach ($scholars as $scholar): ?>
                    <tr>
                        <td><?php echo sanitize_output($scholar['scholar_fn'] . ' ' . $scholar['scholar_ln']); ?></td>
                        <td><?php echo sanitize_output($scholar['student_number']); ?></td>
                        <td><?php echo sanitize_output($scholar['school_name']); ?></td>
                        <td><?php echo sanitize_output($scholar['grade_level']); ?></td>
                        <td><?php echo sanitize_output($scholar['classof']); ?></td>
                        <td>
                            <?php if ($scholar['primary_contact_fn']): ?>
                                <?php echo sanitize_output($scholar['primary_contact_fn'] . ' ' . $scholar['primary_contact_ln']); ?>
                                (<?php echo sanitize_output($scholar['primary_email']); ?>)
                            <?php else: ?>
                                <span class="text-muted"><?php echo _t('no_parent_linked'); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>$<?php echo sanitize_output(number_format($scholar['total_earned_amount'], 2)); ?></td>
                        <td>
                            <?php if($scholar['pid_hash']): ?>
                            <a href="<?php echo SITE_URL . '/scholarship_public_page.php?pid=' . sanitize_output($scholar['pid_hash']); ?>" class="btn btn-outline-info btn-sm" title="<?php echo _t('view_public_page'); ?>" target="_blank">🔗</a>
                            <?php endif; ?>
                            <?php if (get_current_user_role() === 'admin'): ?>
                                <a href="edit_scholar.php?id=<?php echo $scholar['id']; ?>" class="btn btn-primary btn-sm" title="<?php echo _t('edit'); ?>">✏️</a>
                                <a href="delete_scholar.php?id=<?php echo $scholar['id']; ?>&csrf_token=<?php echo generate_csrf_token(); ?>"
                                   class="btn btn-danger btn-sm" title="<?php echo _t('delete'); ?>"
                                   onclick="return confirm('<?php echo _t('confirm_delete_scholar_q'); ?>');">🗑️</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center"><?php echo _t('no_scholars_found'); ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>