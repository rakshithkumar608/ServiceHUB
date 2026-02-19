<?php
session_start();
include '../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';

// Service data with images, categories, prices, ratings
$services_data = [
    'Home Repair' => ['img' => 'home_rerpair.png', 'category' => 'Home', 'price' => '₹499', 'unit' => 'starting', 'rating' => '4.9', 'reviews' => '128', 'desc' => 'Get your home repaired by certified professionals. From minor fixes to major renovations.'],
    'Plumbing' => ['img' => 'service_2.jpg', 'category' => 'Home', 'price' => '₹349', 'unit' => 'starting', 'rating' => '4.6', 'reviews' => '96', 'desc' => 'Expert plumbing services for leaks, installations, and pipe repairs by licensed plumbers.'],
    'Car Washing' => ['img' => 'service_3.avif', 'category' => 'Auto', 'price' => '₹299', 'unit' => 'starting', 'rating' => '4.9', 'reviews' => '214', 'desc' => 'Professional car wash with premium products. Exterior & interior cleaning available.'],
    'Car Interior Cleaning' => ['img' => 'service_4.jpg', 'category' => 'Auto', 'price' => '₹599', 'unit' => 'starting', 'rating' => '4.5', 'reviews' => '87', 'desc' => 'Deep interior detailing, seat shampooing, and dashboard polishing by auto-care experts.'],
    'Electrical Repair' => ['img' => 'electrical_repair.jpg', 'category' => 'Home', 'price' => '₹399', 'unit' => 'starting', 'rating' => '4.8', 'reviews' => '153', 'desc' => 'Licensed electricians for wiring, switchboard repairs, fan installations, and safety checks.'],
    'Painting' => ['img' => 'painting_service.jpg', 'category' => 'Home', 'price' => '₹1,499', 'unit' => 'room', 'rating' => '4.5', 'reviews' => '72', 'desc' => 'Transform your space with professional painting. Interior, exterior, and texture finishes.'],
    'AC Repair & Servicing' => ['img' => 'ac_repair.jpg', 'category' => 'Home', 'price' => '₹449', 'unit' => 'starting', 'rating' => '4.9', 'reviews' => '198', 'desc' => 'Complete AC servicing, gas refill, deep cleaning, and repair by certified technicians.'],
    'Pest Control' => ['img' => 'pest_control.jpg', 'category' => 'Home', 'price' => '₹799', 'unit' => 'starting', 'rating' => '4.4', 'reviews' => '64', 'desc' => 'Eliminate cockroaches, termites, mosquitoes, and more with eco-friendly pest treatments.'],
    'Gardening & Landscaping' => ['img' => 'gardening.jpg', 'category' => 'Outdoor', 'price' => '₹699', 'unit' => 'starting', 'rating' => '4.8', 'reviews' => '112', 'desc' => 'Professional garden maintenance, lawn care, plant setup, and landscape design services.'],
    'Appliance Repair' => ['img' => 'appliance_repair.jpg', 'category' => 'Home', 'price' => '₹349', 'unit' => 'starting', 'rating' => '4.5', 'reviews' => '89', 'desc' => 'Repair washing machines, refrigerators, microwaves, and other home appliances on-site.'],
    'Deep House Cleaning' => ['img' => 'deep_cleaning.jpg', 'category' => 'Cleaning', 'price' => '₹1,999', 'unit' => '2BHK', 'rating' => '4.9', 'reviews' => '176', 'desc' => 'Full home deep cleaning — kitchen, bathrooms, bedrooms, and living areas by trained staff.'],
    'Carpentry' => ['img' => 'carpentry.jpg', 'category' => 'Home', 'price' => '₹549', 'unit' => 'starting', 'rating' => '4.4', 'reviews' => '68', 'desc' => 'Custom furniture, door repairs, cabinet fitting, and woodwork by skilled carpenters.'],
    'Roof Repair' => ['img' => 'roof_repair.jpg', 'category' => 'Outdoor', 'price' => '₹1,299', 'unit' => 'starting', 'rating' => '4.3', 'reviews' => '45', 'desc' => 'Fix roof leaks, waterproofing, tile replacement, and structural roof repairs by experts.'],
    'Window Cleaning' => ['img' => 'window_cleaning.jpg', 'category' => 'Cleaning', 'price' => '₹249', 'unit' => 'starting', 'rating' => '4.8', 'reviews' => '92', 'desc' => 'Crystal-clear windows, glass facades, and balcony cleaning for homes and offices.'],
];


