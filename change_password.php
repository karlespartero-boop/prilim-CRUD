<?php
require_once 'includes/auth_check.php';

$message = '';
$error = '';

$user_id = $_SESSION['user_id'] ?? 1;
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'update_profile';
    
    if ($action === 'update_profile') {
        $current_pass = $_POST['current_password'] ?? '';
        $new_username = trim($_POST['username'] ?? '');
        $new_pass     = $_POST['new_password'] ?? '';
        $confirm_pass = $_POST['confirm_password'] ?? '';

        if (!$user) {
            $error = "User profile not found.";
        } elseif (empty($current_pass)) {
            $error = "Current password is required to save changes.";
        } elseif (!password_verify($current_pass, $user['password']) && $current_pass !== $user['password']) {
            $error = "Incorrect current password. Verification failed.";
        } else {
            // Check username uniqueness if changed
            if ($new_username !== $user['username']) {
                $checkUser = $pdo->prepare("SELECT user_id FROM users WHERE username = ? AND user_id != ?");
                $checkUser->execute([$new_username, $user_id]);
                if ($checkUser->fetch()) {
                    $error = "Username '{$new_username}' is already taken by another account.";
                }
            }

            if (!$error) {
                if (!empty($new_pass)) {
                    if ($new_pass !== $confirm_pass) {
                        $error = "New password and confirmation password do not match.";
                    } elseif (strlen($new_pass) < 4) {
                        $error = "New password must be at least 4 characters long.";
                    } else {
                        $hashed_password = password_hash($new_pass, PASSWORD_DEFAULT);
                        $update = $pdo->prepare("UPDATE users SET username = ?, password = ? WHERE user_id = ?");
                        $update->execute([$new_username, $hashed_password, $user_id]);
                        $message = "Profile credentials & password updated successfully!";
                    }
                } else {
                    $update = $pdo->prepare("UPDATE users SET username = ? WHERE user_id = ?");
                    $update->execute([$new_username, $user_id]);
                    $message = "Username updated successfully!";
                }

                if (!$error) {
                    $_SESSION['username'] = $new_username;
                    // Refresh user data
                    $stmt->execute([$user_id]);
                    $user = $stmt->fetch();
                }
            }
        }
    }
}

