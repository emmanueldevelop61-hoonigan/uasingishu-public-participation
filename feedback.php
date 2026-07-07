<?php
require_once 'config.php';

$error = '';
$success = '';
$reference = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = sanitize($_POST['category'] ?? 'general');
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $ward = sanitize($_POST['ward'] ?? '');
    $sub_county = sanitize($_POST['sub_county'] ?? '');
    $is_anonymous = isset($_POST['anonymous']) ? 1 : 0;

    if (empty($title) || empty($description)) {
        $error = 'Please fill in all required fields';
    } else {
        $reference = generateReference();
        $user_id = isLoggedIn() ? $_SESSION['user_id'] : null;

        $stmt = $pdo->prepare("INSERT INTO feedback (user_id, category, title, description, ward, sub_county, reference_number, is_anonymous) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        try {
            $stmt->execute([$user_id, $category, $title, $description, $ward, $sub_county, $reference, $is_anonymous]);
            $success = 'Your feedback has been submitted successfully!';
        } catch (PDOException $e) {
            $error = 'Failed to submit feedback. Please try again.';
        }
    }
}

$categories = [
    'service_complaint' => 'Service Complaint',
    'policy_input' => 'Policy Input/Suggestion',
    'project_grievance' => 'Project Grievance',
    'info_request' => 'Information Request',
    'corruption_report' => 'Corruption Report',
    'appreciation' => 'Appreciation/Compliment',
    'general' => 'General Inquiry'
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
    <title>Submit Feedback - Uasin Gishu Public Participation</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .page-header {
            background: var(--gradient-primary);
            color: var(--white);
            padding: 60px 20px;
            text-align: center;
        }
        .page-header h1 { font-size: 2.5rem; margin-bottom: 10px; }
        .page-header p { opacity: 0.9; font-size: 1.1rem; }
        .feedback-layout {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 40px;
        }
        .info-panel {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 25px;
            box-shadow: var(--shadow);
            height: fit-content;
        }
        .info-panel h3 {
            color: var(--primary);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--light-gray);
        }
        .info-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .info-item i {
            color: var(--accent);
            font-size: 1.2rem;
            margin-top: 3px;
        }
        .info-item div strong { color: var(--dark); display: block; margin-bottom: 3px; }
        .info-item div { color: var(--gray); font-size: 0.9rem; }
        .reference-box {
            background: var(--gradient-success);
            color: var(--white);
            padding: 20px;
            border-radius: var(--radius);
            text-align: center;
            margin-top: 20px;
        }
        .reference-box h4 { margin-bottom: 10px; }
        .reference-number {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: 2px;
        }
        @media (max-width: 768px) {
            .feedback-layout { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-top">
            <div class="header-top-content">
                <div class="header-contact">
                    <span><i class="fas fa-phone"></i> 053-2016000</span>
                    <span><i class="fas fa-envelope"></i> info@uasingishu.go.ke</span>
                </div>
                <div class="header-social">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <nav class="nav-main">
            <a href="index.php" class="logo">
                <div class="logo-icon"><i class="fas fa-landmark"></i></div>
                <div class="logo-text">Uasin Gishu<span>Public Participation</span></div>
            </a>
            <button class="menu-toggle" onclick="toggleMenu()"><i class="fas fa-bars"></i></button>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="participate.php">Participate</a></li>
                <li><a href="budget.php">Budget</a></li>
                <li><a href="events.php">Events</a></li>
                <li><a href="feedback.php" class="active">Feedback</a></li>
                <?php if(isLoggedIn()): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="nav-cta"><i class="fas fa-user"></i> Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <div class="page-header">
        <h1><i class="fas fa-comment-dots"></i> Submit Feedback</h1>
        <p>Share your concerns, suggestions, or compliments with the county government</p>
    </div>

    <div class="feedback-layout">
        <div>
            <?php if($error): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
                <div class="reference-box">
                    <h4><i class="fas fa-ticket-alt"></i> Your Reference Number</h4>
                    <div class="reference-number"><?php echo $reference; ?></div>
                    <p style="margin-top: 10px; font-size: 0.9rem;">Please save this number to track your submission</p>
                </div>
            <?php else: ?>
            <div class="form-container" style="max-width: 100%;">
                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label">Feedback Category *</label>
                        <select name="category" class="form-select" required>
                            <?php foreach($categories as $key => $label): ?>
                            <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Title/Subject *</label>
                        <input type="text" name="title" class="form-input" placeholder="Brief title of your feedback" required>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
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

                    <div class="form-group">
                        <label class="form-label">Description *</label>
                        <textarea name="description" class="form-textarea" placeholder="Please describe your feedback in detail..." required></textarea>
                        <p class="form-hint">Be as specific as possible. Include dates, locations, and names if relevant.</p>
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                            <input type="checkbox" name="anonymous" value="1">
                            <span>Submit anonymously (your identity will not be recorded)</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        <i class="fas fa-paper-plane"></i> Submit Feedback
                    </button>
                </form>
            </div>
            <?php endif; ?>
        </div>

        <div class="info-panel">
            <h3><i class="fas fa-info-circle"></i> How It Works</h3>

            <div class="info-item">
                <i class="fas fa-edit"></i>
                <div>
                    <strong>1. Submit</strong>
                    Fill in the form with details about your concern or suggestion
                </div>
            </div>

            <div class="info-item">
                <i class="fas fa-ticket-alt"></i>
                <div>
                    <strong>2. Get Reference</strong>
                    Receive a unique reference number to track your submission
                </div>
            </div>

            <div class="info-item">
                <i class="fas fa-tasks"></i>
                <div>
                    <strong>3. We Review</strong>
                    County officials review and assign your feedback within 3 days
                </div>
            </div>

            <div class="info-item">
                <i class="fas fa-reply"></i>
                <div>
                    <strong>4. Response</strong>
                    Receive a response within 21 working days
                </div>
            </div>

            <div class="info-item">
                <i class="fas fa-shield-alt"></i>
                <div>
                    <strong>Your Privacy</strong>
                    All submissions are confidential. Anonymous reports are fully protected.
                </div>
            </div>

            <div style="background: var(--light-gray); padding: 15px; border-radius: var(--radius); margin-top: 15px;">
                <strong style="color: var(--dark); display: block; margin-bottom: 8px;">
                    <i class="fas fa-phone-alt" style="color: var(--accent);"></i> Other Ways to Reach Us
                </strong>
                <p style="font-size: 0.85rem; color: var(--gray); margin-bottom: 5px;">
                    <i class="fas fa-sms"></i> SMS: 20880<br>
                    <i class="fas fa-phone"></i> Hotline: 0800-XXX-XXX<br>
                    <i class="fas fa-envelope"></i> Email: publicparticipation@uasingishu.go.ke
                </p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-brand">
                <h3><i class="fas fa-landmark"></i> Uasin Gishu County</h3>
                <p>Empowering citizens through meaningful participation in governance.</p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="participate.php"><i class="fas fa-hands-helping"></i> Participate</a></li>
                    <li><a href="budget.php"><i class="fas fa-chart-pie"></i> Budget</a></li>
                    <li><a href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Contact</h4>
                <ul>
                    <li><a href="#"><i class="fas fa-map-marker-alt"></i> County HQ, Eldoret</a></li>
                    <li><a href="#"><i class="fas fa-phone"></i> 053-2016000</a></li>
                    <li><a href="#"><i class="fas fa-envelope"></i> info@uasingishu.go.ke</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p> 2026 County Government of Uasin Gishu. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            document.getElementById('navLinks').classList.toggle('active');
        }
    </script>
</body>
</html>
