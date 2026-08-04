<?php
require_once 'includes/auth_check.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_pass = $_POST['current_password'] ?? '';
    $new_username = trim($_POST['username'] ?? '');
    $new_pass     = $_POST['new_password'] ?? '';

    // Fetch current logged-in user details
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if ($user && (password_verify($current_pass, $user['password']) || $current_pass === $user['password'])) {
        // If a new password was provided, update both username and password
        if (!empty($new_pass)) {
            $hashed_password = password_hash($new_pass, PASSWORD_DEFAULT);
            $update = $pdo->prepare("UPDATE users SET username = ?, password = ? WHERE user_id = ?");
            $update->execute([$new_username, $hashed_password, $_SESSION['user_id']]);
        } else {
            // Update username only
            $update = $pdo->prepare("UPDATE users SET username = ? WHERE user_id = ?");
            $update->execute([$new_username, $_SESSION['user_id']]);
        }

        // Update active session username
        $_SESSION['username'] = $new_username;
        $message = "Account updated successfully!";
    } else {
        $error = "Incorrect current password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings - Shoe Store System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <?php include 'includes/sidebar.php'; ?>
    <div class="container-fluid px-4 pb-5">
        <div class="mb-4">
            <h1 class="h3 fw-bold mb-1">Account Settings</h1>
            <p class="text-muted mb-0">Update your username or reset your account login password.</p>
        </div>

        <div class="row">
            <div class="col-md-8 col-lg-6 col-xl-5 mx-auto">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h2 class="h5 fw-bold mb-0"><i class="bi bi-shield-lock me-2 text-primary"></i>Update Account Credentials</h2>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($message): ?>
                            <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                                <div><?= htmlspecialchars($message) ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if ($error): ?>
                            <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                                <div><?= htmlspecialchars($error) ?></div>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="change_password.php">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($_SESSION['username']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Current Password <span class="text-danger">*</span></label>
                                <input type="password" name="current_password" class="form-control" placeholder="Enter current password" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">New Password</label>
                                <input type="password" name="new_password" class="form-control" placeholder="Enter new password (optional)">
                                <div class="form-text">Leave blank if you only want to update your username.</div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2">
                                <i class="bi bi-save me-1"></i> Update Profile Settings
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>