<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/report_helpers.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /speedotech/login.php');
    exit();
}

$category = trim($_GET['category'] ?? '');
$report = trim($_GET['report'] ?? '');
$format = trim($_GET['format'] ?? 'print');

if ($category === '' || $report === '') {
    header('Location: /speedotech/reports/index.php');
    exit();
}

$filters = getReportFilters($category);
$data = fetchReportData($conn, $category, $report, $filters);
$pageTitle = getReportTitle($category, $report);
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<div class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
        <div>
            <h2 class="mb-1">Print View: <?php echo htmlspecialchars($pageTitle); ?></h2>
            <p class="text-muted mb-0">Printable version of the selected report.</p>
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-secondary" onclick="window.print()">Print</button>
            <a href="/speedotech/reports/index.php" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>
<?php if (!empty($data['message'])): ?>
    <div class="alert alert-info"><?php echo htmlspecialchars($data['message']); ?></div>
<?php endif; ?>
<?php if (!empty($data['note'])): ?>
    <div class="alert alert-warning"><?php echo htmlspecialchars($data['note']); ?></div>
<?php endif; ?>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <?php foreach ($data['columns'] as $column): ?>
                            <th><?php echo htmlspecialchars($column); ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['rows'])): ?>
                        <tr><td colspan="<?php echo max(1, count($data['columns'])); ?>" class="text-center py-4">No records found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($data['rows'] as $row): ?>
                            <tr>
                                <?php foreach ($row as $value): ?>
                                    <td><?php echo htmlspecialchars($value); ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>