$selected_service = isset($_GET['service']) ? urldecode($_GET['service']) : '';
$service_info = isset($services_data[$selected_service]) ? $services_data[$selected_service] : null;


$user_data = [];
$user_sql = "SELECT * FROM users WHERE id = '$user_id'";
$user_result = $conn->query($user_sql);
if ($user_result && $user_result->num_rows > 0) {
    $user_data = $user_result->fetch_assoc();
}

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $service_type = $conn->real_escape_string($_POST['service_type']);
    $description = $conn->real_escape_string($_POST['description']);
    $address = $conn->real_escape_string($_POST['address']);
    $city = $conn->real_escape_string($_POST['city']);
    $state = $conn->real_escape_string($_POST['state']);
    $zip = $conn->real_escape_string($_POST['zip']);
    $country = $conn->real_escape_string($_POST['country']);
    $date = $conn->real_escape_string($_POST['date']);
    $time = $conn->real_escape_string($_POST['time']);
    $status = 'pending';

    $sql = "INSERT INTO services (user_id, service_type, description, address, city, state, zip, country, date, time, status) VALUES ('$user_id', '$service_type', '$description', '$address', '$city', '$state', '$zip', '$country', '$date', '$time', '$status')";
    if ($conn->query($sql) === TRUE) {
        $booking_id = $conn->insert_id;
        $success = "Service booked successfully!";
        $selected_service = $service_type;
        $service_info = isset($services_data[$selected_service]) ? $services_data[$selected_service] : null;
    } else {
        $error = "Error: " . $conn->error;
    }
}

$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Service - Local Service Portal</title>
    <meta name="description" content="Book a professional service from trusted local service providers.">
    <link rel="stylesheet" href="../css/booking.css">
</head>

