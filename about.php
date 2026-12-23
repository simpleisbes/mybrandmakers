<?php
$page = 'about';
$title = 'About Us | My Brand Makers - Performance & Digital Marketing Agency';
$description = 'At My Brand Makers, we are a team of strategists, creatives, and digital experts who build legacies and scale D2C brands.';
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
    <section class="about-hero-section">
      <div class="container">
        <div class="about-hero-grid">
          
          <!-- Hero Left Column -->
          <div class="about-hero-content">
            <div class="pill-badge-red-outline">
              <span class="pill-badge-icon">📍</span>
              <span class="pill-badge-text">ABOUT US</span>
            </div>

            <h1 class="about-hero-title">
              We Don't Just<br>
              Market Brands.<br>
              We <span class="highlight-red">Build Legacies.</span>
            </h1>

            <p class="about-hero-subtitle">
              At My Brand Makers, we are a team of strategists, creatives, and digital experts who turn ideas into impactful brands and high-performing campaigns. We help businesses grow, scale, and stay ahead in the digital world.
            </p>

            <div class="hero-cta-group">
              <button class="btn btn-primary open-modal-btn btn-lg">
                Book a Free Strategy Call
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </button>
              <a href="./index.php#services" class="btn btn-outline btn-lg">
                Explore Our Services
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>

          <!-- Hero Right Column: Team Visual -->
          <div class="about-hero-visual">
            <div class="hero-visual-card">
              <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=1000" alt="My Brand Makers Team" class="about-hero-img">
              
              <!-- Floating Glassmorphic Badges -->
              <div class="hero-floating-badge badge-top-right">
                <div class="floating-badge-icon red-glow">⚡</div>
                <div class="floating-badge-info">
                  <span class="badge-val">6.2x Avg ROAS</span>
                  <span class="badge-sub">Data-Driven Growth</span>
                </div>
              </div>

              <div class="hero-floating-badge badge-bottom-left">
                <div class="floating-badge-icon shadow-glow">🏆</div>
                <div class="floating-badge-info">
                  <span class="badge-val">100+ Brands</span>
                  <span class="badge-sub">Scaled Successfully</span>
                </div>
              </div>

              <div class="hero-wall-artwork">
                <span class="wall-text">STRATEGY • CREATIVITY • PERFORMANCE • GROWTH</span>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Trusted Brands Bar -->
    <section class="about-brand-bar-section">
      <div class="container">
        <div class="trusted-section" style="margin-top:0;">
          <span class="trusted-label">TRUSTED BY 100+ D2C BRANDS</span>
          <div class="brand-logos-row">
            <a href="https://ashwaveda.com" target="_blank" rel="noopener noreferrer" class="brand-logo-item ashwaveda">ASHWAVEDA</a>
            <a href="#" target="_blank" rel="noopener noreferrer" class="brand-logo-item formula-gold">FORMULA 41 GOLD</a>
            <a href="#" target="_blank" rel="noopener noreferrer" class="brand-logo-item fabrio">FABRIO</a>
            <a href="#" target="_blank" rel="noopener noreferrer" class="brand-logo-item x9-health">X9 HEALTHCARE</a>
            <a href="#" target="_blank" rel="noopener noreferrer" class="brand-logo-item alpha-josshh">ALPHA JOSHH</a>
            <a href="#" target="_blank" rel="noopener noreferrer" class="brand-logo-item kr-ayurveda">KR AYURVEDA</a>
            <span class="brand-logo-more">&amp; 100+ more</span>
          </div>
        </div>
      </div>
    </section>

    <!-- "OUR STORY" Section -->
    <section class="about-story-section">
      <div class="container">
        <div class="story-grid">
          
          <!-- Story Visual Left -->
          <div class="story-visual-col">
            <div class="story-img-main-box">
              <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=700" alt="My Brand Makers Office" class="story-img-main">
              <div class="story-logo-overlay">
                <span class="story-logo-m">M</span>
                <span class="story-logo-name">MY BRAND MAKERS</span>
              </div>
            </div>

            <div class="story-sub-images-row">
              <div class="story-sub-img-box">
                <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&q=80&w=400" alt="Team Collaboration" class="story-sub-img">
              </div>
              <div class="story-sub-img-box">
                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=400" alt="Analytics Dashboard" class="story-sub-img">
              </div>
            </div>
          </div>

          <!-- Story Content Right -->
          <div class="story-content-col">
            <div class="pill-badge-red-sm">OUR STORY</div>
            <h2 class="section-title">Built on Passion.<br>Driven by Results.</h2>
            
            <p class="story-desc">
              Founded with a vision to empower brands digitally, My Brand Makers has grown into a full-service digital marketing agency trusted by startups, D2C brands, SMEs, and enterprises.
            </p>
            <p class="story-desc mt-2">
              From crafting powerful brand identities to running data-driven ad campaigns, we focus on what truly matters — delivering measurable results that fuel business growth.
            </p>

            <div class="story-pillars-grid">
              
              <div class="pillar-card">
                <div class="pillar-icon-wrap">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                </div>
                <div class="pillar-info">
                  <h4 class="pillar-title">Strategic Approach</h4>
                  <p class="pillar-text">We plan with purpose and execute with precision.</p>
                </div>
              </div>

              <div class="pillar-card">
                <div class="pillar-icon-wrap">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></svg>
                </div>
                <div class="pillar-info">
                  <h4 class="pillar-title">Creative Excellence</h4>
                  <p class="pillar-text">Creativity that captures attention and drives action.</p>
                </div>
              </div>

              <div class="pillar-card">
                <div class="pillar-icon-wrap">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                </div>
                <div class="pillar-info">
                  <h4 class="pillar-title">Result Driven</h4>
                  <p class="pillar-text">We focus on metrics that matter and deliver growth.</p>
                </div>
              </div>

              <div class="pillar-card">
                <div class="pillar-icon-wrap">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="pillar-info">
                  <h4 class="pillar-title">Client First</h4>
                  <p class="pillar-text">Your success is our mission. Always. Every time.</p>
                </div>
              </div>

            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- "OUR IMPACT IN NUMBERS" Section -->
    <section class="about-impact-section">
      <div class="container">
        
        <div class="pill-badge-red-sm center-badge text-center white-badge">OUR IMPACT IN NUMBERS</div>

        <div class="impact-metrics-banner">
          
          <div class="impact-item">
            <div class="impact-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div class="impact-number">100+</div>
            <div class="impact-label">Happy Clients</div>
          </div>

          <div class="impact-item">
            <div class="impact-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </div>
            <div class="impact-number">250+</div>
            <div class="impact-label">Projects Delivered</div>
          </div>

          <div class="impact-item">
            <div class="impact-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
            </div>
            <div class="impact-number">3.5X</div>
            <div class="impact-label">Average ROI Generated</div>
          </div>

          <div class="impact-item">
            <div class="impact-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m12 8 4 4-4 4M8 12h8"/></svg>
            </div>
            <div class="impact-number">98%</div>
            <div class="impact-label">Client Retention Rate</div>
          </div>

          <div class="impact-item">
            <div class="impact-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
            </div>
            <div class="impact-number">10M+</div>
            <div class="impact-label">Ad Impressions Managed</div>
          </div>

        </div>

      </div>
    </section>

    <!-- "OUR VALUES" Section -->
    <section class="about-values-section">
      <div class="container text-center">
        
        <div class="pill-badge-red-sm center-badge">OUR VALUES</div>
        <h2 class="section-title">The Principles That Drive Us</h2>

        <div class="values-grid">
          
          <!-- Value 1 -->
          <div class="value-card">
            <div class="value-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h3 class="value-title">Integrity</h3>
            <p class="value-text">We believe in honesty, transparency, and building trust in every relationship.</p>
          </div>

          <!-- Value 2 -->
          <div class="value-card">
            <div class="value-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></svg>
            </div>
            <h3 class="value-title">Innovation</h3>
            <p class="value-text">We stay ahead of trends and constantly innovate to deliver better results.</p>
          </div>

          <!-- Value 3 -->
          <div class="value-card">
            <div class="value-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
            </div>
            <h3 class="value-title">Ownership</h3>
            <p class="value-text">We take full ownership of our work and treat your goals as our own.</p>
          </div>

          <!-- Value 4 -->
          <div class="value-card">
            <div class="value-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <h3 class="value-title">Collaboration</h3>
            <p class="value-text">We work together, combine strengths, and create something bigger.</p>
          </div>

          <!-- Value 5 -->
          <div class="value-card">
            <div class="value-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
            </div>
            <h3 class="value-title">Excellence</h3>
            <p class="value-text">We are committed to delivering the highest quality in everything we do.</p>
          </div>

        </div>

      </div>
    </section>

    <!-- "WHY CHOOSE US?" Section -->
    <section class="about-why-section">
      <div class="container">
        <div class="about-why-box">
          
          <div class="about-why-left">
            <div class="pill-badge-red-sm">WHY CHOOSE US?</div>
            <h2 class="why-partner-title">
              More Than a Service.<br>
              We're Your <span class="highlight-red">Growth Partner.</span>
            </h2>
            <p class="why-partner-subtitle">
              We go beyond campaigns. We partner with you to understand your brand, your audience, and your goals — and then build strategies that deliver real, lasting impact.
            </p>
          </div>

          <div class="about-why-right">
            
            <div class="why-card-item">
              <div class="why-card-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              </div>
              <div class="why-card-content">
                <h4 class="why-card-title">Experienced Team</h4>
                <p class="why-card-desc">Experts with years of hands-on experience across industries.</p>
              </div>
            </div>

            <div class="why-card-item">
              <div class="why-card-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
              </div>
              <div class="why-card-content">
                <h4 class="why-card-title">Data-Driven Strategies</h4>
                <p class="why-card-desc">Smart decisions backed by data, insights & performance.</p>
              </div>
            </div>

            <div class="why-card-item">
              <div class="why-card-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
              </div>
              <div class="why-card-content">
                <h4 class="why-card-title">End-to-End Solutions</h4>
                <p class="why-card-desc">From strategy to execution, we handle everything under one roof.</p>
              </div>
            </div>

            <div class="why-card-item">
              <div class="why-card-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              </div>
              <div class="why-card-content">
                <h4 class="why-card-title">Transparent Communication</h4>
                <p class="why-card-desc">Clear updates, honest reporting, and complete transparency.</p>
              </div>
            </div>

          </div>

        </div>
      </div>
    </section>

    <!-- "OUR PROCESS" Section -->
    <section class="about-process-section">
      <div class="container text-center">
        
        <div class="pill-badge-red-sm center-badge">OUR PROCESS</div>
        <h2 class="section-title">How We Drive Your Success</h2>

        <div class="process-timeline-wrapper">
          <div class="timeline-line"></div>
          
          <div class="process-steps-grid">
            
            <div class="process-step-node">
              <div class="step-icon-badge">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
              </div>
              <div class="step-num-badge">01. Discover</div>
              <p class="step-desc">We understand your brand, audience & goals.</p>
            </div>

            <div class="process-step-node">
              <div class="step-icon-badge">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
              </div>
              <div class="step-num-badge">02. Strategize</div>
              <p class="step-desc">We create a data-backed strategy tailored for you.</p>
            </div>

            <div class="process-step-node">
              <div class="step-icon-badge">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
              </div>
              <div class="step-num-badge">03. Execute</div>
              <p class="step-desc">We launch high-performing campaigns with precision.</p>
            </div>

            <div class="process-step-node">
              <div class="step-icon-badge">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
              </div>
              <div class="step-num-badge">04. Optimize</div>
              <p class="step-desc">We test, analyze & optimize for maximum results.</p>
            </div>

            <div class="process-step-node">
              <div class="step-icon-badge">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
              </div>
              <div class="step-num-badge">05. Scale</div>
              <p class="step-desc">We scale what works and grow your brand.</p>
            </div>

          </div>
        </div>

      </div>
    </section>

    <!-- Bottom Dark CTA Banner -->
    <section class="about-cta-banner-section">
      <div class="container">
        <div class="cta-banner-box">
          <div class="cta-banner-content">
            <div class="cta-rocket-badge">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
            </div>
            <div class="cta-banner-text">
              <h2 class="cta-banner-title">Let's Build Something Amazing Together!</h2>
              <p class="cta-banner-sub">Ready to take your brand to the next level? We're just one call away.</p>
            </div>
          </div>

          <div class="cta-banner-buttons">
            <button class="btn btn-primary open-modal-btn btn-lg">
              Book a Strategy Call
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
            <a href="./index.php#services" class="btn btn-white btn-lg">
              Explore Our Services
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
