<?php
$page = 'courses';
$title = 'Digital Marketing Courses | My Brand Makers';
$description = 'Learn performance marketing, Meta Ads, Google Ads, and more with our industry-leading courses.';
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($description) ?>">
  <link rel="icon" type="image/jpeg" href="./assets/images/favicon.jpeg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="./assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
</head>
<body>

<?php require_once __DIR__ . '/includes/header.php'; ?>

  <!-- Main Content -->
  <main>
    <!-- Course Hero Section -->
    <section class="course-hero-section" id="courseHero">
      <div class="container">
        <div class="course-hero-grid">
          <!-- Hero Left Column -->
          <div class="course-hero-content">
            <div class="pill-badge-red">
              <span class="pill-dot">🎯</span>
              <span>PRACTICAL • RESULT-DRIVEN • CAREER-FOCUSED</span>
            </div>

            <h1 class="course-hero-title">
              Learn Digital Marketing.<br>
              Build Brands. <span class="highlight-red">Create Impact.</span>
            </h1>

            <p class="course-hero-subtitle">
              Master the skills. Get real results. Build your brand / or grow any business online.
            </p>

            <!-- Highlight Feature Pills -->
            <div class="hero-feature-pills">
              <div class="feature-pill"><span class="pill-icon">🎯</span> Live Projects</div>
              <div class="feature-pill"><span class="pill-icon">🎓</span> Industry Experts</div>
              <div class="feature-pill"><span class="pill-icon">💻</span> Practical Training</div>
              <div class="feature-pill"><span class="pill-icon">🎧</span> Lifetime Support</div>
            </div>

            <div class="hero-cta-group">
              <a href="#packages" class="btn btn-primary btn-lg">
                Explore Course Packages
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
              <button class="btn btn-outline btn-lg open-modal-btn">
                Talk to Our Expert
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </button>
            </div>

            <!-- Social Proof Bar -->
            <div class="course-social-proof">
              <div class="avatars-group">
                <div class="avatar av-1">👨‍💼</div>
                <div class="avatar av-2">👩‍💼</div>
                <div class="avatar av-3">👨‍💻</div>
                <div class="avatar av-4">👩‍💻</div>
                <div class="avatar av-plus">+</div>
              </div>
              <div class="proof-details">
                <div class="stars-rating">
                  ⭐⭐⭐⭐⭐ <span class="rating-num">4.9/5</span> <span class="reviews-count">(1200+ Reviews)</span>
                </div>
                <p class="proof-label">Trusted by <strong>10,000+</strong> Aspiring Marketers & Business Owners</p>
              </div>
            </div>
          </div>

          <!-- Hero Right Column (Interactive Visual & Floating Metrics) -->
          <div class="course-hero-visual">
            <div class="hero-image-wrapper">
              <!-- Visual Laptop Marketer Card -->
              <div class="marketer-hero-card">
                <div class="person-photo-placeholder">
                 <img src="./assets/images/22.jpeg" width="100%">
                </div>

                <!-- Platform Icons Floating Tag (Top Right) -->
                <div class="float-card platform-icons-card">
                  <div class="platform-icons">
                    <span class="platform-icon meta" title="Meta Ads">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="#0081FB"><path d="M12 2.04c-5.5 0-10 4.49-10 10.02 0 5 3.66 9.15 8.44 9.9v-7H7.9v-2.9h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.23.19 2.23.19v2.47h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.9h-2.33v7a10 10 0 0 0 8.44-9.9c0-5.53-4.5-10.02-10-10.02z"/></svg>
                    </span>
                    <span class="platform-icon google" title="Google Ads">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="#4285F4"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/></svg>
                    </span>
                    <span class="platform-icon yt" title="YouTube Ads">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="#FF0000"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </span>
                    <span class="platform-icon ig" title="Instagram Marketing">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="#E4405F"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </span>
                    <span class="platform-icon in" title="LinkedIn Ads">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="#0A66C2"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </span>
                  </div>
                </div>

                <!-- Floating Card 1 (Top Left): Ad Performance -->
                <div class="float-card card-ad-perf">
                  <div class="card-header-sm">
                    <span class="card-lbl">Ad Performance</span>
                    <span class="metric-green">+215%</span>
                  </div>
                  <div class="card-sub-lbl">ROAS Increase</div>
                  <div class="mini-chart green-chart">
                    <svg width="100%" height="28" viewBox="0 0 120 28" fill="none">
                      <path d="M0 24L30 18L60 21L90 8L120 2" stroke="#10B981" stroke-width="3" stroke-linecap="round"/>
                      <path d="M0 24L30 18L60 21L90 8L120 2V28H0V24Z" fill="url(#greenGradient)" opacity="0.2"/>
                      <defs>
                        <linearGradient id="greenGradient" x1="0" y1="0" x2="0" y2="28">
                          <stop offset="0%" stop-color="#10B981"/>
                          <stop offset="100%" stop-color="#10B981" stop-opacity="0"/>
                        </linearGradient>
                      </defs>
                    </svg>
                  </div>
                </div>

                <!-- Floating Card 2 (Middle Right): Brand Growth -->
                <div class="float-card card-brand-growth">
                  <div class="card-header-sm">
                    <span class="card-lbl">Brand Growth</span>
                    <span class="metric-red">+342%</span>
                  </div>
                  <div class="card-sub-lbl">Revenue Growth</div>
                  <div class="mini-chart red-chart">
                    <svg width="100%" height="28" viewBox="0 0 120 28" fill="none">
                      <path d="M0 22L35 20L65 14L90 10L120 3" stroke="#E62E2D" stroke-width="3" stroke-linecap="round"/>
                      <path d="M0 22L35 20L65 14L90 10L120 3V28H0V22Z" fill="url(#redGradient)" opacity="0.2"/>
                      <defs>
                        <linearGradient id="redGradient" x1="0" y1="0" x2="0" y2="28">
                          <stop offset="0%" stop-color="#E62E2D"/>
                          <stop offset="100%" stop-color="#E62E2D" stop-opacity="0"/>
                        </linearGradient>
                      </defs>
                    </svg>
                  </div>
                </div>

                <!-- Floating Card 3 (Bottom Right): Orders Generated -->
                <div class="float-card card-growth-gen">
                  <div class="card-header-sm">
                    <span class="card-lbl">Orders Generated</span>
                  </div>
                  <div class="metric-big">12.5K+</div>
                  <div class="card-sub-lbl">This Month</div>
                  <div class="mini-bar-chart">
                    <span class="bar bar-1"></span>
                    <span class="bar bar-2"></span>
                    <span class="bar bar-3"></span>
                    <span class="bar bar-4 active"></span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Full-Width Dark Feature Banner -->
    <section class="course-dark-banner">
      <div class="container">
        <div class="dark-features-grid">
          <div class="dark-feature-item">
            <div class="dark-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
            </div>
            <div class="dark-feature-text">
              <strong class="dark-feature-title">100% Practical</strong>
              <span class="dark-feature-desc">Live Projects & Case Studies</span>
            </div>
          </div>

          <div class="dark-feature-item">
            <div class="dark-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </div>
            <div class="dark-feature-text">
              <strong class="dark-feature-title">Placement Assistance</strong>
              <span class="dark-feature-desc">For Top Performers</span>
            </div>
          </div>

          <div class="dark-feature-item">
            <div class="dark-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
            </div>
            <div class="dark-feature-text">
              <strong class="dark-feature-title">Build Your Own Brand</strong>
              <span class="dark-feature-desc">During The Course</span>
            </div>
          </div>

          <div class="dark-feature-item">
            <div class="dark-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M12 15l-2 5l3-2l3 2l-2-5"/><path d="M12 2a8 8 0 1 0 0 16a8 8 0 0 0 0-16z"/></svg>
            </div>
            <div class="dark-feature-text">
              <strong class="dark-feature-title">Certificate of Completion</strong>
              <span class="dark-feature-desc">Recognized & Verified</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Who Is This Course For? Section -->
    <section class="section-padding" id="whoFor">
      <div class="container">
        <div class="section-tag-red">FOR WHO?</div>
        <h2 class="section-title-lg">Who Is This Course For?</h2>

        <div class="who-for-grid">
          <!-- Card 1 -->
          <div class="audience-card">
            <div class="audience-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </div>
            <h3 class="audience-card-title">Business Owners</h3>
            <p class="audience-card-desc">
              Want to grow your business, get more customers & increase sales online.
            </p>
          </div>

          <!-- Card 2 -->
          <div class="audience-card">
            <div class="audience-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </div>
            <h3 class="audience-card-title">Students & Freshers</h3>
            <p class="audience-card-desc">
              Want to start a high-paying career in digital marketing from scratch.
            </p>
          </div>

          <!-- Card 3 -->
          <div class="audience-card">
            <div class="audience-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
            </div>
            <h3 class="audience-card-title">Entrepreneurs</h3>
            <p class="audience-card-desc">
              Want to build & scale their personal brand or startup online.
            </p>
          </div>

          <!-- Card 4 -->
          <div class="audience-card">
            <div class="audience-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </div>
            <h3 class="audience-card-title">Freelancers</h3>
            <p class="audience-card-desc">
              Want to work independently & earn from anywhere.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Complete Digital Marketing Skills You Need Section -->
    <section class="section-padding bg-light-gray" id="skillsSection">
      <div class="container">
        <div class="skills-two-col">
          <!-- Left Column (List) -->
          <div class="skills-left-col">
            <div class="section-tag-red">WHAT YOU'LL LEARN</div>
            <h2 class="section-title-lg">Complete Digital Marketing<br>Skills You Need</h2>

            <ul class="skills-checklist">
              <li>
                <span class="check-icon">✔</span>
                <span><strong>Performance Marketing</strong> (Meta, Google, YouTube Ads)</span>
              </li>
              <li>
                <span class="check-icon">✔</span>
                <span><strong>Social Media Marketing</strong> (Strategy, Content, Growth)</span>
              </li>
              <li>
                <span class="check-icon">✔</span>
                <span><strong>Search Engine Optimization</strong> (SEO)</span>
              </li>
              <li>
                <span class="check-icon">✔</span>
                <span><strong>Email Marketing & Automation</strong></span>
              </li>
              <li>
                <span class="check-icon">✔</span>
                <span><strong>Analytics, Tracking & Reporting</strong></span>
              </li>
              <li>
                <span class="check-icon">✔</span>
                <span><strong>E-commerce Marketing</strong></span>
              </li>
              <li>
                <span class="check-icon">✔</span>
                <span><strong>Brand Building & Positioning</strong></span>
              </li>
              <li>
                <span class="check-icon">✔</span>
                <span><strong>Copywriting & Content Strategy</strong></span>
              </li>
              <li>
                <span class="check-icon">✔</span>
                <span><strong>AI Tools for Marketing</strong></span>
              </li>
              <li>
                <span class="check-icon">✔</span>
                <span><strong>Live Projects & Real Case Studies</strong></span>
              </li>
            </ul>
          </div>

          <!-- Right Column (Visual + Floating Badge) -->
          <div class="skills-right-col">
            <div class="skills-image-card">
              <div class="students-collaboration-graphic">
                <div class="collab-illustration">
                  <div class="students-group">
                    <span class="student-avatar s1">👨‍💼</span>
                    <span class="student-avatar s2">👩‍💼</span>
                    <span class="student-avatar s3">👨‍💻</span>
                  </div>
                  <div class="shared-laptop">
                    <span class="brand-m-logo">M</span>
                  </div>
                </div>
              </div>

              <!-- Floating Bottom Badge -->
              <div class="skills-floating-badge">
                <span class="badge-check-icon">✔</span>
                <div class="badge-text-group">
                  <strong>100% Practical</strong>
                  <span>Hands-on Training</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Choose The Right Program For You (Course Packages) -->
    <section class="section-padding" id="packages">
      <div class="container">
        <div class="text-center">
          <div class="section-tag-red">OUR COURSE PACKAGES</div>
          <h2 class="section-title-lg">Choose The Right Program For You</h2>
        </div>

        <div class="pricing-cards-grid">
          <!-- Card 1: Essential Marketer -->
          <div class="pricing-card">
            <div class="pricing-header">
              <div class="pricing-icon-box">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
              </div>
              <div class="pricing-title-group">
                <h3 class="package-name">Essential Marketer</h3>
                <span class="package-tag">(For Beginners)</span>
              </div>
            </div>

            <p class="package-subtitle">
              Build strong fundamentals & start your digital marketing journey.
            </p>

            <ul class="package-features">
              <li><span class="check">✔</span> Digital Marketing Fundamentals</li>
              <li><span class="check">✔</span> Social Media Marketing</li>
              <li><span class="check">✔</span> Meta Ads + Google Ads Basics</li>
              <li><span class="check">✔</span> Content Strategy & Branding</li>
              <li><span class="check">✔</span> Analytics & Reporting</li>
              <li><span class="check">✔</span> Live Projects</li>
              <li><span class="check">✔</span> Certificate of Completion</li>
            </ul>

            <div class="pricing-footer">
              <div class="price-val">
                ₹60,000 <span class="gst-label">+ GST</span>
              </div>
              <button class="btn btn-primary btn-block open-modal-btn">
                Enroll Now
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </button>
            </div>
          </div>

          <!-- Card 2: Advanced Marketer (MOST POPULAR) -->
          <div class="pricing-card featured-package">
            <div class="most-popular-ribbon">MOST POPULAR</div>
            <div class="pricing-header">
              <div class="pricing-icon-box dark-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M2 4l3 12h14l3-12-6 7-4-7-4 7-6-7zm3 16h14"/></svg>
              </div>
              <div class="pricing-title-group">
                <h3 class="package-name">Advanced Marketer</h3>
                <span class="package-tag">(Complete Mastery)</span>
              </div>
            </div>

            <p class="package-subtitle">
              Master advanced strategies & scale brands like a pro.
            </p>

            <ul class="package-features">
              <li><span class="check">✔</span> Everything in Essential</li>
              <li><span class="check">✔</span> Advanced Performance Marketing</li>
              <li><span class="check">✔</span> Complete SEO + Web Analytics</li>
              <li><span class="check">✔</span> E-commerce Marketing</li>
              <li><span class="check">✔</span> Email & Automation</li>
              <li><span class="check">✔</span> Brand Building & Strategy</li>
              <li><span class="check">✔</span> Personal Mentorship</li>
              <li><span class="check">✔</span> Live Projects + Case Studies</li>
              <li><span class="check">✔</span> Certificate of Completion</li>
            </ul>

            <div class="pricing-footer">
              <div class="price-val">
                ₹1,50,000 <span class="gst-label">+ GST</span>
              </div>
              <button class="btn btn-primary btn-block open-modal-btn">
                Enroll Now
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Brands We Work With / E-commerce Brands We Grow Section -->
    <section class="section-padding bg-light-gray" id="brandsWeGrow">
      <div class="container">
        <div class="text-center">
          <div class="section-tag-red">BRANDS WE WORK WITH</div>
          <h2 class="section-title-lg">E-commerce Brands We Grow</h2>
        </div>

        <div class="brand-carousel-wrapper">
          <button class="carousel-nav-btn prev" id="prevBrandBtn" aria-label="Previous Brands">‹</button>
          
          <div class="brand-cards-track" id="brandCardsTrack">
            <!-- Brand 1: Mamaearth -->
            <div class="brand-card">
              <div class="brand-logo-title mamaearth font-mama">mamaearth</div>
              <span class="brand-category">Skincare</span>
              <div class="brand-metric-badge green">
                <span class="arrow-up">↑</span> 3.6X <span class="metric-lbl">ROAS Increase</span>
              </div>
            </div>

            <!-- Brand 2: Plum -->
            <div class="brand-card">
              <div class="brand-logo-title plum font-plum">plum</div>
              <span class="brand-category">Beauty</span>
              <div class="brand-metric-badge green">
                <span class="arrow-up">↑</span> 2.8X <span class="metric-lbl">Revenue Growth</span>
              </div>
            </div>

            <!-- Brand 3: boAt -->
            <div class="brand-card">
              <div class="brand-logo-title boat font-boat">boAt</div>
              <span class="brand-category">Electronics</span>
              <div class="brand-metric-badge green">
                <span class="arrow-up">↑</span> 4.2X <span class="metric-lbl">Sales Growth</span>
              </div>
            </div>

            <!-- Brand 4: The Beard Story -->
            <div class="brand-card">
              <div class="brand-logo-title beard font-beard">THE BEARD STORY</div>
              <span class="brand-category">Grooming</span>
              <div class="brand-metric-badge green">
                <span class="arrow-up">↑</span> 5.1X <span class="metric-lbl">ROAS Increase</span>
              </div>
            </div>

            <!-- Brand 5: Sirona -->
            <div class="brand-card">
              <div class="brand-logo-title sirona font-sirona">SIRONA</div>
              <span class="brand-category">Wellness</span>
              <div class="brand-metric-badge green">
                <span class="arrow-up">↑</span> 3.3X <span class="metric-lbl">Revenue Growth</span>
              </div>
            </div>

            <!-- Brand 6: Boldfit -->
            <div class="brand-card">
              <div class="brand-logo-title boldfit font-boldfit">boldfit</div>
              <span class="brand-category">Fitness</span>
              <div class="brand-metric-badge green">
                <span class="arrow-up">↑</span> 3.9X <span class="metric-lbl">Sales Growth</span>
              </div>
            </div>
          </div>

          <button class="carousel-nav-btn next" id="nextBrandBtn" aria-label="Next Brands">›</button>
        </div>
      </div>
    </section>

    <!-- Testimonials & Student Brands Dual Showcase Section -->
    <section class="section-padding" id="testimonialsSection">
      <div class="container">
        <div class="dual-showcase-grid">
          <!-- Left Column: What Our Students Say -->
          <div class="student-reviews-col">
            <div class="section-tag-red">WHAT OUR STUDENTS SAY</div>
            <h2 class="section-title-lg">Real People. Real Results.</h2>

            <div class="reviews-slider-container">
              <!-- Review Card 1 (Active) -->
              <div class="review-card active" data-review="0">
                <div class="quote-mark">“</div>
                <p class="review-text">
                  The course completely changed my career. I started from zero and now run ads for my own brand and multiple clients.
                </p>
                <div class="reviewer-info">
                  <div class="reviewer-avatar">👩‍💼</div>
                  <div class="reviewer-meta">
                    <strong class="reviewer-name">Ritika Sharma</strong>
                    <span class="reviewer-role">Business Owner</span>
                    <div class="reviewer-stars">⭐⭐⭐⭐⭐</div>
                  </div>
                </div>
              </div>

              <!-- Review Card 2 -->
              <div class="review-card" data-review="1">
                <div class="quote-mark">“</div>
                <p class="review-text">
                  The practical training and live projects helped me land my first job in a top digital marketing agency.
                </p>
                <div class="reviewer-info">
                  <div class="reviewer-avatar">👨‍💼</div>
                  <div class="reviewer-meta">
                    <strong class="reviewer-name">Aditya Verma</strong>
                    <span class="reviewer-role">Digital Marketing Executive</span>
                    <div class="reviewer-stars">⭐⭐⭐⭐⭐</div>
                  </div>
                </div>
              </div>

              <!-- Review Card 3 -->
              <div class="review-card" data-review="2">
                <div class="quote-mark">“</div>
                <p class="review-text">
                  I launched my own skincare brand after this course. Thanks to My Brand Makers for the right guidance!
                </p>
                <div class="reviewer-info">
                  <div class="reviewer-avatar">👩‍💻</div>
                  <div class="reviewer-meta">
                    <strong class="reviewer-name">Neha Gupta</strong>
                    <span class="reviewer-role">Founder, Glowry</span>
                    <div class="reviewer-stars">⭐⭐⭐⭐⭐</div>
                  </div>
                </div>
              </div>

              <!-- Carousel Dots Indicator -->
              <div class="review-dots">
                <span class="dot active" data-slide="0"></span>
                <span class="dot" data-slide="1"></span>
                <span class="dot" data-slide="2"></span>
              </div>
            </div>
          </div>

          <!-- Right Column: Our Students. Their Brands. -->
          <div class="student-brands-col">
            <div class="section-tag-red">OUR STUDENTS. THEIR BRANDS.</div>
            <h2 class="section-title-lg">They Learned. They Built.</h2>

            <div class="student-brands-grid">
              <!-- Student Brand 1 -->
              <div class="student-brand-card">
                <div class="brand-product-mockup skincare-mock">
                  <div class="product-bottle">🧴</div>
                  <span class="brand-name-tag">Glowry</span>
                </div>
                <div class="student-brand-info">
                  <strong class="brand-title">Glowry</strong>
                  <span class="brand-sub">Skincare Brand</span>
                </div>
              </div>

              <!-- Student Brand 2 -->
              <div class="student-brand-card">
                <div class="brand-product-mockup nutrition-mock">
                  <div class="product-bottle">🫙</div>
                  <span class="brand-name-tag">FitFuel</span>
                </div>
                <div class="student-brand-info">
                  <strong class="brand-title">FitFuel</strong>
                  <span class="brand-sub">Nutrition Brand</span>
                </div>
              </div>

              <!-- Student Brand 3 -->
              <div class="student-brand-card">
                <div class="brand-product-mockup fashion-mock">
                  <div class="product-bottle">📦</div>
                  <span class="brand-name-tag">Urban Drip</span>
                </div>
                <div class="student-brand-info">
                  <strong class="brand-title">Urban Drip</strong>
                  <span class="brand-sub">Fashion Brand</span>
                </div>
              </div>

              <!-- Student Brand 4 -->
              <div class="student-brand-card">
                <div class="brand-product-mockup pet-mock">
                  <div class="product-bottle">🧴</div>
                  <span class="brand-name-tag">Pawfect</span>
                </div>
                <div class="student-brand-info">
                  <strong class="brand-title">Pawfect</strong>
                  <span class="brand-sub">Pet Care Brand</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Why Learn With My Brand Makers? Section -->
    <section class="section-padding bg-light-gray" id="whyLearnUs">
      <div class="container">
        <div class="text-center section-header-centered" style="margin-bottom: 36px;">
          <div class="section-tag-red">WHY LEARN WITH US</div>
          <h2 class="section-title">Why Learn With My Brand Makers?</h2>
        </div>

        <div class="why-us-grid">
          <!-- Item 1 -->
          <div class="why-us-card">
            <div class="why-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <h4 class="why-card-title">Industry Expert Mentors</h4>
          </div>

          <!-- Item 2 -->
          <div class="why-us-card">
            <div class="why-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </div>
            <h4 class="why-card-title">Live Projects & Real Case Studies</h4>
          </div>

          <!-- Item 3 -->
          <div class="why-us-card">
            <div class="why-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
            </div>
            <h4 class="why-card-title">Tools & Resources Worth Lakhs</h4>
          </div>

          <!-- Item 4 -->
          <div class="why-us-card">
            <div class="why-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </div>
            <h4 class="why-card-title">Lifetime Access to Materials</h4>
          </div>

          <!-- Item 5 -->
          <div class="why-us-card">
            <div class="why-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
            </div>
            <h4 class="why-card-title">Career Guidance & Support</h4>
          </div>

          <!-- Item 6 -->
          <div class="why-us-card">
            <div class="why-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
            </div>
            <h4 class="why-card-title">Build Your Own Brand During Course</h4>
          </div>
        </div>
      </div>
    </section>

    <!-- Frequently Asked Questions & CTA Consultation Card -->
    <section class="section-padding" id="faqSection">
      <div class="container">
        <div class="faq-cta-grid">
          <!-- Left Column: FAQ Accordion -->
          <div class="faq-left-col">
            <div class="section-tag-red">FREQUENTLY ASKED QUESTIONS</div>
            <h2 class="section-title" style="margin-bottom: 24px;">Got Questions? We've Got Answers.</h2>

            <div class="faq-accordion">
              <!-- Item 1 -->
              <div class="faq-item active">
                <button class="faq-question">
                  <span>Do I need any prior experience?</span>
                  <span class="faq-toggle-icon">+</span>
                </button>
                <div class="faq-answer">
                  <p>No prior experience is required! Our course starts with core fundamentals and progressively takes you to advanced performance marketing strategies, hands-on live ad campaigns, and brand-building techniques.</p>
                </div>
              </div>

              <!-- Item 2 -->
              <div class="faq-item">
                <button class="faq-question">
                  <span>Will I get a certificate?</span>
                  <span class="faq-toggle-icon">+</span>
                </button>
                <div class="faq-answer">
                  <p>Yes! You will receive an industry-recognized Certificate of Completion from My Brand Makers upon successfully completing the course modules and practical case studies.</p>
                </div>
              </div>

              <!-- Item 3 -->
              <div class="faq-item">
                <button class="faq-question">
                  <span>Is this course available online or offline?</span>
                  <span class="faq-toggle-icon">+</span>
                </button>
                <div class="faq-answer">
                  <p>We offer both interactive online live sessions with recordings and classroom offline training options with direct 1-on-1 mentorship.</p>
                </div>
              </div>

              <!-- Item 4 -->
              <div class="faq-item">
                <button class="faq-question">
                  <span>Will you help with job placement?</span>
                  <span class="faq-toggle-icon">+</span>
                </button>
                <div class="faq-answer">
                  <p>Yes! Top performers in the Advanced Marketer program receive complete placement support, resume optimization, mock interview prep, and direct hiring referrals to our partner D2C brands and agencies.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Column: CTA Consultation Card -->
          <div class="cta-card-col">
            <div class="cta-consultation-card">
              <div class="cta-card-content">
                <h3 class="cta-card-title">Ready to Start Your Journey in Digital Marketing?</h3>
                <p class="cta-card-sub">
                  Take the first step towards a successful career or powerful business growth.
                </p>
                <button class="btn btn-primary btn-lg open-modal-btn">
                  Book a Free Consultation
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
              </div>

              <!-- Target Dartboard Illustration Graphic -->
              <div class="cta-target-visual">
                <div class="dartboard">
                  <div class="ring outer-ring"></div>
                  <div class="ring middle-ring"></div>
                  <div class="ring inner-ring"></div>
                  <div class="bullseye"></div>
                  <div class="dart-arrow">🎯</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
