<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Uasin Gishu Public Participation</title>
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
        .about-section {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .about-content {
            background: var(--white);
            border-radius: var(--radius-xl);
            padding: 40px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }
        .about-content h2 {
            color: var(--primary);
            margin-bottom: 15px;
            font-size: 1.5rem;
        }
        .about-content p {
            color: var(--gray);
            line-height: 1.8;
            margin-bottom: 15px;
        }
        .principles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .principle-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 20px;
            background: var(--light-gray);
            border-radius: var(--radius);
        }
        .principle-item i {
            font-size: 1.5rem;
            color: var(--primary);
            margin-top: 3px;
        }
        .principle-item h4 {
            color: var(--dark);
            margin-bottom: 5px;
        }
        .principle-item p {
            color: var(--gray);
            font-size: 0.9rem;
            margin: 0;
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
                <li><a href="about.php" class="active">About</a></li>
                <li><a href="participate.php">Participate</a></li>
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
        <h1><i class="fas fa-info-circle"></i> About Public Participation</h1>
        <p>Understanding our commitment to inclusive and transparent governance</p>
    </div>

    <div class="about-section">
        <div class="about-content">
            <h2><i class="fas fa-bullseye" style="color: var(--accent);"></i> Our Mission</h2>
            <p>To create an inclusive, transparent, and responsive governance ecosystem that empowers all residents of Uasin Gishu—regardless of age, gender, ability, location, or socioeconomic status—to meaningfully participate in county decision-making through accessible channels, timely information, and genuine respect for citizen voice.</p>

            <h2><i class="fas fa-eye" style="color: var(--primary);"></i> Our Vision</h2>
            <p>To be a model county in Kenya where every resident actively contributes to governance, shaping policies, programs, and budgets that reflect the collective aspirations of the people of Uasin Gishu.</p>

            <h2><i class="fas fa-balance-scale" style="color: var(--secondary);"></i> Legal Framework</h2>
            <p>Public participation in Uasin Gishu County is anchored in the Constitution of Kenya (2010), particularly Articles 10, 174, 184, 196, and 201. The County Governments Act (2012), Public Finance Management Act (2012), and Access to Information Act (2016) provide the statutory framework for our engagement.</p>

            <h2><i class="fas fa-star" style="color: var(--accent);"></i> Core Principles</h2>
            <div class="principles-grid">
                <div class="principle-item">
                    <i class="fas fa-users"></i>
                    <div>
                        <h4>Inclusivity</h4>
                        <p>Ensuring no one is left behind, with special attention to marginalized groups.</p>
                    </div>
                </div>
                <div class="principle-item">
                    <i class="fas fa-eye"></i>
                    <div>
                        <h4>Transparency</h4>
                        <p>Open sharing of information, decisions, and processes with the public.</p>
                    </div>
                </div>
                <div class="principle-item">
                    <i class="fas fa-handshake"></i>
                    <div>
                        <h4>Accountability</h4>
                        <p>Taking responsibility for actions and being answerable to citizens.</p>
                    </div>
                </div>
                <div class="principle-item">
                    <i class="fas fa-reply"></i>
                    <div>
                        <h4>Responsiveness</h4>
                        <p>Timely and appropriate reaction to citizen input and concerns.</p>
                    </div>
                </div>
                <div class="principle-item">
                    <i class="fas fa-shield-alt"></i>
                    <div>
                        <h4>Integrity</h4>
                        <p>Honest, ethical conduct in all engagement processes.</p>
                    </div>
                </div>
                <div class="principle-item">
                    <i class="fas fa-equals"></i>
                    <div>
                        <h4>Equity</h4>
                        <p>Fair distribution of opportunities across all wards and sub-counties.</p>
                    </div>
                </div>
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
