<?php
session_start();
if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header('Location: login.php');
    exit();
}
require_once 'config/db.php';

// Fetch summary counts
$summaryResult = mysqli_query($conn, "SELECT 
    (SELECT COUNT(*) FROM bookings) AS bookings,
    (SELECT COUNT(*) FROM customers) AS customers,
    (SELECT COUNT(*) FROM employees) AS employees");
$summary = $summaryResult ? mysqli_fetch_assoc($summaryResult) : ['bookings' => 0, 'customers' => 0, 'employees' => 0];

include 'includes/header.php';
?>
<div class="row">
    <div class="col-lg-3 mb-4">
        <?php include 'includes/admin_sidebar.php'; ?>
    </div>
    <div class="col-lg-9">
        <h2>Dashboard</h2>
        <p class="text-muted mb-4">System overview and quick access to management modules</p>
        
        <div class="row g-4 mb-5">
            <div class="col-md-4">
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
            <div class="col-md-4">
                <div class="card summary-card h-100">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-users" style="font-size: 2.5rem; color: #DC143C;"></i>
                        </div>
                        <h6>Total Customers</h6>
                        <div class="display-6"><?php echo htmlspecialchars($summary['customers'] ?? 0); ?></div>
                        <small class="text-muted">Registered clients</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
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
        </div>

        <div class="section-divider"></div>

        <h3 class="mt-5 mb-4">Quick Actions</h3>
        <div class="row g-3">
            <div class="col-md-6">
                <a href="/speedotech/bookings/index.php" class="card h-100 text-decoration-none text-dark">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-plus-circle mb-3" style="font-size: 2rem; color: #DC143C;"></i>
                        <h5 class="card-title mb-2">Add Booking</h5>
                        <p class="text-muted small">Create new service appointment</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6">
                <a href="/speedotech/reports/index.php" class="card h-100 text-decoration-none text-dark">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-chart-bar mb-3" style="font-size: 2rem; color: #DC143C;"></i>
                        <h5 class="card-title mb-2">View Reports</h5>
                        <p class="text-muted small">Access comprehensive reports</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php';
