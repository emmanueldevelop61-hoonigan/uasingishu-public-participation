<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $id_number = sanitize($_POST['id_number'] ?? '');
    $ward = sanitize($_POST['ward'] ?? '');
    $sub_county = sanitize($_POST['sub_county'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($full_name) || empty($email) || empty($phone) || empty($password)) {
        $error = 'Please fill in all required fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        // Check if email or phone exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
        $stmt->execute([$email, $phone]);
        if ($stmt->fetch()) {
            $error = 'Email or phone number already registered';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, id_number, ward, sub_county, password_hash, user_type) VALUES (?, ?, ?, ?, ?, ?, ?, 'citizen')");

            try {
                $stmt->execute([$full_name, $email, $phone, $id_number, $ward, $sub_county, $password_hash]);
                $success = 'Account created successfully! Please login.';
            } catch (PDOException $e) {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

$wards = ['Soy Ward', 'Kipsombe Ward', 'Mois Bridge Ward', 'Ziwa Ward', 'Kapkures Ward', 'Kapsaos Ward',
          'Turbo Ward', 'Kamagut Ward', 'Huruma Ward', 'Kapsaret Ward', 'Ngeria Ward', 'Ainabkoi Ward',
          'Kapsoya Ward', 'Kaptagat Ward', 'Moiben Ward', 'Sergoit Ward', 'Karuna Ward', 'Meibeki Ward',
          'Kesses Ward', 'Cheptiret Ward', 'Tulwet Ward', 'Tarakwa Ward', 'Tembelio Ward', 'Olare Ward'];

$sub_counties = ['Soy', 'Turbo', 'Moiben', 'Ainabkoi', 'Kapseret', 'Kesses'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Uasin Gishu Public Participation</title>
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
            max-width: 500px;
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
            font-size: 1.8rem;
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
        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        @media (max-width: 480px) {
            .two-col { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="auth-page">
        <div class="auth-container animate-fade-up">
            <div class="auth-header">
                <div class="logo-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h2>Create Account</h2>
                <p>Join the Uasin Gishu Public Participation platform</p>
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

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="full_name" class="form-input" placeholder="Enter your full name" required>
                </div>

                <div class="two-col">
                    <div class="form-group">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" class="form-input" placeholder="your@email.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number *</label>
                        <input type="tel" name="phone" class="form-input" placeholder="07XX XXX XXX" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">National ID Number</label>
                    <input type="text" name="id_number" class="form-input" placeholder="Enter ID number">
                </div>

                <div class="two-col">
                    <div class="form-group">
                        <label class="form-label">Sub-County</label>
                        <select name="sub_county" class="form-select">
                            <option value="">Select Sub-County</option>
                            <?php foreach($sub_counties as $sc): ?>
                            <option value="<?php echo $sc; ?>"><?php echo $sc; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ward</label>
                        <select name="ward" class="form-select">
                            <option value="">Select Ward</option>
                            <?php foreach($wards as $w): ?>
                            <option value="<?php echo $w; ?>"><?php echo $w; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="two-col">
                    <div class="form-group">
                        <label class="form-label">Password *</label>
                        <input type="password" name="password" class="form-input" placeholder="Min 6 characters" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm Password *</label>
                        <input type="password" name="confirm_password" class="form-input" placeholder="Repeat password" required>
                    </div>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer; font-size: 0.9rem; color: var(--gray);">
                        <input type="checkbox" required style="margin-top: 3px;">
                        <span>I agree to the <a href="#" style="color: var(--primary);">Terms of Service</a> and <a href="#" style="color: var(--primary);">Privacy Policy</a></span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>

            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Sign In</a></p>
                <p style="margin-top: 10px;"><a href="index.php"><i class="fas fa-arrow-left"></i> Back to Home</a></p>
            </div>
        </div>
    </div>
</body>
</html>
