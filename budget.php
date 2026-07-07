<?php
require_once 'config.php';

// Fetch budget documents
$stmt = $pdo->query("SELECT * FROM budget_documents ORDER BY created_at DESC");
$documents = $stmt->fetchAll();

// Group by type
$grouped_docs = [];
foreach ($documents as $doc) {
    $grouped_docs[$doc['document_type']][] = $doc;
}

$doc_types = [
    'CFSP' => ['label' => 'County Fiscal Strategy Paper', 'icon' => 'fa-file-invoice-dollar', 'color' => 'blue'],
    'budget_estimates' => ['label' => 'Budget Estimates', 'icon' => 'fa-calculator', 'color' => 'green'],
    'approved_budget' => ['label' => 'Approved Budget', 'icon' => 'fa-check-circle', 'color' => 'orange'],
    'quarterly_report' => ['label' => 'Quarterly Reports', 'icon' => 'fa-chart-bar', 'color' => 'purple'],
    'annual_report' => ['label' => 'Annual Reports', 'icon' => 'fa-file-alt', 'color' => 'red'],
    'audit_report' => ['label' => 'Audit Reports', 'icon' => 'fa-search-dollar', 'color' => 'teal'],
    'procurement' => ['label' => 'Procurement', 'icon' => 'fa-shopping-cart', 'color' => 'blue']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget & Transparency - Uasin Gishu Public Participation</title>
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
        .budget-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .budget-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .budget-tab {
            padding: 12px 24px;
            border-radius: var(--radius);
            background: var(--white);
            border: 2px solid var(--light-gray);
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .budget-tab:hover, .budget-tab.active {
            background: var(--primary);
            color: var(--white);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }
        .budget-tab i { font-size: 1.1rem; }
        .doc-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .doc-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 25px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }
        .doc-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        .doc-icon {
            width: 50px;
            height: 50px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 15px;
        }
        .doc-card h4 {
            font-size: 1.1rem;
            margin-bottom: 8px;
            color: var(--dark);
        }
        .doc-card p {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        .doc-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid var(--light-gray);
        }
        .doc-meta span {
            font-size: 0.8rem;
            color: var(--gray);
        }
        .btn-download {
            background: var(--gradient-success);
            color: var(--white);
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: var(--transition);
        }
        .btn-download:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.4);
        }
        .budget-visual {
            background: var(--white);
            border-radius: var(--radius-xl);
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: var(--shadow);
        }
        .chart-placeholder {
            background: var(--light-gray);
            border-radius: var(--radius);
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: var(--gray);
        }
        .chart-placeholder i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: var(--primary-light);
        }
        .budget-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .summary-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 25px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        .summary-card:hover {
            transform: translateY(-5px);
        }
        .summary-card i {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .summary-card.blue i { color: var(--primary); }
        .summary-card.green i { color: var(--secondary); }
        .summary-card.orange i { color: var(--accent); }
        .summary-card.red i { color: var(--warm); }
        .summary-value {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--dark);
        }
        .summary-label {
            color: var(--gray);
            font-size: 0.9rem;
            margin-top: 5px;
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
                <li><a href="budget.php" class="active">Budget</a></li>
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
        <h1><i class="fas fa-chart-pie"></i> Budget & Transparency</h1>
        <p>Access county budget documents, track expenditure, and participate in budget decisions</p>
    </div>

    <div class="budget-section">
        <!-- Budget Summary -->
        <div class="budget-summary">
            <div class="summary-card blue">
                <i class="fas fa-money-bill-wave"></i>
                <div class="summary-value">KES 12.4B</div>
                <div class="summary-label">Total Budget 2025/26</div>
            </div>
            <div class="summary-card green">
                <i class="fas fa-chart-line"></i>
                <div class="summary-value">87%</div>
                <div class="summary-label">Budget Absorption</div>
            </div>
            <div class="summary-card orange">
                <i class="fas fa-project-diagram"></i>
                <div class="summary-value">245</div>
                <div class="summary-label">Active Projects</div>
            </div>
            <div class="summary-card red">
                <i class="fas fa-hand-holding-usd"></i>
                <div class="summary-value">KES 3.2B</div>
                <div class="summary-label">Development Budget</div>
            </div>
        </div>

        <!-- Budget Visualization -->
        <div class="budget-visual">
            <h3 style="margin-bottom: 20px; color: var(--dark);">
                <i class="fas fa-chart-bar" style="color: var(--primary);"></i> Budget Allocation by Sector
            </h3>
            <div class="chart-placeholder">
                <i class="fas fa-chart-pie"></i>
                <p>Interactive budget visualization will be displayed here</p>
                <p style="font-size: 0.85rem;">(Integrate Chart.js or similar library for live charts)</p>
            </div>
        </div>

        <!-- Document Categories -->
        <div class="section-header" style="margin-bottom: 30px;">
            <div class="section-tag">Public Documents</div>
            <h2 class="section-title">Budget <span>Documents</span></h2>
            <p class="section-desc">Download and review official county financial documents</p>
        </div>

        <div class="budget-tabs">
            <div class="budget-tab active" onclick="filterDocs('all')">
                <i class="fas fa-th-large"></i> All Documents
            </div>
            <?php foreach($doc_types as $key => $info): ?>
            <div class="budget-tab" onclick="filterDocs('<?php echo $key; ?>')">
                <i class="fas <?php echo $info['icon']; ?>"></i> <?php echo $info['label']; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="doc-grid" id="docGrid">
            <?php foreach($documents as $doc): 
                $type_info = $doc_types[$doc['document_type']] ?? ['icon' => 'fa-file', 'color' => 'blue'];
            ?>
            <div class="doc-card" data-type="<?php echo $doc['document_type']; ?>">
                <div class="doc-icon <?php echo $type_info['color']; ?>" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: var(--primary);">
                    <i class="fas <?php echo $type_info['icon']; ?>"></i>
                </div>
                <h4><?php echo sanitize($doc['title']); ?></h4>
                <p><?php echo sanitize($doc['description']); ?></p>
                <div class="doc-meta">
                    <span>
                        <i class="far fa-calendar"></i> <?php echo date('M Y', strtotime($doc['created_at'])); ?>
                        <i class="fas fa-download" style="margin-left: 10px;"></i> <?php echo $doc['download_count']; ?> downloads
                    </span>
                    <a href="<?php echo $doc['file_path']; ?>" class="btn-download" onclick="incrementDownload(<?php echo $doc['id']; ?>)">
                        <i class="fas fa-download"></i> Download
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Participatory Budgeting CTA -->
        <div style="background: var(--gradient-primary); border-radius: var(--radius-xl); padding: 50px; margin-top: 50px; text-align: center; color: white;">
            <h2 style="font-size: 2rem; margin-bottom: 15px;"><i class="fas fa-vote-yea"></i> Participatory Budgeting</h2>
            <p style="font-size: 1.1rem; opacity: 0.9; max-width: 600px; margin: 0 auto 25px;">
                Help decide how county funds are spent. The FY 2026/27 budget consultation is now open. 
                Attend ward forums or submit your priorities online.
            </p>
            <div class="hero-buttons" style="justify-content: center;">
                <a href="#" class="btn btn-primary" style="background: var(--accent); color: var(--dark);">
                    <i class="fas fa-bullhorn"></i> Submit Priorities
                </a>
                <a href="events.php" class="btn btn-secondary">
                    <i class="fas fa-calendar"></i> View Budget Forums
                </a>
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

        function filterDocs(type) {
            const cards = document.querySelectorAll('.doc-card');
            const tabs = document.querySelectorAll('.budget-tab');

            tabs.forEach(tab => tab.classList.remove('active'));
            event.target.closest('.budget-tab').classList.add('active');

            cards.forEach(card => {
                if (type === 'all' || card.dataset.type === type) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function incrementDownload(docId) {
            // AJAX call to increment download count
            fetch('api/download.php?id=' + docId, { method: 'POST' });
        }
    </script>
</body>
</html>
