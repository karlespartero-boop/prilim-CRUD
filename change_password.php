<?php
require_once 'auth_check.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_pass = $_POST['current_password'] ?? '';
    $new_username = trim($_POST['admin'] ?? '');
    $new_pass     = $_POST['admin123'] ?? '';

    // Fetch current logged-in user details
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if ($user && password_verify($current_pass, $user['password'])) {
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
    <title>Account Settings - Shoe Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1>Change Username & Password</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Update your account credentials below.</p>

        <div class="card-panel" style="max-width: 480px;">
            <?php if ($message): ?>
                <div style="background-color: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem; font-size: 0.9rem;">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div style="background-color: #fef2f2; color: #ef4444; border: 1px solid #fecaca; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem; font-size: 0.9rem;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="change_password.php">
                <div class="form-group" style="margin-bottom: 1.2rem;">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($_SESSION['username']) ?>" required>
                </div>

                <div class="form-group" style="margin-bottom: 1.2rem;">
                    <label>Current Password <span style="color: var(--danger);">*</span></label>
                    <input type="password" name="current_password" placeholder="Enter current password" required>
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label>New Password <small style="color: var(--text-muted);">(leave blank to keep current)</small></label>
                    <input type="password" name="new_password" placeholder="Enter new password">
                </div>

                <button type="submit" class="btn-primary">Update Profile</button>
            </form>
        </div>
    </div>
</body>
</html>