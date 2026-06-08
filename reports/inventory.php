<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/report_helpers.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /speedotech/login.php');
    exit();
}

$category = 'inventory';
$report = trim($_GET['report'] ?? 'inventory_stock');
$filters = getReportFilters($category);
$reportOptions = getReportOptions($category);
$reportTitle = getReportTitle($category, $report);
$data = fetchReportData($conn, $category, $report, $filters);
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<div class="mb-4">
    <?php renderBreadcrumbs(['Reports' => '/speedotech/reports/index.php', 'Inventory Reports' => '/speedotech/reports/inventory.php']); ?>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
        <div>
            <h1 class="h3 mb-2">Inventory Reports</h1>
            <p class="text-muted mb-0">Keep tabs on stock, low inventory, and replenishment needs.</p>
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
                <label class="form-label">Part Name</label>
                <input type="text" name="part_name" value="<?php echo htmlspecialchars($filters['part_name']); ?>" class="form-control" placeholder="Search part">
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label">Vehicle Make</label>
                <input type="text" name="part_make" value="<?php echo htmlspecialchars($filters['part_make']); ?>" class="form-control" placeholder="e.g. Honda">
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label">Supplier</label>
                <input type="text" name="part_supplier" value="<?php echo htmlspecialchars($filters['part_supplier']); ?>" class="form-control" placeholder="Search supplier">
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label">Low Stock Threshold</label>
                <input type="number" name="low_stock_threshold" value="<?php echo htmlspecialchars($filters['low_stock_threshold']); ?>" class="form-control" placeholder="Default 5">
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Apply Filters</button>
                <a href="/speedotech/reports/inventory.php" class="btn btn-outline-secondary">Reset</a>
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
