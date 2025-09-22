<?php
$page_title = "Dashboard";
require_once __DIR__ . '/../includes/header.php'; // This also handles session_start and config
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/rbac.php';

check_permission('user'); // Minimum 'user' role to access dashboard

// Example: Fetch some stats
$stmt_scholars = $pdo->query("SELECT COUNT(*) as count FROM scholars");
$total_scholars = $stmt_scholars->fetchColumn();

$stmt_parents = $pdo->query("SELECT COUNT(*) as count FROM parents");
$total_parents = $stmt_parents->fetchColumn();

$total_earned_stmt = $pdo->query("SELECT SUM(total_earned_amount) as total FROM scholars");
$grand_total_earned = $total_earned_stmt->fetchColumn() ?: 0;

?>

<h1><?php echo _t('dashboard_welcome_title'); ?></h1>
<p><?php echo sprintf(_t('dashboard_welcome_message'), sanitize_output($_SESSION['username'])); ?></p>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header"><?php echo _t('total_scholars'); ?></div>
            <div class="card-body">
                <h5 class="card-title display-4"><?php echo $total_scholars; ?></h5>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-header"><?php echo _t('total_parents'); ?></div>
            <div class="card-body">
                <h5 class="card-title display-4"><?php echo $total_parents; ?></h5>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-dark bg-warning mb-3">
            <div class="card-header"><?php echo _t('grand_total_earned'); ?></div>
            <div class="card-body">
                <h5 class="card-title display-4">$<?php echo number_format($grand_total_earned, 2); ?></h5>
            </div>
        </div>
    </div>
</div>

<h2 class="mt-5"><?php echo _t('quick_links'); ?></h2>
<div class="list-group">
    <a href="scholars.php" class="list-group-item list-group-item-action"><?php echo _t('manage_scholars'); ?></a>
    <a href="parents.php" class="list-group-item list-group-item-action"><?php echo _t('manage_parents'); ?></a>
    <?php if (get_current_user_role() === 'admin'): ?>
        <a href="users.php" class="list-group-item list-group-item-action"><?php echo _t('manage_system_users'); ?></a>
        <a href="import_data.php" class="list-group-item list-group-item-action"><?php echo _t('import_scholarship_data'); ?></a>
    <?php endif; ?>
</div>

<!-- Placeholder for charts -->
<!--
<div class="row mt-5">
    <div class="col-md-6">
        <h3>Scholars by Grade (Placeholder)</h3>
        <canvas id="scholarsByGradeChart"></canvas>
    </div>
    <div class="col-md-6">
        <h3>Earnings by School (Placeholder)</h3>
        <canvas id="earningsBySchoolChart"></canvas>
    </div>
</div>
-->
<?php
// Add script for Chart.js if you implement charts.
// e.g., <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
// And your custom chart initialization script.
?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>