<body>

    <header class="page-header">
        <div class="logo">ServiceHub</div>
        <ul class="nav-links">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="index.php">Services</a></li>
            <li><a href="book_service.php" class="active">Book</a></li>
            <li><a href="../logout.php" class="logout">Logout</a></li>
        </ul>
    </header>

    <div class="booking-container">

        <aside class="booking-summary">
            <div class="summary-card">
                <?php if ($service_info): ?>
                    <img src="../images/<?php echo htmlspecialchars($service_info['img']); ?>"
                        alt="<?php echo htmlspecialchars($selected_service); ?>"
                        class="summary-img" />
                    <div class="summary-content">
                        <span class="summary-badge"><?php echo htmlspecialchars($service_info['category']); ?></span>
                        <h3><?php echo htmlspecialchars($selected_service); ?></h3>
                        <div class="summary-rating">
                            <span class="stars">★★★★★</span>
                            <span><?php echo $service_info['rating']; ?> (<?php echo $service_info['reviews']; ?> reviews)</span>
                        </div>
                        <p class="summary-desc"><?php echo htmlspecialchars($service_info['desc']); ?></p>
                        <div class="summary-price"><?php echo $service_info['price']; ?> <small>/ <?php echo $service_info['unit']; ?></small></div>
                    </div>
                <?php else: ?>
                    <div class="summary-content" style="padding-top: 32px;">
                        <span class="summary-badge">Select a Service</span>
                        <h3>Book a Service</h3>
                        <p class="summary-desc">Choose a service from the dropdown to see its details here. You can also browse all services from the <a href="index.php" style="color: #667eea;">Services page</a>.</p>
                    </div>
                <?php endif; ?>

                <div class="trust-badges">
                    <div class="trust-item">
                        <div class="trust-icon">✓</div>
                        <span>Verified & background-checked professionals</span>
                    </div>
                    <div class="trust-item">
                        <div class="trust-icon">🛡</div>
                        <span>100% satisfaction guarantee</span>
                    </div>
                    <div class="trust-item">
                        <div class="trust-icon">⚡</div>
                        <span>Service within 24 hours of booking</span>
                    </div>
                    <div class="trust-item">
                        <div class="trust-icon">💳</div>
                        <span>Pay after service completion</span>
                    </div>
                </div>
            </div>
        </aside>

        <div class="booking-form-wrapper">

            <div class="form-header">
                <h2>Book Your Service</h2>
                <p>Fill in the details below and we'll connect you with the best professional.</p>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <span class="alert-icon">✅</span>
                    <div>
                        <strong><?php echo $success; ?></strong><br>
                        <small>Booking ID: #<?php echo str_pad($booking_id, 6, '0', STR_PAD_LEFT); ?> — We'll send you a confirmation shortly.</small>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <span class="alert-icon">❌</span>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>

            <div class="step-indicators">
                <div class="step-indicator active" id="step-ind-1">
                    <span class="step-number">1</span>
                    <span class="step-label">Service Details</span>
                </div>
                <div class="step-indicator" id="step-ind-2">
                    <span class="step-number">2</span>
                    <span class="step-label">Address</span>
                </div>
                <div class="step-indicator" id="step-ind-3">
                    <span class="step-number">3</span>
                    <span class="step-label">Schedule</span>
                </div>
            </div>

            <form action="book_service.php" method="post" id="bookingForm">

                <div class="form-step active" id="step-1">
                    <div class="section-title">
                        <span class="section-icon">🔧</span> Service Information
                    </div>

                    <div class="form-group">
                        <label for="service_type">Service Type</label>
                        <select name="service_type" id="service_type" required>
                            <option value="">— Select a Service —</option>
                            <?php foreach ($services_data as $name => $info): ?>
                                <option value="<?php echo htmlspecialchars($name); ?>" <?php echo ($selected_service === $name) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($name); ?> (<?php echo $info['category']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="description">Describe Your Issue</label>
                        <textarea name="description" id="description" required placeholder="Tell us what you need help with. Be as specific as possible so we can send the right professional..."></textarea>
                    </div>

                    <div class="form-actions">
                        <a href="index.php" class="btn btn-secondary">← Back to Services</a>
                        <button type="button" class="btn btn-primary" onclick="nextStep(2)">Continue →</button>
                    </div>
                </div>

                <div class="form-step" id="step-2">
                    <div class="section-title">
                        <span class="section-icon">📍</span> Service Location
                    </div>

                    <div class="form-group">
                        <label for="address">Street Address</label>
                        <input type="text" name="address" id="address" required
                            placeholder="House/Flat No., Street, Landmark"
                            value="<?php echo htmlspecialchars($user_data['address'] ?? ''); ?>">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" name="city" id="city" required placeholder="e.g. Mumbai"
                                value="<?php echo htmlspecialchars($user_data['city'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="state">State</label>
                            <input type="text" name="state" id="state" required placeholder="e.g. Maharashtra"
                                value="<?php echo htmlspecialchars($user_data['state'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="zip">ZIP / Postal Code</label>
                            <input type="text" name="zip" id="zip" required placeholder="e.g. 400001"
                                value="<?php echo htmlspecialchars($user_data['zip'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="country">Country</label>
                            <input type="text" name="country" id="country" required placeholder="e.g. India"
                                value="<?php echo htmlspecialchars($user_data['country'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(1)">← Back</button>
                        <button type="button" class="btn btn-primary" onclick="nextStep(3)">Continue →</button>
                    </div>
                </div>

                <div class="form-step" id="step-3">
                    <div class="section-title">
                        <span class="section-icon">📅</span> Pick a Date & Time
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="date">Preferred Date</label>
                            <input type="date" name="date" id="date" required min="<?php echo $today; ?>">
                        </div>
                        <div class="form-group">
                            <label for="time">Preferred Time</label>
                            <input type="time" name="time" id="time" required>
                        </div>
                    </div>

                    <div class="section-title" style="margin-top: 12px;">
                        <span class="section-icon">📋</span> Booking Summary
                    </div>

                    <div id="bookingSummary" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 0.88rem;">
                            <div><span style="color: #8888aa;">Service:</span><br><strong id="sum-service" style="color: #fff;">—</strong></div>
                            <div><span style="color: #8888aa;">Location:</span><br><strong id="sum-location" style="color: #fff;">—</strong></div>
                            <div><span style="color: #8888aa;">Date:</span><br><strong id="sum-date" style="color: #fff;">—</strong></div>
                            <div><span style="color: #8888aa;">Time:</span><br><strong id="sum-time" style="color: #fff;">—</strong></div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(2)">← Back</button>
                        <button type="submit" class="btn btn-success">✓ Confirm Booking</button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="booking-confirmation show" id="confirmationOverlay">
            <div class="confirmation-card">
                <div class="confirmation-icon">✓</div>
                <h3>Booking Confirmed!</h3>
                <p>Your service has been booked successfully. A professional will be assigned to you shortly.</p>
                <div class="booking-id">
                    Booking ID: <span>#<?php echo str_pad($booking_id, 6, '0', STR_PAD_LEFT); ?></span>
                </div>
                <p style="font-size: 0.85rem;">You'll receive a confirmation at your registered email.</p>
                <div style="display: flex; gap: 12px; justify-content: center;">
                    <a href="index.php" class="btn btn-secondary" style="text-decoration: none;">Browse Services</a>
                    <a href="book_service.php" class="btn btn-primary" style="text-decoration: none;">Book Another</a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script>
        let currentStep = 1;

        function nextStep(step) {
            if (!validateStep(currentStep)) return;

            document.getElementById('step-' + currentStep).classList.remove('active');
            document.getElementById('step-ind-' + currentStep).classList.remove('active');
            document.getElementById('step-ind-' + currentStep).classList.add('completed');

            currentStep = step;

            document.getElementById('step-' + step).classList.add('active');
            document.getElementById('step-ind-' + step).classList.add('active');

            if (step === 3) updateSummary();

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        function prevStep(step) {
            document.getElementById('step-' + currentStep).classList.remove('active');
            document.getElementById('step-ind-' + currentStep).classList.remove('active');
            document.getElementById('step-ind-' + step).classList.remove('completed');

            currentStep = step;

            document.getElementById('step-' + step).classList.add('active');
            document.getElementById('step-ind-' + step).classList.add('active');
        }

        function validateStep(step) {
            const stepEl = document.getElementById('step-' + step);
            const inputs = stepEl.querySelectorAll('input[required], select[required], textarea[required]');
            let valid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.style.borderColor = 'rgba(239, 68, 68, 0.5)';
                    input.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.1)';
                    valid = false;

                    setTimeout(() => {
                        input.style.borderColor = '';
                        input.style.boxShadow = '';
                    }, 2000);
                }
            });

            if (!valid) {
                stepEl.style.animation = 'none';
                stepEl.offsetHeight;
                stepEl.style.animation = 'fadeIn 0.3s ease';
            }

            return valid;
        }

        function updateSummary() {
            const service = document.getElementById('service_type');
            const city = document.getElementById('city');
            const state = document.getElementById('state');
            const date = document.getElementById('date');
            const time = document.getElementById('time');

            document.getElementById('sum-service').textContent = service.options[service.selectedIndex]?.text || '—';
            document.getElementById('sum-location').textContent = (city.value && state.value) ? city.value + ', ' + state.value : '—';
            document.getElementById('sum-date').textContent = date.value ? new Date(date.value).toLocaleDateString('en-IN', {
                weekday: 'short',
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            }) : '—';
            document.getElementById('sum-time').textContent = time.value || '—';
        }

        document.getElementById('service_type').addEventListener('change', function() {
            const services = <?php echo json_encode($services_data); ?>;
            const selected = this.value;
            const info = services[selected];

            if (info && selected) {
                window.location.href = 'book_service.php?service=' + encodeURIComponent(selected);
            }
        });

        const overlay = document.getElementById('confirmationOverlay');
        if (overlay) {
            overlay.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
        }
    </script>

</body>

</html>