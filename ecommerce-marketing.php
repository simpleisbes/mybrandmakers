<?php
$page = 'ecommerce';
$title = 'E-Commerce Marketing Agency | Scale Your Online Store | My Brand Makers';
$description = 'Data-driven e-commerce marketing strategies to scale your online store, boost sales, and maximize ROI.';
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
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&family=Cinzel:wght@600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>

<?php require_once __DIR__ . '/includes/header.php'; ?>

  <!-- Main Content -->
  <main>

    <!-- Hero Section -->
    <section class="ecommerce-hero-section">
      <div class="container">
        <div class="ecommerce-hero-grid">
          
          <!-- Hero Left Column -->
          <div class="ecommerce-hero-content">
            <div class="pill-badge-red-outline">
              <span class="pill-badge-icon">📍</span>
              <span class="pill-badge-text">OUR SERVICES</span>
            </div>

            <h1 class="ecommerce-hero-title">
              E-commerce<br>
              <span class="highlight-red">Marketing</span>
            </h1>

            <p class="hero-tagline">
              Drive Traffic. Boost Sales. Build Iconic Brands.
            </p>

            <p class="hero-description">
              We help e-commerce brands scale profitably with data-driven strategies, high-converting campaigns, and a customer-first approach that turns clicks into loyal customers.
            </p>

            <div class="hero-cta-group">
              <button class="btn btn-primary open-modal-btn btn-lg">
                Book a Free Strategy Call
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </button>
              <a href="./index.php#services" class="btn btn-outline btn-lg">
                Explore All Services
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>

            <!-- 4 Column Stat Bar -->
            <div class="ecom-hero-stats">
              <div class="ecom-stat-box">
                <span class="ecom-stat-num">250+</span>
                <span class="ecom-stat-lbl">E-commerce Brands Served</span>
              </div>
              <div class="ecom-stat-box">
                <span class="ecom-stat-num">₹500Cr+</span>
                <span class="ecom-stat-lbl">Revenue Generated for Our Clients</span>
              </div>
              <div class="ecom-stat-box">
                <span class="ecom-stat-num">3.5X</span>
                <span class="ecom-stat-lbl">Average ROAS Delivered</span>
              </div>
              <div class="ecom-stat-box">
                <span class="ecom-stat-num">98%</span>
                <span class="ecom-stat-lbl">Client Retention Rate</span>
              </div>
            </div>

          </div>

          <!-- Hero Right Column Visual -->
          <div class="ecommerce-hero-visual">
            <div class="ecom-hero-composite">
              
              <!-- Main Hero Image Container -->
              <div class="ecom-main-img-card">
                <img src="./assets/images/ecom.jpeg" alt="E-commerce Store Management & Analytics" class="ecom-hero-img">
                <div class="ecom-img-overlay"></div>
              </div>

              <!-- Top Right Floating Dark Glass Badge -->
              <div class="ecom-glass-badge">
                <p class="ecom-glass-badge-text">
                  We Turn<br>
                  Online Stores<br>
                  Into <span class="highlight-red">Revenue<br>Machines.</span>
                </p>
              </div>

              <!-- Bottom Floating White Card: RESULTS WE DELIVER -->
              <div class="ecom-results-card">
                <span class="ecom-results-tag">RESULTS WE DELIVER</span>
                <div class="ecom-results-grid">
                  <div class="ecom-result-item">
                    <div class="ecom-result-icon">🚀</div>
                    <div class="ecom-result-val">3.5X</div>
                    <div class="ecom-result-lbl">Average ROAS</div>
                  </div>
                  <div class="ecom-result-item">
                    <div class="ecom-result-icon">📈</div>
                    <div class="ecom-result-val">40-70%</div>
                    <div class="ecom-result-lbl">Increase in Sales</div>
                  </div>
                  <div class="ecom-result-item">
                    <div class="ecom-result-icon">🎯</div>
                    <div class="ecom-result-val">60%</div>
                    <div class="ecom-result-lbl">Lower CPA</div>
                  </div>
                  <div class="ecom-result-item">
                    <div class="ecom-result-icon">♾️</div>
                    <div class="ecom-result-val">2X</div>
                    <div class="ecom-result-lbl">Customer Lifetime Value</div>
                  </div>
                </div>
              </div>

            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Services Grid Section -->
    <section class="ecommerce-services-section" id="ecommerceServices">
      <div class="container">
        
        <div class="section-header-center">
          <span class="section-sub-badge">OUR E-COMMERCE MARKETING SERVICES</span>
          <h2 class="section-title">End-to-End Marketing Solutions for Your Online Store</h2>
        </div>

        <div class="ecom-services-grid">

          <!-- Service Card 1 -->
          <div class="ecom-service-card">
            <div class="ecom-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <circle cx="12" cy="12" r="6"></circle>
                <circle cx="12" cy="12" r="2"></circle>
              </svg>
            </div>
            <h3 class="ecom-service-title">Performance Marketing</h3>
            <p class="ecom-service-desc">
              ROI-focused ad campaigns that drive targeted traffic and maximum conversions.
            </p>
            <ul class="ecom-service-list">
              <li><span class="check-icon">✓</span> Meta Ads (Facebook & Instagram)</li>
              <li><span class="check-icon">✓</span> Google Ads (Search, Shopping, Display)</li>
              <li><span class="check-icon">✓</span> Remarketing & Retargeting Campaigns</li>
              <li><span class="check-icon">✓</span> Conversion Rate Optimization</li>
            </ul>
          </div>

          <!-- Service Card 2 -->
          <div class="ecom-service-card">
            <div class="ecom-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 3h20"></path>
                <path d="M21 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3"></path>
                <path d="M7 21h10"></path>
                <path d="M12 16v5"></path>
                <path d="M8 8l3 3 5-5"></path>
              </svg>
            </div>
            <h3 class="ecom-service-title">E-commerce Strategy</h3>
            <p class="ecom-service-desc">
              Custom strategies that align with your business goals and maximize growth.
            </p>
            <ul class="ecom-service-list">
              <li><span class="check-icon">✓</span> Market & Competitor Research</li>
              <li><span class="check-icon">✓</span> Audience & Buyer Persona Mapping</li>
              <li><span class="check-icon">✓</span> Go-to-Market Strategy</li>
              <li><span class="check-icon">✓</span> Growth & Scaling Roadmap</li>
            </ul>
          </div>

          <!-- Service Card 3 -->
          <div class="ecom-service-card">
            <div class="ecom-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
              </svg>
            </div>
            <h3 class="ecom-service-title">Conversion Optimization</h3>
            <p class="ecom-service-desc">
              We optimize your store to convert more visitors into paying customers.
            </p>
            <ul class="ecom-service-list">
              <li><span class="check-icon">✓</span> Landing Page Optimization</li>
              <li><span class="check-icon">✓</span> Website CRO & UX Improvements</li>
              <li><span class="check-icon">✓</span> A/B Testing</li>
              <li><span class="check-icon">✓</span> Checkout Optimization</li>
            </ul>
          </div>

          <!-- Service Card 4 -->
          <div class="ecom-service-card">
            <div class="ecom-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
                <path d="M15.54 8.46a5 5 0 1 0 0 7.07"></path>
                <path d="M18.36 5.64a9 9 0 1 0 0 12.72"></path>
              </svg>
            </div>
            <h3 class="ecom-service-title">Social Media Marketing</h3>
            <p class="ecom-service-desc">
              Build brand awareness, engage your audience, and drive consistent sales.
            </p>
            <ul class="ecom-service-list">
              <li><span class="check-icon">✓</span> Social Media Management</li>
              <li><span class="check-icon">✓</span> Content Creation & Strategy</li>
              <li><span class="check-icon">✓</span> Community Building</li>
              <li><span class="check-icon">✓</span> Influencer Collaborations</li>
            </ul>
          </div>

          <!-- Service Card 5 -->
          <div class="ecom-service-card">
            <div class="ecom-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
              </svg>
            </div>
            <h3 class="ecom-service-title">Email & SMS Marketing</h3>
            <p class="ecom-service-desc">
              Nurture prospects, increase repeat purchases, and maximize customer lifetime value.
            </p>
            <ul class="ecom-service-list">
              <li><span class="check-icon">✓</span> Email Campaigns & Automations</li>
              <li><span class="check-icon">✓</span> SMS Marketing Campaigns</li>
              <li><span class="check-icon">✓</span> Abandoned Cart Recovery</li>
              <li><span class="check-icon">✓</span> Customer Retention Programs</li>
            </ul>
          </div>

          <!-- Service Card 6 -->
          <div class="ecom-service-card">
            <div class="ecom-service-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
              </svg>
            </div>
            <h3 class="ecom-service-title">Marketplace Marketing</h3>
            <p class="ecom-service-desc">
              Scale your brand across top marketplaces with the right strategy.
            </p>
            <ul class="ecom-service-list">
              <li><span class="check-icon">✓</span> Amazon / Flipkart / Meesho / Nykaa</li>
              <li><span class="check-icon">✓</span> Product Listing & Optimization</li>
              <li><span class="check-icon">✓</span> PPC Management</li>
              <li><span class="check-icon">✓</span> Review & Rating Management</li>
            </ul>
          </div>

        </div>

      </div>
    </section>

    <!-- Our Proven Process Section -->
    <section class="ecommerce-process-section">
      <div class="container">
        
        <div class="dark-process-card">
          <div class="dark-process-header">
            <span class="red-pill-tag">OUR PROVEN PROCESS</span>
            <h2 class="dark-process-title">A Strategy-First Approach That Drives Results</h2>
          </div>

          <div class="process-steps-container">
            
            <!-- Step 01 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="11" cy="11" r="8"></circle>
                  <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
              </div>
              <h4 class="step-node-title">01. Discover</h4>
              <p class="step-node-desc">We analyze your brand, audience, and competitors.</p>
            </div>

            <div class="process-arrow-divider">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </div>

            <!-- Step 02 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="18" y1="20" x2="18" y2="10"></line>
                  <line x1="12" y1="20" x2="12" y2="4"></line>
                  <line x1="6" y1="20" x2="6" y2="14"></line>
                </svg>
              </div>
              <h4 class="step-node-title">02. Strategize</h4>
              <p class="step-node-desc">We create a data-backed marketing roadmap.</p>
            </div>

            <div class="process-arrow-divider">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </div>

            <!-- Step 03 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path>
                  <path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"></path>
                </svg>
              </div>
              <h4 class="step-node-title">03. Execute</h4>
              <p class="step-node-desc">We launch high-performing campaigns that convert.</p>
            </div>

            <div class="process-arrow-divider">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </div>

            <!-- Step 04 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                  <polyline points="17 6 23 6 23 12"></polyline>
                </svg>
              </div>
              <h4 class="step-node-title">04. Optimize</h4>
              <p class="step-node-desc">We test, analyze & optimize for better results.</p>
            </div>

            <div class="process-arrow-divider">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </div>

            <!-- Step 05 -->
            <div class="process-step-node">
              <div class="step-circle-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10"></circle>
                  <path d="M16 12l-4-4-4 4"></path>
                  <path d="M12 16V8"></path>
                </svg>
              </div>
              <h4 class="step-node-title">05. Scale</h4>
              <p class="step-node-desc">We scale what works and maximize your growth.</p>
            </div>

          </div>

        </div>

      </div>
    </section>

    <!-- Client Brands Section -->
    <section class="ecommerce-brands-section">
      <div class="container">
        
        <div class="brands-header-center">
          <span class="section-sub-badge">E-COMMERCE BRANDS WE'VE SCALED</span>
        </div>

        <div class="brands-logo-row">
          <!-- 1. Ashwaveda -->
          <div class="brand-logo-item" title="Ashwaveda">
            <div class="brand-ashwaveda">
              <span class="brand-name-ashwaveda">ASHWAVEDA</span>
              <span class="brand-tagline-ashwaveda">PURE. POWERFUL. PERFORMANCE.</span>
            </div>
          </div>

          <!-- 2. Formula 41 Gold -->
          <div class="brand-logo-item" title="Formula 41 Gold">
            <div class="brand-formula">
              <span class="brand-name-formula">FORMULA<br>41 GOLD</span>
            </div>
          </div>

          <!-- 3. Draax Fashion -->
          <div class="brand-logo-item" title="Draax Fashion">
            <div class="brand-draax">
              <span class="brand-name-draax">DRAAX</span>
              <span class="brand-tagline-draax">FASHION</span>
            </div>
          </div>

          <!-- 4. Nirvasa -->
          <div class="brand-logo-item" title="Nirvasa">
            <div class="brand-nirvasa">
              <div class="nirvasa-wrapper">
                <svg class="nirvasa-leaf-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                  <path d="M2 21c0-3 1.85-5.36 5.08-6"/>
                </svg>
                <span class="brand-name-nirvasa">nirvasa</span>
              </div>
            </div>
          </div>

          <!-- 5. Splice Ply -->
          <div class="brand-logo-item" title="Splice Ply">
            <div class="brand-splice">
              <span class="brand-name-splice">SPLICE<br>PLY</span>
            </div>
          </div>

          <!-- 6. Kaamveda -->
          <div class="brand-logo-item" title="Kaamveda">
            <div class="brand-kaamveda">
              <svg class="kaamveda-icon" width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 2c4.41 0 8 3.59 8 8 0 1.82-.61 3.5-1.64 4.85-.36-.93-.97-1.74-1.78-2.34-.08-1.52-.77-2.93-1.92-3.92.51-.76.84-1.65.84-2.59 0-2.48-1.79-4.5-4-4.5s-4 2.02-4 4.5c0 .94.33 1.83.84 2.59-1.15.99-1.84 2.4-1.92 3.92-.81.6-1.42 1.41-1.78 2.34C4.61 15.5 4 13.82 4 12c0-4.41 3.59-8 8-8z"/>
              </svg>
              <span class="brand-name-kaamveda">KAAMVEDA</span>
            </div>
          </div>

          <!-- 7. Taiiki Lifestyles -->
          <div class="brand-logo-item" title="Taiiki">
            <div class="brand-taiiki">
              <span class="brand-name-taiiki">Taiiki</span>
              <span class="brand-tagline-taiiki">LIFESTYLES</span>
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- Testimonials Section -->
    <section class="ecommerce-testimonials-section">
      <div class="container">
        <div class="ecom-testimonials-grid">
          
          <!-- Left Column -->
          <div class="ecom-testimonial-intro">
            <span class="section-sub-badge">CLIENT SUCCESS</span>
            <h2 class="ecom-testimonial-title">
              Real Brands.<br>
              Real Results.
            </h2>
            <p class="ecom-testimonial-sub">
              We don't just promise growth, we deliver it.
            </p>
          </div>

          <!-- Right Column Carousel -->
          <div class="ecom-testimonial-slider-container">
            <div class="ecom-testimonial-track">
              
              <!-- Card 1 -->
              <div class="ecom-testimonial-card active">
                <div class="quote-mark">“</div>
                <p class="quote-text">
                  My Brand Makers helped us scale from ₹20L to ₹1.2Cr in monthly revenue with their performance marketing strategies. Highly Recommended!
                </p>
                <div class="author-info-row">
                  <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=150" alt="Rohit Sharma" class="author-avatar">
                  <div class="author-meta">
                    <h4 class="author-name">Rohit Sharma</h4>
                    <p class="author-role">Founder, Formula 41</p>
                  </div>
                </div>
              </div>

              <!-- Card 2 -->
              <div class="ecom-testimonial-card">
                <div class="quote-mark">“</div>
                <p class="quote-text">
                  Our ROAS improved by 4X in just 90 days. Their team is proactive, creative, and results-driven.
                </p>
                <div class="author-info-row">
                  <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=150" alt="Neha Kapoor" class="author-avatar">
                  <div class="author-meta">
                    <h4 class="author-name">Neha Kapoor</h4>
                    <p class="author-role">Co-founder, Draax Fashion</p>
                  </div>
                </div>
              </div>

              <!-- Card 3 -->
              <div class="ecom-testimonial-card">
                <div class="quote-mark">“</div>
                <p class="quote-text">
                  From strategy to execution, everything is top-notch. They truly understand e-commerce growth.
                </p>
                <div class="author-info-row">
                  <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=150" alt="Aman Verma" class="author-avatar">
                  <div class="author-meta">
                    <h4 class="author-name">Aman Verma</h4>
                    <p class="author-role">Founder, Ashwaveda</p>
                  </div>
                </div>
              </div>

            </div>

            <!-- Slider Controls -->
            <button class="slider-next-btn" id="nextEcomTestimonialBtn" aria-label="Next Testimonial">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
            </button>
          </div>

        </div>
      </div>
    </section>

    <!-- Bottom CTA Banner Section -->
    <section class="ecommerce-cta-section">
      <div class="container">
        
        <div class="ecom-cta-banner">
          <div class="ecom-cta-left">
            <div class="cta-rocket-badge">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path>
                <path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"></path>
              </svg>
            </div>
            <div class="cta-text-content">
              <h2 class="cta-banner-title">Ready to Scale Your E-commerce Brand?</h2>
              <p class="cta-banner-sub">Let's build a strategy that drives more traffic, more sales, and more profit.</p>
            </div>
          </div>

          <div class="ecom-cta-actions">
            <button class="btn btn-primary open-modal-btn btn-lg">
              Book a Free Strategy Call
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
