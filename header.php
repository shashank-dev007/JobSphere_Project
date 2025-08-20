<?php
// Fetch $profile from your database before this header.
// Example for single user
$host = "localhost";
$dbname = "jobsphere_db";
$username = "jobsphere_user";
$password = "Shashank@4857A";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Fetch most recent profile
    $stmt = $conn->query("SELECT * FROM user_profiles ORDER BY created_at DESC LIMIT 1");
    $profile = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    $profile = null;
}
// At the top of header.php
session_start();
if (isset($_SESSION['profile_created'])) {
    unset($_SESSION['profile_created']);
    // Or if using localStorage in JS:
    echo '<script>localStorage.removeItem("profileCreated");</script>';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>JobSphere</title>
    <link rel="stylesheet" href="./style.css">

</head>

<body>
    <!-- partial:index.partial.html -->
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>JobSphere - Find Your Dream Job</title>
        <link rel="stylesheet" href="style.css">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    </head>
    <style>
        :root {
            --light-accent: #b9d6f2;
            --dark-primary: #061a40;
            --primary: #0353a4;
            --secondary: #006daa;
            --dark-secondary: #003559;
            --white: #ffffff;
            --light-gray: #f8fafc;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            margin: 0;
            color: var(--dark-primary);
            background-color: var(--white);
        }

        header {
            background: var(--white);
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        }

        nav {
            display: flex;
            align-items: center;
        }

        ul.nav-links {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        ul.nav-links li {
            margin-right: 28px;
        }

        ul.nav-links li:last-child {
            margin-right: 0;
        }

        ul.nav-links a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            font-size: 1.05em;
            transition: color 0.2s;
        }

        ul.nav-links a:hover {
            color: var(--secondary);
        }

        .profile-dropdown {
            position: relative;
            display: flex;
            align-items: center;
            margin-left: 18px;
            margin-right: 18px;
            vertical-align: middle;
        }

        .profile-btn {
            background: none;
            border: none;
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 30px;
            transition: background 0.2s;
        }

        .profile-btn:hover,
        .profile-btn:focus {
            background: var(--light-accent);
        }

        .profile-avatar {
            width: 25px;
            height: 25px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 8px;
        }

        .profile-name {
            font-weight: 600;
            margin-right: 4px;
            color: var(--primary);
        }

        .profile-name[data-no-profile="true"] {
            color: #006daa;
            font-style: italic;
        }

        .dropdown-arrow {
            font-size: 1em;
            color: var(--dark-primary);
        }

        .dropdown-menu {
            position: absolute;
            right: 0;
            top: 110%;
            background: var(--white);
            min-width: 170px;
            border-radius: 8px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.13);
            overflow: hidden;
            opacity: 0;
            max-height: 0;
            pointer-events: none;
            transition: max-height 0.4s cubic-bezier(.4, 2, .6, 1), opacity 0.2s;
            z-index: 100;
        }

        /* Add to your existing dropdown menu CSS */
        .dropdown-menu a.delete-profile {
            color: #e74c3c;
            /* Red color for delete action */
            font-weight: 600;
        }

        .dropdown-menu a.delete-profile:hover {
            background-color: rgba(231, 76, 60, 0.1);
            /* Light red background on hover */
            color: #c0392b;
            /* Darker red on hover */
        }

        /* Add this to ensure proper spacing when delete option is hidden */
        .dropdown-menu a:last-child {
            margin-bottom: 0;
        }

        /* Centered Deletion Confirmation Dialog */
        .delete-confirmation {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.2s ease-out;
        }

        .confirmation-box {
            background: white;
            width: 90%;
            max-width: 400px;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            text-align: center;
            position: relative;
            transform: translateY(-30px);
            animation: slideUp 0.3s ease-out forwards;
        }

        .confirmation-box::before {
            content: "⚠️";
            font-size: 2.5rem;
            display: block;
            margin-bottom: 1rem;
        }

        .confirmation-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        .cancel-btn,
        .confirm-btn {
            padding: 0.8rem 1.8rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }

        .cancel-btn {
            background: var(--light-accent);
            color: var(--dark-primary);
        }

        .cancel-btn:hover {
            background: rgba(185, 214, 242, 0.8);
        }

        .confirm-btn {
            background: #e74c3c;
            color: white;
            box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3);
        }

        .confirm-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            to {
                transform: translateY(0);
            }
        }

        /* Blocking overlay */
        .modal-blocker {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 9998;
            background: transparent;
        }

        .profile-dropdown:hover .dropdown-menu,
        .profile-dropdown:focus-within .dropdown-menu {
            opacity: 1;
            max-height: 200px;
            pointer-events: auto;
        }

        .dropdown-menu a {
            display: block;
            padding: 12px 20px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s;
        }

        .dropdown-menu a:hover {
            background: var(--light-accent);
        }

        .post-job-btn {
            /* From Uiverse.io by adeladel522 */
            position: relative;
            transition: all 0.3s ease-in-out;
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.2);
            padding-block: 0.5rem;
            padding-inline: 1.25rem;
            background-color: rgb(0 107 179);
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #ffff;
            gap: 10px;
            font-weight: bold;
            border: 3px solid #ffffff4d;
            outline: none;
            overflow: hidden;
            font-size: 15px;
        }

        .post-job-btn:hover {
            transform: scale(1.05);
            border-color: #fff9;
        }

        .post-job-btn::before {
            position: absolute;
            content: "";
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: inherit;
            transition: all 0.3s ease-in-out;
            animation: shine 1.5s ease-out infinite;
        }

        .post-job-btn:hover::before {
            animation: shine 1.5s ease-out infinite;
        }

        .button::before {
            content: "";
            position: absolute;
            width: 100px;
            height: 100%;
            background-image: linear-gradient(120deg,
                    rgba(255, 255, 255, 0) 30%,
                    rgba(255, 255, 255, 0.8),
                    rgba(255, 255, 255, 0) 70%);
            top: 0;
            left: -100px;
            opacity: 0.6;
        }

        @keyframes shine {
            0% {
                left: -100px;
            }

            60% {
                left: 100%;
            }

            to {
                left: 100%;
            }
        }

        .post-job-btn:focus {
            background-color: var(--secondary);
            box-shadow: 0 4px 16px rgba(0, 109, 170, 0.12);
            color: var(--white);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--light-accent) 0%, var(--white) 100%);
        }

        .hero-title {
            color: var(--dark-secondary);
        }

        .hero-btn {
            background-color: var(--primary);
            color: var(--white);
        }

        .hero-btn:hover {
            background-color: var(--secondary);
        }

        /* Process Section */
        .process-section {
            background-color: var(--white);
        }

        .section-title {
            color: var(--dark-secondary);
        }

        .step-icon {
            background-color: var(--primary);
            color: var(--white);
        }

        /* Reviews Section */
        .reviews-section {
            background-color: var(--light-gray);
        }

        .review-card {
            background-color: var(--white);
            border: 1px solid var(--light-accent);
        }

        /* Job Cards */
        .apply-btn {
            background-color: var(--primary) !important;
        }

        .apply-btn:hover {
            background-color: var(--secondary) !important;
        }

        /* About Section */
        .about-section {
            background: var(--light-gray);
        }

        .about-header h2 {
            color: var(--dark-secondary);
        }

        .process-column h3 {
            color: var(--primary);
        }

        .step h4 {
            color: var(--secondary);
        }

        /* Footer */
        footer {
            background-color: var(--dark-secondary);
        }

        /* Mobile Responsive Styles */
        @media (max-width: 992px) {
            .nav-links {
                background: var(--white);
            }

            .nav-links li {
                border-bottom: 1px solid var(--light-accent);
            }
        }

        @media (max-width: 576px) {
            .header-container {
                padding: 10px 12px;
            }

            .hero {
                padding: 90px 15px 40px;
            }

            .hero h1 {
                font-size: 1.6rem;
            }

            .btn {
                padding: 10px 25px;
                font-size: 0.9rem;
            }
        }
    </style>
    </head>

    <body>
        <header>
            <div class="header-container">
                <div class="logo">
                    <a href="header.php" class="logo-link">
                        <div style="text-align: left; padding-left: 10px;"> <!-- ← Padding shifts everything right -->
                            <img src="https://i.ibb.co/3ybsrG7v/1.png" alt="Logo" style="width: 70px;">
                        </div>
                </div>
                <nav>
                    <ul class="nav-links">
                        <li><a href="#job-listings">For Job Seekers</a></li>
                        <li><a href="post-job.html">For Employers</a></li>
                        <li><a href="#Featured-companies">Job Listings</a></li>
                        <li><a href="#job-review">Review</a></li>
                        <li><a href="#about">About Us</a></li>
                    </ul>
                    <!-- Profile Dropdown in Navbar -->
                    <div class="profile-dropdown">
                        <button class="profile-btn">
                            <img src="<?= htmlspecialchars($profile['photo_path'] ?? 'https://i.ibb.co/0VsDLYV5/default-profile-png.png') ?>"
                                alt="Profile" class="profile-avatar">
                            <span class="profile-name"><?= htmlspecialchars($profile['fullname'] ?? 'Profile') ?></span>
                            <span class="dropdown-arrow">&#9662;</span>
                        </button>
                        <div class="dropdown-menu">
                            <?php if (isset($profile['id'])): ?>
                                <a href="view-profile.php">View Profile</a>
                                <a href="delete-profile.php" class="delete-profile" id="deleteProfileBtn">Delete Profile</a>
                            <?php endif; ?>
                            <a href="create-profile.html">Create New Profile</a>
                            <div class="delete-confirmation" id="deleteConfirmation">
                                <div class="confirmation-box">
                                    <h3>Confirm Profile Deletion</h3>
                                    <p>Are you sure you want to permanently delete your profile? This action cannot be
                                        undone.</p>
                                    <div class="confirmation-buttons">
                                        <button class="cancel-btn" id="cancelDelete">Cancel</button>
                                        <button class="confirm-btn" id="confirmDelete">Delete Profile</button>
                                        <!-- Create Profile Section (initially hidden) -->
                                        <div class="create-profile-section" style="display: none;">
                                            <a href="create-profile.html" class="create-profile-btn">
                                                <i class="fas fa-user-plus"></i> Create New Profile
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="post-job.html" class="post-job-btn">Post a Job</a>
                </nav>
            </div>

        </header>
        <!-- The rest of your page content goes here -->
        <style>
            .post-job-btn {
                background-color: #0a369d;
                color: #fff;
                padding: 10px 28px;
                border-radius: 28px;
                /* Makes the button pill-shaped */
                text-decoration: none;
                font-family: 'Inter', sans-serif;
                font-weight: 600;
                font-size: 1.08em;
                border: none;
                box-shadow: 0 2px 8px rgba(10, 54, 157, 0.07);
                transition: background 0.2s, box-shadow 0.2s;
                margin-left: 24px;
                display: inline-block;
                vertical-align: middle;
            }

            .post-job-btn:hover,
            .post-job-btn:focus {
                background-color: #276ef1;
                box-shadow: 0 4px 16px rgba(39, 110, 241, 0.12);
                color: #fff;
            }
        </style>

        </nav>
        </div>
        </header>

        <!-- Hero Section -->
        <section class="hero">
            <div class="container hero-container">
                <div class="hero-content">
                    <h1 class="hero-title">Find Your Dream Job Today</h1>
                    <p class="hero-subtitle">Join thousands of professionals who found their perfect career match
                        through JobSphere's extensive network of top companies.</p>
                    <a href="#job-listings" class="hero-btn">Browse Jobs</a>
                </div>
                <div class="hero-image">
                    <img src="https://i.ibb.co/ksmWVNZX/0d72b092-f7cc-461e-b253-04dda6da43f3.webp"
                        alt="Happy professionals working">
                </div>
            </div>
        </section>

        <!-- Additional sections will go here -->
        <!-- Previous sections remain unchanged -->

        <!-- Process GIF Section - Left Aligned Version -->
        <section class="process-section">
            <div class="container process-container">
                <!-- GIF now on LEFT side -->
                <div class="process-gif">
                    <img src="https://i.ibb.co/23JKQRgx/generated-image.png" alt="Job application process animation"
                        autoplay loop muted playsinline>
                </div>

                <!-- Content on RIGHT side -->
                <div class="process-content">
                    <h2 class="section-title">How JobSphere Works</h2>
                    <p>Our streamlined process connects top talent with leading companies in just a few simple steps.
                    </p>

                    <div class="process-steps">
                        <div class="process-step">
                            <div class="step-icon">1</div>
                            <div class="step-content">
                                <h4>Create Your Profile</h4>
                                <p>Showcase your skills, experience, and career aspirations in our professional network.
                                </p>
                            </div>
                        </div>

                        <div class="process-step">
                            <div class="step-icon">2</div>
                            <div class="step-content">
                                <h4>Smart Matching</h4>
                                <p>Our Experts analyzes the jobs to find your perfect career matches.</p>
                            </div>
                        </div>

                        <div class="process-step">
                            <div class="step-icon">3</div>
                            <div class="step-content">
                                <h4>Apply with Confidence</h4>
                                <p>One-click applications with personalized recommendations for each opportunity.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Jobs Review Section -->
        <section id="job-review">
        </section>
        <section class="reviews-section">
            <div class="container">
                <div class="reviews-header">
                    <h2 class="section-title">Success Stories</h2>
                    <p>Hear from professionals who found their dream jobs through JobSphere</p>
                </div>

                <div class="reviews-grid">
                    <!-- Review 1 -->
                    <div class="review-card">
                        <div class="review-header">
                            <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sarah Johnson"
                                class="reviewer-img">
                            <div class="reviewer-info">
                                <h3 class="reviewer-name">Sarah Johnson</h3>
                                <p class="reviewer-position">Senior UX Designer</p>
                            </div>
                        </div>

                        <div class="review-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>

                        <p class="review-text">
                            "JobSphere matched me with three perfect companies in my field. Within two weeks I had
                            multiple offers and accepted my dream role at TechSolutions. The platform saved me months of
                            job searching!"
                        </p>

                        <div class="review-company">
                            <img src="https://i.ibb.co/Cs6G9Src/attachment-60612660.png" alt="TechSolutions"
                                class="company-logo">
                            <span class="company-name">TechSolutions Inc.</span>
                        </div>
                    </div>

                    <!-- Review 2 -->
                    <div class="review-card">
                        <div class="review-header">
                            <img src="https://randomuser.me/api/portraits/men/25.jpg" alt="Michael Chen"
                                class="reviewer-img">
                            <div class="reviewer-info">
                                <h3 class="reviewer-name">Michael Chen</h3>
                                <p class="reviewer-position">Marketing Director</p>
                            </div>
                        </div>

                        <div class="review-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>

                        <p class="review-text">
                            "As someone transitioning industries, JobSphere's career advisors helped me position my
                            experience perfectly. I landed a leadership role I wouldn't have found through traditional
                            job boards."
                        </p>

                        <div class="review-company">
                            <img src="https://logo.clearbit.com/digitalgrowth.com" alt="DigitalGrowth"
                                class="company-logo">
                            <span class="company-name">DigitalGrowth</span>
                        </div>
                    </div>

                    <!-- Review 3 -->
                    <div class="review-card">
                        <div class="review-header">
                            <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Priya Patel"
                                class="reviewer-img">
                            <div class="reviewer-info">
                                <h3 class="reviewer-name">Priya Patel</h3>
                                <p class="reviewer-position">Backend Engineer</p>
                            </div>
                        </div>

                        <div class="review-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>

                        <p class="review-text">
                            "The salary transparency and company culture insights helped me negotiate a 25% higher offer
                            than my previous role. JobSphere gives candidates the information we need to make smart
                            decisions."
                        </p>

                        <div class="review-company">
                            <img src="https://logo.clearbit.com/servertech.com" alt="ServerTech" class="company-logo">
                            <span class="company-name">ServerTech</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Previous sections remain unchanged -->

        <!-- Featured Companies Animation Section -->
        <section id="Featured-companies">
            <section class="companies-section">
                <div class="container">
                    <div class="companies-header">
                        <h2 class="section-title">Upcoming India's Top Companies</h2>
                        <p>Join thousands of professionals building their careers at these leading organizations</p>
                    </div>

                    <div class="companies-carousel" id="companiesCarousel">
                        <!-- Company cards will be inserted here by JavaScript -->
                    </div>
                </div>
            </section>
        </section>
        <div class="job-carousel-container">
            <button class="carousel-btn left" onclick="scrollCarousel(-1)">&#8592;</button>
            <div class="job-carousel" id="jobCarousel">
                <!-- Job Card 1 -->
                <section id="job-listings">
                </section>
                <div class="job-card">
                    <!-- Company Header with Logo -->
                    <div class="job-header" style="background-color: #0a369d;">
                        <img src="https://logo.clearbit.com/tcs.com" alt="Tata Consultancy Services Logo"
                            class="company-logo"
                            onerror="this.src='https://via.placeholder.com/100x50/0a369d/ffffff?text=TCS'">
                        <div class="company-info">
                            <h3 class="job-title">Senior Software Engineer</h3>
                            <p class="company-name">Tata Consultancy Services</p>
                        </div>
                    </div>

                    <!-- Job Details -->
                    <div class="job-details">
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Bangalore, Karnataka</span>
                        </div>
                        <div class="detail-item salary">
                            <i class="fas fa-rupee-sign"></i>
                            <span>₹12,50,000 per annum</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-briefcase"></i>
                            <span>Full-time</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>Posted 2 days ago</span>
                        </div>
                    </div>

                    <!-- Job Description -->
                    <div class="job-description">
                        <p>Seeking a Java expert with 5+ years experience to develop enterprise solutions using Spring
                            Boot. </p>
                        <div class="requirements">
                            <p><strong>Requirements:</strong></p>
                            <ul>
                                <li>Bachelor's in Computer Science or related field</li>
                                <li>Proficiency in Java 8+, Spring Framework</li>
                                <li>Experience with AWS/Azure</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Skills Tags -->
                    <div class="skills-tags">
                        <span>Java</span>
                        <span>Spring Boot</span>
                        <span>Microservices</span>
                        <span>AWS</span>
                        <span>REST APIs</span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="job-actions">
                        <a href="apply-job1.html?job_id=1001" class="apply-btn" style="background-color: #0a369d;">Apply
                            Now <i class="fas fa-external-link-alt"></i></a>
                        <div class="secondary-links">
                            <a href="https://www.tcs.com/careers" target="_blank"><i class="fas fa-globe"></i> Careers
                                Page</a>
                            <a href="https://linkedin.com/company/tata-consultancy-services" target="_blank"><i
                                    class="fab fa-linkedin"></i> LinkedIn</a>
                        </div>
                    </div>
                </div>
                <!-- Job Card 2 -->
                <div class="job-card">
                    <!-- Company Header with Logo -->
                    <div class="job-header" style="background-color: #0033a1;">
                        <img src="https://logo.clearbit.com/infosys.com" alt="Infosys Logo" class="company-logo"
                            onerror="this.src='https://via.placeholder.com/100x50/0033a1/ffffff?text=Infosys'">
                        <div class="company-info">
                            <h3 class="job-title">Data Scientist</h3>
                            <p class="company-name">Infosys</p>
                        </div>
                    </div>

                    <!-- Job Details -->
                    <div class="job-details">
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Pune, Maharashtra</span>
                        </div>
                        <div class="detail-item salary">
                            <i class="fas fa-rupee-sign"></i>
                            <span>₹15,75,000 per annum</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-briefcase"></i>
                            <span>Full-time</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>Posted 1 week ago</span>
                        </div>
                    </div>

                    <!-- Job Description -->
                    <div class="job-description">
                        <p>Looking for a Data Scientist to build predictive models and AI solutions for enterprise
                            clients. You'll work with large datasets, implement ML algorithms, and create data
                            visualization dashboards.</p>
                        <div class="requirements">
                            <p><strong>Requirements:</strong></p>
                            <ul>
                                <li>Master's in Data Science/Statistics</li>
                                <li>3+ years experience with Python/R</li>
                                <li>Expertise in TensorFlow/PyTorch</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Skills Tags -->
                    <div class="skills-tags">
                        <span>Python</span>
                        <span>Machine Learning</span>
                        <span>TensorFlow</span>
                        <span>SQL</span>
                        <span>Tableau</span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="job-actions">
                        <a href="apply-job2.html?job_id=1002" class="apply-btn" style="background-color: #0033a1;">Apply
                            Now <i class="fas fa-external-link-alt"></i></a>
                        <div class="secondary-links">
                            <a href="https://www.infosys.com/careers" target="_blank"><i class="fas fa-globe"></i>
                                Careers Page</a>
                            <a href="https://linkedin.com/company/infosys" target="_blank"><i
                                    class="fab fa-linkedin"></i> LinkedIn</a>
                        </div>
                    </div>
                </div>
                <!-- Job Card 3 -->
                <div class="job-card">
                    <!-- Company Header with Logo -->
                    <div class="job-header" style="background-color: #004a8e;">
                        <img src="https://logo.clearbit.com/hdfcbank.com" alt="HDFC Bank Logo" class="company-logo"
                            onerror="this.src='https://via.placeholder.com/100x50/004a8e/ffffff?text=HDFC+Bank'">
                        <div class="company-info">
                            <h3 class="job-title">Relationship Manager</h3>
                            <p class="company-name">HDFC Bank</p>
                        </div>
                    </div>

                    <!-- Job Details -->
                    <div class="job-details">
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Mumbai, Maharashtra</span>
                        </div>
                        <div class="detail-item salary">
                            <i class="fas fa-rupee-sign"></i>
                            <span>₹9,25,000 per annum + Incentives</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-briefcase"></i>
                            <span>Full-time</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>Posted 3 days ago</span>
                        </div>
                    </div>

                    <!-- Job Description -->
                    <div class="job-description">
                        <p>Seeking a Relationship Manager to acquire and manage HNI clients for our Private Banking
                            division. You'll provide financial solutions and maintain long-term client relationships.
                        </p>
                        <div class="requirements">
                            <p><strong>Requirements:</strong></p>
                            <ul>
                                <li>MBA in Finance/Marketing</li>
                                <li>4+ years in banking/financial services</li>
                                <li>Excellent communication skills</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Skills Tags -->
                    <div class="skills-tags">
                        <span>Banking</span>
                        <span>Wealth Management</span>
                        <span>Sales</span>
                        <span>Financial Products</span>
                        <span>CRM</span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="job-actions">
                        <a href="apply-job3.html?job_id=1003" class="apply-btn" style="background-color: #004a8e;">Apply
                            Now <i class="fas fa-external-link-alt"></i></a>
                        <div class="secondary-links">
                            <a href="https://www.hdfcbank.com/personal/careers" target="_blank"><i
                                    class="fas fa-globe"></i> Careers Page</a>
                            <a href="https://linkedin.com/company/hdfc-bank" target="_blank"><i
                                    class="fab fa-linkedin"></i> LinkedIn</a>
                        </div>
                    </div>
                </div>
                <!-- Job Card 4 -->
                <div class="job-card">
                    <!-- Company Header with Logo -->
                    <div class="job-header" style="background-color: #0072bc;">
                        <img src="https://logo.clearbit.com/ril.com" alt="Reliance Industries Logo" class="company-logo"
                            onerror="this.src='https://via.placeholder.com/100x50/0072bc/ffffff?text=Reliance'">
                        <div class="company-info">
                            <h3 class="job-title">Process Engineer</h3>
                            <p class="company-name">Reliance Industries</p>
                        </div>
                    </div>

                    <!-- Job Details -->
                    <div class="job-details">
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Jamnagar, Gujarat</span>
                        </div>
                        <div class="detail-item salary">
                            <i class="fas fa-rupee-sign"></i>
                            <span>₹11,00,000 per annum</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-briefcase"></i>
                            <span>Full-time</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>Posted 5 days ago</span>
                        </div>
                    </div>

                    <!-- Job Description -->
                    <div class="job-description">
                        <p>Opportunity for Chemical Engineers to optimize petrochemical processes at our world-class
                            manufacturing facility. You'll analyze process data and implement efficiency improvements.
                        </p>
                        <div class="requirements">
                            <p><strong>Requirements:</strong></p>
                            <ul>
                                <li>B.Tech/M.Tech in Chemical Engineering</li>
                                <li>2+ years in process engineering</li>
                                <li>Knowledge of ASPEN/HYSYS</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Skills Tags -->
                    <div class="skills-tags">
                        <span>Process Optimization</span>
                        <span>ASPEN</span>
                        <span>Petrochemicals</span>
                        <span>Six Sigma</span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="job-actions">
                        <a href="apply-job4.html?job_id=1004" class="apply-btn" style="background-color: #0072bc;">Apply
                            Now <i class="fas fa-external-link-alt"></i></a>
                        <div class="secondary-links">
                            <a href="https://www.ril.com/careers" target="_blank"><i class="fas fa-globe"></i> Careers
                                Page</a>
                            <a href="https://linkedin.com/company/reliance-industries-limited" target="_blank"><i
                                    class="fab fa-linkedin"></i> LinkedIn</a>
                        </div>
                    </div>
                </div>
                <!-- Job Card 5 -->
                <div class="job-card">
                    <!-- Company Header with Logo -->
                    <div class="job-header" style="background-color: #341c5c;">
                        <img src="https://logo.clearbit.com/wipro.com" alt="Wipro Logo" class="company-logo"
                            onerror="this.src='https://via.placeholder.com/100x50/341c5c/ffffff?text=Wipro'">
                        <div class="company-info">
                            <h3 class="job-title">Cloud Architect</h3>
                            <p class="company-name">Wipro</p>
                        </div>
                    </div>

                    <!-- Job Details -->
                    <div class="job-details">
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Hyderabad, Telangana</span>
                        </div>
                        <div class="detail-item salary">
                            <i class="fas fa-rupee-sign"></i>
                            <span>₹18,50,000 per annum</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-briefcase"></i>
                            <span>Full-time</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>Posted 2 days ago</span>
                        </div>
                    </div>

                    <!-- Job Description -->
                    <div class="job-description">
                        <p>Seeking an experienced Cloud Architect to design and implement AWS/Azure solutions for
                            Fortune 500 clients. You'll lead cloud migration projects and mentor junior team members.
                        </p>
                        <div class="requirements">
                            <p><strong>Requirements:</strong></p>
                            <ul>
                                <li>10+ years in IT infrastructure</li>
                                <li>AWS/Azure certification required</li>
                                <li>Experience with Terraform/Kubernetes</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Skills Tags -->
                    <div class="skills-tags">
                        <span>AWS</span>
                        <span>Azure</span>
                        <span>Terraform</span>
                        <span>DevOps</span>
                        <span>Kubernetes</span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="job-actions">
                        <a href="apply-job5.html?job_id=1005" class="apply-btn" style="background-color: #341c5c;">Apply
                            Now <i class="fas fa-external-link-alt"></i></a>
                        <div class="secondary-links">
                            <a href="https://careers.wipro.com" target="_blank"><i class="fas fa-globe"></i> Careers
                                Page</a>
                            <a href="https://linkedin.com/company/wipro" target="_blank"><i class="fab fa-linkedin"></i>
                                LinkedIn</a>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-btn right" onclick="scrollCarousel(1)">&#8594;</button>
        </div>

        <!-- Font Awesome for icons (optional, can replace with SVGs or remove icons) -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <section class="about-section" style="padding: 4rem 0; background: #f8fafc;">
            <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">

                <!-- Header -->
                <div class="about-header" style="text-align: center; margin-bottom: 3rem;">
                    <h2 style="font-size: 2.5rem; color: #0a369d;">About Job Sphere</h2>
                    <p style="font-size: 1.1rem; color: #4a5568; max-width: 800px; margin: 1rem auto;">
                        Connecting Talent with Opportunity
                    </p>
                </div>

                <!-- Introduction -->
                <div class="about-intro"
                    style="background: white; border-radius: 10px; padding: 2rem; margin-bottom: 2rem; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <p style="margin-bottom: 1rem;">
                        At <strong style="color: #0a369d;">Job Sphere</strong>, we believe the right job can transform
                        lives and the right talent can elevate businesses.
                        Our mission is to bridge the gap between employers and job seekers through a seamless,
                        intuitive platform designed for the modern workforce.
                    </p>
                </div>

                <!-- How It Works -->
                <div class="process-section" style="display: flex; gap: 2rem; margin-bottom: 2rem;">
                    <!-- Employers Column -->
                    <div class="process-column"
                        style="flex: 1; background: white; border-radius: 10px; padding: 1.5rem; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <h3 style="color: #0a369d; margin-bottom: 1.5rem; display: flex; align-items: center;">
                            <i class="fas fa-building" style="margin-right: 10px; color: #5e7ce2;"></i> For Employers
                        </h3>
                        <div class="step" style="margin-bottom: 1.5rem;">
                            <h4 style="color: #4472ca; margin-bottom: 0.5rem;">1. Post Jobs Effortlessly</h4>
                            <p style="color: #4a5568;">Create detailed job listings with our user-friendly dashboard.
                            </p>
                        </div>
                        <div class="step" style="margin-bottom: 1.5rem;">
                            <h4 style="color: #4472ca; margin-bottom: 0.5rem;">2. Access Talent Pool</h4>
                            <p style="color: #4a5568;">Our Experts matches you with qualified candidates.</p>
                        </div>
                        <!-- Add more steps as needed -->
                    </div>

                    <!-- Job Seekers Column -->
                    <div class="process-column"
                        style="flex: 1; background: white; border-radius: 10px; padding: 1.5rem; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <h3 style="color: #0a369d; margin-bottom: 1.5rem; display: flex; align-items: center;">
                            <i class="fas fa-user-tie" style="margin-right: 10px; color: #5e7ce2;"></i> For Job Seekers
                        </h3>
                        <div class="step" style="margin-bottom: 1.5rem;">
                            <h4 style="color: #4472ca; margin-bottom: 0.5rem;">1. Build Your Profile</h4>
                            <p style="color: #4a5568;">Highlight your skills and career aspirations.</p>
                        </div>
                        <div class="step" style="margin-bottom: 1.5rem;">
                            <h4 style="color: #4472ca; margin-bottom: 0.5rem;">2. Discover Opportunities</h4>
                            <p style="color: #4a5568;">Get personalized job recommendations.</p>
                        </div>
                        <!-- Add more steps as needed -->
                    </div>
                </div>

                <!-- Benefits Section -->
                <div class="benefits-section"
                    style="background: white; border-radius: 10px; padding: 2rem; margin-bottom: 2rem; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <h3
                        style="color: #0a369d; margin-bottom: 1.5rem; border-bottom: 2px solid #92b4f4; padding-bottom: 0.5rem;">
                        Why Choose Job Sphere?
                    </h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div>
                            <h4 style="color: #0a369d; margin-bottom: 1rem;"><i class="fas fa-briefcase"
                                    style="margin-right: 10px;"></i>For Employers</h4>
                            <ul style="list-style-position: inside; color: #4a5568;">
                                <li style="margin-bottom: 0.5rem;">Diverse talent pool</li>
                                <li style="margin-bottom: 0.5rem;">Time-saving tools</li>
                                <li style="margin-bottom: 0.5rem;">Brand visibility</li>
                            </ul>
                        </div>
                        <div>
                            <h4 style="color: #0a369d; margin-bottom: 1rem;"><i class="fas fa-user-graduate"
                                    style="margin-right: 10px;"></i>For Job Seekers</h4>
                            <ul style="list-style-position: inside; color: #4a5568;">
                                <li style="margin-bottom: 0.5rem;">Personalized matches</li>
                                <li style="margin-bottom: 0.5rem;">Career resources</li>
                                <li style="margin-bottom: 0.5rem;">Transparent process</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Commitment Section -->
                <div class="commitment"
                    style="background: white; border-radius: 10px; padding: 2rem; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <h3 style="color: #0a369d; margin-bottom: 1rem;">Our Commitment</h3>
                    <p style="color: #4a5568; margin-bottom: 1.5rem;">
                        We're dedicated to empowering professionals and enabling businesses through innovative
                        solutions.
                    </p>
                </div>
            </div>
        </section>
        <footer style="background-color: #0a369d; color: white; padding: 3rem 0; font-family: 'Inter', sans-serif;">
            <div style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">

                <!-- Footer Grid -->
                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 2rem;">

                    <!-- About Section -->
                    <section id="about">
                        <div>
                            <h3
                                style="font-size: 1.2rem; margin-bottom: 1.5rem; border-bottom: 2px solid #92b4f4; padding-bottom: 0.5rem; display: inline-block;">
                                About Us</h3>
                            <p style="color: #cfdee7; line-height: 1.6; margin-bottom: 1rem;">
                                JobSphere connects top talent with leading employers across India. Our mission is to
                                make hiring seamless and job searches effortless.
                            </p>
                            <div
                                style="text-align: center; margin: 30px 0; padding: 15px 0; border-top: 1px solid #eee;">
                                <!-- X (Twitter) -->
                                <a href="https://x.com/Skieseducation" style="color: #666; font-size: 1.5rem;"
                                    style="text-decoration: none;" class="social-icon">𝕏</a>

                                <!-- Facebook -->
                                <a href="https://www.facebook.com/SriKrishnaDegreeCollege" target="_blank"
                                    style="text-decoration: none; margin: 0 10px;">
                                    <i class="fab fa-facebook" style="font-size: 24px; color: #666;"></i>
                                </a>

                                <!-- Instagram -->
                                <a href="https://www.instagram.com/skies_educations/" target="_blank"
                                    style="text-decoration: none; margin: 0 10px;">
                                    <i class="fab fa-instagram" style="font-size: 24px; color: #666;"></i>
                                </a>

                                <!-- YouTube -->
                                <a href="https://www.youtube.com/channel/UCMrP1C-xwQUv5Tv9O1bVl8w" target="_blank"
                                    style="text-decoration: none; margin: 0 10px;">
                                    <i class="fab fa-youtube" style="font-size: 24px; color: #666;"></i>
                                </a>
                            </div>
                            <style>
                                /* Hover Effects */
                                a:hover .fa-x-twitter {
                                    color: #FFFFFF !important;
                                }

                                /* X/Twitter black */
                                a:hover .fa-facebook {
                                    color: #1877F2 !important;
                                }

                                /* Facebook blue */
                                a:hover .fa-instagram {
                                    color: #E4405F !important;
                                }

                                /* Instagram pink */
                                a:hover .fa-youtube {
                                    color: #FF0000 !important;
                                }

                                /* YouTube red */
                            </style>
                            <!-- Contact & Legal -->
                            <div>
                                <h3
                                    style="font-size: 1.2rem; margin-bottom: 1.5rem; border-bottom: 2px solid #92b4f4; padding-bottom: 0.5rem; display: inline-block;">
                                    Contact Us</h3>
                                <div
                                    style="color: #cfdee7; margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.8rem;">
                                    <span><i class="fas fa-phone" style="margin-right: 10px;"></i>
                                        +91-80-26796020</span>
                                    <span>
                                        <i class="fas fa-envelope" style="margin-right: 10px;"></i>
                                        <a href="mailto:jobsphere.2025@gmail.com"
                                            style="color: #cfdee7; text-decoration: none; transition: color 0.3s;"
                                            onmouseover="this.style.color='white'"
                                            onmouseout="this.style.color='#cfdee7'">
                                            jobsphere.2025@gmail.com
                                        </a>
                                    </span>
                                    <span>
                                        <i class="fas fa-map-marker-alt" style="margin-right: 10px;"></i>
                                        <a href="https://g.co/kgs/vCqhEXc" target="_blank"
                                            style="color: #cfdee7; text-decoration: none; transition: color 0.3s;"
                                            onmouseover="this.style.color='white'"
                                            onmouseout="this.style.color='#cfdee7'">
                                            View on Map
                                        </a>
                                    </span>
                                    <div
                                        style="position: relative; width: 100%; padding-bottom: 56.25%; border-radius: 10px; overflow: hidden;">
                                        <iframe
                                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3888.62944168484!2d77.55789759999999!3d12.9315217!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae3e2f36e1fc83%3A0xa7411105e6bb2aa3!2sSri%20Krishna%20Degree%20College!5e0!3m2!1sen!2sin!4v1745825995607!5m2!1sen!2sin"
                                            style="border:0; position: absolute; top: 0; left: 0; width: 100%; height: 100%;"
                                            allowfullscreen="" loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade">
                                        </iframe>
                                    </div>
                                </div>
                                <!-- ... Legal section ... -->
                            </div>

                            <!-- Copyright -->
                            <div
                                style="border-top: 1px solid #4472ca; padding-top: 2rem; text-align: center; color: #92b4f4;">
                                <p>© 2025 Job Sphere. All rights reserved.</p>
                            </div>
                        </div>
        </footer>
        </section>
        <!-- Font Awesome for icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </body>

    </html>
    <!-- partial -->
    <script src="./script.js">
        document.addEventListener('DOMContentLoaded', function () {
            const confirmBtn = document.getElementById('confirmDelete');

            confirmBtn.addEventListener('click', function () {
                // Show loading state
                confirmBtn.disabled = true;
                confirmBtn.textContent = 'Deleting...';

                fetch('delete-profile.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    }
                })
                    .then(response => response.json())
                    // In your JavaScript
                    .then(data => {
                        if (data.success) {
                            // Option 1: Redirect to header.php
                            window.location.href = 'header.php';

                            // Option 2: OR dynamically load header content
                            fetch('header.php')
                                .then(response => response.text())
                                .then(html => {
                                    document.querySelector('header').innerHTML = html;
                                    // Show create profile section
                                    document.querySelector('.profile-dropdown').style.display = 'none';
                                    document.querySelector('.create-profile-section').style.display = 'block';
                                });
                        }
                    })
    </script>
    <!-- Mandatory Profile Popup -->
    <?php if (!isset($profile['id'])): ?>
        <div class="modal-lock"></div>
        <div class="profile-required-modal">
            <div class="profile-required-content">
                <h2 class="profile-required-title">Profile Required</h2>
                <p class="profile-required-message">
                    To access all features of JobSphere, you need to create your professional profile first.
                    This will only take 2 minutes.
                </p>
                <a href="create-profile.html" class="create-profile-cta">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                    Create My Profile Now
                </a>
            </div>
        </div>
        <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        // Disable all interactive elements except inside the modal
                        document.querySelectorAll('a, button, input, [tabindex]').forEach(el => {
                            if (!el.closest('.profile-required-content')) {
                                el.style.pointerEvents = 'none';
                                el.style.opacity = '0.5';
                                el.tabIndex = -1;
                            }
                        });

                        // Prevent keyboard navigation
                        document.addEventListener('keydown', function (e) {
                            if ([9, 27, 13].includes(e.keyCode)) { // Tab, Esc, Enter
                                e.preventDefault();
                                e.stopPropagation();
                            }
                        }, true);

                        // Prevent right-click
                        document.addEventListener('contextmenu', function (e) {
                            e.preventDefault();
                        }, true);

                        // Example: When form submits successfully (should be triggered after profile creation)
                        // localStorage.setItem('profileCreated', 'true');
                        // window.location.href = 'header.php'; // Redirect to main page
                    });
        </script>
    <?php endif; ?>
</body>

</html>