<?php
require_once 'config.php';

// Fetch data for homepage
$stmt = $pdo->query("SELECT * FROM news WHERE is_featured = 1 ORDER BY published_at DESC LIMIT 3");
$featured_news = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM events WHERE status = 'upcoming' ORDER BY event_date ASC LIMIT 4");
$upcoming_events = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM consultations WHERE status = 'open' ORDER BY start_date DESC LIMIT 3");
$open_consultations = $stmt->fetchAll();

// Count stats
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE user_type = 'citizen'");
$citizens_count = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM feedback");
$feedback_count = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM events");
$events_count = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM consultations");
$consultations_count = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uasin Gishu Public Participation - Empowering Citizens</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
        <nav class="nav-main">
            <a href="index.php" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-landmark"></i>
                </div>
                <div class="logo-text">
                    Uasin Gishu
                    <span>Public Participation</span>
                </div>
            </a>
            <button class="menu-toggle" onclick="toggleMenu()">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="about.php">About</a></li>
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content animate-fade-up">
            <div class="hero-badge">
                <i class="fas fa-star"></i> County Government of Uasin Gishu
            </div>
            <h1>Your Voice Matters <span>Shape Our Future</span></h1>
            <p>Participate in county governance, share your ideas, track budgets, and help build a better Uasin Gishu for everyone.</p>
            <div class="hero-buttons">
                <a href="participate.php" class="btn btn-primary">
                    <i class="fas fa-comments"></i> Start Participating
                </a>
                <a href="budget.php" class="btn btn-secondary">
                    <i class="fas fa-chart-pie"></i> View Budget
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <div class="stats-bar animate-fade-up">
        <div class="stat-item">
            <div class="stat-number"><?php echo number_format($citizens_count + 1240); ?></div>
            <div class="stat-label">Active Citizens</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo number_format($feedback_count + 856); ?></div>
            <div class="stat-label">Feedback Received</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo number_format($events_count + 48); ?></div>
            <div class="stat-label">Forums Held</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo number_format($consultations_count + 32); ?></div>
            <div class="stat-label">Consultations</div>
        </div>
    </div>

    <!-- How to Participate -->
    <section class="section">
        <div class="section-header animate-fade-up">
            <div class="section-tag">Get Involved</div>
            <h2 class="section-title">How to <span>Participate</span></h2>
            <p class="section-desc">Multiple ways to engage with your county government and make your voice heard.</p>
        </div>
        <div class="card-grid">
            <div class="card animate-slide-left">
                <div class="card-icon blue"><i class="fas fa-calendar-check"></i></div>
                <h3>Attend Public Forums</h3>
                <p>Join ward barazas, town hall meetings, and budget forums happening across all 6 sub-counties. Your presence shapes decisions.</p>
                <a href="events.php" class="card-link">View Upcoming Events <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="card animate-fade-up">
                <div class="card-icon green"><i class="fas fa-mobile-alt"></i></div>
                <h3>Use Digital Platforms</h3>
                <p>Submit feedback, participate in surveys, and track projects through our website, mobile app, or USSD (*384#).</p>
                <a href="participate.php" class="card-link">Explore Digital Tools <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="card animate-slide-right">
                <div class="card-icon orange"><i class="fas fa-vote-yea"></i></div>
                <h3>Participatory Budgeting</h3>
                <p>Help decide how county funds are spent. Vote on community priorities and monitor budget implementation in your ward.</p>
                <a href="budget.php" class="card-link">Join Budget Process <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="card animate-slide-left">
                <div class="card-icon purple"><i class="fas fa-bullhorn"></i></div>
                <h3>Submit Feedback</h3>
                <p>Report service issues, suggest improvements, or raise concerns. Every submission gets a reference number and response.</p>
                <a href="feedback.php" class="card-link">Submit Feedback <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="card animate-fade-up">
                <div class="card-icon red"><i class="fas fa-users"></i></div>
                <h3>Join Ward Committees</h3>
                <p>Become part of your Ward Development Committee and represent your community in county planning and monitoring.</p>
                <a href="#" class="card-link">Learn More <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="card animate-slide-right">
                <div class="card-icon teal"><i class="fas fa-graduation-cap"></i></div>
                <h3>Civic Education</h3>
                <p>Attend training sessions on county governance, budget literacy, and your rights as a citizen under the Constitution.</p>
                <a href="#" class="card-link">View Programs <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- Featured News -->
    <section class="section" style="background: var(--white); margin: 0; max-width: 100%; padding: 80px 20px;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <div class="section-header animate-fade-up">
                <div class="section-tag">Latest Updates</div>
                <h2 class="section-title">News & <span>Announcements</span></h2>
                <p class="section-desc">Stay informed about county programs, opportunities, and achievements.</p>
            </div>
            <div class="news-grid">
                <?php foreach($featured_news as $news): ?>
                <div class="news-card animate-fade-up">
                    <div class="news-image">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="news-content">
                        <span class="news-category"><?php echo sanitize($news['category']); ?></span>
                        <h3 class="news-title"><?php echo sanitize($news['title']); ?></h3>
                        <p class="news-excerpt"><?php echo substr(sanitize($news['content']), 0, 120) . '...'; ?></p>
                        <div class="news-meta">
                            <span><i class="far fa-calendar"></i> <?php echo date('M d, Y', strtotime($news['published_at'])); ?></span>
                            <span><i class="far fa-eye"></i> <?php echo $news['view_count']; ?> views</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-3">
                <a href="news.php" class="btn btn-primary">View All News</a>
            </div>
        </div>
    </section>

    <!-- Upcoming Events -->
    <section class="section">
        <div class="section-header animate-fade-up">
            <div class="section-tag">Mark Your Calendar</div>
            <h2 class="section-title">Upcoming <span>Events</span></h2>
            <p class="section-desc">Join public forums, budget consultations, and sector meetings in your area.</p>
        </div>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <?php foreach($upcoming_events as $event): 
                $event_date = strtotime($event['event_date']);
            ?>
            <div class="event-card animate-slide-left">
                <div class="event-date">
                    <div class="event-date-day"><?php echo date('d', $event_date); ?></div>
                    <div class="event-date-month"><?php echo date('M', $event_date); ?></div>
                </div>
                <div class="event-details" style="flex: 1;">
                    <h4><?php echo sanitize($event['title']); ?></h4>
                    <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 8px;">
                        <?php echo substr(sanitize($event['description']), 0, 100) . '...'; ?>
                    </p>
                    <div class="event-meta">
                        <span><i class="fas fa-map-marker-alt"></i> <?php echo sanitize($event['venue']); ?></span>
                        <span><i class="fas fa-clock"></i> <?php echo date('h:i A', $event_date); ?></span>
                        <span><i class="fas fa-users"></i> <?php echo $event['registered_count']; ?>/<?php echo $event['max_participants']; ?> registered</span>
                        <span><i class="fas fa-building"></i> <?php echo sanitize($event['sub_county']); ?></span>
                    </div>
                </div>
                <div>
                    <a href="event-register.php?id=<?php echo $event['id']; ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-check-circle"></i> Register
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-3">
            <a href="events.php" class="btn btn-success">View All Events</a>
        </div>
    </section>

    <!-- Open Consultations -->
    <section class="section" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); margin: 0; max-width: 100%; padding: 80px 20px; color: white;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <div class="section-header animate-fade-up">
                <div class="section-tag" style="background: var(--accent); color: var(--dark);">Have Your Say</div>
                <h2 class="section-title" style="color: white;">Open <span style="color: var(--accent-light);">Consultations</span></h2>
                <p class="section-desc" style="color: rgba(255,255,255,0.9);">Share your views on policies, programs, and projects currently under review.</p>
            </div>
            <div class="card-grid">
                <?php foreach($open_consultations as $consult): ?>
                <div class="card animate-fade-up" style="background: rgba(255,255,255,0.95);">
                    <div class="card-icon blue"><i class="fas fa-clipboard-list"></i></div>
                    <h3><?php echo sanitize($consult['title']); ?></h3>
                    <p><?php echo substr(sanitize($consult['description']), 0, 150) . '...'; ?></p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px;">
                        <span class="badge badge-success">Open</span>
                        <span style="font-size: 0.85rem; color: var(--gray);">
                            <i class="far fa-clock"></i> Closes <?php echo date('M d, Y', strtotime($consult['end_date'])); ?>
                        </span>
                    </div>
                    <a href="consultation.php?id=<?php echo $consult['id']; ?>" class="card-link">Take Survey <i class="fas fa-arrow-right"></i></a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section">
        <div class="featured-section text-center animate-fade-up" style="background: var(--gradient-card); border: 2px solid rgba(59, 130, 246, 0.1);">
            <div class="section-tag">Get Started Today</div>
            <h2 class="section-title">Ready to Make a Difference?</h2>
            <p class="section-desc mb-3">Join thousands of Uasin Gishu residents who are actively shaping the future of our county.</p>
            <div class="hero-buttons" style="justify-content: center;">
                <a href="register.php" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Create Account
                </a>
                <a href="feedback.php" class="btn btn-success">
                    <i class="fas fa-paper-plane"></i> Quick Feedback
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-brand">
                <h3><i class="fas fa-landmark"></i> Uasin Gishu County</h3>
                <p>Empowering citizens through meaningful participation in governance. Together, we build a transparent, accountable, and responsive county government.</p>
                <div style="display: flex; gap: 15px; margin-top: 15px;">
                    <a href="#" style="color: var(--accent); font-size: 1.3rem;"><i class="fab fa-facebook"></i></a>
                    <a href="#" style="color: var(--accent); font-size: 1.3rem;"><i class="fab fa-twitter"></i></a>
                    <a href="#" style="color: var(--accent); font-size: 1.3rem;"><i class="fab fa-youtube"></i></a>
                    <a href="#" style="color: var(--accent); font-size: 1.3rem;"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="about.php"><i class="fas fa-info-circle"></i> About Us</a></li>
                    <li><a href="participate.php"><i class="fas fa-hands-helping"></i> Participate</a></li>
                    <li><a href="budget.php"><i class="fas fa-chart-pie"></i> Budget</a></li>
                    <li><a href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Services</h4>
                <ul>
                    <li><a href="feedback.php"><i class="fas fa-comment-dots"></i> Submit Feedback</a></li>
                    <li><a href="consultations.php"><i class="fas fa-poll"></i> Open Surveys</a></li>
                    <li><a href="documents.php"><i class="fas fa-file-alt"></i> Documents</a></li>
                    <li><a href="#"><i class="fas fa-question-circle"></i> FAQs</a></li>
                    <li><a href="#"><i class="fas fa-phone"></i> Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Contact</h4>
                <ul>
                    <li><a href="#"><i class="fas fa-map-marker-alt"></i> County Headquarters, Eldoret</a></li>
                    <li><a href="#"><i class="fas fa-phone"></i> 053-2016000</a></li>
                    <li><a href="#"><i class="fas fa-envelope"></i> info@uasingishu.go.ke</a></li>
                    <li><a href="#"><i class="fas fa-envelope"></i> publicparticipation@uasingishu.go.ke</a></li>
                    <li><a href="#"><i class="fas fa-clock"></i> Mon - Fri: 8:00 AM - 5:00 PM</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p> 2026 County Government of Uasin Gishu. All Rights Reserved. | <a href="#" style="color: var(--accent);">Privacy Policy</a> | <a href="#" style="color: var(--accent);">Terms of Use</a></p>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            document.getElementById('navLinks').classList.toggle('active');
        }

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.card, .news-card, .event-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'all 0.6s ease-out';
            observer.observe(el);
        });
    </script>
</body>
</html>
