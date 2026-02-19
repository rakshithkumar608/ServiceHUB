<?php
session_start();
include '../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$user_sql = "SELECT * FROM users WHERE id = '$user_id'";
$user_result = $conn->query($user_sql);
$user = $user_result->fetch_assoc();

$username = $user['name'] ?? 'User';

$total_sql = "SELECT COUNT(*) as total FROM services WHERE user_id = '$user_id'";
$total_result = $conn->query($total_sql);
$total_bookings = $total_result->fetch_assoc()['total'];

$pending_sql = "SELECT COUNT(*) as total FROM services WHERE user_id = '$user_id' AND status = 'pending'";
$pending_result = $conn->query($pending_sql);
$pending_bookings = $pending_result->fetch_assoc()['total'];

$confirmed_sql = "SELECT COUNT(*) as total FROM services WHERE user_id = '$user_id' AND status = 'confirmed'";
$confirmed_result = $conn->query($confirmed_sql);
$confirmed_bookings = $confirmed_result->fetch_assoc()['total'];

$completed_sql = "SELECT COUNT(*) as total FROM services WHERE user_id = '$user_id' AND status = 'completed'";
$completed_result = $conn->query($completed_sql);
$completed_bookings = $completed_result->fetch_assoc()['total'];

$recent_sql = "SELECT * FROM services WHERE user_id = '$user_id' ORDER BY created_at DESC LIMIT 5";
$recent_result = $conn->query($recent_sql);

$hour = (int) date('H');
if ($hour < 12) {
    $greeting = 'Good Morning';
} elseif ($hour < 17) {
    $greeting = 'Good Afternoon';
} else {
    $greeting = 'Good Evening';
}

$service_icons = [
    'Home Repair' => '🏠',
    'Plumbing' => '🔧',
    'Car Washing' => '🚗',
    'Car Interior Cleaning' => '🚘',
    'Electrical Repair' => '⚡',
    'Painting' => '🎨',
    'AC Repair & Servicing' => '❄️',
    'Pest Control' => '🐛',
    'Gardening & Landscaping' => '🌿',
    'Appliance Repair' => '🔌',
    'Deep House Cleaning' => '🧹',
    'Carpentry' => '🪵',
    'Roof Repair' => '🏗️',
    'Window Cleaning' => '🪟',
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ServiceHub</title>
    <meta name="description" content="Your personal dashboard to track bookings, manage services, and view your activity.">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>

<body>

    <header class="page-header">
        <div class="logo">ServiceHub</div>
        <ul class="nav-links">
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="index.php">Services</a></li>
            <li><a href="book_service.php">Book</a></li>
            <li><a href="../logout.php" class="logout">Logout</a></li>
        </ul>
    </header>

    <div class="dashboard">

        <div class="welcome-banner">
            <h1><?php echo $greeting; ?>, <span><?php echo htmlspecialchars($username); ?></span> 👋</h1>
            <p>Here's an overview of your service bookings and account activity.</p>
            <div class="welcome-time">📅 <?php echo date('l, F j, Y'); ?></div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">📋</div>
                <div class="stat-value"><?php echo $total_bookings; ?></div>
                <div class="stat-label">Total Bookings</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon yellow">⏳</div>
                <div class="stat-value"><?php echo $pending_bookings; ?></div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">✅</div>
                <div class="stat-value"><?php echo $confirmed_bookings; ?></div>
                <div class="stat-label">Confirmed</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple">🏆</div>
                <div class="stat-value"><?php echo $completed_bookings; ?></div>
                <div class="stat-label">Completed</div>
            </div>
        </div>

        <div class="dashboard-grid">

            <div class="panel">
                <div class="panel-header">
                    <h3>Recent Bookings</h3>
                    <a href="index.php">View All Services →</a>
                </div>
                <div class="booking-list">
                    <?php if ($recent_result && $recent_result->num_rows > 0): ?>
                        <?php while ($booking = $recent_result->fetch_assoc()): ?>
                            <div class="booking-row">
                                <div class="booking-icon">
                                    <?php echo $service_icons[$booking['service_type']] ?? '🔧'; ?>
                                </div>
                                <div class="booking-info">
                                    <h4><?php echo htmlspecialchars($booking['service_type']); ?></h4>
                                    <span><?php echo date('M j, Y', strtotime($booking['date'])); ?> at <?php echo date('g:i A', strtotime($booking['time'])); ?> · <?php echo htmlspecialchars($booking['city']); ?></span>
                                </div>
                                <span class="booking-status status-<?php echo strtolower($booking['status']); ?>">
                                    <?php echo ucfirst($booking['status']); ?>
                                </span>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon">📭</div>
                            <p>You haven't booked any services yet.</p>
                            <a href="index.php">Browse Services →</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                <div class="panel" style="margin-bottom: 24px;">
                    <div class="panel-header">
                        <h3>Quick Actions</h3>
                    </div>
                    <div class="quick-actions">
                        <a href="index.php" class="action-btn">
                            <div class="action-icon a-blue">🔍</div>
                            <div class="action-text">
                                <h4>Browse Services</h4>
                                <span>Explore 14+ professional services</span>
                            </div>
                            <span class="action-arrow">→</span>
                        </a>
                        <a href="book_service.php" class="action-btn">
                            <div class="action-icon a-green">📝</div>
                            <div class="action-text">
                                <h4>Book a Service</h4>
                                <span>Schedule a new service booking</span>
                            </div>
                            <span class="action-arrow">→</span>
                        </a>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-header">
                        <h3>My Profile</h3>
                    </div>
                    <div class="profile-card">
                        <div class="profile-row">
                            <span class="label">Name</span>
                            <span class="value"><?php echo htmlspecialchars($user['name']); ?></span>
                        </div>
                        <div class="profile-row">
                            <span class="label">Email</span>
                            <span class="value"><?php echo htmlspecialchars($user['email']); ?></span>
                        </div>
                        <div class="profile-row">
                            <span class="label">Phone</span>
                            <span class="value"><?php echo htmlspecialchars($user['phone'] ?? '—'); ?></span>
                        </div>
                        <div class="profile-row">
                            <span class="label">City</span>
                            <span class="value"><?php echo htmlspecialchars($user['city'] ?? '—'); ?></span>
                        </div>
                        <div class="profile-row">
                            <span class="label">Member Since</span>
                            <span class="value"><?php echo date('M Y', strtotime($user['created_at'])); ?></span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>

</html>