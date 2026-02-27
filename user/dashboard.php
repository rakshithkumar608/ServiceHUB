<?php
session_start();
include '../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$user_sql = "SELECT * FROM users WHERE id = '$user_id'";
$user_result = $conn->query($user_sql);
$user = $user_result->fetch_assoc();

$username = $user['name'] ?? 'User';

// Booking statistics
$total_bookings = $conn->query("SELECT COUNT(*) as total FROM services WHERE user_id = '$user_id'")
    ->fetch_assoc()['total'];

$pending_bookings = $conn->query("SELECT COUNT(*) as total FROM services WHERE user_id = '$user_id' AND status = 'pending'")
    ->fetch_assoc()['total'];

$confirmed_bookings = $conn->query("SELECT COUNT(*) as total FROM services WHERE user_id = '$user_id' AND status = 'confirmed'")
    ->fetch_assoc()['total'];

$completed_bookings = $conn->query("SELECT COUNT(*) as total FROM services WHERE user_id = '$user_id' AND status = 'completed'")
    ->fetch_assoc()['total'];

// Recent bookings
$recent_sql = "SELECT * FROM services WHERE user_id = '$user_id' ORDER BY created_at DESC LIMIT 5";
$recent_result = $conn->query($recent_sql);

// Greeting
$hour = (int) date('H');
if ($hour < 12) {
    $greeting = 'Good Morning';
} elseif ($hour < 17) {
    $greeting = 'Good Afternoon';
} else {
    $greeting = 'Good Evening';
}

// Service icons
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
    <title>Dashboard - ServiceHub</title>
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
        <h1><?php echo $greeting; ?>, 
            <span><?php echo htmlspecialchars($username); ?></span> 👋
        </h1>
        <p>Here's an overview of your service bookings.</p>
        <div class="welcome-time">
            📅 <?php echo date('l, F j, Y'); ?>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">📋</div>
            <div class="stat-value"><?php echo $total_bookings; ?></div>
            <div class="stat-label">Total</div>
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

    <!-- Recent Bookings -->
    <div class="panel">
        <div class="panel-header">
            <h3>Recent Bookings</h3>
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
                            <span>
                                <?php echo date('M j, Y', strtotime($booking['date'])); ?>
                                at <?php echo date('g:i A', strtotime($booking['time'])); ?>
                            </span>
                        </div>

                        <div class="booking-actions">
                            <span class="booking-status status-<?php echo strtolower($booking['status']); ?>">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>

                            <?php if (strtolower($booking['status']) == 'completed'): ?>
                                <br>
                                <a href="feedback.php?request_id=<?php echo $booking['id']; ?>" 
                                   class="feedback-link">
                                    ⭐ Give Feedback
                                </a>
                            <?php endif; ?>
                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty-state">
                    <p>No bookings yet.</p>
                </div>

            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>