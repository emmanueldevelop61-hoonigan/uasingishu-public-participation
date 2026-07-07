<?php
// Password Reset Tool - Run this once to fix any password issues
require_once 'config.php';

// Only run if admin is logged in, or delete this file after use
if (!isAdmin()) {
    echo "<div style='padding: 20px; font-family: sans-serif;'>";
    echo "<h2>Password Reset Tool</h2>";
    echo "<p style='color: red;'>You must be logged in as admin to use this tool.</p>";
    echo "<a href='login.php'>Go to Login</a>";
    echo "</div>";
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'] ?? '';
    $new_password = $_POST['new_password'] ?? '';

    if (!empty($user_id) && !empty($new_password) && strlen($new_password) >= 6) {
        $hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $stmt->execute([$hash, $user_id]);
        $message = "Password updated successfully!";
    } else {
        $message = "Please select a user and enter a password (min 6 chars).";
    }
}

// Get all users
$users = $pdo->query("SELECT id, full_name, email, user_type FROM users ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Password Reset Tool</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 40px; background: #f3f4f6; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { color: #1e40af; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #1f2937; }
        select, input { width: 100%; padding: 10px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 1rem; }
        button { background: linear-gradient(135deg, #f59e0b, #f97316); color: #1f2937; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 700; cursor: pointer; width: 100%; }
        .success { background: #d1fae5; color: #065f46; padding: 12px; border-radius: 8px; margin-bottom: 15px; }
        .error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #1e40af; color: white; padding: 10px; text-align: left; font-size: 0.8rem; }
        td { padding: 10px; border-bottom: 1px solid #e5e7eb; font-size: 0.9rem; }
        .warning { background: #fef3c7; color: #92400e; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-key"></i> Password Reset Tool</h2>

        <div class="warning">
            <strong>Warning:</strong> This tool resets passwords. Only use for legitimate purposes. Delete this file after use.
        </div>

        <?php if($message): ?>
            <div class="<?php echo strpos($message, 'successfully') !== false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Select User</label>
                <select name="user_id" required>
                    <option value="">-- Select a user --</option>
                    <?php foreach($users as $u): ?>
                    <option value="<?php echo $u['id']; ?>">
                        <?php echo htmlspecialchars($u['full_name']); ?> 
                        (<?php echo $u['email']; ?>) - <?php echo ucfirst($u['user_type']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>New Password (min 6 characters)</label>
                <input type="text" name="new_password" placeholder="Enter new password" required minlength="6">
            </div>

            <button type="submit">Reset Password</button>
        </form>

        <h3 style="margin-top: 30px; color: #1f2937;">All Users</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Type</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $u): ?>
                <tr>
                    <td><?php echo $u['id']; ?></td>
                    <td><?php echo htmlspecialchars($u['full_name']); ?></td>
                    <td><?php echo $u['email']; ?></td>
                    <td><?php echo ucfirst($u['user_type']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p style="margin-top: 20px;"><a href="dashboard.php">Back to Dashboard</a></p>
    </div>
</body>
</html>
