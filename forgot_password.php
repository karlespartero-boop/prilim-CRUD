<?php
require_once 'config/config.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($new_password) || empty($confirm_password)) {
        $error = 'Please fill in all required fields.';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New password and confirmation password do not match.';
    } elseif (strlen($new_password) < 4) {
        $error = 'Password must be at least 4 characters long.';
    } else {
        // Check if username exists
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user) {
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            $updateStmt = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            $updateStmt->execute([$hashedPassword, $user['user_id']]);
            $message = 'Your password has been successfully reset! You can now log in with your new password.';
        } else {
            $error = 'No account found matching that username.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Shoe Store System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body.login-body {
            background: radial-gradient(circle at 15% 15%, rgba(79, 70, 229, 0.2), transparent 45%),
                        radial-gradient(circle at 85% 85%, rgba(56, 189, 248, 0.15), transparent 45%),
                        #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.98);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35) !important;
            backdrop-filter: blur(16px);
            overflow: hidden;
        }

        .login-brand-icon {
            width: 58px;
            height: 58px;
            background: linear-gradient(135deg, #0284c7, #38bdf8);
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.65rem;
            box-shadow: 0 8px 20px rgba(2, 132, 199, 0.35);
        }

        .toggle-password-btn {
            cursor: pointer;
            border-left: none;
            background-color: #f8fafc;
        }

        .toggle-password-btn:hover {
            color: var(--primary) !important;
        }
    </style>
</head>
<body class="login-body py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-9 col-md-6 col-lg-4">
                <div class="card login-card border-0">
                    <div class="card-body p-4">
                        
                        <!-- Header Brand Section -->
                        <div class="text-center mb-4">
                            <div class="login-brand-icon mb-3">
                                🔑
                            </div>
                            <h1 class="h4 fw-bold text-dark mb-1">Reset Password</h1>
                            <p class="text-muted small mb-0">Enter your username to update your login password</p>
                        </div>

                        <!-- Success Alert -->
                        <?php if ($message): ?>
                            <div class="alert alert-success d-flex align-items-center py-2 px-3 mb-3 rounded-3" role="alert" style="font-size: 0.825rem;">
                                <i class="bi bi-check-circle-fill me-2 fs-6"></i>
                                <div><?= htmlspecialchars($message) ?></div>
                            </div>
                            <div class="d-grid gap-2 mb-3">
                                <a href="login.php" class="btn btn-success py-2 fw-semibold">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Proceed to Login
                                </a>
                            </div>
                        <?php else: ?>

                            <!-- Error Alert -->
                            <?php if ($error): ?>
                                <div class="alert alert-danger d-flex align-items-center py-2 px-3 mb-3 rounded-3" role="alert" style="font-size: 0.825rem;">
                                    <i class="bi bi-exclamation-triangle-fill me-2 fs-6"></i>
                                    <div><?= htmlspecialchars($error) ?></div>
                                </div>
                            <?php endif; ?>

                            <!-- Reset Form -->
                            <form method="POST" action="forgot_password.php" autocomplete="off">
                                <div class="mb-3">
                                    <label for="username" class="form-label fw-semibold text-secondary small mb-1">Account Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-person"></i></span>
                                        <input type="text" name="username" id="username" class="form-control border-start-0" placeholder="e.g. admin" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="new_password" class="form-label fw-semibold text-secondary small mb-1">New Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-key"></i></span>
                                        <input type="password" name="new_password" id="new_password" class="form-control border-start-0 border-end-0" placeholder="Enter new password" required>
                                        <span class="input-group-text toggle-password-btn text-muted" id="toggleNewPassBtn">
                                            <i class="bi bi-eye" id="toggleNewIcon"></i>
                                        </span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label fw-semibold text-secondary small mb-1">Confirm New Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-shield-check"></i></span>
                                        <input type="password" name="confirm_password" id="confirm_password" class="form-control border-start-0 border-end-0" placeholder="Confirm new password" required>
                                        <span class="input-group-text toggle-password-btn text-muted" id="toggleConfirmPassBtn">
                                            <i class="bi bi-eye" id="toggleConfirmIcon"></i>
                                        </span>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">
                                    <i class="bi bi-arrow-repeat me-1"></i> Reset & Save Password
                                </button>
                            </form>
                        <?php endif; ?>

                        <div class="text-center pt-2 border-top">
                            <a href="login.php" class="text-decoration-none small text-primary fw-semibold">
                                <i class="bi bi-arrow-left me-1"></i> Back to Sign In
                            </a>
                        </div>

                    </div>
                </div>

                <!-- Footer Copyright -->
                <div class="text-center mt-3 text-white-50 small">
                    <small>&copy; <?= date('Y') ?> Shoe Store Management System</small>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        // Password Visibility Toggle Handlers
        document.addEventListener('DOMContentLoaded', () => {
            const setupToggle = (btnId, inputId, iconId) => {
                const btn = document.getElementById(btnId);
                const input = document.getElementById(inputId);
                const icon = document.getElementById(iconId);
                if (btn && input && icon) {
                    btn.addEventListener('click', () => {
                        const isPass = input.getAttribute('type') === 'password';
                        input.setAttribute('type', isPass ? 'text' : 'password');
                        icon.className = isPass ? 'bi bi-eye-slash' : 'bi bi-eye';
                    });
                }
            };

            setupToggle('toggleNewPassBtn', 'new_password', 'toggleNewIcon');
            setupToggle('toggleConfirmPassBtn', 'confirm_password', 'toggleConfirmIcon');
        });
    </script>
</body>
</html>
