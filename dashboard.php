<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch user's feedback
$stmt = $pdo->prepare("SELECT * FROM feedback WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$my_feedback = $stmt->fetchAll();

// Fetch registered events
$stmt = $pdo->prepare("SELECT e.* FROM events e JOIN event_registrations er ON e.id = er.event_id WHERE er.user_id = ? ORDER BY e.event_date ASC LIMIT 5");
$stmt->execute([$user_id]);
$my_events = $stmt->fetchAll();

// Admin stats
$stats = [];
if (isAdmin()) {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE user_type = 'citizen'");
    $stats['total_users'] = $stmt->fetch()['total'];

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM feedback WHERE status = 'new'");
    $stats['new_feedback'] = $stmt->fetch()['total'];

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM feedback");
    $stats['total_feedback'] = $stmt->fetch()['total'];

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM events WHERE status = 'upcoming'");
    $stats['upcoming_events'] = $stmt->fetch()['total'];

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM consultations WHERE status = 'open'");
    $stats['open_consultations'] = $stmt->fetch()['total'];

    // Recent feedback for admin
    $stmt = $pdo->query("SELECT f.*, u.full_name FROM feedback f LEFT JOIN users u ON f.user_id = u.id ORDER BY f.created_at DESC LIMIT 10");
    $recent_feedback = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Uasin Gishu Public Participation</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .dashboard-header {
            background: var(--gradient-primary);
            color: var(--white);
            padding: 30px;
            border-radius: 0 0 var(--radius-xl) var(--radius-xl);
            margin-bottom: 30px;
        }
        .dashboard-header h1 {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }
        .dashboard-header p {
            opacity: 0.9;
        }
        .profile-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 25px;
            box-shadow: var(--shadow);
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-avatar {
            width: 80px;
            height: 80px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--white);
            margin: 0 auto 15px;
        }
        .profile-card h3 {
            color: var(--dark);
            margin-bottom: 5px;
        }
        .profile-card p {
            color: var(--gray);
            font-size: 0.9rem;
        }
        .profile-badge {
            display: inline-block;
            background: var(--gradient-accent);
            color: var(--dark);
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-top: 10px;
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
        .content-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 25px;
            box-shadow: var(--shadow);
            margin-bottom: 25px;
        }
        .content-card h3 {
            color: var(--dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .content-card h3 i {
            color: var(--primary);
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: var(--gray);
        }
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: var(--light-gray);
        }
        .list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid var(--light-gray);
            transition: var(--transition);
        }
        .list-item:hover {
            background: var(--light-gray);
            border-radius: var(--radius-sm);
        }
        .list-item:last-child {
            border-bottom: none;
        }
        .list-item-info h4 {
            font-size: 0.95rem;
            color: var(--dark);
            margin-bottom: 3px;
        }
        .list-item-info p {
            font-size: 0.8rem;
            color: var(--gray);
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }
        .admin-table th {
            background: var(--light-gray);
            padding: 12px;
            text-align: left;
            font-size: 0.8rem;
            text-transform: uppercase;
            color: var(--gray);
            font-weight: 600;
        }
        .admin-table td {
            padding: 12px;
            border-bottom: 1px solid var(--light-gray);
            font-size: 0.9rem;
        }
        .admin-table tr:hover {
            background: var(--light-gray);
        }
    </style>
</head>
<body>
    <div class="dashboard-grid">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <a href="index.php" class="logo" style="color: var(--white);">
                    <div class="logo-icon" style="width: 35px; height: 35px; font-size: 1rem;">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <div class="logo-text" style="font-size: 1rem;">
                        Uasin Gishu
                        <span style="font-size: 0.65rem;">Public Participation</span>
                    </div>
                </a>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="feedback.php"><i class="fas fa-comment-dots"></i> Submit Feedback</a></li>
                <li><a href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
                <li><a href="budget.php"><i class="fas fa-chart-pie"></i> Budget</a></li>
                <?php if(isAdmin()): ?>
                <li><a href="admin-users.php"><i class="fas fa-users"></i> Manage Users</a></li>
                <li><a href="admin-feedback.php"><i class="fas fa-tasks"></i> All Feedback</a></li>
                <li><a href="admin-events.php"><i class="fas fa-calendar-plus"></i> Manage Events</a></li>
                <li><a href="admin-consultations.php"><i class="fas fa-poll"></i> Consultations</a></li>
                <li><a href="admin-create-official.php"><i class="fas fa-user-plus"></i> Create Official</a></li>
                <?php endif; ?>
                <li><a href="profile.php"><i class="fas fa-user-cog"></i> Profile Settings</a></li>
                <li class="logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="dashboard-header">
                <h1><i class="fas fa-hand-wave"></i> Welcome, <?php echo sanitize($_SESSION['user_name']); ?>!</h1>
                <p><?php echo isAdmin() ? 'Administrator Dashboard' : 'Citizen Dashboard'; ?> | Uasin Gishu County Public Participation Portal</p>
            </div>

            <?php if(isAdmin()): ?>
            <!-- Admin Stats -->
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <div class="dashboard-card-header">
                        <div>
                            <div class="dashboard-card-label">Total Citizens</div>
                            <div class="dashboard-card-value"><?php echo number_format($stats['total_users']); ?></div>
                        </div>
                        <div class="dashboard-card-icon" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: var(--primary);">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-header">
                        <div>
                            <div class="dashboard-card-label">New Feedback</div>
                            <div class="dashboard-card-value"><?php echo number_format($stats['new_feedback']); ?></div>
                        </div>
                        <div class="dashboard-card-icon" style="background: linear-gradient(135deg, #fee2e2, #fecaca); color: var(--warm);">
                            <i class="fas fa-bell"></i>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-header">
                        <div>
                            <div class="dashboard-card-label">Total Feedback</div>
                            <div class="dashboard-card-value"><?php echo number_format($stats['total_feedback']); ?></div>
                        </div>
                        <div class="dashboard-card-icon" style="background: linear-gradient(135deg, #fef3c7, #fde68a); color: var(--accent-dark);">
                            <i class="fas fa-comment-dots"></i>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-header">
                        <div>
                            <div class="dashboard-card-label">Upcoming Events</div>
                            <div class="dashboard-card-value"><?php echo number_format($stats['upcoming_events']); ?></div>
                        </div>
                        <div class="dashboard-card-icon" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: var(--secondary);">
                            <i class="fas fa-calendar"></i>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-header">
                        <div>
                            <div class="dashboard-card-label">Open Consultations</div>
                            <div class="dashboard-card-value"><?php echo number_format($stats['open_consultations']); ?></div>
                        </div>
                        <div class="dashboard-card-icon" style="background: linear-gradient(135deg, #ede9fe, #ddd6fe); color: var(--purple);">
                            <i class="fas fa-poll"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Feedback Table -->
            <div class="content-card">
                <h3><i class="fas fa-inbox"></i> Recent Feedback Submissions</h3>
                <div style="overflow-x: auto;">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Ref #</th>
                                <th>Category</th>
                                <th>Title</th>
                                <th>Submitted By</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_feedback as $fb): ?>
                            <tr>
                                <td><strong><?php echo $fb['reference_number']; ?></strong></td>
                                <td><span class="badge badge-<?php echo $fb['category'] === 'corruption_report' ? 'danger' : 'info'; ?>"><?php echo str_replace('_', ' ', $fb['category']); ?></span></td>
                                <td><?php echo sanitize(substr($fb['title'], 0, 40)) . '...'; ?></td>
                                <td><?php echo $fb['is_anonymous'] ? '<em>Anonymous</em>' : sanitize($fb['full_name'] ?? 'Guest'); ?></td>
                                <td><?php echo date('M d, Y', strtotime($fb['created_at'])); ?></td>
                                <td><span class="badge badge-<?php echo $fb['status'] === 'resolved' ? 'success' : ($fb['status'] === 'new' ? 'warning' : 'info'); ?>"><?php echo $fb['status']; ?></span></td>
                                <td><a href="admin-feedback-view.php?id=<?php echo $fb['id']; ?>" class="btn btn-sm btn-primary">View</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php else: ?>
            <!-- Citizen Dashboard -->
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <div class="dashboard-card-header">
                        <div>
                            <div class="dashboard-card-label">My Feedback</div>
                            <div class="dashboard-card-value"><?php echo count($my_feedback); ?></div>
                        </div>
                        <div class="dashboard-card-icon" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: var(--primary);">
                            <i class="fas fa-comment-dots"></i>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-header">
                        <div>
                            <div class="dashboard-card-label">Registered Events</div>
                            <div class="dashboard-card-value"><?php echo count($my_events); ?></div>
                        </div>
                        <div class="dashboard-card-icon" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: var(--secondary);">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-header">
                        <div>
                            <div class="dashboard-card-label">Open Surveys</div>
                            <div class="dashboard-card-value">3</div>
                        </div>
                        <div class="dashboard-card-icon" style="background: linear-gradient(135deg, #fef3c7, #fde68a); color: var(--accent-dark);">
                            <i class="fas fa-poll"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                <!-- My Feedback -->
                <div class="content-card">
                    <h3><i class="fas fa-history"></i> My Recent Feedback</h3>
                    <?php if(count($my_feedback) > 0): ?>
                        <?php foreach($my_feedback as $fb): ?>
                        <div class="list-item">
                            <div class="list-item-info">
                                <h4><?php echo sanitize($fb['title']); ?></h4>
                                <p><i class="fas fa-ticket-alt"></i> <?php echo $fb['reference_number']; ?> | <?php echo date('M d, Y', strtotime($fb['created_at'])); ?></p>
                            </div>
                            <span class="badge badge-<?php echo $fb['status'] === 'resolved' ? 'success' : ($fb['status'] === 'new' ? 'warning' : 'info'); ?>">
                                <?php echo $fb['status']; ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                        <div style="text-align: center; margin-top: 15px;">
                            <a href="my-feedback.php" class="card-link">View All <i class="fas fa-arrow-right"></i></a>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>No feedback submitted yet</p>
                            <a href="feedback.php" class="btn btn-primary btn-sm" style="margin-top: 10px;">Submit Feedback</a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- My Events -->
                <div class="content-card">
                    <h3><i class="fas fa-calendar"></i> My Registered Events</h3>
                    <?php if(count($my_events) > 0): ?>
                        <?php foreach($my_events as $evt): ?>
                        <div class="list-item">
                            <div class="list-item-info">
                                <h4><?php echo sanitize($evt['title']); ?></h4>
                                <p><i class="fas fa-map-marker-alt"></i> <?php echo sanitize($evt['venue']); ?> | <?php echo date('M d, h:i A', strtotime($evt['event_date'])); ?></p>
                            </div>
                            <span class="badge badge-success">Registered</span>
                        </div>
                        <?php endforeach; ?>
                        <div style="text-align: center; margin-top: 15px;">
                            <a href="events.php" class="card-link">Find More Events <i class="fas fa-arrow-right"></i></a>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-calendar-plus"></i>
                            <p>No events registered yet</p>
                            <a href="events.php" class="btn btn-primary btn-sm" style="margin-top: 10px;">Browse Events</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
