<?php
require_once 'config.php';

// Check if admin is logged in
if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $id_number = sanitize($_POST['id_number'] ?? '');
    $department = sanitize($_POST['department'] ?? '');
    $role = sanitize($_POST['role'] ?? 'official');
    $ward = sanitize($_POST['ward'] ?? '');
    $sub_county = sanitize($_POST['sub_county'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation
    if (empty($full_name) || empty($email) || empty($phone) || empty($password)) {
        $error = 'Please fill in all required fields';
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
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, id_number, department, ward, sub_county, password_hash, user_type, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')");

            try {
                $stmt->execute([$full_name, $email, $phone, $id_number, $department, $ward, $sub_county, $password_hash, $role]);
                $success = "Account created successfully for " . $full_name . "!";
            } catch (PDOException $e) {
                $error = 'Failed to create account. Please try again.';
            }
        }
    }
}

// Fetch all officials for display
$stmt = $pdo->query("SELECT id, full_name, email, phone, user_type, department, ward, sub_county, status, created_at FROM users WHERE user_type IN ('admin', 'official') ORDER BY created_at DESC");
$officials = $stmt->fetchAll();

$departments = [
    'Public Participation',
    'Health Services',
    'Education',
    'Agriculture',
    'Roads & Transport',
    'Water & Environment',
    'Finance & Economic Planning',
    'Trade & Industry',
    'Lands & Physical Planning',
    'Youth & Sports',
    'Gender & Social Services',
    'ICT & e-Government'
];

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
    <title>Create Official Account - Admin Panel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background: var(--dark);
            color: var(--white);
            padding: 25px 0;
            position: fixed;
            height: 100vh;
            width: 260px;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 0 25px 20px;
            border-bottom: 1px solid #374151;
            margin-bottom: 20px;
        }
        .sidebar-brand a {
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-brand .logo-icon {
            width: 35px;
            height: 35px;
            background: var(--gradient-accent);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }
        .sidebar-brand .logo-text {
            font-size: 0.95rem;
            font-weight: 700;
            line-height: 1.2;
        }
        .sidebar-brand .logo-text span {
            display: block;
            font-size: 0.65rem;
            font-weight: 400;
            opacity: 0.8;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0 15px;
        }
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        .sidebar-menu a {
            color: #9ca3af;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: var(--primary);
            color: var(--white);
        }
        .sidebar-menu .logout {
            margin-top: 20px;
            border-top: 1px solid #374151;
            padding-top: 15px;
        }
        .sidebar-menu .logout a {
            color: #ef4444;
        }
        .sidebar-menu .logout a:hover {
            background: #ef4444;
            color: var(--white);
        }
        .main-content {
            margin-left: 260px;
            padding: 30px;
            background: var(--light-gray);
            min-height: 100vh;
        }
        .page-header-bar {
            background: var(--white);
            border-radius: 16px;
            padding: 25px 30px;
            margin-bottom: 25px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .page-header-bar h1 {
            font-size: 1.5rem;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .page-header-bar h1 i {
            color: var(--accent);
        }
        .admin-badge {
            background: var(--gradient-accent);
            color: var(--dark);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1.3fr;
            gap: 25px;
        }
        .form-card {
            background: var(--white);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            height: fit-content;
        }
        .form-card h2 {
            font-size: 1.2rem;
            color: var(--dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-card h2 i {
            color: var(--primary);
        }
        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: var(--dark);
            font-size: 0.85rem;
        }
        .form-input,
        .form-select {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s;
            font-family: inherit;
        }
        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        .password-group {
            position: relative;
        }
        .generate-btn {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--light-gray);
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.75rem;
            cursor: pointer;
            color: var(--gray);
            transition: all 0.3s;
        }
        .generate-btn:hover {
            background: var(--primary);
            color: white;
        }
        .officials-table-card {
            background: var(--white);
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .officials-table-card h2 {
            font-size: 1.2rem;
            color: var(--dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .officials-table-card h2 i {
            color: var(--secondary);
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th {
            background: var(--light-gray);
            padding: 12px;
            text-align: left;
            font-size: 0.75rem;
            text-transform: uppercase;
            color: var(--gray);
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .data-table td {
            padding: 12px;
            border-bottom: 1px solid var(--light-gray);
            font-size: 0.85rem;
        }
        .data-table tr:hover {
            background: var(--light-gray);
        }
        .role-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .role-admin {
            background: #fee2e2;
            color: #991b1b;
        }
        .role-official {
            background: #dbeafe;
            color: #1e40af;
        }
        .status-active {
            background: #d1fae5;
            color: #065f46;
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
        }
        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-grid">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <a href="index.php">
                    <div class="logo-icon"><i class="fas fa-landmark"></i></div>
                    <div class="logo-text">
                        Uasin Gishu
                        <span>Public Participation</span>
                    </div>
                </a>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="feedback.php"><i class="fas fa-comment-dots"></i> Submit Feedback</a></li>
                <li><a href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
                <li><a href="budget.php"><i class="fas fa-chart-pie"></i> Budget</a></li>
                <li><a href="admin-users.php"><i class="fas fa-users"></i> Manage Users</a></li>
                <li><a href="admin-feedback.php"><i class="fas fa-tasks"></i> All Feedback</a></li>
                <li><a href="admin-events.php"><i class="fas fa-calendar-plus"></i> Manage Events</a></li>
                <li><a href="admin-consultations.php"><i class="fas fa-poll"></i> Consultations</a></li>
                <li><a href="admin-create-official.php" class="active"><i class="fas fa-user-plus"></i> Create Official</a></li>
                <li><a href="profile.php"><i class="fas fa-user-cog"></i> Profile Settings</a></li>
                <li class="logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header-bar">
                <h1><i class="fas fa-user-plus"></i> Create Official Account</h1>
                <span class="admin-badge"><i class="fas fa-shield-alt"></i> Admin Panel</span>
            </div>

            <?php if($error): ?>
                <div class="alert alert-error" style="margin-bottom: 20px;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success" style="margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <div class="content-grid">
                <!-- Create Form -->
                <div class="form-card">
                    <h2><i class="fas fa-user-tie"></i> New Official Details</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="full_name" class="form-input" placeholder="e.g. John Kipchirchir" required>
                        </div>

                        <div class="two-col">
                            <div class="form-group">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-input" placeholder="official@uasingishu.go.ke" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" name="phone" class="form-input" placeholder="07XX XXX XXX" required>
                            </div>
                        </div>

                        <div class="two-col">
                            <div class="form-group">
                                <label class="form-label">National ID</label>
                                <input type="text" name="id_number" class="form-input" placeholder="ID Number">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Department *</label>
                                <select name="department" class="form-select" required>
                                    <option value="">Select Department</option>
                                    <?php foreach($departments as $dept): ?>
                                    <option value="<?php echo $dept; ?>"><?php echo $dept; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="two-col">
                            <div class="form-group">
                                <label class="form-label">Role *</label>
                                <select name="role" class="form-select" required>
                                    <option value="official">County Official</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Sub-County</label>
                                <select name="sub_county" class="form-select">
                                    <option value="">Select Sub-County</option>
                                    <?php foreach($sub_counties as $sc): ?>
                                    <option value="<?php echo $sc; ?>"><?php echo $sc; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Ward (if applicable)</label>
                            <select name="ward" class="form-select">
                                <option value="">Select Ward</option>
                                <?php foreach($wards as $w): ?>
                                <option value="<?php echo $w; ?>"><?php echo $w; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Password *</label>
                            <div class="password-group">
                                <input type="text" name="password" id="password" class="form-input" placeholder="Min 6 characters" required>
                                <button type="button" class="generate-btn" onclick="generatePassword()">
                                    <i class="fas fa-magic"></i> Generate
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 10px;">
                            <i class="fas fa-user-plus"></i> Create Official Account
                        </button>
                    </form>
                </div>

                <!-- Officials List -->
                <div class="officials-table-card">
                    <h2><i class="fas fa-users-cog"></i> County Officials (<?php echo count($officials); ?>)</h2>
                    <div style="overflow-x: auto;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th>Department</th>
                                    <th>Contact</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($officials as $official): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo sanitize($official['full_name']); ?></strong><br>
                                        <small style="color: var(--gray);"><?php echo sanitize($official['ward'] ?? $official['sub_county'] ?? 'County HQ'); ?></small>
                                    </td>
                                    <td>
                                        <span class="role-badge role-<?php echo $official['user_type']; ?>">
                                            <?php echo ucfirst($official['user_type']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo sanitize($official['department'] ?? 'N/A'); ?></td>
                                    <td>
                                        <small><?php echo sanitize($official['email']); ?><br>
                                        <?php echo sanitize($official['phone']); ?></small>
                                    </td>
                                    <td><span class="status-active"><?php echo ucfirst($official['status']); ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function generatePassword() {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%';
            let password = '';
            for (let i = 0; i < 10; i++) {
                password += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>
