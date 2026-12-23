<?php
// Hidden as requested — redirect direct access to homepage
header('Location: ./index.php', true, 302);
exit;

$page = 'realestate';
$title = 'Real Estate Marketing | My Brand Makers';
$description = 'High-quality real estate leads with targeted digital marketing strategies for builders and developers.';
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
    <section class="realestate-hero-section">
      <div class="container">
        <div class="realestate-hero-grid">
          
          <!-- Hero Left Column -->
          <div class="realestate-hero-content">
            <div class="pill-badge-red-outline">
              <span class="pill-badge-text">OUR SERVICE</span>
            </div>

            <h1 class="realestate-hero-title">
              Real Estate Leads<br>
              That Convert.<br>
              <span class="highlight-red">Projects That Sell.</span>
            </h1>

            <p class="hero-description">
              We help real estate developers, builders & property consultants generate high-quality, exclusive & sales-ready leads that bring more site visits and more bookings.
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

            <!-- 4 Value Props Row -->
            <div class="re-value-props">
              <div class="revp-item">
                <div class="revp-icon">🛡️</div>
                <div class="revp-text">
                  <strong class="revp-title">Exclusive Leads</strong>
                  <span class="revp-sub">No reselling, 100% exclusive</span>
                </div>
              </div>

              <div class="revp-item">
                <div class="revp-icon">🎯</div>
                <div class="revp-text">
                  <strong class="revp-title">High Intent</strong>
                  <span class="revp-sub">Budgeted buyers only</span>
                </div>
              </div>

              <div class="revp-item">
                <div class="revp-icon">💰</div>
                <div class="revp-text">
                  <strong class="revp-title">Cost Effective</strong>
                  <span class="revp-sub">Lower CPL, Higher ROI</span>
                </div>
              </div>

              <div class="revp-item">
                <div class="revp-icon">📈</div>
                <div class="revp-text">
                  <strong class="revp-title">Sales Driven</strong>
                  <span class="revp-sub">More site visits, More conversions</span>
                </div>
              </div>
            </div>

          </div>

          <!-- Hero Right Visual (Building Photo + Embedded Lead Form) -->
          <div class="realestate-hero-visual">
            <div class="realestate-hero-composite">
              
              <!-- Background Architectural Photo Card -->
              <div class="re-building-img-card">
                <img src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&q=80&w=1000" alt="Luxury Real Estate Apartment Project" class="re-building-img">
                <div class="re-building-overlay"></div>
              </div>

              <!-- Floating Lead Capture Form Card -->
              <div class="re-hero-form-card">
                <h3 class="re-form-title">Get High Quality Real Estate Leads</h3>
                <p class="re-form-sub">Fill the form below and our team will get back to you.</p>

                <form class="re-inline-form" id="reHeroLeadForm">
                  <input type="hidden" name="formType" value="Real Estate Hero Form">
                  <div class="form-group-sm">
                    <input type="text" name="fullName" class="form-control-sm" placeholder="Full Name" required>
                  </div>
                  <div class="form-group-sm">
                    <input type="email" name="workEmail" class="form-control-sm" placeholder="Email Address" required>
                  </div>
                  <div class="form-group-sm">
                    <input type="tel" name="phoneNumber" class="form-control-sm" placeholder="Phone Number" required>
                  </div>
                  <div class="form-group-sm">
                    <input type="text" name="requirement" class="form-control-sm" placeholder="Your Requirement (e.g. 2/3 BHK, Plots)" required>
                  </div>
                  <div class="form-group-sm">
                    <select name="city" class="form-control-sm" required>
                      <option value="" disabled selected>Select City</option>
                      <option value="Gurugram / NCR">Gurugram / NCR</option>
                      <option value="Mumbai / MMR">Mumbai / MMR</option>
                      <option value="Bengaluru">Bengaluru</option>
                      <option value="Hyderabad">Hyderabad</option>
                      <option value="Pune">Pune</option>
                      <option value="Other City">Other City</option>
                    </select>
                  </div>
                  <button type="submit" class="btn btn-primary btn-block btn-sm-hero">
                    Get Free Leads Strategy
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                  </button>
                </form>
              </div>

              <!-- Bottom Floating White Card: 1000+ Qualified Leads -->
              <div class="re-hero-floating-stat">
                <div class="re-stat-icon-badge">👥</div>
                <div class="re-stat-info">
                  <strong class="re-stat-num">1000+</strong>
                  <span class="re-stat-label">Qualified Leads Generated Every Month</span>
                </div>
              </div>

            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Metrics Stats Banner Bar -->
    <section class="realestate-metrics-bar-section">
      <div class="container">
        
        <div class="realestate-metrics-banner">
          <div class="rem-stat-item">
            <span class="rem-icon">🏢</span>
            <div class="rem-info">
              <span class="rem-val">500+</span>
              <span class="rem-lbl">Projects Served</span>
            </div>
          </div>

          <div class="rem-divider"></div>

          <div class="rem-stat-item">
            <span class="rem-icon">👥</span>
            <div class="rem-info">
              <span class="rem-val">2.5M+</span>
              <span class="rem-lbl">Leads Generated</span>
            </div>
          </div>

          <div class="rem-divider"></div>

          <div class="rem-stat-item">
            <span class="rem-icon">🏷️</span>
            <div class="rem-info">
              <span class="rem-val">₹35-150</span>
              <span class="rem-lbl">Average Cost Per Lead</span>
            </div>
          </div>

          <div class="rem-divider"></div>

          <div class="rem-stat-item">
            <span class="rem-icon">🎯</span>
            <div class="rem-info">
              <span class="rem-val">25%+</span>
              <span class="rem-lbl">Lead to Site Visit Rate</span>
            </div>
          </div>

          <div class="rem-divider"></div>

          <div class="rem-stat-item">
            <span class="rem-icon">📈</span>
            <div class="rem-info">
              <span class="rem-val">10%+</span>
              <span class="rem-lbl">Lead to Booking Rate</span>
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- Services Grid Section -->
    <section class="realestate-services-section" id="reServices">
      <div class="container">
        
        <div class="section-header-center">
          <span class="section-sub-badge">WHAT WE OFFER</span>
          <h2 class="section-title">End-to-End Real Estate Lead Generation Solutions</h2>
        </div>

        <div class="re-services-grid">

          <!-- Card 1 -->
          <div class="re-service-card">
            <div class="re-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
                <path d="M15.54 8.46a5 5 0 1 0 0 7.07"></path>
              </svg>
            </div>
            <h3 class="re-service-title">Lead Generation Campaigns</h3>
            <p class="re-service-desc">
              Targeted ads on Meta, Google, YouTube & other platforms to generate high quality enquiries.
            </p>
            <ul class="re-service-list">
              <li><span class="check-icon">✓</span> Meta Ads (Facebook & Instagram)</li>
              <li><span class="check-icon">✓</span> Google Search & Display Ads</li>
              <li><span class="check-icon">✓</span> YouTube Video Ads</li>
              <li><span class="check-icon">✓</span> Retargeting & Remarketing</li>
            </ul>
          </div>

          <!-- Card 2 -->
          <div class="re-service-card">
            <div class="re-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                <line x1="8" y1="21" x2="16" y2="21"></line>
                <line x1="12" y1="17" x2="12" y2="21"></line>
              </svg>
            </div>
            <h3 class="re-service-title">Landing Pages That Convert</h3>
            <p class="re-service-desc">
              High-converting landing pages designed to capture leads and boost conversions.
            </p>
            <ul class="re-service-list">
              <li><span class="check-icon">✓</span> Project Based Landing Pages</li>
              <li><span class="check-icon">✓</span> Lead Forms & WhatsApp Integration</li>
              <li><span class="check-icon">✓</span> Location Based Targeting</li>
              <li><span class="check-icon">✓</span> Mobile Optimized</li>
            </ul>
          </div>

          <!-- Card 3 -->
          <div class="re-service-card">
            <div class="re-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
              </svg>
            </div>
            <h3 class="re-service-title">Lead Nurturing & Automation</h3>
            <p class="re-service-desc">
              Follow-up systems that nurture leads and turn interest into sales.
            </p>
            <ul class="re-service-list">
              <li><span class="check-icon">✓</span> WhatsApp Automation</li>
              <li><span class="check-icon">✓</span> Email Follow-ups</li>
              <li><span class="check-icon">✓</span> CRM Integration</li>
              <li><span class="check-icon">✓</span> Lead Scoring & Segmentation</li>
            </ul>
          </div>

          <!-- Card 4 -->
          <div class="re-service-card">
            <div class="re-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <circle cx="12" cy="12" r="6"></circle>
                <circle cx="12" cy="12" r="2"></circle>
              </svg>
            </div>
            <h3 class="re-service-title">Project Positioning & Strategy</h3>
            <p class="re-service-desc">
              We create the right positioning and strategies to attract the right buyers.
            </p>
            <ul class="re-service-list">
              <li><span class="check-icon">✓</span> Audience Research</li>
              <li><span class="check-icon">✓</span> USP & Offer Strategy</li>
              <li><span class="check-icon">✓</span> Competitor Analysis</li>
              <li><span class="check-icon">✓</span> Go-to-Market Strategy</li>
            </ul>
          </div>

          <!-- Card 5 -->
          <div class="re-service-card">
            <div class="re-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
              </svg>
            </div>
            <h3 class="re-service-title">CRM & Lead Management</h3>
            <p class="re-service-desc">
              Manage, track & assign leads effectively to improve response and conversions.
            </p>
            <ul class="re-service-list">
              <li><span class="check-icon">✓</span> CRM Setup & Integration</li>
              <li><span class="check-icon">✓</span> Lead Distribution</li>
              <li><span class="check-icon">✓</span> Activity Tracking</li>
              <li><span class="check-icon">✓</span> Performance Reporting</li>
            </ul>
          </div>

          <!-- Card 6 -->
          <div class="re-service-card">
            <div class="re-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="20" x2="18" y2="10"></line>
                <line x1="12" y1="20" x2="12" y2="4"></line>
                <line x1="6" y1="20" x2="6" y2="14"></line>
              </svg>
            </div>
            <h3 class="re-service-title">Analytics & Reporting</h3>
            <p class="re-service-desc">
              Data-driven insights to optimize campaigns and reduce CPL.
            </p>
            <ul class="re-service-list">
              <li><span class="check-icon">✓</span> Daily Lead Reports</li>
              <li><span class="check-icon">✓</span> Campaign Performance Tracking</li>
              <li><span class="check-icon">✓</span> Cost Per Lead Optimization</li>
              <li><span class="check-icon">✓</span> ROI & Sales Tracking</li>
            </ul>
          </div>

        </div>

      </div>
    </section>

    <!-- Our Process Section -->
    <section class="realestate-process-section">
      <div class="container">
        
        <div class="dark-process-card">
          <div class="dark-process-header">
            <span class="red-pill-tag">OUR LEAD GENERATION PROCESS</span>
            <h2 class="dark-process-title">A Proven 6-Step Process That Delivers Results</h2>
          </div>

          <div class="web-process-steps-grid">
            
            <!-- Step 01 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <circle cx="11" cy="11" r="8"></circle>
                  <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
              </div>
              <h4 class="step-node-title">01. Research</h4>
              <p class="step-node-desc">We research your project, location, audience & competitors.</p>
            </div>

            <!-- Step 02 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                  <polyline points="14 2 14 8 20 8"></polyline>
                </svg>
              </div>
              <h4 class="step-node-title">02. Plan</h4>
              <p class="step-node-desc">We create a customized strategy & ad plan.</p>
            </div>

            <!-- Step 03 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                  <line x1="8" y1="21" x2="16" y2="21"></line>
                </svg>
              </div>
              <h4 class="step-node-title">03. Create</h4>
              <p class="step-node-desc">We design high-converting ads & landing pages.</p>
            </div>

            <!-- Step 04 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <polygon points="5 3 19 12 5 21 5 3"></polygon>
                </svg>
              </div>
              <h4 class="step-node-title">04. Launch</h4>
              <p class="step-node-desc">We launch campaigns on the right platforms.</p>
            </div>

            <!-- Step 05 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                  <polyline points="17 6 23 6 23 12"></polyline>
                </svg>
              </div>
              <h4 class="step-node-title">05. Optimize</h4>
              <p class="step-node-desc">We optimize for high-quality leads at low CPL.</p>
            </div>

            <!-- Step 06 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path>
                  <path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"></path>
                </svg>
              </div>
              <h4 class="step-node-title">06. Convert</h4>
              <p class="step-node-desc">We nurture leads and drive site-visits & bookings.</p>
            </div>

          </div>

        </div>

      </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="realestate-why-us-section">
      <div class="container">
        
        <div class="re-why-grid">
          
          <!-- Left Column -->
          <div class="re-why-intro">
            <span class="section-sub-badge">WHY CHOOSE US?</span>
            <h2 class="re-why-title">
              More Quality Leads.<br>
              More Sales. More Growth.
            </h2>
            <p class="re-why-sub">
              We focus on delivering real, verified & sales ready leads that help your sales team close more deals, faster.
            </p>

            <ul class="re-why-bullets">
              <li><span class="check-icon">✓</span> 100% Exclusive Leads</li>
              <li><span class="check-icon">✓</span> Low Cost Per Lead</li>
              <li><span class="check-icon">✓</span> Real-Time Lead Delivery</li>
              <li><span class="check-icon">✓</span> Guaranteed Follow-up Support</li>
              <li><span class="check-icon">✓</span> ROI-Focused Campaigns</li>
            </ul>
          </div>

          <!-- Right Column (3 Project Type Cards) -->
          <div class="re-project-types-grid">
            
            <!-- Project Card 1: Residential -->
            <div class="project-type-card">
              <div class="project-img-wrapper">
                <img src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&q=80&w=600" alt="Residential Real Estate Projects" class="project-img">
              </div>
              <div class="project-card-content">
                <h4 class="project-card-title">Residential Projects</h4>
                <p class="project-card-sub">Apartments, Villas, Plots, Townships & more.</p>
                <p class="project-card-desc">We generate genuine buyer leads for all types of residential projects.</p>
              </div>
            </div>

            <!-- Project Card 2: Commercial -->
            <div class="project-type-card">
              <div class="project-img-wrapper">
                <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&q=80&w=600" alt="Commercial Real Estate Projects" class="project-img">
              </div>
              <div class="project-card-content">
                <h4 class="project-card-title">Commercial Projects</h4>
                <p class="project-card-sub">Offices, Retail Spaces, Showrooms & more.</p>
                <p class="project-card-desc">We target investors & business buyers with high intent.</p>
              </div>
            </div>

            <!-- Project Card 3: Location Targeting -->
            <div class="project-type-card">
              <div class="project-img-wrapper">
                <img src="https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?auto=format&fit=crop&q=80&w=600" alt="GPS Micro Location Targeting" class="project-img">
              </div>
              <div class="project-card-content">
                <h4 class="project-card-title">Location Targeting</h4>
                <p class="project-card-sub">We run hyper-local campaigns to target the right audience in the right locations.</p>
                <p class="project-card-desc">City, micro-market, pin-code or radius targeting.</p>
              </div>
            </div>

          </div>

        </div>

      </div>
    </section>

    <!-- Key Highlights Banner Bar -->
    <section class="realestate-highlights-bar-section">
      <div class="container">
        
        <div class="re-highlights-banner">
          
          <div class="re-hl-item">
            <span class="re-hl-icon">🏷️</span>
            <div class="re-hl-text">
              <strong class="re-hl-val">₹35-150</strong>
              <span class="re-hl-lbl">Average Cost Per Lead</span>
            </div>
          </div>

          <div class="re-hl-item">
            <span class="re-hl-icon">📈</span>
            <div class="re-hl-text">
              <strong class="re-hl-val">25-40%</strong>
              <span class="re-hl-lbl">Lead to Site Visit Rate</span>
            </div>
          </div>

          <div class="re-hl-item">
            <span class="re-hl-icon">🎯</span>
            <div class="re-hl-text">
              <strong class="re-hl-val">7-15%</strong>
              <span class="re-hl-lbl">Lead to Booking Rate</span>
            </div>
          </div>

          <div class="re-hl-item">
            <span class="re-hl-icon">⏱️</span>
            <div class="re-hl-text">
              <strong class="re-hl-val">48 Hrs</strong>
              <span class="re-hl-lbl">Average Lead Delivery</span>
            </div>
          </div>

          <div class="re-hl-item">
            <span class="re-hl-icon">🛡️</span>
            <div class="re-hl-text">
              <strong class="re-hl-val">100%</strong>
              <span class="re-hl-lbl">Exclusive & Verified Leads</span>
            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- Testimonials Section -->
    <section class="realestate-testimonials-section">
      <div class="container">
        
        <div class="section-header-center">
          <span class="section-sub-badge">WHAT OUR CLIENTS SAY</span>
          <h2 class="section-title">Trusted By Top Developers & Consultants</h2>
        </div>

        <div class="re-testimonials-slider-wrapper">
          <div class="re-testimonials-grid">
            
            <!-- Card 1 -->
            <div class="re-testimonial-card">
              <div class="quote-mark">“</div>
              <p class="quote-text">
                My Brand Makers has been a game changer for our project. The quality of leads and follow-up support is exceptional. Our site visits increased by 300%.
              </p>
              <div class="author-info-row">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=150" alt="Rahul Mehta" class="author-avatar">
                <div class="author-meta">
                  <h4 class="author-name">Rahul Mehta</h4>
                  <p class="author-role">Sales Head, UrbanBuild Developers</p>
                </div>
              </div>
            </div>

            <!-- Card 2 -->
            <div class="re-testimonial-card">
              <div class="quote-mark">“</div>
              <p class="quote-text">
                The team understands real estate marketing extremely well. Low CPL, high conversions and great ROI. Highly recommended!
              </p>
              <div class="author-info-row">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=150" alt="Sneha Kapoor" class="author-avatar">
                <div class="author-meta">
                  <h4 class="author-name">Sneha Kapoor</h4>
                  <p class="author-role">Marketing Head, GreenVista Realty</p>
                </div>
              </div>
            </div>

            <!-- Card 3 -->
            <div class="re-testimonial-card">
              <div class="quote-mark">“</div>
              <p class="quote-text">
                We got consistent high-quality leads every day. Their strategies and reporting are top-notch.
              </p>
              <div class="author-info-row">
                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=150" alt="Vikash Sharma" class="author-avatar">
                <div class="author-meta">
                  <h4 class="author-name">Vikash Sharma</h4>
                  <p class="author-role">Director, HomeSpace Consultants</p>
                </div>
              </div>
            </div>

          </div>

          <button class="slider-nav-prev" aria-label="Previous Testimonial">‹</button>
          <button class="slider-nav-next" aria-label="Next Testimonial">›</button>
        </div>

      </div>
    </section>

    <!-- Bottom CTA Banner Section (Solid Red) -->
    <section class="realestate-cta-section">
      <div class="container">
        
        <div class="red-cta-banner">
          <div class="red-cta-left">
            <div class="cta-white-rocket-badge">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path>
                <path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"></path>
              </svg>
            </div>
            <div class="cta-text-content">
              <h2 class="cta-banner-title text-white">Ready to Generate High Quality Real Estate Leads?</h2>
              <p class="cta-banner-sub text-white-opacity">Book a free strategy call with our experts and get a customized plan for your project.</p>
            </div>
          </div>

          <div class="red-cta-actions-dual">
            <button class="btn btn-light open-modal-btn btn-lg">
              Book a Free Consultation
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
            <a href="./work.php" class="btn btn-outline-white btn-lg">
              View Our Work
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
