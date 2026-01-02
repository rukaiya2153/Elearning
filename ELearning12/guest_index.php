<?php
require 'config.php';

// Fetch active offers and map by normalized course title
$today = date('Y-m-d');
$offers = [];
$offerSql = "SELECT * FROM offers WHERE (start_date IS NULL OR start_date <= ?) AND (end_date IS NULL OR end_date >= ?)";
$offerStmt = $conn->prepare($offerSql);
if ($offerStmt) {
    $offerStmt->bind_param("ss", $today, $today);
    $offerStmt->execute();
    $offerResult = $offerStmt->get_result();
    while ($r = $offerResult->fetch_assoc()) {
        $offers[] = $r;
    }
}
$offersByCode = [];
foreach ($offers as $offer) {
    $offersByCode[$offer['course_id']] = $offer;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Learn - Online Learning Platform</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <link rel="stylesheet" href="style.css">

</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="#home">E- Learn</a>
            </div>
            <div class="nav-menu" id="nav-menu">
                <a href="#home" class="nav-link active" data-page="home">Home</a>
                <a href="#courses" class="nav-link" data-page="courses">Courses</a>
                <a href="#about" class="nav-link" data-page="about">About Us</a>
                <a href="#contact" class="nav-link" data-page="contact">Contact</a>
            </div>
            <div class="nav-actions">
                <span class="nav-user" id="nav-user" style="display: none;"></span>
                <button class="btn-login">Login</button>
                <button class="btn-signup">Sign Up</button>
                <button class="btn-logout" id="btn-logout" style="display: none;">Logout</button>
                <div class="hamburger" id="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main id="content-container">
        <!-- Home Page -->
        <section id="home" class="page active">
            <!-- Hero Section -->
            <div class="hero">
                <div class="hero-container">
                    <div class="hero-content">
                        <h1 class="hero-title">Unlock Your Potential with Online Learning</h1>
                        <p class="hero-tagline">Discover thousands of courses in technology, business, creative arts,
                            and more.
                            Learn at your own pace from industry experts.</p>
                        <div class="hero-buttons">
                            <button class="btn-primary" id="explore-courses">Explore Courses</button>
                        </div>
                    </div>
                    <div class="hero-image">
                        <img src="images/images/home.jpg" alt="Online Learning">
                    </div>
                </div>
            </div>

            <!-- Featured Courses Preview -->
            <div class="container">
                <header>
                    <h2>Featured Courses</h2>
                    <p>Browse through our most popular courses</p>
                </header>

                <div class="courses-grid">
                    <?php
                    $featuredQuery = "SELECT * FROM courses ORDER BY id DESC LIMIT 6";
                    $featuredResult = mysqli_query($conn, $featuredQuery);

                    if ($featuredResult && mysqli_num_rows($featuredResult) > 0) {
                        while ($course = mysqli_fetch_assoc($featuredResult)) {
                            // compute offer for this course
                            $price = (float)$course['price'];
                            $finalPrice = $price;
                            $offerText = null;
                            $courseId = $course['id'];
                            if (isset($offersByCode[$courseId])) {
                                $of = $offersByCode[$courseId];
                                if ($of['type'] === 'percent') {
                                    $finalPrice -= ($price * $of['value']) / 100;
                                    $offerText = $of['value'] . '% OFF';
                                }
                                if ($of['type'] === 'fixed') {
                                    $finalPrice -= $of['value'];
                                    $offerText = '₹' . $of['value'] . ' OFF';
                                }
                            }
                    ?>
                            <div class="course-card">
                                <div class="course-image">
                                    <?php if ($offerText): ?>
                                        <span class="offer-badge"><?= htmlspecialchars($offerText) ?></span>
                                    <?php endif; ?>
                                    <img src="admin/<?php echo $course['image']; ?>" alt="Course Image">
                                </div>
                                <div class="course-content">
                                    <h3 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                                    <p class="course-description"><?php echo htmlspecialchars(substr($course['description'], 0, 80)); ?>...</p>
                                    <p class="course-price">
                                        <?php if ($finalPrice < $price) { ?>
                                            <span style="text-decoration:line-through;color:#888;">₹<?= number_format($price,2) ?></span>
                                            &nbsp;
                                            <span style="color:#10b981;font-weight:700;">₹<?= number_format($finalPrice,2) ?></span>
                                        <?php } else { ?>
                                            ₹<?= number_format($price,2) ?>
                                        <?php } ?>
                                    </p>
                                    <a href="course-details.php?id=<?php echo $course['id']; ?>" class="btn-primary" style="display: inline-block; text-decoration: none; text-align: center;">
                                        View Details
                                    </a>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo "<p>No courses available</p>";
                    }
                    ?>
                </div>


                <div class="view-all">
                    <a href="#courses" class="btn-primary">View All Courses</a>
                </div>
            </div>
        </section>

        <!-- Courses Page -->
        <section id="courses" class="page">
            <div class="container">
                <header>
                    <h1>Our Courses</h1>
                    <p>Browse through our extensive collection of courses across various categories.</p>
                </header>
                <div class="courses-grid">
                    <?php
                    $allQuery = "SELECT * FROM courses ORDER BY id DESC";
                    $allResult = mysqli_query($conn, $allQuery);

                    if ($allResult && mysqli_num_rows($allResult) > 0) {
                        while ($course = mysqli_fetch_assoc($allResult)) {
                            // compute offer for this course
                            $price = (float)$course['price'];
                            $finalPrice = $price;
                            $offerText = null;
                            $courseId = $course['id'];
                            if (isset($offersByCode[$courseId])) {
                                $of = $offersByCode[$courseId];
                                if ($of['type'] === 'percent') {
                                    $finalPrice -= ($price * $of['value']) / 100;
                                    $offerText = $of['value'] . '% OFF';
                                }
                                if ($of['type'] === 'fixed') {
                                    $finalPrice -= $of['value'];
                                    $offerText = '₹' . $of['value'] . ' OFF';
                                }
                            }
                    ?>
                            <div class="course-card">
                                <div class="course-image">
                                    <?php if ($offerText): ?>
                                        <span class="offer-badge"><?= htmlspecialchars($offerText) ?></span>
                                    <?php endif; ?>
                                    <img src="admin/<?php echo $course['image']; ?>" alt="Course Image">
                                </div>
                                <div class="course-content">
                                    <h3 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                                    <p class="course-description"><?php echo htmlspecialchars(substr($course['description'], 0, 100)); ?>...</p>
                                    <p class="course-price">
                                        <?php if ($finalPrice < $price) { ?>
                                            <span style="text-decoration:line-through;color:#888;">₹<?= number_format($price,2) ?></span>
                                            &nbsp;
                                            <span style="color:#10b981;font-weight:700;">₹<?= number_format($finalPrice,2) ?></span>
                                        <?php } else { ?>
                                            ₹<?= number_format($price,2) ?>
                                        <?php } ?>
                                    </p>
                                    <a href="login_form.php?enroll_id=<?php echo $course['id']; ?>" class="btn-primary enroll-btn" style="text-decoration:none;">
                                        Enroll Now
                                    </a>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo "<p>No courses found</p>";
                    }
                    ?>
                </div>

            </div>
        </section>

        <!-- About Us Page -->
        <section id="about" class="page">
            <div class="container">
                <div class="about-container">
                    <div class="about-content">
                        <h1>About E-Learn</h1>
                        <p class="about-intro">E-Learn is a leading online learning platform dedicated to providing
                            high-quality education to learners worldwide. Founded by three passionate educators, we've
                            revolutionized online learning with our innovative approach.</p>

                        <div class="about-section">
                            <h2><i class="fas fa-bullseye"></i> Our Mission</h2>
                            <p>To make quality education accessible, affordable, and engaging for everyone, everywhere.
                            </p>
                        </div>

                        <div class="about-section">
                            <h2><i class="fas fa-eye"></i> Our Vision</h2>
                            <p>To become the world's most trusted online learning ecosystem that transforms lives
                                through education.</p>
                        </div>

                        <!-- Founders Section -->
                        <div class="about-section">
                            <h2><i class="fas fa-users"></i> Meet Our Founders</h2>
                            <div class="founders-grid">
                                <div class="founder-item">
                                    <div class="founder-image">
                                        <img src="images/images/diya.jpg"
                                            alt="Dr. Sarah Johnson - CEO & Education Director">
                                    </div>
                                    <h3>Diya Gajjar</h3>
                                    <p class="founder-role">CEO & Education Director</p>
                                    <p class="founder-description">Diya leads our curriculum development team and
                                        ensures academic excellence.</p>
                                </div>

                                <div class="founder-item">
                                    <div class="founder-image">
                                        <img src="images/images/hirali.jpg" alt="Michael Chen - CTO & Product Head">
                                    </div>
                                    <h3>Hirali</h3>
                                    <p class="founder-role">CTO & Product Head</p>
                                    <p class="founder-description">Hirali oversees our technology stack and ensures
                                        seamless learning experiences for millions of students worldwide.</p>
                                </div>

                                <div class="founder-item">
                                    <div class="founder-image">
                                        <img src="images/images/me.jpg" alt="Priya Sharma - COO & Community Head">
                                    </div>
                                    <h3>Rukaiya Sirpurwala</h3>
                                    <p class="founder-role">COO & Community Head</p>
                                    <p class="founder-description">Rukaiya manages our global community of learners and
                                        instructors, fostering an engaging learning environment.</p>
                                </div>
                            </div>
                        </div>

                        <div class="about-section">
                            <h2><i class="fas fa-chart-line"></i> What We Offer</h2>
                            <div class="offer-grid">
                                <div class="offer-item">
                                    <i class="fas fa-graduation-cap"></i>
                                    <h3>Expert Instructors</h3>
                                    <p>Learn from industry professionals and academic experts.</p>
                                </div>
                                <div class="offer-item">
                                    <i class="fas fa-laptop-code"></i>
                                    <h3>Hands-on Projects</h3>
                                    <p>Apply your knowledge with real-world projects and assignments.</p>
                                </div>
                                <div class="offer-item">
                                    <i class="fas fa-certificate"></i>
                                    <h3>Certifications</h3>
                                    <p>Earn recognized certificates upon course completion.</p>
                                </div>
                                <div class="offer-item">
                                    <i class="fas fa-users"></i>
                                    <h3>Community Support</h3>
                                    <p>Join a vibrant community of learners and mentors.</p>
                                </div>
                            </div>
                        </div>

                        <div class="stats-section">
                            <h2>Our Impact</h2>
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <h3>10,000+</h3>
                                    <p>Students Enrolled</p>
                                </div>
                                <div class="stat-item">
                                    <h3>200+</h3>
                                    <p>Courses Available</p>
                                </div>
                                <div class="stat-item">
                                    <h3>50+</h3>
                                    <p>Expert Instructors</p>
                                </div>
                                <div class="stat-item">
                                    <h3>95%</h3>
                                    <p>Satisfaction Rate</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="about-image">
                        <div class="about-sidebar">
                            <h3><i class="fas fa-heart"></i> Our Story</h3>
                            <p>E-Learn was founded when three educators realized the potential of technology to
                                democratize education. Starting from a small office, we've grown to serve learners in
                                150+ countries.</p>

                            <h3><i class="fas fa-award"></i> Awards & Recognition</h3>
                            <ul>
                                <li><i class="fas fa-trophy"></i> Best EdTech Platform</li>
                                <li><i class="fas fa-star"></i> Google Play Editor's Choice</li>
                                <li><i class="fas fa-medal"></i> Innovation in Education Award</li>
                            </ul>

                            <h3><i class="fas fa-globe"></i> Global Reach</h3>
                            <p>We're proud to have students from:</p>
                            <div class="country-list">
                                <span><i class="fas fa-map-marker-alt"></i> India</span>
                                <span><i class="fas fa-map-marker-alt"></i> USA</span>
                                <span><i class="fas fa-map-marker-alt"></i> UK</span>
                                <span><i class="fas fa-map-marker-alt"></i> Australia</span>
                                <span><i class="fas fa-map-marker-alt"></i> Canada</span>
                                <span><i class="fas fa-map-marker-alt"></i> Germany</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Us Page -->
        <section id="contact" class="page">
            <div class="container">
                <div class="contact-container">
                    <div class="contact-info">
                        <h1>Contact Us</h1>
                        <p class="contact-intro">Have questions? We'd love to hear from you. Send us a message and we'll
                            respond as soon as possible.</p>

                        <div class="contact-details">
                            <div class="contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <h3>Address</h3>
                                    <p>123 Learning Street, Rajkot, Gujarat 360001</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <h3>Phone</h3>
                                    <p>+91 64536 87787</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <h3>Email</h3>
                                    <p>info@elearning.com</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-clock"></i>
                                <div>
                                    <h3>Business Hours</h3>
                                    <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
                                    <p>Saturday: 10:00 AM - 2:00 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="contact-form-container">
                        <form id="contactForm" class="contact-form">
                            <h2>Send Us a Message</h2>
                            <div class="form-group">
                                <input type="text" id="contactName" placeholder="Your Name">
                                <div class="error-message" id="contactNameError"></div>
                            </div>
                            <div class="form-group">
                                <input type="email" id="contactEmail" placeholder="Your Email">
                                <div class="error-message" id="contactEmailError"></div>
                            </div>
                            <div class="form-group">
                                <input type="text" id="contactSubject" placeholder="Subject">
                                <div class="error-message" id="contactSubjectError"></div>
                            </div>
                            <div class="form-group">
                                <textarea id="contactMessage" placeholder="Your Message" rows="5"></textarea>
                                <div class="error-message" id="contactMessageError"></div>
                            </div>
                            <button type="submit" class="btn-primary">Send Message</button>
                            <div id="contactMessageResponse" class="form-message"></div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Course Details Page -->
        <section id="course-details" class="page">
            <div class="container">
                <button class="back-btn" id="back-to-courses">
                    <i class="fas fa-arrow-left"></i> Back to Courses
                </button>
                <div class="course-details-container" id="course-details-content">
                    <!-- Course details will be loaded here -->
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="#home"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="#courses"><i class="fas fa-book"></i> Courses</a></li>
                    <li><a href="#about"><i class="fas fa-info-circle"></i> About Us</a></li>
                    <li><a href="#contact"><i class="fas fa-envelope"></i> Contact</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Categories</h3>
                <ul class="footer-links">
                    <li><a href="#courses" data-filter="development"><i class="fas fa-code"></i> Development</a></li>
                    <li><a href="#courses" data-filter="data-science"><i class="fas fa-chart-bar"></i> Data Science</a>
                    </li>
                    <li><a href="#courses" data-filter="business"><i class="fas fa-briefcase"></i> Business</a></li>
                    <li><a href="#courses" data-filter="design"><i class="fas fa-palette"></i> Design</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Contact Us</h3>
                <div class="footer-contact">
                    <p><i class="fas fa-map-marker-alt"></i> Rajkot, Gujarat</p>
                    <p><i class="fas fa-phone"></i> +91 64536 87787</p>
                    <p><i class="fas fa-envelope"></i> info@elearning.com</p>
                    <p><i class="fas fa-clock"></i> Mon - Fri: 9:00 AM - 6:00 PM</p>
                </div>
                <div class="social-icons">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="footer-section">
                <h3>Newsletter</h3>
                <p>Subscribe for latest course updates and offers.</p>
                <form class="newsletter-form" id="newsletterForm">
                    <input type="email" name="email" id="emailInput" placeholder="Your email address">
                    <div class="error-message" id="emailInputError"></div>
                    <button type="submit"><i class="fas fa-paper-plane"></i> Subscribe</button>
                </form>
                <div id="subscriptionMessage" class="subscription-message"></div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <span id="currentYear"></span> E-Learning Platform. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Cookie Policy</a>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal" id="login-modal" aria-hidden="true">
        <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="loginTitle">
            <button class="modal-close" data-close>&times;</button>
            <h2 id="loginTitle">Login</h2>
            <form id="loginForm" novalidate>
                <div class="form-group">
                    <label for="loginEmail">Email</label>
                    <input type="email" id="loginEmail" name="email">
                    <div class="error-message" id="loginEmailError"></div>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="password">
                    <div class="error-message" id="loginPasswordError"></div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary"><a href="homepage.php">Login</a></button>
                    <button type="button" class="btn-outline" data-switch="#signup-modal">Create account</button>
                </div>
                <div class="forgot-wrapper">
                    <a href="#" id="forgotPasswordLink" class="forgot-link">Forgot password?</a>
                </div>
                <div class="form-message" id="loginMessage"></div>
            </form>
        </div>
    </div>

    <!-- Signup Modal -->
    <div class="modal" id="signup-modal" aria-hidden="true">
        <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="signupTitle">
            <button class="modal-close" data-close>&times;</button>
            <h2 id="signupTitle">Sign Up</h2>
            <form id="signupForm" novalidate>
                <div class="form-group">
                    <label for="signupName">Full name</label>
                    <input type="text" id="signupName" name="name">
                    <div class="error-message" id="signupNameError"></div>
                </div>
                <div class="form-group">
                    <label for="signupEmail">Email</label>
                    <input type="email" id="signupEmail" name="email">
                    <div class="error-message" id="signupEmailError"></div>
                </div>
                <div class="form-group">
                    <label for="signupPassword">Password</label>
                    <input type="password" id="signupPassword" name="password">
                    <div class="error-message" id="signupPasswordError"></div>
                </div>
                <div class="form-group">
                    <label for="signupConfirm">Confirm Password</label>
                    <input type="password" id="signupConfirm" name="confirmPassword">
                    <div class="error-message" id="signupConfirmError"></div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Create account</button>
                    <button type="button" class="btn-outline" data-switch="#login-modal">Already have an
                        account</button>
                </div>
                <div class="form-message" id="signupMessage"></div>
            </form>
        </div>
    </div>

    <!-- Enrollment Alert -->
    <div class="modal" id="enrollment-alert" aria-hidden="true">
        <div class="modal-content" role="dialog" aria-modal="true">
            <button class="modal-close" data-close>&times;</button>
            <div class="alert-content">
                <i class="fas fa-exclamation-circle fa-3x" style="color: #f59e0b; margin-bottom: 1rem;"></i>
                <h2>Login Required</h2>
                <p>You need to login first to enroll in this course.</p>
                <div class="alert-actions">
                    <button class="btn-primary" id="go-to-login">Login Now</button>
                    <button class="btn-outline" data-close>Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Forgot Password Modal -->
    <div class="modal" id="forgot-modal" aria-hidden="true">
        <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="forgotTitle">
            <button class="modal-close" data-close>&times;</button>
            <h2 id="forgotTitle">Reset Password</h2>
            <form id="forgotForm" novalidate>
                <div class="form-group">
                    <label for="forgotEmail">Email</label>
                    <input type="email" id="forgotEmail" name="email">
                    <div class="error-message" id="forgotEmailError" style="display:none"></div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Send reset link</button>
                </div>
                <div class="form-message" id="forgotMessage"></div>
            </form>
        </div>
    </div>

    <!-- Reset Password Modal (two-step form) -->
    <div class="modal" id="reset-modal" aria-hidden="true">
        <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="resetTitle">
            <button class="modal-close" data-close>&times;</button>
            <h2 id="resetTitle">Reset Password</h2>

            <!-- Step 1: Enter Email and Send OTP -->
            <form id="resetEmailForm" class="reset-step" novalidate>
                <div class="form-group">
                    <label for="resetEmail">Email Address</label>
                    <input type="email" id="resetEmail" name="email" placeholder="your@example.com">
                    <div class="error-message" id="resetEmailError" style="display:none"></div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Send OTP</button>
                </div>
                <div class="form-message" id="resetEmailMessage"></div>
            </form>

            <!-- Step 2: Enter OTP and New Password -->
            <form id="resetOTPForm" class="reset-step" style="display:none;" novalidate>
                <div class="form-group">
                    <label for="resetOTP">OTP (sent to your email)</label>
                    <input type="text" id="resetOTP" name="otp" placeholder="123456" maxlength="6">
                    <div class="error-message" id="resetOTPError" style="display:none"></div>
                </div>
                <div class="form-group">
                    <label for="resetNewPassword">New Password</label>
                    <input type="password" id="resetNewPassword" name="newPassword">
                    <div class="error-message" id="resetNewPasswordError" style="display:none"></div>
                </div>
                <div class="form-group">
                    <label for="resetConfirmPassword">Confirm Password</label>
                    <input type="password" id="resetConfirmPassword" name="confirmPassword">
                    <div class="error-message" id="resetConfirmPasswordError" style="display:none"></div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-outline" id="resetBackBtn">Back</button>
                    <button type="submit" class="btn-primary">Reset Password</button>
                </div>
                <div class="form-message" id="resetOTPMessage"></div>
            </form>
        </div>
    </div>


    <!-- jQuery and jQuery Validation plugin -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJ7b0p8N1eCw8c0s7vZZQfM7Qv6K0Gm0G3hVY=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="script.js"></script>
</body>

</html>