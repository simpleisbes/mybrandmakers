<?php
$page = 'webdesign';
$title = 'Website Design & Development | My Brand Makers';
$description = 'Professional website design and development services for brands that want to make a lasting impression.';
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
  <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>

<?php require_once __DIR__ . '/includes/header.php'; ?>

  <!-- Main Content -->
  <main>

    <!-- Hero Section -->
    <section class="webdesign-hero-section">
      <div class="container">
        <div class="webdesign-hero-grid">
          
          <!-- Hero Left Column -->
          <div class="webdesign-hero-content">
            <div class="pill-badge-red-outline">
              <span class="pill-badge-text">OUR SERVICE</span>
            </div>

            <h1 class="webdesign-hero-title">
              Website Designing<br>
              That Looks Stunning.<br>
              <span class="highlight-red">Performs</span> Exceptionally.
            </h1>

            <p class="hero-description">
              We design modern, responsive and high-converting websites that create powerful first impressions and deliver measurable results.
            </p>

            <div class="hero-cta-group">
              <button class="btn btn-primary open-modal-btn btn-lg">
                Book a Free Consultation
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </button>
              <a href="./work.php" class="btn btn-outline btn-lg">
                View Our Work
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>

            <!-- 4 Icon Stats Row -->
            <div class="webdesign-hero-stats">
              <div class="web-stat-item">
                <div class="web-stat-icon-circle">🖥️</div>
                <div class="web-stat-text">
                  <span class="web-stat-val">100+</span>
                  <span class="web-stat-lbl">Websites Designed</span>
                </div>
              </div>

              <div class="web-stat-item">
                <div class="web-stat-icon-circle">📱</div>
                <div class="web-stat-text">
                  <span class="web-stat-val">Mobile</span>
                  <span class="web-stat-lbl">Responsive Design</span>
                </div>
              </div>

              <div class="web-stat-item">
                <div class="web-stat-icon-circle">🔍</div>
                <div class="web-stat-text">
                  <span class="web-stat-val">SEO</span>
                  <span class="web-stat-lbl">Optimized</span>
                </div>
              </div>

              <div class="web-stat-item">
                <div class="web-stat-icon-circle">📈</div>
                <div class="web-stat-text">
                  <span class="web-stat-val">Conversion</span>
                  <span class="web-stat-lbl">Focused</span>
                </div>
              </div>
            </div>

          </div>

          <!-- Hero Right Column Visual (Devices Mockup Composite) -->
          <div class="webdesign-hero-visual">
            <div class="webdesign-hero-composite">
              
              <!-- Device Cluster Graphic -->
              <div class="devices-mockup-wrapper">
                
                <!-- Main Laptop Frame -->
                <div class="device-laptop">
                  <div class="laptop-screen">
                    <img src="https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&q=80&w=1000" alt="Ashwaveda Luxury Website Design" class="device-img">
                    <div class="laptop-brand-overlay">
                      <span class="brand-overlay-name">ASHWAVEDA</span>
                      <span class="brand-overlay-sub">PURE. POWERFUL. PERFORMANCE.</span>
                    </div>
                  </div>
                  <div class="laptop-base"></div>
                </div>

                <!-- Tablet Frame Floating Right -->
                <div class="device-tablet">
                  <div class="tablet-screen">
                    <img src="./assets/images/draxx.jpeg" alt="Draax Fashion Website Design" class="device-img">
                    <div class="tablet-brand-tag">DRAAX FASHION</div>
                  </div>
                </div>

                <!-- Phone Frame Floating Front -->
                <div class="device-phone">
                  <div class="phone-screen">
                    <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&q=80&w=400" alt="Formula 41 Gold Mobile Website" class="device-img">
                    <div class="phone-brand-tag">FORMULA 41 GOLD</div>
                  </div>
                </div>

              </div>

              <!-- Bottom Floating White Bar: 4 Key Features -->
              <div class="web-features-floating-bar">
                <div class="web-feature-item">
                  <span class="wf-icon">🎨</span>
                  <div class="wf-text">
                    <strong class="wf-title">Modern</strong>
                    <span class="wf-sub">Designs</span>
                  </div>
                </div>
                <div class="web-feature-item">
                  <span class="wf-icon">⏱️</span>
                  <div class="wf-text">
                    <strong class="wf-title">Fast</strong>
                    <span class="wf-sub">Performance</span>
                  </div>
                </div>
                <div class="web-feature-item">
                  <span class="wf-icon">🛡️</span>
                  <div class="wf-text">
                    <strong class="wf-title">Secure</strong>
                    <span class="wf-sub">& Reliable</span>
                  </div>
                </div>
                <div class="web-feature-item">
                  <span class="wf-icon">🚀</span>
                  <div class="wf-text">
                    <strong class="wf-title">Scalable</strong>
                    <span class="wf-sub">Solutions</span>
                  </div>
                </div>
              </div>

            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Package Pricing Bar Section -->
    <section class="webdesign-package-bar-section">
      <div class="container">
        
        <div class="webdesign-package-banner">
          <div class="package-banner-left">
            <div class="package-tag-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
            </div>
            <div class="package-price-info">
              <span class="package-lbl">PACKAGE STARTS FROM</span>
              <div class="package-amount-row">
                <span class="package-amount">₹35,000+</span>
                <span class="package-gst">GST</span>
              </div>
              <p class="package-subtext">Affordable pricing. Premium quality. Maximum impact.</p>
            </div>
          </div>

          <div class="package-banner-right">
            <div class="package-feature-pill">
              <span class="pfp-icon">💰</span>
              <div class="pfp-info">
                <strong>No Hidden Charges</strong>
                <span>Transparent Pricing</span>
              </div>
            </div>

            <div class="package-feature-pill">
              <span class="pfp-icon">🧩</span>
              <div class="pfp-info">
                <strong>Tailored Solutions</strong>
                <span>For Your Business</span>
              </div>
            </div>

            <div class="package-feature-pill">
              <span class="pfp-icon">🛡️</span>
              <div class="pfp-info">
                <strong>100% Satisfaction</strong>
                <span>We Don't Settle</span>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- Services Grid Section -->
    <section class="webdesign-services-section" id="webServices">
      <div class="container">
        
        <div class="section-header-center">
          <span class="section-sub-badge">WHAT WE OFFER</span>
          <h2 class="section-title">End-to-End Website Design Solutions</h2>
        </div>

        <div class="web-services-grid">

          <!-- Card 1 -->
          <div class="web-service-card">
            <div class="web-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                <line x1="8" y1="21" x2="16" y2="21"></line>
                <line x1="12" y1="17" x2="12" y2="21"></line>
              </svg>
            </div>
            <h3 class="web-service-title">Custom Website Design</h3>
            <p class="web-service-desc">
              Unique, user-focused websites that reflect your brand identity and make you stand out.
            </p>
            <ul class="web-service-list">
              <li><span class="check-icon">✓</span> Tailor-made Design</li>
              <li><span class="check-icon">✓</span> Brand-focused Approach</li>
              <li><span class="check-icon">✓</span> Pixel Perfect Layouts</li>
            </ul>
          </div>

          <!-- Card 2 -->
          <div class="web-service-card">
            <div class="web-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                <line x1="12" y1="18" x2="12.01" y2="18"></line>
              </svg>
            </div>
            <h3 class="web-service-title">Responsive Design</h3>
            <p class="web-service-desc">
              Fully responsive websites that look and perform flawlessly on all devices and screen sizes.
            </p>
            <ul class="web-service-list">
              <li><span class="check-icon">✓</span> Mobile First Approach</li>
              <li><span class="check-icon">✓</span> Cross-browser Compatible</li>
              <li><span class="check-icon">✓</span> Seamless User Experience</li>
            </ul>
          </div>

          <!-- Card 3 -->
          <div class="web-service-card">
            <div class="web-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
              </svg>
            </div>
            <h3 class="web-service-title">E-commerce Websites</h3>
            <p class="web-service-desc">
              High-converting e-commerce stores that provide smooth shopping experience and boost sales.
            </p>
            <ul class="web-service-list">
              <li><span class="check-icon">✓</span> Shopify / WooCommerce</li>
              <li><span class="check-icon">✓</span> Product & Category Pages</li>
              <li><span class="check-icon">✓</span> Secure Checkout</li>
            </ul>
          </div>

          <!-- Card 4 -->
          <div class="web-service-card">
            <div class="web-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path>
                <path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"></path>
              </svg>
            </div>
            <h3 class="web-service-title">Landing Page Design</h3>
            <p class="web-service-desc">
              Conversion-focused landing pages designed to boost conversions and maximize ROI.
            </p>
            <ul class="web-service-list">
              <li><span class="check-icon">✓</span> High Converting Layouts</li>
              <li><span class="check-icon">✓</span> Clear CTAs</li>
              <li><span class="check-icon">✓</span> Conversion Rate Focused</li>
            </ul>
          </div>

          <!-- Card 5 -->
          <div class="web-service-card">
            <div class="web-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
              </svg>
            </div>
            <h3 class="web-service-title">SEO Friendly</h3>
            <p class="web-service-desc">
              Every website we design is built with the best SEO practices to help you rank higher.
            </p>
            <ul class="web-service-list">
              <li><span class="check-icon">✓</span> Clean & Optimized Code</li>
              <li><span class="check-icon">✓</span> Fast Loading Speed</li>
              <li><span class="check-icon">✓</span> On-page SEO Setup</li>
            </ul>
          </div>

          <!-- Card 6 -->
          <div class="web-service-card">
            <div class="web-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="3"></circle>
                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
              </svg>
            </div>
            <h3 class="web-service-title">Website Maintenance</h3>
            <p class="web-service-desc">
              We keep your website updated, secure and running smoothly at all times.
            </p>
            <ul class="web-service-list">
              <li><span class="check-icon">✓</span> Regular Updates</li>
              <li><span class="check-icon">✓</span> Security & Backup</li>
              <li><span class="check-icon">✓</span> Performance Optimization</li>
            </ul>
          </div>

        </div>

      </div>
    </section>

    <!-- Our Design Process Section -->
    <section class="webdesign-process-section">
      <div class="container">
        
        <div class="dark-process-card">
          <div class="dark-process-header">
            <span class="red-pill-tag">OUR DESIGN PROCESS</span>
            <h2 class="dark-process-title">A Simple Process. Powerful Results.</h2>
          </div>

          <div class="web-process-steps-grid">
            
            <!-- Step 01 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <circle cx="12" cy="12" r="10"></circle>
                  <line x1="12" y1="8" x2="12" y2="12"></line>
                  <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
              </div>
              <h4 class="step-node-title">01. Discover</h4>
              <p class="step-node-desc">We understand your business, goals and target audience.</p>
            </div>

            <!-- Step 02 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                  <polyline points="14 2 14 8 20 8"></polyline>
                  <line x1="16" y1="13" x2="8" y2="13"></line>
                  <line x1="16" y1="17" x2="8" y2="17"></line>
                </svg>
              </div>
              <h4 class="step-node-title">02. Plan & Strategize</h4>
              <p class="step-node-desc">We plan the structure, user flow and design strategy.</p>
            </div>

            <!-- Step 03 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <path d="M12 19l7-7 3 3-7 7-3-3z"></path>
                  <path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path>
                </svg>
              </div>
              <h4 class="step-node-title">03. Design</h4>
              <p class="step-node-desc">We create stunning UI/UX designs that reflect your brand.</p>
            </div>

            <!-- Step 04 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <polyline points="16 18 22 12 16 6"></polyline>
                  <polyline points="8 6 2 12 8 18"></polyline>
                </svg>
              </div>
              <h4 class="step-node-title">04. Develop</h4>
              <p class="step-node-desc">We build a fast, responsive and SEO-friendly website.</p>
            </div>

            <!-- Step 05 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path>
                  <path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"></path>
                </svg>
              </div>
              <h4 class="step-node-title">05. Test & Launch</h4>
              <p class="step-node-desc">We test everything thoroughly and launch your website.</p>
            </div>

            <!-- Step 06 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                  <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
              </div>
              <h4 class="step-node-title">06. Support</h4>
              <p class="step-node-desc">We provide ongoing support to keep you ahead.</p>
            </div>

          </div>

        </div>

      </div>
    </section>

    <!-- Websites We've Designed Section -->
    <section class="webdesign-showcase-section">
      <div class="container">
        
        <div class="section-header-center">
          <span class="section-sub-badge">WEBSITES WE'VE DESIGNED</span>
        </div>

        <div class="web-showcase-grid">
          
          <!-- Showcase Card 1 -->
          <div class="showcase-card">
            <div class="showcase-img-frame">
              <img src="https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&q=80&w=800" alt="Ashwaveda Website Design" class="showcase-img">
            </div>
            <div class="showcase-info">
              <h4 class="showcase-title">Ashwaveda</h4>
              <span class="showcase-category">Wellness</span>
            </div>
          </div>

          <!-- Showcase Card 2 -->
          <div class="showcase-card">
            <div class="showcase-img-frame">
              <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&q=80&w=800" alt="Draax Fashion Website Design" class="showcase-img">
            </div>
            <div class="showcase-info">
              <h4 class="showcase-title">Draax Fashion</h4>
              <span class="showcase-category">Fashion</span>
            </div>
          </div>

          <!-- Showcase Card 3 -->
          <div class="showcase-card">
            <div class="showcase-img-frame">
              <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&q=80&w=800" alt="Formula 41 Gold Website Design" class="showcase-img">
            </div>
            <div class="showcase-info">
              <h4 class="showcase-title">Formula 41 Gold</h4>
              <span class="showcase-category">Health & Wellness</span>
            </div>
          </div>

          <!-- Showcase Card 4 -->
          <div class="showcase-card">
            <div class="showcase-img-frame">
              <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=800" alt="Splice Ply Website Design" class="showcase-img">
            </div>
            <div class="showcase-info">
              <h4 class="showcase-title">Splice Ply</h4>
              <span class="showcase-category">Home Improvement</span>
            </div>
          </div>

          <!-- Showcase Card 5 -->
          <div class="showcase-card">
            <div class="showcase-img-frame">
              <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&q=80&w=800" alt="Nirvasa Healthcare Website Design" class="showcase-img">
            </div>
            <div class="showcase-info">
              <h4 class="showcase-title">Nirvasa</h4>
              <span class="showcase-category">Healthcare</span>
            </div>
          </div>

          <!-- Showcase Card 6 -->
          <div class="showcase-card">
            <div class="showcase-img-frame">
              <img src="https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&q=80&w=800" alt="Kaamveda Website Design" class="showcase-img">
            </div>
            <div class="showcase-info">
              <h4 class="showcase-title">Kaamveda</h4>
              <span class="showcase-category">Wellness</span>
            </div>
          </div>

        </div>

        <div class="showcase-cta-center">
          <a href="./work.php" class="btn btn-outline btn-lg">
            View More Projects
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>

      </div>
    </section>

    <!-- Testimonials & Package Summary Split Section -->
    <section class="webdesign-testimonials-package-section">
      <div class="container">
        <div class="web-split-grid">
          
          <!-- Left Column: Testimonial Card -->
          <div class="web-testimonial-card-single">
            <div class="quote-mark">“</div>
            <p class="quote-text">
              My Brand Makers designed a website that perfectly represents our brand and has significantly increased our traffic and sales. The team is professional, creative and result-driven. Highly recommended!
            </p>
            <div class="author-info-row">
              <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=150" alt="Rohit Sharma" class="author-avatar">
              <div class="author-meta">
                <h4 class="author-name">Rohit Sharma</h4>
                <p class="author-role">Founder, Formula 41</p>
              </div>
              <div class="slider-arrows-inline">
                <button class="arrow-btn" aria-label="Previous">←</button>
                <button class="arrow-btn" aria-label="Next">→</button>
              </div>
            </div>
          </div>

          <!-- Right Column: Package Pricing Breakdown Box -->
          <div class="web-package-box-card">
            <div class="package-gift-badge">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg>
            </div>
            
            <div class="package-box-header">
              <span class="package-box-sub">PACKAGE STARTS FROM</span>
              <h3 class="package-box-price">₹35,000+ <span class="gst">GST</span></h3>
              <button class="btn btn-outline-red btn-sm open-modal-btn">What's Included?</button>
            </div>

            <ul class="package-included-list">
              <li><span class="check-icon">✓</span> Custom & Responsive Design</li>
              <li><span class="check-icon">✓</span> SEO Friendly Structure</li>
              <li><span class="check-icon">✓</span> Contact / Inquiry Form</li>
              <li><span class="check-icon">✓</span> Basic SEO Setup</li>
              <li><span class="check-icon">✓</span> 1 Month Free Support</li>
            </ul>
          </div>

        </div>
      </div>
    </section>

    <!-- Bottom CTA Banner Section -->
    <section class="webdesign-cta-section">
      <div class="container">
        
        <div class="web-cta-banner">
          <div class="web-cta-left">
            <div class="cta-monitor-badge">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                <line x1="8" y1="21" x2="16" y2="21"></line>
                <line x1="12" y1="17" x2="12" y2="21"></line>
              </svg>
            </div>
            <div class="cta-text-content">
              <h2 class="cta-banner-title">Ready to Build a Website That Drives Results?</h2>
              <p class="cta-banner-sub">Let's create a website that grows your brand and your business.</p>
            </div>
          </div>

          <div class="web-cta-actions">
            <button class="btn btn-primary open-modal-btn btn-lg">
              Book a Free Consultation
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
            <a href="./index.php#services" class="btn btn-light btn-lg">
              Explore All Services
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </div>

      </div>
    </section>

  </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
