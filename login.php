<?php
require_once 'config/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        $authenticated = false;
        if ($user) {
            if (password_verify($password, $user['password'])) {
                $authenticated = true;
            } elseif ($password === $user['password']) {
                // Plain-text password fallback: auto-upgrade to password_hash
                $authenticated = true;
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $updateStmt = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
                $updateStmt->execute([$newHash, $user['user_id']]);
            }
        }

        if ($authenticated) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Shoe Store System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body.login-body {
            background-color: #090d16;
            background-image: 
                radial-gradient(at 10% 10%, rgba(79, 70, 229, 0.25) 0px, transparent 50%),
                radial-gradient(at 90% 90%, rgba(56, 189, 248, 0.2) 0px, transparent 50%),
                radial-gradient(at 50% 50%, rgba(16, 185, 129, 0.1) 0px, transparent 60%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        /* Ambient Glowing Background Orbs */
        .glow-orb-1 {
            position: absolute;
            width: 320px;
            height: 320px;
            background: rgba(79, 70, 229, 0.35);
            filter: blur(90px);
            border-radius: 50%;
            top: 5%;
            left: 10%;
            animation: floatOrb 8s infinite alternate ease-in-out;
            pointer-events: none;
        }

        .glow-orb-2 {
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(56, 189, 248, 0.3);
            filter: blur(85px);
            border-radius: 50%;
            bottom: 5%;
            right: 10%;
            animation: floatOrb 10s infinite alternate-reverse ease-in-out;
            pointer-events: none;
        }

        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(30px, -40px) scale(1.1); }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 18px !important;
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.45), 0 0 20px rgba(79, 70, 229, 0.15) !important;
            backdrop-filter: blur(20px);
            overflow: hidden;
            position: relative;
            z-index: 10;
        }

        .login-brand-icon {
            width: 62px;
            height: 62px;
            background: linear-gradient(135deg, #4f46e5, #38bdf8);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.8rem;
            box-shadow: 0 10px 24px rgba(79, 70, 229, 0.4);
            transition: transform 0.3s ease;
        }

        .login-card:hover .login-brand-icon {
            transform: scale(1.05) rotate(-3deg);
        }

        .toggle-password-btn {
            cursor: pointer;
            border-left: none;
            background-color: #f8fafc;
            transition: all 0.2s ease;
        }

        .toggle-password-btn:hover {
            color: var(--primary) !important;
            background-color: #f1f5f9;
        }

        .login-btn {
            background: linear-gradient(135deg, #4f46e5, #6366f1) !important;
            border: none !important;
            padding: 0.65rem 1rem !important;
            font-size: 0.92rem !important;
            border-radius: 10px !important;
            box-shadow: 0 6px 18px rgba(79, 70, 229, 0.35) !important;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        .login-btn:hover {
            background: linear-gradient(135deg, #4338ca, #4f46e5) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 10px 24px rgba(79, 70, 229, 0.45) !important;
        }

        .login-btn:active {
            transform: translateY(0) !important;
        }



        .form-control:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15) !important;
        }
    </style>
</head>
<body class="login-body py-4">
    <!-- Ambient Background Glows -->
    <div class="glow-orb-1"></div>
    <div class="glow-orb-2"></div>

    <div class="container position-relative" style="z-index: 10;">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-9 col-md-6 col-lg-4">
                
                <div class="card login-card border-0">
                    <div class="card-body p-4 p-sm-4">
                        
                        <!-- Header Brand Section -->
                        <div class="text-center mb-4">
                            <div class="login-brand-icon mb-3">
                                👟
                            </div>
                            <h1 class="h4 fw-bold text-dark mb-1">Shoe Store System</h1>
                            <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-2 py-1" style="font-size: 0.72rem;">
                                ⚡ Authorized Admin Portal
                            </span>
                        </div>

                        <!-- Alert Notice -->
                        <?php if ($error): ?>
                            <div class="alert alert-danger d-flex align-items-center py-2 px-3 mb-3 rounded-3" role="alert" style="font-size: 0.825rem;">
                                <i class="bi bi-exclamation-triangle-fill me-2 fs-6"></i>
                                <div><?= htmlspecialchars($error) ?></div>
                            </div>
                        <?php endif; ?>



                        <!-- Login Form -->
                        <form id="loginForm" method="POST" action="login.php" autocomplete="off">
                            
                            <!-- Username Field -->
                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold text-secondary small mb-1">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-person"></i></span>
                                    <input type="text" name="username" id="username" class="form-control border-start-0" placeholder="e.g. admin" required autofocus>
                                </div>
                            </div>

                            <!-- Password Field -->
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold text-secondary small mb-1">Password</label>
                                <div class="input-group mb-2">
                                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0" placeholder="••••••••" required>
                                    <span class="input-group-text toggle-password-btn text-muted" id="togglePasswordBtn" title="Toggle password visibility">
                                        <i class="bi bi-eye" id="toggleIcon"></i>
                                    </span>
                                </div>
                                <div class="text-end">
                                    <a href="forgot_password.php" class="text-decoration-none small text-primary fw-semibold">Forgot password?</a>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" id="submitBtn" class="btn btn-primary login-btn w-100 fw-semibold mb-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Dashboard
                            </button>
                        </form>

                    </div>
                </div>

                <!-- Footer Copyright -->
                <div class="text-center mt-3 text-white-50 small">
                    <small>&copy; <?= date('Y') ?> Shoe Store Management System. All rights reserved.</small>
                </div>

            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/auth.js"></script>
    <script>
        // Password Visibility Toggle Script
        document.addEventListener('DOMContentLoaded', () => {
            const togglePasswordBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            const quickDemoBtn = document.getElementById('quickDemoBtn');
            const usernameInput = document.getElementById('username');

            if (togglePasswordBtn && passwordInput) {
                togglePasswordBtn.addEventListener('click', () => {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    toggleIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
                });
            }


        });
    </script>
</body>
</html>