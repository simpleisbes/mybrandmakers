<?php
// Hidden as requested — redirect direct access to homepage
header('Location: ./index.php', true, 302);
exit;

$page = 'influencer';
$title = 'Influencer Marketing Agency | My Brand Makers';
$description = 'Connect with the right influencers and scale your brand with high-impact influencer marketing campaigns.';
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
    <section class="influencer-hero-section">
      <div class="container">
        <div class="influencer-hero-grid">
          
          <!-- Hero Content Left Column -->
          <div class="influencer-hero-content">
            <div class="pill-badge-red-outline">
              <span class="pill-badge-icon">📍</span>
              <span class="pill-badge-text">INFLUENCER MARKETING</span>
            </div>

            <h1 class="influencer-hero-title">
              Right Influencers.<br>
              Real Connections.<br>
              <span class="highlight-red">Real Results.</span>
            </h1>

            <p class="influencer-hero-subtitle">
              We connect your brand with the right influencers who engage, inspire, and drive real business results.
            </p>

            <div class="hero-cta-group">
              <button class="btn btn-primary open-modal-btn btn-lg">
                Get Influencers for Your Brand
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </button>
              <a href="#ourWorkReels" class="btn btn-outline btn-lg">
                View Our Work
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>

          <!-- Hero Visual Right Column: Dynamic Influencers Cards Composite -->
          <div class="influencer-hero-visual">
            <div class="influencer-cards-cluster">

              <!-- Center Main Lifestyle Card -->
              <div class="inf-card inf-card-main">
                <div class="inf-img-wrapper">
                  <img src="./assets/images/lifestyleinf.jpeg" alt="Lifestyle Influencer" class="inf-img">
                  <div class="inf-glow-ring"></div>
                </div>
                <div class="inf-category-tag red-tag">Lifestyle</div>
                <div class="inf-stats-row">
                  <div class="inf-stat">
                    <span class="inf-stat-val">128K</span>
                    <span class="inf-stat-lbl">Followers</span>
                  </div>
                  <div class="inf-stat">
                    <span class="inf-stat-val">6.2%</span>
                    <span class="inf-stat-lbl">Engagement</span>
                  </div>
                </div>
              </div>

              <!-- Top Left Tech Card -->
              <div class="inf-card inf-card-top-left">
                <div class="inf-img-wrapper">
                  <img src="./assets/images/techinf.jpeg" alt="Tech Influencer" class="inf-img">
                </div>
                <div class="inf-category-tag dark-tag">Tech</div>
                <div class="inf-stats-row">
                  <div class="inf-stat">
                    <span class="inf-stat-val">94K</span>
                    <span class="inf-stat-lbl">Followers</span>
                  </div>
                  <div class="inf-stat">
                    <span class="inf-stat-val">5.8%</span>
                    <span class="inf-stat-lbl">Engagement</span>
                  </div>
                </div>
              </div>

              <!-- Top Right Fitness Card -->
              <div class="inf-card inf-card-top-right">
                <div class="inf-img-wrapper">
                  <img src="./assets/images/fitnessinf.jpeg" alt="Fitness Influencer" class="inf-img">
                </div>
                <div class="inf-category-tag dark-tag">Fitness</div>
                <div class="inf-stats-row">
                  <div class="inf-stat">
                    <span class="inf-stat-val">82K</span>
                    <span class="inf-stat-lbl">Followers</span>
                  </div>
                  <div class="inf-stat">
                    <span class="inf-stat-val">6.7%</span>
                    <span class="inf-stat-lbl">Engagement</span>
                  </div>
                </div>
              </div>

              <!-- Bottom Left Fashion Card -->
              <div class="inf-card inf-card-bottom-left">
                <div class="inf-img-wrapper">
                  <img src="./assets/images/fashioninf.jpeg" alt="Fashion Influencer" class="inf-img">
                </div>
                <div class="inf-category-tag dark-tag">Fashion</div>
                <div class="inf-stats-row">
                  <div class="inf-stat">
                    <span class="inf-stat-val">75K</span>
                    <span class="inf-stat-lbl">Followers</span>
                  </div>
                  <div class="inf-stat">
                    <span class="inf-stat-val">4.9%</span>
                    <span class="inf-stat-lbl">Engagement</span>
                  </div>
                </div>
              </div>

              <!-- Bottom Right Travel Card -->
              <div class="inf-card inf-card-bottom-right">
                <div class="inf-img-wrapper">
                  <img src="./assets/images/travelinf.jpeg" alt="Travel Influencer" class="inf-img">
                </div>
                <div class="inf-category-tag dark-tag">Travel</div>
                <div class="inf-stats-row">
                  <div class="inf-stat">
                    <span class="inf-stat-val">68K</span>
                    <span class="inf-stat-lbl">Followers</span>
                  </div>
                  <div class="inf-stat">
                    <span class="inf-stat-val">5.3%</span>
                    <span class="inf-stat-lbl">Engagement</span>
                  </div>
                </div>
              </div>

            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Metrics / Key Stats Banner Bar -->
    <section class="influencer-metrics-section">
      <div class="container">
        <div class="influencer-metrics-banner">
          
          <div class="metric-item">
            <div class="metric-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div class="metric-text">
              <div class="metric-number">10K+</div>
              <div class="metric-label">Influencers<br>Onboard</div>
            </div>
          </div>

          <div class="metric-item">
            <div class="metric-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m12 8 4 4-4 4M8 12h8"/></svg>
            </div>
            <div class="metric-text">
              <div class="metric-number">50+</div>
              <div class="metric-label">Niches<br>Covered</div>
            </div>
          </div>

          <div class="metric-item">
            <div class="metric-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
            </div>
            <div class="metric-text">
              <div class="metric-number">3X</div>
              <div class="metric-label">Higher<br>Engagement</div>
            </div>
          </div>

          <div class="metric-item">
            <div class="metric-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
            </div>
            <div class="metric-text">
              <div class="metric-number">500+</div>
              <div class="metric-label">Campaigns<br>Executed</div>
            </div>
          </div>

          <div class="metric-item">
            <div class="metric-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 11 12 14 22 4"/></svg>
            </div>
            <div class="metric-text">
              <div class="metric-number">100%</div>
              <div class="metric-label">Authentic<br>Collaborations</div>
            </div>
          </div>

          <div class="metric-item">
            <div class="metric-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div class="metric-text">
              <div class="metric-number">200%+</div>
              <div class="metric-label">Average ROI<br>Delivered</div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- "WHAT WE DO" - Solutions Section -->
    <section class="influencer-solutions-section">
      <div class="container text-center">
        
        <div class="pill-badge-red-sm center-badge">WHAT WE DO</div>
        <h2 class="section-title">
          360° Influencer Marketing Solutions<br>
          Tailored for Your Brand
        </h2>

        <div class="solutions-grid">
          
          <!-- Card 1 -->
          <div class="solution-card">
            <div class="solution-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <h3 class="solution-card-title">Influencer Research<br>& Shortlisting</h3>
          </div>

          <!-- Card 2 -->
          <div class="solution-card">
            <div class="solution-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
            </div>
            <h3 class="solution-card-title">Campaign Strategy<br>& Planning</h3>
          </div>

          <!-- Card 3 -->
          <div class="solution-card">
            <div class="solution-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            </div>
            <h3 class="solution-card-title">Content Collaboration<br>& Management</h3>
          </div>

          <!-- Card 4 -->
          <div class="solution-card">
            <div class="solution-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </div>
            <h3 class="solution-card-title">Performance Tracking<br>& Reporting</h3>
          </div>

          <!-- Card 5 -->
          <div class="solution-card">
            <div class="solution-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            </div>
            <h3 class="solution-card-title">Long-Term Partnership<br>& Relationship Building</h3>
          </div>

          <!-- Card 6 -->
          <div class="solution-card">
            <div class="solution-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
            </div>
            <h3 class="solution-card-title">Transparent Pricing<br>& Communication</h3>
          </div>

        </div>

      </div>
    </section>

    <!-- "OUR PACKAGES" - Pricing Section -->
    <section class="influencer-packages-section" id="packages">
      <div class="container text-center">
        
        <div class="pill-badge-red-sm center-badge">OUR PACKAGES</div>
        <h2 class="section-title">Influencer Marketing Packages</h2>
        <p class="section-subtitle">Find the perfect package to scale your brand with the power of influencers.</p>

        <div class="packages-grid">

          <!-- Card 1: Starter Influencer Campaign -->
          <div class="pkg-card">
            <div class="pkg-header">
              <span class="pkg-badge outline">BASIC BOOST</span>
              <h3 class="pkg-title">Starter Influencer<br>Campaign</h3>
              <div class="pkg-price">
                <span class="pkg-amount">₹60,000</span>
                <span class="pkg-tax">+ GST</span>
              </div>
              <div class="pkg-target-tag">Best for Small Brands & Startups</div>
            </div>
            
            <ul class="pkg-features">
              <li><span class="check-icon">✓</span> 5–10 Influencers</li>
              <li><span class="check-icon">✓</span> 1 Campaign</li>
              <li><span class="check-icon">✓</span> 1 Platform (Instagram/Reels)</li>
              <li><span class="check-icon">✓</span> Content Creation & Posting</li>
              <li><span class="check-icon">✓</span> Basic Reporting</li>
              <li><span class="check-icon">✓</span> 7 Days Campaign Duration</li>
            </ul>

            <button class="btn btn-primary open-modal-btn pkg-btn">
              Choose This Package
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
          </div>

          <!-- Card 2: Advanced Influencer Campaign (MOST POPULAR - DARK) -->
          <div class="pkg-card pkg-popular-dark">
            <div class="popular-ribbon">★ MOST POPULAR</div>
            <div class="pkg-header">
              <span class="pkg-badge red-filled">GROWTH ACCELERATOR</span>
              <h3 class="pkg-title text-white">Advanced Influencer<br>Campaign</h3>
              <div class="pkg-price text-white">
                <span class="pkg-amount">₹95,000</span>
                <span class="pkg-tax">+ GST</span>
              </div>
              <div class="pkg-target-tag dark-target">Best for Growing Brands</div>
            </div>

            <ul class="pkg-features dark-features">
              <li><span class="check-icon red-check">✓</span> 15–25 Influencers</li>
              <li><span class="check-icon red-check">✓</span> 2 Platforms (Instagram + YouTube or Reels + Shorts)</li>
              <li><span class="check-icon red-check">✓</span> Content Strategy & Management</li>
              <li><span class="check-icon red-check">✓</span> Detailed Performance Reporting</li>
              <li><span class="check-icon red-check">✓</span> 15 Days Campaign Duration</li>
              <li><span class="check-icon red-check">✓</span> Priority Support</li>
            </ul>

            <button class="btn btn-primary open-modal-btn pkg-btn">
              Choose This Package
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
          </div>

          <!-- Card 3: Custom Influencer Campaign -->
          <div class="pkg-card">
            <div class="pkg-header">
              <span class="pkg-badge outline">CUSTOM IMPACT</span>
              <h3 class="pkg-title">Custom Influencer<br>Campaign</h3>
              <div class="pkg-price">
                <span class="pkg-amount custom-text">Custom Pricing</span>
              </div>
              <div class="pkg-target-tag">Best for Large Brands & Enterprises</div>
            </div>

            <ul class="pkg-features">
              <li><span class="check-icon">✓</span> Custom Influencer Shortlisting</li>
              <li><span class="check-icon">✓</span> Multi-Platform Campaigns</li>
              <li><span class="check-icon">✓</span> Content Strategy & Production</li>
              <li><span class="check-icon">✓</span> Advanced Analytics & Reporting</li>
              <li><span class="check-icon">✓</span> Long-Term Partnerships</li>
              <li><span class="check-icon">✓</span> Tailored to Your Goals</li>
            </ul>

            <button class="btn btn-outline open-modal-btn pkg-btn">
              Contact Us
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
          </div>

        </div>

        <div class="pkg-footer-note">
          <span>ⓘ Packages start from ₹95,000 + GST</span>
        </div>

      </div>
    </section>

    <!-- "WHY CHOOSE US?" - Highlight Box -->
    <section class="influencer-why-section">
      <div class="container">
        <div class="why-us-box">
          <div class="why-us-left">
            <div class="pill-badge-red-sm white-text-badge">WHY CHOOSE US?</div>
            <h2 class="why-us-headline">
              We Deliver <span class="highlight-red">Impact</span>,<br>
              Not Just Reach.
            </h2>
          </div>

          <div class="why-us-right">
            <div class="why-feature-item">
              <div class="why-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
              </div>
              <span class="why-title">Quality Over Quantity</span>
            </div>

            <div class="why-feature-item">
              <div class="why-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              </div>
              <span class="why-title">Real People, Real Influence</span>
            </div>

            <div class="why-feature-item">
              <div class="why-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
              </div>
              <span class="why-title">Data-Driven Decisions</span>
            </div>

            <div class="why-feature-item">
              <div class="why-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
              </div>
              <span class="why-title">End-to-End Management</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- "WHAT OUR CLIENTS SAY" - Testimonials Slider -->
    <section class="influencer-testimonials-section">
      <div class="container text-center">
        
        <div class="pill-badge-red-sm center-badge">WHAT OUR CLIENTS SAY</div>
        <h2 class="section-title">Trusted by Brands. Loved by Clients.</h2>

        <div class="testimonial-carousel-wrapper">
          
          <button class="carousel-arrow prev" id="prevTestimonialBtn" aria-label="Previous Testimonial">‹</button>

          <div class="testimonial-cards-grid">
            
            <!-- Testimonial 1 -->
            <div class="testimonial-card active">
              <div class="quote-mark">“</div>
              <p class="testimonial-text">
                My Brand Makers helped us connect with the right influencers who genuinely love our product. The engagement and sales we received were outstanding!
              </p>
              <div class="client-profile">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=150" alt="Amit Verma" class="client-avatar">
                <div class="client-details">
                  <h4 class="client-name">Amit Verma</h4>
                  <p class="client-role">Founder, NutriGlow</p>
                  <div class="star-rating">★★★★★</div>
                </div>
              </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="testimonial-card">
              <div class="quote-mark">“</div>
              <p class="testimonial-text">
                Professional team with great influencer network. Their strategy and execution gave our brand amazing visibility and real results.
              </p>
              <div class="client-profile">
                <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&q=80&w=150" alt="Neha Kapoor" class="client-avatar">
                <div class="client-details">
                  <h4 class="client-name">Neha Kapoor</h4>
                  <p class="client-role">Marketing Head, Plum</p>
                  <div class="star-rating">★★★★★</div>
                </div>
              </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="testimonial-card">
              <div class="quote-mark">“</div>
              <p class="testimonial-text">
                From influencer shortlisting to content approval, everything was seamless. Highly recommended for performance-driven campaigns!
              </p>
              <div class="client-profile">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=150" alt="Rohit Sharma" class="client-avatar">
                <div class="client-details">
                  <h4 class="client-name">Rohit Sharma</h4>
                  <p class="client-role">CEO, FitFuel</p>
                  <div class="star-rating">★★★★★</div>
                </div>
              </div>
            </div>

          </div>

          <button class="carousel-arrow next" id="nextTestimonialBtn" aria-label="Next Testimonial">›</button>

        </div>

      </div>
    </section>

    <!-- Brands We've Collaborated With -->
    <section class="influencer-brands-section">
      <div class="container text-center">
        
        <h2 class="section-title mb-4">Brands We've Collaborated With</h2>

        <div class="brands-collaborated-grid">
          
          <div class="collab-brand-card">
            <div class="brand-logo-card" title="Ashwaveda">
              <img src="./assets/images/ashwaveda.jpeg" alt="Ashwaveda Logo">
            </div>
            <div class="brand-status-tag">
              <span class="status-dot"></span> Successful Campaign
            </div>
          </div>

          <div class="collab-brand-card">
            <div class="brand-logo-card" title="Formula 41 Gold">
              <img src="./assets/images/formula-41-gold.jpeg" alt="Formula 41 Gold Logo">
            </div>
            <div class="brand-status-tag">
              <span class="status-dot"></span> Successful Campaign
            </div>
          </div>

          <div class="collab-brand-card">
            <div class="brand-logo-card" title="Fabrio Clothes">
              <img src="./assets/images/fabrio-clothes.jpeg" alt="Fabrio Clothes Logo">
            </div>
            <div class="brand-status-tag">
              <span class="status-dot"></span> Successful Campaign
            </div>
          </div>

          <div class="collab-brand-card">
            <div class="brand-logo-card" title="X9 Healthcare">
              <img src="./assets/images/x9-healthcare.jpeg" alt="X9 Healthcare Logo">
            </div>
            <div class="brand-status-tag">
              <span class="status-dot"></span> Successful Campaign
            </div>
          </div>

          <div class="collab-brand-card">
            <div class="brand-logo-card" title="Alpha Josshh">
              <img src="./assets/images/alpha-josshh.jpeg" alt="Alpha Josshh Logo">
            </div>
            <div class="brand-status-tag">
              <span class="status-dot"></span> Successful Campaign
            </div>
          </div>

          <div class="collab-brand-card">
            <div class="brand-logo-card" title="KR Ayurveda">
              <img src="./assets/images/kr-ayurveda.jpeg" alt="KR Ayurveda Logo">
            </div>
            <div class="brand-status-tag">
              <span class="status-dot"></span> Successful Campaign
            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- "OUR WORK IN ACTION" - Influencer Reels & UGC -->
    <section class="influencer-reels-section" id="ourWorkReels">
      <div class="container text-center">
        
        <div class="pill-badge-red-sm center-badge">OUR WORK IN ACTION</div>
        <h2 class="section-title">Influencer Reels & UGC That Deliver Results</h2>

        <div class="reels-grid">
          
          <!-- Reel 1 -->
          <div class="reel-card open-reel-modal" data-reel-title="Serum Product Review Campaign" data-views="12.4K">
            <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&q=80&w=400" alt="UGC Reel 1" class="reel-thumb">
            <div class="reel-overlay">
              <div class="reel-play-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              </div>
            </div>
            <div class="reel-views-badge">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              <span>12.4K</span>
            </div>
          </div>

          <!-- Reel 2 -->
          <div class="reel-card open-reel-modal" data-reel-title="Men's Beard Care UGC Campaign" data-views="8.7K">
            <img src="https://images.unsplash.com/photo-1621607512214-68297480165e?auto=format&fit=crop&q=80&w=400" alt="UGC Reel 2" class="reel-thumb">
            <div class="reel-overlay">
              <div class="reel-play-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              </div>
            </div>
            <div class="reel-views-badge">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              <span>8.7K</span>
            </div>
          </div>

          <!-- Reel 3 -->
          <div class="reel-card open-reel-modal" data-reel-title="Glow Cream Unboxing Reel" data-views="15.2K">
            <img src="https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?auto=format&fit=crop&q=80&w=400" alt="UGC Reel 3" class="reel-thumb">
            <div class="reel-overlay">
              <div class="reel-play-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              </div>
            </div>
            <div class="reel-views-badge">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              <span>15.2K</span>
            </div>
          </div>

          <!-- Reel 4 -->
          <div class="reel-card open-reel-modal" data-reel-title="Haircare Spray Demo Reel" data-views="9.1K">
            <img src="https://images.unsplash.com/photo-1535585209827-a15fcdbc4c2d?auto=format&fit=crop&q=80&w=400" alt="UGC Reel 4" class="reel-thumb">
            <div class="reel-overlay">
              <div class="reel-play-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              </div>
            </div>
            <div class="reel-views-badge">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              <span>9.1K</span>
            </div>
          </div>

          <!-- Reel 5 -->
          <div class="reel-card open-reel-modal" data-reel-title="Skincare Routine Reel" data-views="11.3K">
            <img src="https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&q=80&w=400" alt="UGC Reel 5" class="reel-thumb">
            <div class="reel-overlay">
              <div class="reel-play-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              </div>
            </div>
            <div class="reel-views-badge">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              <span>11.3K</span>
            </div>
          </div>

          <!-- Reel 6 -->
          <div class="reel-card open-reel-modal" data-reel-title="Product Testimonial Reel" data-views="7.8K">
            <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&q=80&w=400" alt="UGC Reel 6" class="reel-thumb">
            <div class="reel-overlay">
              <div class="reel-play-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              </div>
            </div>
            <div class="reel-views-badge">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              <span>7.8K</span>
            </div>
          </div>

        </div>

        <div class="reels-cta-wrapper">
          <button class="btn btn-outline btn-lg open-modal-btn">
            View More Reels
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </button>
        </div>

      </div>
    </section>

    <!-- Bottom Dark CTA Banner -->
    <section class="influencer-cta-banner-section">
      <div class="container">
        <div class="cta-banner-box">
          <div class="cta-banner-content">
            <div class="cta-rocket-badge">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
            </div>
            <h2 class="cta-banner-title">
              Ready to Grow Your Brand with<br>
              the <span class="highlight-red">Right Influencers</span>?
            </h2>
          </div>

          <div class="cta-banner-buttons">
            <button class="btn btn-primary open-modal-btn btn-lg">
              Get Influencers Now
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
            <button class="btn btn-white open-modal-btn btn-lg">
              Book a Strategy Call
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
          </div>
        </div>
      </div>
    </section>

  </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
