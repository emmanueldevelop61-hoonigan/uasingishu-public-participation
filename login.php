<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR phone = ? LIMIT 1");
        $stmt->execute([$email, $email]);
        $user = $stmt->fetch();

        if ($user) {
            // User found - verify password
            if (password_verify($password, $user['password_hash'])) {
                if ($user['status'] !== 'active') {
                    $error = 'Your account has been suspended. Please contact support.';
                } else {
                    // Login successful - set session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['user_type'] = $user['user_type'];
                    $_SESSION['user_email'] = $user['email'];

                    // Update last login
                    $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);

                    // Redirect based on role
                    if ($user['user_type'] === 'admin' || $user['user_type'] === 'official') {
                        redirect('dashboard.php');
                    } else {
                        redirect('dashboard.php');
                    }
                }
            } else {
                $error = 'Invalid password. Please try again.';
            }
        } else {
            $error = 'User not found. Please check your email or phone number.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Uasin Gishu Public Participation</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--gradient-hero);
            background-size: 200% 200%;
            animation: gradientShift 10s ease infinite;
            padding: 20px;
        }
        .auth-container {
            background: var(--white);
            border-radius: var(--radius-xl);
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: var(--shadow-xl);
        }
        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .auth-header .logo-icon {
            margin: 0 auto 15px;
            width: 60px;
            height: 60px;
            background: var(--gradient-accent);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: var(--dark);
        }
        .auth-header h2 {
            color: var(--dark);
            font-size: 1.8rem;
            margin-bottom: 5px;
        }
        .auth-header p {
            color: var(--gray);
        }
        .auth-footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid var(--light-gray);
        }
        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }
        .input-group {
            position: relative;
        }
        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }
        .input-group .form-input {
            padding-left: 45px;
        }
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        .remember-forgot label {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            color: var(--gray);
        }
        .remember-forgot a {
            color: var(--primary);
            text-decoration: none;
        }
        .test-accounts {
            background: var(--light-gray);
            border-radius: var(--radius);
            padding: 15px;
            margin-top: 20px;
            font-size: 0.85rem;
        }
        .test-accounts h4 {
            color: var(--dark);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        .test-accounts p {
            color: var(--gray);
            margin-bottom: 4px;
        }
        .test-accounts strong {
            color: var(--primary);
        }
    </style>
</head>
<body>
    <div class="auth-page">
        <div class="auth-container animate-fade-up">
            <div class="auth-header">
                <div class="logo-icon">
                    <i class="fas fa-landmark"></i>
                </div>
                <h2>Welcome Back</h2>
                <p>Sign in to your Uasin Gishu Public Participation account</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label class="form-label">Email or Phone Number</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" name="email" class="form-input" placeholder="Enter email or phone" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" class="form-input" placeholder="Enter password" required>
                    </div>
                </div>

                <div class="remember-forgot">
                    <label>
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="forgot-password.php">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>

            <div class="auth-footer">
                <p>Don't have an account? <a href="register.php">Create Account</a></p>
                <p style="margin-top: 10px;"><a href="index.php"><i class="fas fa-arrow-left"></i> Back to Home</a></p>
            </div>

            <!-- Test Accounts Box -->
            <div class="test-accounts">
                <h4><i class="fas fa-info-circle"></i> Test Accounts</h4>
                <p><strong>Admin:</strong> admin@uasingishu.go.ke / admin123</p>
                <p><strong>Citizen:</strong> citizen@test.com / citizen123</p>
            </div>
        </div>
    </div>
</body>
</html>
