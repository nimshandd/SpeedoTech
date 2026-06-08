<?php $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH); ?>
<aside class="app-sidebar mb-4">
    <div class="sidebar-heading"><span>Admin</span><small>Management</small></div>
    <ul class="nav flex-column">
        <li><a class="nav-link <?php echo str_contains($currentPath, 'admin_dashboard') ? 'active' : ''; ?>" href="/speedotech/admin_dashboard.php"><i class="fas fa-gauge-high"></i>Dashboard</a></li>
        <li><a class="nav-link <?php echo str_contains($currentPath, '/bookings') ? 'active' : ''; ?>" href="/speedotech/bookings/index.php"><i class="fas fa-calendar-check"></i>Bookings</a></li>
        <li><a class="nav-link <?php echo str_contains($currentPath, '/customers') ? 'active' : ''; ?>" href="/speedotech/customers/index.php"><i class="fas fa-users"></i>Customers</a></li>
        <li><a class="nav-link <?php echo str_contains($currentPath, '/employees') ? 'active' : ''; ?>" href="/speedotech/employees/index.php"><i class="fas fa-user-tie"></i>Employees</a></li>
        <li><a class="nav-link <?php echo str_contains($currentPath, '/salaries') ? 'active' : ''; ?>" href="/speedotech/salaries/index.php"><i class="fas fa-wallet"></i>Salaries</a></li>
        <li><a class="nav-link <?php echo str_contains($currentPath, '/spare_parts') ? 'active' : ''; ?>" href="/speedotech/spare_parts/index.php"><i class="fas fa-gears"></i>Spare Parts</a></li>
        <li><a class="nav-link <?php echo str_contains($currentPath, '/reports') ? 'active' : ''; ?>" href="/speedotech/reports/index.php"><i class="fas fa-chart-column"></i>Reports</a></li>
    </ul>
</aside>
