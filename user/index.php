<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - Local Service Portal</title>
    <meta name="description" content="Browse and book professional home, auto, and outdoor services from trusted local professionals.">
    <link rel="stylesheet" href="../css/services.css">
</head>

<body>


    <header class="page-header">
        <div class="logo">ServiceHub</div>
        <ul class="nav-links">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="index.php" class="active">Services</a></li>
            <li><a href="book_service.php">Book</a></li>
            <li><a href="../logout.php" class="logout">Logout</a></li>
        </ul>
    </header>


    <section class="hero-section">
        <h2>Available Services</h2>
        <p>Welcome back, <?php echo htmlspecialchars($username); ?>! Browse our curated list of professional services and book instantly.</p>
    </section>


    <div class="services">


        <div class="card">
            <div class="card-img-wrapper">
                <img src="../images/home_rerpair.png" alt="Home Repair" loading="lazy" />
            </div>
            <div class="card-content">
                <span class="badge badge-home">Home</span>
                <h3>Home Repair</h3>
                <div class="card-rating">
                    <span class="stars">★★★★★</span>
                    <span>(128 reviews)</span>
                </div>
                <p>Get your home repaired by certified professionals. From minor fixes to major renovations.</p>
                <div class="card-price">₹499 <small>/ starting</small></div>
                <a href="book_service.php?service=Home%20Repair" class="book-btn">Book Now</a>
            </div>
        </div>


        <div class="card">
            <div class="card-img-wrapper">
                <img src="../images/service_2.jpg" alt="Plumbing" loading="lazy" />
            </div>
            <div class="card-content">
                <span class="badge badge-home">Home</span>
                <h3>Plumbing</h3>
                <div class="card-rating">
                    <span class="stars">★★★★☆</span>
                    <span>(96 reviews)</span>
                </div>
                <p>Expert plumbing services for leaks, installations, and pipe repairs by licensed plumbers.</p>
                <div class="card-price">₹349 <small>/ starting</small></div>
                <a href="book_service.php?service=Plumbing" class="book-btn">Book Now</a>
            </div>
        </div>


        <div class="card">
            <div class="card-img-wrapper">
                <img src="../images/service_3.avif" alt="Car Washing" loading="lazy" />
            </div>
            <div class="card-content">
                <span class="badge badge-auto">Auto</span>
                <h3>Car Washing</h3>
                <div class="card-rating">
                    <span class="stars">★★★★★</span>
                    <span>(214 reviews)</span>
                </div>
                <p>Professional car wash with premium products. Exterior & interior cleaning available.</p>
                <div class="card-price">₹299 <small>/ starting</small></div>
                <a href="book_service.php?service=Car%20Washing" class="book-btn">Book Now</a>
            </div>
        </div>


        <div class="card">
            <div class="card-img-wrapper">
                <img src="../images/service_4.jpg" alt="Car Interior Cleaning" loading="lazy" />
            </div>
            <div class="card-content">
                <span class="badge badge-auto">Auto</span>
                <h3>Car Interior Cleaning</h3>
                <div class="card-rating">
                    <span class="stars">★★★★☆</span>
                    <span>(87 reviews)</span>
                </div>
                <p>Deep interior detailing, seat shampooing, and dashboard polishing by auto-care experts.</p>
                <div class="card-price">₹599 <small>/ starting</small></div>
                <a href="book_service.php?service=Car%20Interior%20Cleaning" class="book-btn">Book Now</a>
            </div>
        </div>


        <div class="card">
            <div class="card-img-wrapper">
                <img src="../images/electrical_repair.jpg" alt="Electrical Repair" loading="lazy" />
            </div>
            <div class="card-content">
                <span class="badge badge-home">Home</span>
                <h3>Electrical Repair</h3>
                <div class="card-rating">
                    <span class="stars">★★★★★</span>
                    <span>(153 reviews)</span>
                </div>
                <p>Licensed electricians for wiring, switchboard repairs, fan installations, and safety checks.</p>
                <div class="card-price">₹399 <small>/ starting</small></div>
                <a href="book_service.php?service=Electrical%20Repair" class="book-btn">Book Now</a>
            </div>
        </div>


        <div class="card">
            <div class="card-img-wrapper">
                <img src="../images/painting_service.jpg" alt="Painting Service" loading="lazy" />
            </div>
            <div class="card-content">
                <span class="badge badge-home">Home</span>
                <h3>Painting</h3>
                <div class="card-rating">
                    <span class="stars">★★★★☆</span>
                    <span>(72 reviews)</span>
                </div>
                <p>Transform your space with professional painting. Interior, exterior, and texture finishes.</p>
                <div class="card-price">₹1,499 <small>/ room</small></div>
                <a href="book_service.php?service=Painting" class="book-btn">Book Now</a>
            </div>
        </div>


        <div class="card">
            <div class="card-img-wrapper">
                <img src="../images/ac_repair.jpg" alt="AC Repair & Servicing" loading="lazy" />
            </div>
            <div class="card-content">
                <span class="badge badge-home">Home</span>
                <h3>AC Repair & Servicing</h3>
                <div class="card-rating">
                    <span class="stars">★★★★★</span>
                    <span>(198 reviews)</span>
                </div>
                <p>Complete AC servicing, gas refill, deep cleaning, and repair by certified technicians.</p>
                <div class="card-price">₹449 <small>/ starting</small></div>
                <a href="book_service.php?service=AC%20Repair%20%26%20Servicing" class="book-btn">Book Now</a>
            </div>
        </div>


        <div class="card">
            <div class="card-img-wrapper">
                <img src="../images/pest_control.jpg" alt="Pest Control" loading="lazy" />
            </div>
            <div class="card-content">
                <span class="badge badge-home">Home</span>
                <h3>Pest Control</h3>
                <div class="card-rating">
                    <span class="stars">★★★★☆</span>
                    <span>(64 reviews)</span>
                </div>
                <p>Eliminate cockroaches, termites, mosquitoes, and more with eco-friendly pest treatments.</p>
                <div class="card-price">₹799 <small>/ starting</small></div>
                <a href="book_service.php?service=Pest%20Control" class="book-btn">Book Now</a>
            </div>
        </div>


        <div class="card">
            <div class="card-img-wrapper">
                <img src="../images/gardening.jpg" alt="Gardening & Landscaping" loading="lazy" />
            </div>
            <div class="card-content">
                <span class="badge badge-outdoor">Outdoor</span>
                <h3>Gardening & Landscaping</h3>
                <div class="card-rating">
                    <span class="stars">★★★★★</span>
                    <span>(112 reviews)</span>
                </div>
                <p>Professional garden maintenance, lawn care, plant setup, and landscape design services.</p>
                <div class="card-price">₹699 <small>/ starting</small></div>
                <a href="book_service.php?service=Gardening%20%26%20Landscaping" class="book-btn">Book Now</a>
            </div>
        </div>


        <div class="card">
            <div class="card-img-wrapper">
                <img src="../images/appliance_repair.jpg" alt="Appliance Repair" loading="lazy" />
            </div>
            <div class="card-content">
                <span class="badge badge-home">Home</span>
                <h3>Appliance Repair</h3>
                <div class="card-rating">
                    <span class="stars">★★★★☆</span>
                    <span>(89 reviews)</span>
                </div>
                <p>Repair washing machines, refrigerators, microwaves, and other home appliances on-site.</p>
                <div class="card-price">₹349 <small>/ starting</small></div>
                <a href="book_service.php?service=Appliance%20Repair" class="book-btn">Book Now</a>
            </div>
        </div>


        <div class="card">
            <div class="card-img-wrapper">
                <img src="../images/deep_cleaning.jpg" alt="Deep House Cleaning" loading="lazy" />
            </div>
            <div class="card-content">
                <span class="badge badge-cleaning">Cleaning</span>
                <h3>Deep House Cleaning</h3>
                <div class="card-rating">
                    <span class="stars">★★★★★</span>
                    <span>(176 reviews)</span>
                </div>
                <p>Full home deep cleaning — kitchen, bathrooms, bedrooms, and living areas by trained staff.</p>
                <div class="card-price">₹1,999 <small>/ 2BHK</small></div>
                <a href="book_service.php?service=Deep%20House%20Cleaning" class="book-btn">Book Now</a>
            </div>
        </div>


        <div class="card">
            <div class="card-img-wrapper">
                <img src="../images/carpentry.jpg" alt="Carpentry" loading="lazy" />
            </div>
            <div class="card-content">
                <span class="badge badge-home">Home</span>
                <h3>Carpentry</h3>
                <div class="card-rating">
                    <span class="stars">★★★★☆</span>
                    <span>(68 reviews)</span>
                </div>
                <p>Custom furniture, door repairs, cabinet fitting, and woodwork by skilled carpenters.</p>
                <div class="card-price">₹549 <small>/ starting</small></div>
                <a href="book_service.php?service=Carpentry" class="book-btn">Book Now</a>
            </div>
        </div>


        <div class="card">
            <div class="card-img-wrapper">
                <img src="../images/roof_repair.jpg" alt="Roof Repair" loading="lazy" />
            </div>
            <div class="card-content">
                <span class="badge badge-outdoor">Outdoor</span>
                <h3>Roof Repair</h3>
                <div class="card-rating">
                    <span class="stars">★★★★☆</span>
                    <span>(45 reviews)</span>
                </div>
                <p>Fix roof leaks, waterproofing, tile replacement, and structural roof repairs by experts.</p>
                <div class="card-price">₹1,299 <small>/ starting</small></div>
                <a href="book_service.php?service=Roof%20Repair" class="book-btn">Book Now</a>
            </div>
        </div>


        <div class="card">
            <div class="card-img-wrapper">
                <img src="../images/window_cleaning.jpg" alt="Window Cleaning" loading="lazy" />
            </div>
            <div class="card-content">
                <span class="badge badge-cleaning">Cleaning</span>
                <h3>Window Cleaning</h3>
                <div class="card-rating">
                    <span class="stars">★★★★★</span>
                    <span>(92 reviews)</span>
                </div>
                <p>Crystal-clear windows, glass facades, and balcony cleaning for homes and offices.</p>
                <div class="card-price">₹249 <small>/ starting</small></div>
                <a href="book_service.php?service=Window%20Cleaning" class="book-btn">Book Now</a>
            </div>
        </div>

    </div>

</body>

</html>