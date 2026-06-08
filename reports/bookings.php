<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/report_helpers.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /speedotech/login.php');
    exit();
}

$category = 'bookings';
$report = trim($_GET['report'] ?? 'all_bookings');
$filters = getReportFilters($category);
$reportOptions = getReportOptions($category);
$reportTitle = getReportTitle($category, $report);
$data = fetchReportData($conn, $category, $report, $filters);
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<div class="mb-4">
    <?php renderBreadcrumbs(['Reports' => '/speedotech/reports/index.php', 'Booking Reports' => '/speedotech/reports/bookings.php']); ?>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
        <div>
            <h1 class="h3 mb-2">Booking Reports</h1>
            <p class="text-muted mb-0">Review booking status, date ranges, and performance trends.</p>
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
                <label class="form-label">From Date</label>
                <input type="date" name="booking_from" value="<?php echo htmlspecialchars($filters['booking_from']); ?>" class="form-control">
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label">To Date</label>
                <input type="date" name="booking_to" value="<?php echo htmlspecialchars($filters['booking_to']); ?>" class="form-control">
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label">Status</label>
                <select name="booking_status" class="form-select">
                    <option value="">All statuses</option>
                    <option value="Pending" <?php echo $filters['booking_status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="Confirmed" <?php echo $filters['booking_status'] === 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="Completed" <?php echo $filters['booking_status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                </select>
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label">Customer Name</label>
                <input type="text" name="customer_name" value="<?php echo htmlspecialchars($filters['customer_name']); ?>" class="form-control" placeholder="Search by customer">
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Apply Filters</button>
                <a href="/speedotech/reports/bookings.php" class="btn btn-outline-secondary">Reset</a>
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