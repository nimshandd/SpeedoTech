<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/report_helpers.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /speedotech/login.php');
    exit();
}

$summarySql = "SELECT 
    (SELECT COUNT(*) FROM customers) AS customers,
    (SELECT COUNT(*) FROM bookings) AS bookings,
    (SELECT COUNT(*) FROM employees) AS employees,
    (SELECT COUNT(*) FROM spare_parts) AS spare_parts,
    (SELECT COUNT(*) FROM salaries) AS salaries";
$summaryResult = mysqli_query($conn, $summarySql);
$summary = $summaryResult ? mysqli_fetch_assoc($summaryResult) : [];
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>

<div class="mb-5">
    <h2>Reports Hub</h2>
    <p class="text-muted">Access comprehensive reports and analytics across all business modules</p>
</div>

<!-- Summary Cards -->
<div class="row g-4 mb-5">
    <div class="col-sm-6 col-lg-4">
        <div class="card summary-card h-100">
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-users" style="font-size: 2.5rem; color: #DC143C;"></i>
                </div>
                <h6>Total Customers</h6>
                <div class="display-6"><?php echo htmlspecialchars($summary['customers'] ?? 0); ?></div>
                <small class="text-muted">Active clients</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card summary-card h-100">
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-calendar-check" style="font-size: 2.5rem; color: #DC143C;"></i>
                </div>
                <h6>Total Bookings</h6>
                <div class="display-6"><?php echo htmlspecialchars($summary['bookings'] ?? 0); ?></div>
                <small class="text-muted">Service appointments</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card summary-card h-100">
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-user-tie" style="font-size: 2.5rem; color: #DC143C;"></i>
                </div>
                <h6>Total Employees</h6>
                <div class="display-6"><?php echo htmlspecialchars($summary['employees'] ?? 0); ?></div>
                <small class="text-muted">Staff members</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card summary-card h-100">
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-tools" style="font-size: 2.5rem; color: #DC143C;"></i>
                </div>
                <h6>Spare Parts</h6>
                <div class="display-6"><?php echo htmlspecialchars($summary['spare_parts'] ?? 0); ?></div>
                <small class="text-muted">Inventory items</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card summary-card h-100">
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-money-bill-wave" style="font-size: 2.5rem; color: #DC143C;"></i>
                </div>
                <h6>Salary Records</h6>
                <div class="display-6"><?php echo htmlspecialchars($summary['salaries'] ?? 0); ?></div>
                <small class="text-muted">Payment entries</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card summary-card h-100">
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-chart-line" style="font-size: 2.5rem; color: #DC143C;"></i>
                </div>
                <h6>Report Types</h6>
                <div class="display-6">6</div>
                <small class="text-muted">Available modules</small>
            </div>
        </div>
    </div>
</div>

<div class="section-divider"></div>

<!-- Report Sections -->
<div class="mb-5">
    <h3 class="h4 mb-4">Access Reports</h3>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <div class="col">
            <a href="/speedotech/reports/customers.php" class="text-decoration-none text-dark h-100">
                <div class="card h-100 shadow-md">
                    <div class="card-body text-center py-5">
                        <div class="mb-3">
                            <i class="fas fa-address-book" style="font-size: 3rem; color: #DC143C;"></i>
                        </div>
                        <h5 class="card-title mb-2">Customer Reports</h5>
                        <p class="card-text text-muted small">Customer lists, registrations, and activity analysis</p>
                        <div class="mt-3">
                            <span class="badge badge-danger">3 Reports</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="/speedotech/reports/bookings.php" class="text-decoration-none text-dark h-100">
                <div class="card h-100 shadow-md">
                    <div class="card-body text-center py-5">
                        <div class="mb-3">
                            <i class="fas fa-calendar-alt" style="font-size: 3rem; color: #DC143C;"></i>
                        </div>
                        <h5 class="card-title mb-2">Booking Reports</h5>
                        <p class="card-text text-muted small">Booking status, scheduling, and revenue tracking</p>
                        <div class="mt-3">
                            <span class="badge badge-danger">5 Reports</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="/speedotech/reports/employees.php" class="text-decoration-none text-dark h-100">
                <div class="card h-100 shadow-md">
                    <div class="card-body text-center py-5">
                        <div class="mb-3">
                            <i class="fas fa-people-group" style="font-size: 3rem; color: #DC143C;"></i>
                        </div>
                        <h5 class="card-title mb-2">Employee Reports</h5>
                        <p class="card-text text-muted small">Staff directory, performance, and workload analysis</p>
                        <div class="mt-3">
                            <span class="badge badge-danger">4 Reports</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="/speedotech/reports/salaries.php" class="text-decoration-none text-dark h-100">
                <div class="card h-100 shadow-md">
                    <div class="card-body text-center py-5">
                        <div class="mb-3">
                            <i class="fas fa-receipt" style="font-size: 3rem; color: #DC143C;"></i>
                        </div>
                        <h5 class="card-title mb-2">Salary Reports</h5>
                        <p class="card-text text-muted small">Payroll history, summaries, and payment tracking</p>
                        <div class="mt-3">
                            <span class="badge badge-danger">3 Reports</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="/speedotech/reports/inventory.php" class="text-decoration-none text-dark h-100">
                <div class="card h-100 shadow-md">
                    <div class="card-body text-center py-5">
                        <div class="mb-3">
                            <i class="fas fa-box" style="font-size: 3rem; color: #DC143C;"></i>
                        </div>
                        <h5 class="card-title mb-2">Inventory Reports</h5>
                        <p class="card-text text-muted small">Stock levels, low-stock alerts, and health metrics</p>
                        <div class="mt-3">
                            <span class="badge badge-danger">3 Reports</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="/speedotech/reports/suppliers.php" class="text-decoration-none text-dark h-100">
                <div class="card h-100 shadow-md">
                    <div class="card-body text-center py-5">
                        <div class="mb-3">
                            <i class="fas fa-handshake" style="font-size: 3rem; color: #DC143C;"></i>
                        </div>
                        <h5 class="card-title mb-2">Supplier Reports</h5>
                        <p class="card-text text-muted small">Supplier data, performance, and procurement analysis</p>
                        <div class="mt-3">
                            <span class="badge badge-danger">3 Reports</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>