// User Meta Information
$created_date = !empty($user['created_at']) ? date('M d, Y', strtotime($user['created_at'])) : 'Active Admin';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown Web Browser';
$client_ip = $_SERVER['REMOTE_ADDR'] === '::1' ? '127.0.0.1 (Localhost)' : ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings - Shoe Store System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .profile-avatar-box {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #4f46e5, #38bdf8);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 2rem;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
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
<body class="bg-light">
    <?php include 'includes/sidebar.php'; ?>

    <div class="container-fluid px-3 px-lg-4 pb-5">
        
        <!-- Header Banner -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1"><i class="bi bi-person-gear me-2 text-primary"></i>Account Settings</h1>
                <p class="text-muted mb-0">Manage your administrative credentials, security password, and session settings.</p>
            </div>
            <div>
                <span class="badge bg-primary bg-opacity-10 text-primary fs-6 px-3 py-2">
                    <i class="bi bi-shield-check me-1"></i> Admin Security Active
                </span>
            </div>
        </div>

        <!-- Alert Notifications -->
        <?php if ($message): ?>
            <div class="alert alert-success d-flex align-items-center mb-4 border-0 shadow-sm rounded-3" role="alert">
                <i class="bi bi-check-circle-fill me-2 fs-5 text-success"></i>
                <div class="fw-semibold"><?= htmlspecialchars($message) ?></div>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger d-flex align-items-center mb-4 border-0 shadow-sm rounded-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5 text-danger"></i>
                <div class="fw-semibold"><?= htmlspecialchars($error) ?></div>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Left Column: User Profile Overview Card -->
            <div class="col-12 col-lg-4">
                
                <!-- Profile Summary Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4 text-center">
                        <div class="d-flex justify-content-center mb-3">
                            <div class="profile-avatar-box">
                                👤
                            </div>
                        </div>
                        <h3 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($user['username'] ?? $_SESSION['username']) ?></h3>
                        <span class="badge bg-primary rounded-pill mb-3">System Administrator</span>
                        
                        <div class="border-top pt-3 text-start small">
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">User ID:</span>
                                <span class="fw-bold text-dark">#<?= htmlspecialchars($user['user_id'] ?? 1) ?></span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Account Created:</span>
                                <span class="fw-bold text-dark"><?= $created_date ?></span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Access Level:</span>
                                <span class="badge bg-success">Full Administrator</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Session Security Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h2 class="h6 fw-bold mb-0"><i class="bi bi-laptop me-2 text-info"></i>Active Login Session</h2>
                    </div>
                    <div class="card-body p-3 small">
                        <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded mb-2 border">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-broadcast text-success fs-5"></i>
                                <div>
                                    <strong class="d-block text-dark">IP Address</strong>
                                    <span class="text-muted"><?= htmlspecialchars($client_ip) ?></span>
                                </div>
                            </div>
                            <span class="badge bg-success bg-opacity-10 text-success">Active Now</span>
                        </div>
                        <p class="text-muted mb-3" style="font-size: 0.78rem;">
                            <strong>User Agent:</strong> <?= htmlspecialchars(substr($user_agent, 0, 65)) ?>...
                        </p>
                        <div class="d-grid">
                            <a href="logout.php" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i> Sign Out Current Session
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Update Credentials Form -->
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                        <h2 class="h5 fw-bold mb-0"><i class="bi bi-shield-lock me-2 text-primary"></i>Update Account Credentials</h2>
                        <span class="text-muted small"><i class="bi bi-info-circle me-1"></i>Security verification required</span>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="change_password.php" autocomplete="off">
                            <input type="hidden" name="action" value="update_profile">

                            <!-- Username Field -->
                            <div class="mb-4">
                                <label for="username" class="form-label fw-bold text-dark small">Administrator Username <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-person"></i></span>
                                    <input type="text" name="username" id="username" class="form-control" value="<?= htmlspecialchars($user['username'] ?? $_SESSION['username']) ?>" required>
                                </div>
                                <div class="form-text">This username is used to log in to the admin panel.</div>
                            </div>

                            <hr class="my-4 text-muted opacity-25">

                            <!-- Password Section Header -->
                            <div class="mb-3">
                                <h6 class="fw-bold text-primary mb-1"><i class="bi bi-key me-1"></i>Change Password Options</h6>
                                <p class="text-muted small mb-0">Leave the new password fields blank if you only wish to update your username.</p>
                            </div>

                            <!-- Current Password Field (Verification) -->
                            <div class="mb-3">
                                <label for="current_password" class="form-label fw-bold text-dark small">Current Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="current_password" id="current_password" class="form-control border-end-0" placeholder="Enter current password to authorize changes" required>
                                    <span class="input-group-text toggle-password-btn text-muted" id="toggleCurrentBtn">
                                        <i class="bi bi-eye" id="toggleCurrentIcon"></i>
                                    </span>
                                </div>
                            </div>

                            <!-- New Password Field -->
                            <div class="row g-3 mb-4">
                                <div class="col-12 col-md-6">
                                    <label for="new_password" class="form-label fw-bold text-dark small">New Password (Optional)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted"><i class="bi bi-key-fill"></i></span>
                                        <input type="password" name="new_password" id="new_password" class="form-control border-end-0" placeholder="Enter new password">
                                        <span class="input-group-text toggle-password-btn text-muted" id="toggleNewBtn">
                                            <i class="bi bi-eye" id="toggleNewIcon"></i>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="confirm_password" class="form-label fw-bold text-dark small">Confirm New Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted"><i class="bi bi-shield-check"></i></span>
                                        <input type="password" name="confirm_password" id="confirm_password" class="form-control border-end-0" placeholder="Re-enter new password">
                                        <span class="input-group-text toggle-password-btn text-muted" id="toggleConfirmBtn">
                                            <i class="bi bi-eye" id="toggleConfirmIcon"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-2">
                                <a href="index.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
                                </a>
                                <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                    <i class="bi bi-save me-1"></i> Save Account Settings
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        // Password Visibility Toggle Script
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

            setupToggle('toggleCurrentBtn', 'current_password', 'toggleCurrentIcon');
            setupToggle('toggleNewBtn', 'new_password', 'toggleNewIcon');
            setupToggle('toggleConfirmBtn', 'confirm_password', 'toggleConfirmIcon');
        });
    </script>
</body>
</html>