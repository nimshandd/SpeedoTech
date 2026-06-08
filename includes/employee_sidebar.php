<?php $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH); ?>
<aside class="app-sidebar mb-4">
    <div class="sidebar-heading"><span>Employee</span><small>Self Service</small></div>
    <ul class="nav flex-column">
        <li><a class="nav-link <?php echo str_contains($currentPath, 'employee_dashboard') ? 'active' : ''; ?>" href="/speedotech/employee_dashboard.php"><i class="fas fa-gauge-high"></i>Dashboard</a></li>
        <li><a class="nav-link <?php echo str_contains($currentPath, '/salaries') ? 'active' : ''; ?>" href="/speedotech/salaries/index.php"><i class="fas fa-wallet"></i>Salary Information</a></li>
    </ul>
</aside>
