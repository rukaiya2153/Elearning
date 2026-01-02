$(document).ready(function () {
  // State management
  let currentUser = null;
  let currentPage = "home";
  let currentCourseDetails = null;

  // Course data
  const courses = [
    {
      id: 1,
      title: "Web Development Bootcamp",
      description:
        "Learn full-stack web development from scratch with HTML, CSS, JavaScript, and Node.js.",
      fullDescription:
        "This comprehensive bootcamp covers everything you need to become a full-stack web developer. Starting from the basics of HTML and CSS, progressing to JavaScript, React, Node.js, Express, and MongoDB. You'll build 10+ real-world projects including a full e-commerce website, social media app, and more.",
      category: "development",
      image: "images/images/web development.png",
      duration: "40 hours",
      lessons: 25,
      rating: 4.8,
      price: 5000,
      instructor: "Sarah Johnson",
      instructorBio:
        "Sarah has 10+ years of experience in web development and has worked with major tech companies. She specializes in React and Node.js.",
      syllabus: [
        "HTML5 & CSS3 Fundamentals",
        "JavaScript ES6+",
        "React.js & Redux",
        "Node.js & Express",
        "MongoDB & Database Design",
        "RESTful APIs",
        "Authentication & Security",
        "Deployment & DevOps",
      ],
      requirements: [
        "Basic computer knowledge",
        "No prior programming experience required",
        "Windows/Mac/Linux computer",
        "Internet connection",
      ],
      featured: true,
    },
    {
      id: 2,
      title: "Mobile App Development",
      description:
        "Build native and cross-platform mobile applications for iOS and Android.",
      fullDescription:
        "Learn to build professional mobile applications using React Native and Flutter. This course covers both iOS and Android development, including app design, development, testing, and publishing.",
      category: "development",
      image: "images/images/mobile development.png",
      duration: "35 hours",
      lessons: 22,
      rating: 4.6,
      price: 5500,
      instructor: "Michael Chen",
      instructorBio:
        "Michael is a senior mobile developer with 8+ years of experience. He has published 20+ apps on both App Store and Play Store.",
      syllabus: [
        "React Native Fundamentals",
        "Flutter Basics",
        "UI/UX for Mobile",
        "State Management",
        "API Integration",
        "Firebase Integration",
        "App Testing",
        "App Store Deployment",
      ],
      requirements: [
        "Basic JavaScript knowledge",
        "Mac for iOS development (optional)",
        "Android Studio installed",
      ],
      featured: true,
    },
    {
      id: 3,
      title: "Data Science Fundamentals",
      description:
        "Master data analysis, visualization, and statistical modeling with Python.",
      fullDescription:
        "A comprehensive data science course covering Python programming, data analysis with Pandas, data visualization with Matplotlib and Seaborn, and statistical modeling with Scikit-learn.",
      category: "data-science",
      image: "images/images/data science.png",
      duration: "45 hours",
      lessons: 28,
      rating: 4.7,
      price: 6000,
      instructor: "David Wilson",
      instructorBio:
        "David is a data scientist with PhD in Statistics. He has worked on data projects for Fortune 500 companies.",
      syllabus: [
        "Python for Data Science",
        "NumPy & Pandas",
        "Data Visualization",
        "Statistical Analysis",
        "Machine Learning Basics",
        "Data Cleaning & Preprocessing",
        "Exploratory Data Analysis",
        "Real-world Case Studies",
      ],
      requirements: [
        "Basic programming knowledge",
        "Mathematics background helpful",
        "Python installed",
      ],
      featured: true,
    },
    {
      id: 4,
      title: "Machine Learning",
      description:
        "Learn to build and deploy machine learning models for real-world applications.",
      fullDescription:
        "Advanced machine learning course covering supervised and unsupervised learning, neural networks, deep learning, and model deployment.",
      category: "data-science",
      image: "images/images/machine learning.png",
      duration: "50 hours",
      lessons: 32,
      rating: 4.9,
      price: 6500,
      instructor: "Alex Kim",
      instructorBio:
        "Alex is a machine learning engineer with experience in computer vision and natural language processing.",
      syllabus: [
        "Linear Regression",
        "Classification Algorithms",
        "Neural Networks",
        "Deep Learning",
        "Natural Language Processing",
        "Computer Vision",
        "Model Deployment",
        "Capstone Project",
      ],
      requirements: [
        "Python programming",
        "Basic statistics",
        "Linear algebra basics",
      ],
      featured: false,
    },
    {
      id: 5,
      title: "Python Programming",
      description:
        "Master Python programming from basics to advanced concepts and applications.",
      fullDescription:
        "Complete Python programming course for beginners to advanced level. Covers Python syntax, OOP, data structures, algorithms, and real-world applications.",
      category: "development",
      image: "images/images/python.png",
      duration: "30 hours",
      lessons: 18,
      rating: 4.5,
      price: 4500,
      instructor: "Jessica Miller",
      instructorBio:
        "Jessica is a Python expert with 7+ years of experience in teaching programming. She has trained over 5000 students.",
      syllabus: [
        "Python Basics",
        "Data Structures",
        "Object-Oriented Programming",
        "File Handling",
        "Error Handling",
        "Web Scraping",
        "GUI Programming",
        "Project Development",
      ],
      requirements: [
        "No prior experience needed",
        "Basic computer skills",
        "Python installed",
      ],
      featured: true,
    },
    {
      id: 6,
      title: "UI/UX with Figma",
      description:
        "Learn professional UI/UX design techniques using industry-standard tools.",
      fullDescription:
        "Master UI/UX design principles, wireframing, prototyping, and design systems using Figma. Create professional designs for web and mobile applications.",
      category: "design",
      image: "images/images/figma.png",
      duration: "25 hours",
      lessons: 15,
      rating: 4.6,
      price: 3200,
      instructor: "Robert Taylor",
      instructorBio:
        "Robert is a senior UI/UX designer with 10+ years of experience. He has designed for major brands and startups.",
      syllabus: [
        "Design Principles",
        "Figma Basics",
        "Wireframing",
        "Prototyping",
        "Design Systems",
        "Responsive Design",
        "User Testing",
        "Portfolio Creation",
      ],
      requirements: [
        "Basic design sense",
        "Figma account (free)",
        "Creative mindset",
      ],
      featured: false,
    },
    {
      id: 7,
      title: "Digital Marketing",
      description:
        "Master SEO, social media marketing, content strategy, and analytics.",
      fullDescription:
        "Complete digital marketing course covering SEO, social media marketing, email marketing, content marketing, and Google Analytics.",
      category: "business",
      image: "images/images/digital marketing.jpg",
      duration: "30 hours",
      lessons: 18,
      rating: 4.4,
      price: 3500,
      instructor: "Emily Rodriguez",
      instructorBio:
        "Emily is a digital marketing expert with experience in growing businesses through online marketing strategies.",
      syllabus: [
        "SEO Fundamentals",
        "Social Media Marketing",
        "Content Marketing",
        "Email Marketing",
        "Google Analytics",
        "PPC Advertising",
        "Marketing Strategy",
        "Campaign Management",
      ],
      requirements: [
        "Basic computer skills",
        "Internet access",
        "No prior marketing experience needed",
      ],
      featured: true,
    },
    {
      id: 8,
      title: "Finance & Investment",
      description:
        "Learn personal finance, investment strategies, and financial planning.",
      fullDescription:
        "Comprehensive finance course covering personal finance management, stock market investing, mutual funds, retirement planning, and wealth management.",
      category: "business",
      image: "images/images/finance.png",
      duration: "35 hours",
      lessons: 20,
      rating: 4.7,
      price: 4000,
      instructor: "Lisa Anderson",
      instructorBio:
        "Lisa is a certified financial planner with 15+ years of experience in investment banking and personal finance.",
      syllabus: [
        "Personal Finance Basics",
        "Budgeting & Saving",
        "Stock Market Investing",
        "Mutual Funds & ETFs",
        "Retirement Planning",
        "Tax Planning",
        "Risk Management",
        "Wealth Creation",
      ],
      requirements: [
        "Basic mathematics",
        "Interest in finance",
        "No prior finance knowledge needed",
      ],
      featured: false,
    },
    {
      id: 9,
      title: "Critical Thinking",
      description:
        "Develop analytical thinking, problem-solving, and decision-making skills.",
      fullDescription:
        "Enhance your critical thinking abilities for better problem-solving and decision-making in professional and personal life.",
      category: "business",
      image: "images/images/critical thinking.jpg",
      duration: "20 hours",
      lessons: 12,
      rating: 4.5,
      price: 2000,
      instructor: "James Wilson",
      instructorBio:
        "James is a cognitive psychologist specializing in critical thinking and decision-making processes.",
      syllabus: [
        "Thinking Patterns",
        "Logical Reasoning",
        "Problem Analysis",
        "Decision Making",
        "Creative Thinking",
        "Argument Analysis",
        "Cognitive Biases",
        "Practical Applications",
      ],
      requirements: [
        "No specific requirements",
        "Open mindset",
        "Willingness to learn",
      ],
      featured: false,
    },
    {
      id: 10,
      title: "Computer Course (CCC)",
      description:
        "Basic computer literacy course covering essential software and internet skills.",
      fullDescription:
        "Course on Computer Concepts (CCC) covering basic computer operations, internet usage, email, office applications, and digital security.",
      category: "development",
      image: "images/images/ccc.jpg",
      duration: "15 hours",
      lessons: 10,
      rating: 4.3,
      price: 1499,
      instructor: "Priya Sharma",
      instructorBio:
        "Priya is a computer instructor with 8+ years of experience in teaching basic computer skills to beginners.",
      syllabus: [
        "Computer Fundamentals",
        "Operating Systems",
        "MS Office Suite",
        "Internet Basics",
        "Email & Communication",
        "Digital Security",
        "Online Payments",
        "Basic Troubleshooting",
      ],
      requirements: [
        "No prior experience needed",
        "Basic English understanding",
        "Access to computer",
      ],
      featured: false,
    },
  ];

  // Initialize the app
  initApp();

  function initApp() {
    setupNavigation();
    setupModals();
    setupFormValidations();
    loadFeaturedCourses();
    setupEventListeners();
    checkLoginStatus();
    setupFooterLinks();
    updateCurrentYear();
  }

  function setupNavigation() {
    const hamburger = document.getElementById("hamburger");
    const navMenu = document.getElementById("nav-menu");
    const navLinks = document.querySelectorAll(".nav-link");

    // Mobile menu toggle
    hamburger.addEventListener("click", function () {
      hamburger.classList.toggle("active");
      navMenu.classList.toggle("active");
    });

    // Close mobile menu when clicking outside
    $(document).on("click", function (event) {
      if (
        !$(event.target).closest("#hamburger").length &&
        !$(event.target).closest("#nav-menu").length
      ) {
        hamburger.classList.remove("active");
        navMenu.classList.remove("active");
      }
    });

    // Navigation links
    navLinks.forEach((link) => {
      link.addEventListener("click", function (e) {
        e.preventDefault();
        const page = this.getAttribute("data-page");
        navigateToPage(page);

        // Close mobile menu
        hamburger.classList.remove("active");
        navMenu.classList.remove("active");

        // Update active link
        navLinks.forEach((item) => item.classList.remove("active"));
        this.classList.add("active");
      });
    });

    // Logo click
    $(".nav-logo a").on("click", function (e) {
      e.preventDefault();
      navigateToPage("home");
    });

    // Explore courses button
    $("#explore-courses").on("click", function () {
      navigateToPage("courses");
    });
  }

  function navigateToPage(page) {
    // Hide all pages
    $(".page").removeClass("active");

    // Show target page
    const targetPage = document.getElementById(page);
    if (targetPage) {
      $(targetPage).addClass("active");
      currentPage = page;

      // Load content if needed
      if (page === "courses") {
        displayCourses("all");
      } else if (page === "home") {
        loadFeaturedCourses();
      }

      // Update URL hash
      window.location.hash = page;
    }
  }

  function loadFeaturedCourses() {
    const featuredContainer = $("#featured-courses");
    if (!featuredContainer.length) return;

    const featuredCourses = courses
      .filter((course) => course.featured)
      .slice(0, 4);
    featuredContainer.empty();

    featuredCourses.forEach((course) => {
      const courseCard = createCourseCard(course);
      featuredContainer.append(courseCard);
    });
  }

  function displayCourses(filter = "all") {
    const coursesContainer = $("#courses-container");
    if (!coursesContainer.length) return;

    coursesContainer.empty();

    const filteredCourses =
      filter === "all" ? courses : courses.filter((c) => c.category === filter);

    if (filteredCourses.length === 0) {
      coursesContainer.html(`
                        <div class="empty">
                            <i class="fas fa-search fa-3x"></i>
                            <h3>No courses found</h3>
                            <p>Try selecting a different category</p>
                        </div>
                    `);
      return;
    }

    filteredCourses.forEach((course) => {
      const courseCard = createCourseCard(course);
      coursesContainer.append(courseCard);
    });
  }

  function createCourseCard(course) {
    const courseCard = $("<div>").addClass("course-card").data("id", course.id);

    courseCard.html(`
                    <div class="course-image">
                        <img src="${course.image}" alt="${course.title}" onerror="this.src='https://via.placeholder.com/300x200?text=Course+Image'">
                    </div>
                    <div class="course-content">
                        <h3 class="course-title">${course.title}</h3>
                        <p class="course-description">${course.description}</p>
                        <div class="course-meta">
                            <span><i class="far fa-clock"></i> ${course.duration}</span>
                            <span><i class="far fa-file-alt"></i> ${course.lessons} lessons</span>
                        </div>
                        <div class="course-price">₹${course.price}</div>
                        <div class="course-actions">
                            <button class="btn btn-outline view-details" data-id="${course.id}">Details</button>
                            <button class="btn btn-primary enroll-now" data-id="${course.id}">Enroll Now</button>
                        </div>
                    </div>
                `);

    // Add event listeners to buttons
    courseCard
      .find(".view-details")
      .on("click", () => showCourseDetails(course.id));
    courseCard
      .find(".enroll-now")
      .on("click", () => handleEnrollment(course.id));

    return courseCard;
  }

  function showCourseDetails(courseId) {
    const course = courses.find((c) => c.id === courseId);
    if (!course) return;

    currentCourseDetails = course;

    const detailsContainer = $("#course-details-content");
    detailsContainer.html(`
                    <div class="course-details-header">
                        <h1>${course.title}</h1>
                        <div class="course-details-meta">
                            <span><i class="far fa-clock"></i> ${
                              course.duration
                            }</span>
                            <span><i class="far fa-file-alt"></i> ${
                              course.lessons
                            } lessons</span>
                            <span><i class="fas fa-star"></i> ${
                              course.rating
                            }/5.0</span>
                            <span><i class="fas fa-tag"></i> ${course.category
                              .replace("-", " ")
                              .toUpperCase()}</span>
                        </div>
                    </div>
                    <div class="course-details-content">
                        <div class="course-details-info">
                            <h2>Course Description</h2>
                            <p>${course.fullDescription}</p>
                            
                            <h2>What You'll Learn</h2>
                            <ul>
                                ${course.syllabus
                                  .map((item) => `<li>${item}</li>`)
                                  .join("")}
                            </ul>
                            
                            <h2>Requirements</h2>
                            <ul>
                                ${course.requirements
                                  .map((req) => `<li>${req}</li>`)
                                  .join("")}
                            </ul>
                            
                            <div class="instructor-info">
                                <h2>About the Instructor</h2>
                                <p><strong>${course.instructor}</strong></p>
                                <p>${course.instructorBio}</p>
                            </div>
                        </div>
                        
                        <div class="course-details-sidebar">
                            <div class="course-enroll-box">
                                <img src="${
                                  course.image
                                }" alt="${course.title}" style="width:100%;border-radius:8px;margin-bottom:1rem;">
                                <div class="course-price">₹${course.price}</div>
                                <button class="btn-primary" id="enroll-from-details">Enroll Now</button>
                                <p style="font-size:0.9rem;color:#666;margin-top:1rem;">
                                    <i class="fas fa-shield-alt"></i> 30-day money-back guarantee
                                </p>
                                <p style="font-size:0.9rem;color:#666;">
                                    <i class="fas fa-certificate"></i> Certificate of completion
                                </p>
                                <p style="font-size:0.9rem;color:#666;">
                                    <i class="fas fa-lifetime-access"></i> Lifetime access
                                </p>
                            </div>
                        </div>
                    </div>
                `);

    // Add event listener to enroll button in details
    detailsContainer.find("#enroll-from-details").on("click", () => {
      handleEnrollment(course.id);
    });

    // Navigate to details page
    navigateToPage("course-details");
  }

  function handleEnrollment(courseId) {
  if (!currentUser) {
    // Show enrollment alert for guests
    showEnrollmentAlert();
    return;
  }

  const course = courses.find((c) => c.id === courseId);
  if (course) {
    alert(
      `Successfully enrolled in "${course.title}"!\n\nYou can now access the course materials.`
    );

    // Optionally, save to user's enrolledCourses
    currentUser.enrolledCourses.push(course.id);
    localStorage.setItem("eLearnCurrentUser", JSON.stringify(currentUser));

    // Also update in main users list
    const users = JSON.parse(localStorage.getItem("eLearnUsers") || "[]");
    const userIndex = users.findIndex((u) => u.email === currentUser.email);
    if (userIndex !== -1) {
      users[userIndex] = currentUser;
      localStorage.setItem("eLearnUsers", JSON.stringify(users));
    }
  }
}

function showEnrollmentAlert() {
  const alertModal = $("#enrollment-alert");
  alertModal.attr("aria-hidden", "false");
  $("body").css("overflow", "hidden");

  // Focus on first button
  setTimeout(() => {
    $("#go-to-login").focus();
  }, 100);
}


  function setupModals() {
    const loginButton = $(".btn-login");
    const signupButton = $(".btn-signup");
    const loginModal = $("#login-modal");
    const signupModal = $("#signup-modal");
    const enrollmentAlert = $("#enrollment-alert");

    // Open modals
    loginButton.on("click", () => openModal(loginModal));
    signupButton.on("click", () => openModal(signupModal));

    // Close buttons
    $("[data-close]").on("click", function () {
      const modal = $(this).closest(".modal");
      closeModal(modal);
    });

    // Switch between modals
    $("[data-switch]").on("click", function () {
      const target = $($(this).attr("data-switch"));
      const curModal = $(this).closest(".modal");
      closeModal(curModal);
      openModal(target);
    });

    // Go to login from enrollment alert
    $("#go-to-login").on("click", () => {
      closeModal(enrollmentAlert);
      openModal(loginModal);
    });

    // Click outside to close
    $(".modal").on("click", function (e) {
      if (e.target === this) closeModal($(this));
    });

    // Setup form submissions
    setupFormSubmissions();
  }

  function openModal(modal) {
    if (!modal.length) return;
    modal.attr("aria-hidden", "false");
    $("body").css("overflow", "hidden");

    setTimeout(() => {
      modal.find("input").first().focus();
    }, 100);
  }

  function closeModal(modal) {
    if (!modal.length) return;
    modal.attr("aria-hidden", "true");
    $("body").css("overflow", "");
  }

  // jQuery Validation Functions
  function setupFormValidations() {
    // Clear error on input
    $("input, textarea").on("input", function () {
      const errorId = $(this).attr("id") + "Error";
      $("#" + errorId).hide();
      $(this).removeClass("input-error");
    });

    // Email validation function
    window.validateEmail = function (email) {
      const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      return re.test(email);
    };
  }

  // Validation functions for each form
  function validateSignupForm() {
    let isValid = true;

    // Clear previous errors
    $(".error-message").hide();
    $("input").removeClass("input-error");

    const name = $("#signupName").val().trim();
    const email = $("#signupEmail").val().trim();
    const password = $("#signupPassword").val();
    const confirmPassword = $("#signupConfirm").val();

    // Name validation
    if (!name) {
      $("#signupNameError").text("Full name is required.").show();
      $("#signupName").addClass("input-error");
      isValid = false;
    } else if (name.length < 2) {
      $("#signupNameError")
        .text("Full name must be at least 2 characters.")
        .show();
      $("#signupName").addClass("input-error");
      isValid = false;
    }

    // Email validation
    if (!email) {
      $("#signupEmailError").text("Email is required.").show();
      $("#signupEmail").addClass("input-error");
      isValid = false;
    } else if (!validateEmail(email)) {
      $("#signupEmailError").text("Please enter a valid email address.").show();
      $("#signupEmail").addClass("input-error");
      isValid = false;
    }

    // Password validation
    if (!password) {
      $("#signupPasswordError").text("Password is required.").show();
      $("#signupPassword").addClass("input-error");
      isValid = false;
    } else if (password.length < 6) {
      $("#signupPasswordError")
        .text("Password must be at least 6 characters long.")
        .show();
      $("#signupPassword").addClass("input-error");
      isValid = false;
    } else if (!/[a-zA-Z]/.test(password) || !/[0-9]/.test(password)) {
      $("#signupPasswordError")
        .text("Password must contain both letters and numbers.")
        .show();
      $("#signupPassword").addClass("input-error");
      isValid = false;
    }

    // Confirm password validation
    if (!confirmPassword) {
      $("#signupConfirmError").text("Please confirm your password.").show();
      $("#signupConfirm").addClass("input-error");
      isValid = false;
    } else if (confirmPassword !== password) {
      $("#signupConfirmError").text("Passwords do not match.").show();
      $("#signupConfirm").addClass("input-error");
      isValid = false;
    }

    return isValid;
  }

  function validateLoginForm() {
    let isValid = true;

    // Clear previous errors
    $(".error-message").hide();
    $("input").removeClass("input-error");

    const email = $("#loginEmail").val().trim();
    const password = $("#loginPassword").val();

    // Email validation
    if (!email) {
      $("#loginEmailError").text("Email is required.").show();
      $("#loginEmail").addClass("input-error");
      isValid = false;
    } else if (!validateEmail(email)) {
      $("#loginEmailError").text("Please enter a valid email address.").show();
      $("#loginEmail").addClass("input-error");
      isValid = false;
    }

    // Password validation
    if (!password) {
      $("#loginPasswordError").text("Password is required.").show();
      $("#loginPassword").addClass("input-error");
      isValid = false;
    } else if (password.length < 6) {
      $("#loginPasswordError")
        .text("Password must be at least 6 characters.")
        .show();
      $("#loginPassword").addClass("input-error");
      isValid = false;
    }

    return isValid;
  }

  function validateContactForm() {
    let isValid = true;

    // Clear previous errors
    $(".error-message").hide();
    $("input, textarea").removeClass("input-error");

    const name = $("#contactName").val().trim();
    const email = $("#contactEmail").val().trim();
    const subject = $("#contactSubject").val().trim();
    const message = $("#contactMessage").val().trim();

    // Name validation
    if (!name) {
      $("#contactNameError").text("Name is required.").show();
      $("#contactName").addClass("input-error");
      isValid = false;
    }

    // Email validation
    if (!email) {
      $("#contactEmailError").text("Email is required.").show();
      $("#contactEmail").addClass("input-error");
      isValid = false;
    } else if (!validateEmail(email)) {
      $("#contactEmailError")
        .text("Please enter a valid email address.")
        .show();
      $("#contactEmail").addClass("input-error");
      isValid = false;
    }

    // Subject validation
    if (!subject) {
      $("#contactSubjectError").text("Subject is required.").show();
      $("#contactSubject").addClass("input-error");
      isValid = false;
    }

    // Message validation
    if (!message) {
      $("#contactMessageError").text("Message is required.").show();
      $("#contactMessage").addClass("input-error");
      isValid = false;
    }

    return isValid;
  }

  function validateNewsletterForm() {
    let isValid = true;

    // Clear previous errors
    $("#emailInputError").hide();
    $("#emailInput").removeClass("input-error");

    const email = $("#emailInput").val().trim();

    // Email validation
    if (!email) {
      $("#emailInputError").text("Email is required.").show();
      $("#emailInput").addClass("input-error");
      isValid = false;
    } else if (!validateEmail(email)) {
      $("#emailInputError").text("Please enter a valid email address.").show();
      $("#emailInput").addClass("input-error");
      isValid = false;
    }

    return isValid;
  }

  function setupFormSubmissions() {
    // Signup form
   $("#signupForm").on("submit", function(e) {
    e.preventDefault();

    if (!validateSignupForm()) return;

    const name = $("#signupName").val().trim();
    const email = $("#signupEmail").val().trim();

    $.ajax({
        url: 'register_user.php',
        type: 'POST',
        data: { name, email },
        success: function(response) {
            alert(response); // Shows "User Registered Successfully"
            $("#signupForm")[0].reset();
            closeModal($("#signup-modal"));
        },
        error: function() {
            alert("Something went wrong!");
        }
    });
});

    // Login form
   $("#loginForm").on("submit", function(e){
    e.preventDefault();
    const email = $("#loginEmail").val().trim();
    const password = $("#loginPassword").val().trim();

    $.ajax({
        url: "login_user.php",
        type: "POST",
        data: { email, password },
        success: function(response){
            const res = JSON.parse(response);
            if(res.status === "success"){
                // Save user in localStorage
                localStorage.setItem("currentUser", JSON.stringify(res.user));
                console.log("Saved user:", res.user); // Debugging
                alert("Login successful!");
                window.location.href = "homepage.html";
            } else {
                alert(res.message);
            }
        },
        error: function(){
            alert("Login AJAX failed!");
        }
    });
});


    // Forgot password link opens the reset modal (new OTP flow)
    $("#forgotPasswordLink").on("click", function (e) {
      e.preventDefault();
      // Reset the modal state
      $("#resetEmailForm").show();
      $("#resetOTPForm").hide();
      $("#resetEmailForm")[0].reset();
      $("#resetOTPForm")[0].reset();
      $("#resetEmailError").hide();
      $("#resetEmail").removeClass("input-error");
      $("#resetEmailMessage").text("");
      openModal($("#reset-modal"));
    });

    // Step 1: Email form - Send OTP via PHP
    $("#resetEmailForm").on("submit", function (e) {
      e.preventDefault();

      // Clear previous errors
      $("#resetEmailError").hide();
      $("#resetEmail").removeClass("input-error");
      $("#resetEmailMessage").text("");

      const email = $("#resetEmail").val().trim();
      const sendBtn = $(this).find('button[type="submit"]');
      const originalBtnText = sendBtn.text();

      // Validate email
      if (!email) {
        $("#resetEmailError").text("Email is required.").show();
        $("#resetEmail").addClass("input-error");
        return;
      }
      if (!validateEmail(email)) {
        $("#resetEmailError")
          .text("Please enter a valid email address.")
          .show();
        $("#resetEmail").addClass("input-error");
        return;
      }

      // Show loading state
      sendBtn.disabled = true;
      sendBtn.text("Sending OTP...");

      // Get users from localStorage to send to PHP
      const users = JSON.parse(localStorage.getItem("eLearnUsers") || "[]");

      // Send email with OTP via PHP
      $.ajax({
        url: "send-otp.php",
        type: "POST",
        contentType: "application/json",
        dataType: "json",
        data: JSON.stringify({ email: email, users: users }),
        success: function (response) {
          console.log("OTP Response:", response);
          if (response.success) {
            // Store email in sessionStorage for verification
            sessionStorage.setItem("resetEmail", email);

            $("#resetEmailMessage")
              .text(`✅ ${response.message}`)
              .css("color", "#16a34a");

            // After delay, show OTP form
            setTimeout(() => {
              $("#resetEmailForm").hide();
              $("#resetOTPForm").show();
              $("#resetOTP").focus();
              sendBtn.disabled = false;
              sendBtn.text(originalBtnText);
            }, 2000);
          } else {
            $("#resetEmailMessage")
              .text(response.message || "Failed to send OTP")
              .css("color", "#ef4444");
            sendBtn.disabled = false;
            sendBtn.text(originalBtnText);
          }
        },
        error: function (jqXHR, textStatus, errorThrown) {
          console.error("AJAX Error:", textStatus, errorThrown);
          console.error("Response:", jqXHR.responseText);
          $("#resetEmailMessage")
            .text(
              "Error: " +
                (jqXHR.responseText || errorThrown || "Failed to send OTP")
            )
            .css("color", "#ef4444");
          sendBtn.disabled = false;
          sendBtn.text(originalBtnText);
        },
      });
    });

    // Step 2: Back button - return to email form
    $("#resetBackBtn").on("click", function () {
      $("#resetOTPForm").hide();
      $("#resetEmailForm").show();
      $("#resetOTPForm")[0].reset();
      $("#resetOTPError").hide();
      $("#resetNewPasswordError").hide();
      $("#resetConfirmPasswordError").hide();
      $("#resetOTP").removeClass("input-error");
      $("#resetNewPassword").removeClass("input-error");
      $("#resetConfirmPassword").removeClass("input-error");
    });

    // Step 2: OTP and new password form - Verify OTP and reset password via PHP
    $("#resetOTPForm").on("submit", function (e) {
      e.preventDefault();

      // Clear previous errors
      $("#resetOTPError").hide();
      $("#resetNewPasswordError").hide();
      $("#resetConfirmPasswordError").hide();
      $("#resetOTP").removeClass("input-error");
      $("#resetNewPassword").removeClass("input-error");
      $("#resetConfirmPassword").removeClass("input-error");
      $("#resetOTPMessage").text("");

      const otp = $("#resetOTP").val().trim();
      const newPassword = $("#resetNewPassword").val();
      const confirmPassword = $("#resetConfirmPassword").val();
      const email = sessionStorage.getItem("resetEmail");
      const submitBtn = $(this).find('button[type="submit"]');
      const originalBtnText = submitBtn.text();

      // Validate OTP
      if (!otp) {
        $("#resetOTPError").text("OTP is required.").show();
        $("#resetOTP").addClass("input-error");
        return;
      }

      // Validate new password
      if (!newPassword) {
        $("#resetNewPasswordError").text("New password is required.").show();
        $("#resetNewPassword").addClass("input-error");
        return;
      }
      if (newPassword.length < 6) {
        $("#resetNewPasswordError")
          .text("Password must be at least 6 characters long.")
          .show();
        $("#resetNewPassword").addClass("input-error");
        return;
      }
      if (!/[a-zA-Z]/.test(newPassword) || !/[0-9]/.test(newPassword)) {
        $("#resetNewPasswordError")
          .text("Password must contain both letters and numbers.")
          .show();
        $("#resetNewPassword").addClass("input-error");
        return;
      }

      // Validate confirm password
      if (!confirmPassword) {
        $("#resetConfirmPasswordError")
          .text("Please confirm your password.")
          .show();
        $("#resetConfirmPassword").addClass("input-error");
        return;
      }
      if (newPassword !== confirmPassword) {
        $("#resetConfirmPasswordError").text("Passwords do not match.").show();
        $("#resetConfirmPassword").addClass("input-error");
        return;
      }

      // Show loading state
      submitBtn.disabled = true;
      submitBtn.text("Resetting Password...");

      // Get users from localStorage to send to PHP
      const users = JSON.parse(localStorage.getItem("eLearnUsers") || "[]");

      // Send verification to PHP
      $.ajax({
        url: "verify-otp.php",
        type: "POST",
        contentType: "application/json",
        dataType: "json",
        data: JSON.stringify({
          email: email,
          otp: otp,
          newPassword: newPassword,
          users: users,
        }),
        success: function (response) {
          if (response.success) {
            // Update localStorage with new password
            const users = JSON.parse(
              localStorage.getItem("eLearnUsers") || "[]"
            );
            for (let i = 0; i < users.length; i++) {
              if (users[i].email === email) {
                users[i].password = newPassword;
                break;
              }
            }
            localStorage.setItem("eLearnUsers", JSON.stringify(users));

            // Show success message
            $("#resetOTPMessage")
              .text("✅ " + response.message)
              .css("color", "#16a34a");

            // Clear session storage
            sessionStorage.removeItem("resetOTP");
            sessionStorage.removeItem("resetEmail");

            // Close modal and open login
            setTimeout(() => {
              closeModal($("#reset-modal"));
              openModal($("#login-modal"));
              submitBtn.disabled = false;
              submitBtn.text(originalBtnText);
            }, 2000);
          } else {
            $("#resetOTPError")
              .text(response.message || "OTP verification failed.")
              .show();
            $("#resetOTP").addClass("input-error");
            submitBtn.disabled = false;
            submitBtn.text(originalBtnText);
          }
        },
        error: function (jqXHR, textStatus, errorThrown) {
          $("#resetOTPError")
            .text("Error verifying OTP. Please try again.")
            .show();
          $("#resetOTP").addClass("input-error");
          submitBtn.disabled = false;
          submitBtn.text(originalBtnText);
        },
      });
    });

    // Contact form
    $("#contactForm").on("submit", function (e) {
      e.preventDefault();

      if (!validateContactForm()) {
        return;
      }

      const name = $("#contactName").val();
      const email = $("#contactEmail").val();
      const subject = $("#contactSubject").val();
      const message = $("#contactMessage").val();

      // In a real app, this would send to a server
      console.log("Contact form submission:", {
        name,
        email,
        subject,
        message,
      });

      $("#contactMessageResponse")
        .text("Thank you for your message! We will get back to you soon.")
        .css("color", "#10b981");
      $(this)[0].reset();
    });

    // Newsletter form
    $("#newsletterForm").on("submit", function (e) {
      e.preventDefault();

      if (!validateNewsletterForm()) {
        return;
      }

      const email = $("#emailInput").val().trim();

      // Save subscription
      const subscriptions = JSON.parse(
        localStorage.getItem("eLearnNewsletter") || "[]"
      );
      if (!subscriptions.includes(email)) {
        subscriptions.push(email);
        localStorage.setItem("eLearnNewsletter", JSON.stringify(subscriptions));
      }

      $("#subscriptionMessage")
        .text("Thank you for subscribing!")
        .css("color", "#e8f0fe")
        .show();
      $(this)[0].reset();

      setTimeout(() => {
        $("#subscriptionMessage").hide();
      }, 5000);
    });
  }

  function loginUser(user) {
    currentUser = user;
    localStorage.setItem("eLearnCurrentUser", JSON.stringify(user));
    updateLoginUI();

    // Show welcome message
    setTimeout(() => {
      alert(`Welcome back, ${user.name}!`);
    }, 300);
  }

  function logoutUser() {
    currentUser = null;
    localStorage.removeItem("eLearnCurrentUser");
    updateLoginUI();
    navigateToPage("home");
  }

  function checkLoginStatus() {
    const userData = localStorage.getItem("eLearnCurrentUser");
    if (userData) {
      currentUser = JSON.parse(userData);
      updateLoginUI();
    }
  }

  function updateLoginUI() {
    const loginBtn = $(".btn-login");
    const signupBtn = $(".btn-signup");
    const logoutBtn = $("#btn-logout");
    const userSpan = $("#nav-user");

    if (currentUser) {
      // User is logged in
      loginBtn.hide();
      signupBtn.hide();
      logoutBtn.show();
      userSpan.show();
      userSpan.text(`Hi, ${currentUser.name.split(" ")[0]}`);

      logoutBtn.off("click").on("click", logoutUser);
    } else {
      // User is not logged in
      loginBtn.show();
      signupBtn.show();
      logoutBtn.hide();
      userSpan.hide();
    }
  }

  function setupEventListeners() {
    // Back to courses button
    $("#back-to-courses").on("click", () => {
      navigateToPage("courses");
    });

    // Course filter buttons
    $(".filter-btn").on("click", function () {
      $(".filter-btn").removeClass("active");
      $(this).addClass("active");
      const filter = $(this).data("filter");
      displayCourses(filter);
    });

    // Category links in footer
    $("[data-filter]").on("click", function (e) {
      e.preventDefault();
      const filter = $(this).data("filter");
      navigateToPage("courses");

      // Apply filter
      setTimeout(() => {
        $(".filter-btn").removeClass("active");
        const targetBtn = $(`.filter-btn[data-filter="${filter}"]`);
        if (targetBtn.length) {
          targetBtn.addClass("active");
          displayCourses(filter);
        }
      }, 100);
    });
  }

  function setupFooterLinks() {
    // Footer quick links
    $(".footer-links a").on("click", function (e) {
      const href = $(this).attr("href");
      if (href.startsWith("#")) {
        e.preventDefault();
        const page = href.substring(1);
        navigateToPage(page);
      }
    });
  }

  function updateCurrentYear() {
    $("#currentYear").text(new Date().getFullYear());
  }

  // Initialize on page load
  $(window).on("hashchange", function () {
    const hash = window.location.hash.substring(1);
    if (hash && $("#" + hash).length) {
      navigateToPage(hash);
    }
  });

  // Handle initial hash
  if (window.location.hash) {
    const hash = window.location.hash.substring(1);
    if (hash && $("#" + hash).length) {
      navigateToPage(hash);
    }
  }
});
