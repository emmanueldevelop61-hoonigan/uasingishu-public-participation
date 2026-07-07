<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participate - Uasin Gishu Public Participation</title>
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
        .participate-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .channel-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }
        .channel-card {
            background: var(--white);
            border-radius: var(--radius-xl);
            padding: 35px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border: 2px solid transparent;
        }
        .channel-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-light);
        }
        .channel-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 20px;
            color: var(--white);
        }
        .channel-card h3 {
            font-size: 1.3rem;
            margin-bottom: 12px;
            color: var(--dark);
        }
        .channel-card p {
            color: var(--gray);
            font-size: 0.95rem;
            margin-bottom: 20px;
        }
        .ussd-box {
            background: var(--dark);
            color: var(--white);
            border-radius: var(--radius-xl);
            padding: 50px;
            text-align: center;
            margin-bottom: 50px;
        }
        .ussd-code {
            font-size: 3rem;
            font-weight: 800;
            color: var(--accent-light);
            letter-spacing: 5px;
            margin: 20px 0;
        }
        .steps-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .step-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 25px;
            text-align: center;
            position: relative;
            box-shadow: var(--shadow);
        }
        .step-number {
            width: 40px;
            height: 40px;
            background: var(--gradient-accent);
            color: var(--dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            margin: 0 auto 15px;
        }
    </style>
</head>
<body>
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
                <li><a href="participate.php" class="active">Participate</a></li>
                <li><a href="budget.php">Budget</a></li>
                <li><a href="events.php">Events</a></li>
                <li><a href="feedback.php">Feedback</a></li>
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
        <h1><i class="fas fa-hands-helping"></i> How to Participate</h1>
        <p>Multiple channels to engage with your county government</p>
    </div>

    <div class="participate-section">
        <!-- Digital Channels -->
        <div class="section-header" style="margin-bottom: 30px;">
            <div class="section-tag">Digital</div>
            <h2 class="section-title">Online <span>Channels</span></h2>
        </div>
        <div class="channel-grid">
            <div class="channel-card">
                <div class="channel-icon" style="background: var(--gradient-primary);"><i class="fas fa-globe"></i></div>
                <h3>Website Portal</h3>
                <p>Access all services through our official website. Submit feedback, register for events, and download documents.</p>
                <a href="index.php" class="btn btn-primary btn-sm">Visit Portal</a>
            </div>
            <div class="channel-card">
                <div class="channel-icon" style="background: var(--gradient-success);"><i class="fas fa-mobile-alt"></i></div>
                <h3>Mobile App</h3>
                <p>Download our Android and iOS apps for on-the-go access to county services and notifications.</p>
                <a href="#" class="btn btn-success btn-sm">Download App</a>
            </div>
            <div class="channel-card">
                <div class="channel-icon" style="background: var(--gradient-accent);"><i class="fas fa-comment"></i></div>
                <h3>Social Media</h3>
                <p>Follow us on Facebook, Twitter, YouTube, and WhatsApp for updates and live Q&A sessions.</p>
                <a href="#" class="btn btn-primary btn-sm" style="background: var(--gradient-accent); color: var(--dark);">Follow Us</a>
            </div>
            <div class="channel-card">
                <div class="channel-icon" style="background: linear-gradient(135deg, #7c3aed, #a78bfa);"><i class="fas fa-envelope"></i></div>
                <h3>Email</h3>
                <p>Send detailed submissions and documents via email to our dedicated public participation address.</p>
                <a href="mailto:publicparticipation@uasingishu.go.ke" class="btn btn-primary btn-sm">Send Email</a>
            </div>
        </div>

        <!-- USSD Section -->
        <div class="ussd-box">
            <h2 style="font-size: 1.8rem; margin-bottom: 10px;"><i class="fas fa-mobile"></i> No Smartphone? No Problem!</h2>
            <p style="opacity: 0.9;">Use our USSD service on any mobile phone</p>
            <div class="ussd-code">*384#</div>
            <p style="opacity: 0.8; max-width: 500px; margin: 0 auto;">
                Dial *384# on any phone to access services, submit feedback, check event dates, 
                and receive notifications. Works on Safaricom, Airtel, and Telkom.
            </p>
        </div>

        <!-- Physical Channels -->
        <div class="section-header" style="margin-bottom: 30px;">
            <div class="section-tag">In-Person</div>
            <h2 class="section-title">Physical <span>Channels</span></h2>
        </div>
        <div class="channel-grid">
            <div class="channel-card">
                <div class="channel-icon" style="background: linear-gradient(135deg, #dc2626, #ef4444);"><i class="fas fa-users"></i></div>
                <h3>Public Barazas</h3>
                <p>Monthly ward-level open-air meetings where citizens interact directly with county officials.</p>
                <a href="events.php" class="btn btn-danger btn-sm">View Schedule</a>
            </div>
            <div class="channel-card">
                <div class="channel-icon" style="background: linear-gradient(135deg, #0d9488, #14b8a6);"><i class="fas fa-building"></i></div>
                <h3>Town Hall Meetings</h3>
                <p>Quarterly sub-county level meetings for detailed discussions on development and service delivery.</p>
                <a href="events.php" class="btn btn-primary btn-sm" style="background: linear-gradient(135deg, #0d9488, #14b8a6);">View Schedule</a>
            </div>
            <div class="channel-card">
                <div class="channel-icon" style="background: linear-gradient(135deg, #c2410c, #ea580c);"><i class="fas fa-vote-yea"></i></div>
                <h3>Budget Forums</h3>
                <p>Annual participatory budgeting sessions where you help decide how county funds are allocated.</p>
                <a href="budget.php" class="btn btn-primary btn-sm" style="background: linear-gradient(135deg, #c2410c, #ea580c);">Learn More</a>
            </div>
            <div class="channel-card">
                <div class="channel-icon" style="background: linear-gradient(135deg, #4338ca, #6366f1);"><i class="fas fa-box"></i></div>
                <h3>Suggestion Boxes</h3>
                <p>Physical suggestion boxes available at all county offices, health facilities, and ward offices.</p>
                <a href="feedback.php" class="btn btn-primary btn-sm" style="background: linear-gradient(135deg, #4338ca, #6366f1);">Find Locations</a>
            </div>
        </div>

        <!-- Participation Steps -->
        <div class="section-header" style="margin-bottom: 30px;">
            <div class="section-tag">Process</div>
            <h2 class="section-title">Participation <span>Steps</span></h2>
        </div>
        <div class="steps-container">
            <div class="step-card">
                <div class="step-number">1</div>
                <h4>Register</h4>
                <p style="color: var(--gray); font-size: 0.9rem;">Create your free account on the portal or via USSD</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h4>Stay Informed</h4>
                <p style="color: var(--gray); font-size: 0.9rem;">Follow updates on events, consultations, and documents</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h4>Engage</h4>
                <p style="color: var(--gray); font-size: 0.9rem;">Attend forums, submit feedback, or take surveys</p>
            </div>
            <div class="step-card">
                <div class="step-number">4</div>
                <h4>Track</h4>
                <p style="color: var(--gray); font-size: 0.9rem;">Monitor how your input influences decisions</p>
            </div>
            <div class="step-card">
                <div class="step-number">5</div>
                <h4>Impact</h4>
                <p style="color: var(--gray); font-size: 0.9rem;">See tangible changes in your community</p>
            </div>
        </div>
    </div>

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
