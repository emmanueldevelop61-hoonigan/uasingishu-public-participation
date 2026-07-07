<?php
require_once 'config.php';

// Fetch all upcoming events
$stmt = $pdo->query("SELECT * FROM events WHERE status IN ('upcoming', 'ongoing') ORDER BY event_date ASC");
$events = $stmt->fetchAll();

// Fetch past events
$stmt = $pdo->query("SELECT * FROM events WHERE status = 'completed' ORDER BY event_date DESC LIMIT 6");
$past_events = $stmt->fetchAll();

$sub_counties = ['Soy', 'Turbo', 'Moiben', 'Ainabkoi', 'Kapseret', 'Kesses'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events & Forums - Uasin Gishu Public Participation</title>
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
        .events-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .filter-bar {
            background: var(--white);
            border-radius: var(--radius);
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }
        .filter-bar label {
            font-weight: 600;
            color: var(--dark);
        }
        .filter-bar select {
            padding: 10px 15px;
            border: 2px solid var(--light-gray);
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            min-width: 180px;
        }
        .event-type-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .type-baraza { background: #dbeafe; color: #1e40af; }
        .type-town_hall { background: #d1fae5; color: #065f46; }
        .type-budget_forum { background: #fef3c7; color: #92400e; }
        .type-sector_consultation { background: #ede9fe; color: #5b21b6; }
        .type-virtual { background: #ccfbf1; color: #0f766e; }
        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }
        .event-card-modern {
            background: var(--white);
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        .event-card-modern:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }
        .event-card-header {
            background: var(--gradient-primary);
            color: var(--white);
            padding: 25px;
            position: relative;
        }
        .event-card-header .event-type-badge {
            position: absolute;
            top: 15px;
            right: 15px;
        }
        .event-card-date {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1;
        }
        .event-card-month {
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            opacity: 0.9;
        }
        .event-card-time {
            margin-top: 10px;
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .event-card-body {
            padding: 25px;
        }
        .event-card-body h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--dark);
        }
        .event-card-body p {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        .event-card-meta {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }
        .event-card-meta span {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: var(--gray);
        }
        .event-card-meta i {
            color: var(--primary);
            width: 16px;
        }
        .progress-bar {
            background: var(--light-gray);
            border-radius: 10px;
            height: 8px;
            overflow: hidden;
            margin-bottom: 15px;
        }
        .progress-fill {
            background: var(--gradient-success);
            height: 100%;
            border-radius: 10px;
            transition: width 0.5s ease;
        }
        .event-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid var(--light-gray);
        }
        .spots-left {
            font-size: 0.85rem;
            color: var(--gray);
        }
        .spots-left span {
            font-weight: 700;
            color: var(--secondary);
        }
        .calendar-section {
            background: var(--white);
            border-radius: var(--radius-xl);
            padding: 40px;
            box-shadow: var(--shadow);
            margin-bottom: 40px;
        }
        .past-events {
            opacity: 0.8;
        }
        .past-events .event-card-header {
            background: linear-gradient(135deg, #6b7280, #9ca3af);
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
                <li><a href="events.php" class="active">Events</a></li>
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
        <h1><i class="fas fa-calendar-alt"></i> Events & Forums</h1>
        <p>Find and register for public forums, budget consultations, and town hall meetings</p>
    </div>

    <div class="events-section">
        <!-- Filter Bar -->
        <div class="filter-bar">
            <label><i class="fas fa-filter"></i> Filter:</label>
            <select id="subCountyFilter" onchange="filterEvents()">
                <option value="">All Sub-Counties</option>
                <?php foreach($sub_counties as $sc): ?>
                <option value="<?php echo $sc; ?>"><?php echo $sc; ?></option>
                <?php endforeach; ?>
            </select>
            <select id="typeFilter" onchange="filterEvents()">
                <option value="">All Event Types</option>
                <option value="baraza">Public Baraza</option>
                <option value="town_hall">Town Hall</option>
                <option value="budget_forum">Budget Forum</option>
                <option value="sector_consultation">Sector Consultation</option>
                <option value="virtual">Virtual Meeting</option>
            </select>
            <select id="monthFilter" onchange="filterEvents()">
                <option value="">All Months</option>
                <option value="06">June 2026</option>
                <option value="07">July 2026</option>
                <option value="08">August 2026</option>
            </select>
        </div>

        <!-- Upcoming Events -->
        <div class="section-header" style="margin-bottom: 30px;">
            <div class="section-tag">Coming Up</div>
            <h2 class="section-title">Upcoming <span>Events</span></h2>
        </div>

        <div class="events-grid" id="eventsGrid">
            <?php foreach($events as $event): 
                $event_date = strtotime($event['event_date']);
                $spots_left = $event['max_participants'] - $event['registered_count'];
                $progress = ($event['registered_count'] / $event['max_participants']) * 100;
                $type_class = 'type-' . $event['event_type'];
            ?>
            <div class="event-card-modern" data-subcounty="<?php echo $event['sub_county']; ?>" data-type="<?php echo $event['event_type']; ?>" data-month="<?php echo date('m', $event_date); ?>">
                <div class="event-card-header">
                    <span class="event-type-badge <?php echo $type_class; ?>">
                        <?php echo str_replace('_', ' ', ucfirst($event['event_type'])); ?>
                    </span>
                    <div class="event-card-date"><?php echo date('d', $event_date); ?></div>
                    <div class="event-card-month"><?php echo date('F Y', $event_date); ?></div>
                    <div class="event-card-time"><i class="far fa-clock"></i> <?php echo date('h:i A', $event_date); ?></div>
                </div>
                <div class="event-card-body">
                    <h3><?php echo sanitize($event['title']); ?></h3>
                    <p><?php echo substr(sanitize($event['description']), 0, 120) . '...'; ?></p>
                    <div class="event-card-meta">
                        <span><i class="fas fa-map-marker-alt"></i> <?php echo sanitize($event['venue']); ?></span>
                        <span><i class="fas fa-building"></i> <?php echo sanitize($event['sub_county']); ?> Sub-County</span>
                        <span><i class="fas fa-map"></i> <?php echo sanitize($event['ward']); ?></span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo $progress; ?>%"></div>
                    </div>
                    <div class="event-card-footer">
                        <span class="spots-left"><span><?php echo $spots_left; ?></span> spots left</span>
                        <a href="event-register.php?id=<?php echo $event['id']; ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-check-circle"></i> Register
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Past Events -->
        <?php if(count($past_events) > 0): ?>
        <div class="section-header" style="margin-bottom: 30px;">
            <div class="section-tag">Archive</div>
            <h2 class="section-title">Past <span>Events</span></h2>
        </div>
        <div class="events-grid past-events">
            <?php foreach($past_events as $event): 
                $event_date = strtotime($event['event_date']);
            ?>
            <div class="event-card-modern">
                <div class="event-card-header">
                    <div class="event-card-date"><?php echo date('d', $event_date); ?></div>
                    <div class="event-card-month"><?php echo date('F Y', $event_date); ?></div>
                </div>
                <div class="event-card-body">
                    <h3><?php echo sanitize($event['title']); ?></h3>
                    <p><?php echo substr(sanitize($event['description']), 0, 100) . '...'; ?></p>
                    <div class="event-card-meta">
                        <span><i class="fas fa-map-marker-alt"></i> <?php echo sanitize($event['venue']); ?></span>
                        <span><i class="fas fa-users"></i> <?php echo $event['registered_count']; ?> attended</span>
                    </div>
                    <a href="#" class="card-link">View Minutes <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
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

        function filterEvents() {
            const subCounty = document.getElementById('subCountyFilter').value;
            const type = document.getElementById('typeFilter').value;
            const month = document.getElementById('monthFilter').value;
            const cards = document.querySelectorAll('#eventsGrid .event-card-modern');

            cards.forEach(card => {
                const matchSubCounty = !subCounty || card.dataset.subcounty === subCounty;
                const matchType = !type || card.dataset.type === type;
                const matchMonth = !month || card.dataset.month === month;

                if (matchSubCounty && matchType && matchMonth) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
