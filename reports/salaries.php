<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/report_helpers.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /speedotech/login.php');
    exit();
}

$category = 'salaries';
$report = trim($_GET['report'] ?? 'monthly_salary');
$filters = getReportFilters($category);
$reportOptions = getReportOptions($category);
$reportTitle = getReportTitle($category, $report);
$data = fetchReportData($conn, $category, $report, $filters);
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<div class="mb-4">
    <?php renderBreadcrumbs(['Reports' => '/speedotech/reports/index.php', 'Salary Reports' => '/speedotech/reports/salaries.php']); ?>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
        <div>
            <h1 class="h3 mb-2">Salary Reports</h1>
            <p class="text-muted mb-0">Analyze payroll history, monthly totals, and employee salary summaries.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <?php renderExportButtons($category, $report, $filters); ?>
        </div>
    </div>
</div>
<div class="card mb-4">
    <div class="card-body">
        <?php renderReportTabs($reportOptions, $report, $category, $filters); ?>
        <form method="GET" class="row gx-3 gy-3 align-items-end">
            <input type="hidden" name="report" value="<?php echo htmlspecialchars($report); ?>">
            <div class="col-sm-6 col-md-3">
                <label class="form-label">Employee Name</label>
                <input type="text" name="salary_employee" value="<?php echo htmlspecialchars($filters['salary_employee']); ?>" class="form-control" placeholder="Staff name">
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label">Salary Month</label>
                <input type="month" name="salary_month" value="<?php echo htmlspecialchars($filters['salary_month']); ?>" class="form-control">
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label">Min Amount</label>
                <input type="number" step="0.01" name="min_salary" value="<?php echo htmlspecialchars($filters['min_salary']); ?>" class="form-control" placeholder="Min salary">
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label">Max Amount</label>
                <input type="number" step="0.01" name="max_salary" value="<?php echo htmlspecialchars($filters['max_salary']); ?>" class="form-control" placeholder="Max salary">
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Apply Filters</button>
                <a href="/speedotech/reports/salaries.php" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>
<?php if (!empty($data['message'])): ?>
    <div class="alert alert-info"><?php echo htmlspecialchars($data['message']); ?></div>
<?php endif; ?>
<?php if (!empty($data['note'])): ?>
    <div class="alert alert-warning"><?php echo htmlspecialchars($data['note']); ?></div>
<?php endif; ?>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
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
<?php include_once __DIR__ . '/../includes/footer.php'; ?>