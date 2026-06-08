<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<?php $baseUrl = '/speedotech'; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Speedotech - Professional Vehicle Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl; ?>/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="<?= $baseUrl; ?>/js/app.js" defer></script>
</head>
<body>
<header class="app-header">
    <div class="container app-header-inner">
        <div class="d-flex justify-content-between align-items-center">
            <a href="<?= $baseUrl; ?>/dashboard.php" class="app-brand">
                <span class="app-brand-icon"><i class="fas fa-car-side"></i></span>
                <span>
                    <strong>SPEEDOTECH</strong>
                    <small>Vehicle Management</small>
                </span>
            </a>
            <div class="app-user">
                <?php if (isset($_SESSION['name'])): ?>
                    <span class="app-user-avatar"><i class="fas fa-user"></i></span>
                    <span class="app-user-copy">
                        <small><?php echo htmlspecialchars(ucfirst(strtolower($_SESSION['role'] ?? 'User'))); ?></small>
                        <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>
                    </span>
                    <a href="<?= $baseUrl; ?>/logout.php" class="app-logout" title="Logout"><i class="fas fa-arrow-right-from-bracket"></i></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
<main class="container app-main mb-5">
