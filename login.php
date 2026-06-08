<?php
session_start();
require_once 'config/db.php';

if(isset($_POST['login'])){
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, 'SELECT u.user_id, u.full_name, u.username, u.password, u.role, e.employee_id
        FROM users u
        LEFT JOIN employees e ON e.user_id = u.user_id
        WHERE u.username = ?');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if(mysqli_stmt_num_rows($stmt) === 1){
        mysqli_stmt_bind_result($stmt, $user_id, $full_name, $db_username, $db_password, $role, $employee_id);
        mysqli_stmt_fetch($stmt);

        $roleName = strtolower($role);
        $validPassword = password_verify($password, $db_password)
            || ($roleName === 'admin' && hash_equals($db_password, $password));

        if($validPassword && ($roleName !== 'employee' || $employee_id)){
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user_id;
            $_SESSION['name'] = $full_name;
            $_SESSION['role'] = $role;
            $_SESSION['employee_id'] = $employee_id ? (int)$employee_id : null;

            header('Location: dashboard.php');
            exit();
        }
    }

    $error = 'Invalid username or password';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Speedotech - Professional Vehicle Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/speedotech/css/style.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: slideInUp 0.6s ease-out;
        }

        .login-header {
            background: linear-gradient(135deg, #DC143C, #B22222);
            padding: 3rem 2rem;
            text-align: center;
            color: white;
        }

        .login-header i {
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: pulse 2s infinite;
        }

        .login-header h1 {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            color: white;
        }

        .login-header p {
            font-size: 0.9rem;
            opacity: 0.95;
            margin: 0;
        }

        .login-body {
            padding: 2.5rem;
            background: white;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            color: #1a1a1a;
            margin-bottom: 0.75rem;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 0.85rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #DC143C;
            box-shadow: 0 0 0 0.3rem rgba(220, 20, 60, 0.25);
            outline: none;
        }

        .form-control::placeholder {
            color: #999;
        }

        .btn-login {
            width: 100%;
            padding: 0.9rem;
            font-weight: 700;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: linear-gradient(135deg, #DC143C, #B22222);
            border: none;
            border-radius: 8px;
            color: white;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(220, 20, 60, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 20, 60, 0.4);
            background: linear-gradient(135deg, #B22222, #DC143C);
            color: white;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert {
            border-radius: 8px;
            border: none;
            animation: slideInDown 0.5s ease-out;
        }

        .alert-danger {
            background: linear-gradient(135deg, #ff6b6b, #ff5252);
            color: white;
            font-weight: 600;
        }

        .demo-credentials {
            background: linear-gradient(135deg, #f5f5f5, #efefef);
            border-left: 4px solid #DC143C;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }

        .demo-credentials h6 {
            color: #DC143C;
            font-weight: 700;
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .credentials-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .credentials-item strong {
            color: #1a1a1a;
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <i class="fas fa-car"></i>
            <h1>SPEEDOTECH</h1>
            <p>Professional Vehicle Management System</p>
        </div>
        <div class="login-body">
            <?php if(isset($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="form-group">
                    <label class="form-label" for="username">
                        <i class="fas fa-user me-2"></i>Username
                    </label>
                    <input 
                        type="text" 
                        id="username"
                        name="username" 
                        class="form-control" 
                        placeholder="Enter your username"
                        required 
                        autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">
                        <i class="fas fa-lock me-2"></i>Password
                    </label>
                    <input 
                        type="password" 
                        id="password"
                        name="password" 
                        class="form-control" 
                        placeholder="Enter your password"
                        required>
                </div>

                <button type="submit" name="login" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Sign In
                </button>
            </form>

            <div class="demo-credentials">
                <h6><i class="fas fa-info-circle me-2"></i>Demo Credentials</h6>
                <div class="credentials-item">
                    <span>Admin:</span>
                    <strong>admin</strong>
                </div>
                <div class="credentials-item">
                    <span>Password:</span>
                    <strong>admin123</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
