<?php
$page = 'careers';
$title = 'Careers | My Brand Makers';
$description = 'Join the My Brand Makers team. Explore open positions and build your career with us.';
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
    <section class="careers-hero-section">
      <div class="container">
        <div class="careers-hero-grid">
          
          <!-- Hero Left Column -->
          <div class="careers-hero-content">
            <div class="pill-badge-red-outline">
              <span class="pill-badge-text">CAREERS</span>
            </div>

            <h1 class="careers-hero-title">
              Build Your Career.<br>
              Build Brands.<br>
              <span class="highlight-red">Build the Future.</span>
            </h1>

            <p class="careers-hero-subtitle">
              At My Brand Makers, we're not just a team — we're a community of thinkers, creators, and doers. If you're passionate about marketing, growth, and making an impact, you'll love it here.
            </p>

            <div class="hero-cta-group">
              <a href="#openPositions" class="btn btn-primary btn-lg">
                View Open Positions
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
              <a href="#lifeAtMMB" class="btn btn-outline btn-lg">
                Life At MMB
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>

          <!-- Hero Right Column: Office Workspace Visual -->
          <div class="careers-hero-visual">
            <div class="hero-visual-card">
              <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=1000" alt="My Brand Makers Team Working" class="careers-hero-img">
              <div class="hero-wall-artwork">
                <span class="wall-text">STRATEGY • CREATIVITY • PERFORMANCE • GROWTH</span>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- "WHY WORK WITH US?" Section -->
    <section class="careers-why-section">
      <div class="container text-center">
        
        <div class="pill-badge-red-sm center-badge">WHY WORK WITH US?</div>
        <h2 class="section-title">Great People. Big Ideas. Real Impact.</h2>

        <div class="why-careers-grid">
          
          <div class="why-career-card">
            <div class="why-career-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <h3 class="why-career-title">Impactful Work</h3>
            <p class="why-career-desc">Work on real brands and campaigns that make a difference.</p>
          </div>

          <div class="why-career-card">
            <div class="why-career-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <h3 class="why-career-title">Learn & Grow</h3>
            <p class="why-career-desc">Continuous learning, mentorship, and growth opportunities.</p>
          </div>

          <div class="why-career-card">
            <div class="why-career-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
            </div>
            <h3 class="why-career-title">Recognition</h3>
            <p class="why-career-desc">Your ideas and efforts are valued, recognized, and rewarded.</p>
          </div>

          <div class="why-career-card">
            <div class="why-career-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            </div>
            <h3 class="why-career-title">Positive Culture</h3>
            <p class="why-career-desc">A supportive, collaborative, and fun environment to thrive in.</p>
          </div>

          <div class="why-career-card">
            <div class="why-career-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
            </div>
            <h3 class="why-career-title">Career Growth</h3>
            <p class="why-career-desc">Clear career paths and opportunities to grow with the company.</p>
          </div>

          <div class="why-career-card">
            <div class="why-career-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <h3 class="why-career-title">Work-Life Balance</h3>
            <p class="why-career-desc">We respect your time and believe in a healthy work-life balance.</p>
          </div>

        </div>

      </div>
    </section>

    <!-- "OPEN POSITIONS" Section -->
    <section class="careers-openings-section" id="openPositions">
      <div class="container text-center">
        
        <div class="pill-badge-red-sm center-badge">OPEN POSITIONS</div>
        <h2 class="section-title">Find Your Next Opportunity</h2>

        <!-- Department Tabs -->
        <div class="dept-tabs-bar">
          <button class="dept-tab active" data-dept="all">All Departments</button>
          <button class="dept-tab" data-dept="marketing">Marketing</button>
          <button class="dept-tab" data-dept="design">Design</button>
          <button class="dept-tab" data-dept="development">Development</button>
          <button class="dept-tab" data-dept="content">Content</button>
          <button class="dept-tab" data-dept="sales">Sales</button>
        </div>

        <!-- Openings List -->
        <div class="openings-list">
          
          <!-- Job 1 -->
          <div class="job-card" data-dept="marketing">
            <div class="job-left">
              <div class="job-icon-box">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
              </div>
              <div class="job-details">
                <h3 class="job-title">Digital Marketing Executive</h3>
                <div class="job-tags">
                  <span class="job-tag">Marketing</span>
                  <span class="tag-dot">•</span>
                  <span class="job-tag-type">Full-time</span>
                </div>
              </div>
            </div>

            <div class="job-meta">
              <div class="meta-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                <span>1-3 Years</span>
              </div>
              <div class="meta-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Gurugram, India</span>
              </div>
            </div>

            <button class="btn btn-outline open-modal-btn job-btn">
              View Details
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
          </div>

          <!-- Job 2 -->
          <div class="job-card" data-dept="marketing">
            <div class="job-left">
              <div class="job-icon-box">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
              </div>
              <div class="job-details">
                <h3 class="job-title">Social Media Manager</h3>
                <div class="job-tags">
                  <span class="job-tag">Marketing</span>
                  <span class="tag-dot">•</span>
                  <span class="job-tag-type">Full-time</span>
                </div>
              </div>
            </div>

            <div class="job-meta">
              <div class="meta-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                <span>2-4 Years</span>
              </div>
              <div class="meta-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Gurugram, India</span>
              </div>
            </div>

            <button class="btn btn-outline open-modal-btn job-btn">
              View Details
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
          </div>

          <!-- Job 3 -->
          <div class="job-card" data-dept="design">
            <div class="job-left">
              <div class="job-icon-box">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>
              </div>
              <div class="job-details">
                <h3 class="job-title">Graphic Designer</h3>
                <div class="job-tags">
                  <span class="job-tag">Design</span>
                  <span class="tag-dot">•</span>
                  <span class="job-tag-type">Full-time</span>
                </div>
              </div>
            </div>

            <div class="job-meta">
              <div class="meta-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                <span>1-3 Years</span>
              </div>
              <div class="meta-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Gurugram, India</span>
              </div>
            </div>

            <button class="btn btn-outline open-modal-btn job-btn">
              View Details
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
          </div>

          <!-- Job 4 -->
          <div class="job-card" data-dept="design">
            <div class="job-left">
              <div class="job-icon-box">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18"/><line x1="7" y1="2" x2="7" y2="22"/><line x1="17" y1="2" x2="17" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/></svg>
              </div>
              <div class="job-details">
                <h3 class="job-title">Video Editor</h3>
                <div class="job-tags">
                  <span class="job-tag">Design</span>
                  <span class="tag-dot">•</span>
                  <span class="job-tag-type">Full-time</span>
                </div>
              </div>
            </div>

            <div class="job-meta">
              <div class="meta-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                <span>1-3 Years</span>
              </div>
              <div class="meta-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Gurugram, India</span>
              </div>
            </div>

            <button class="btn btn-outline open-modal-btn job-btn">
              View Details
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
          </div>

          <!-- Job 5 -->
          <div class="job-card" data-dept="sales">
            <div class="job-left">
              <div class="job-icon-box">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
              </div>
              <div class="job-details">
                <h3 class="job-title">Business Development Associate</h3>
                <div class="job-tags">
                  <span class="job-tag">Sales</span>
                  <span class="tag-dot">•</span>
                  <span class="job-tag-type">Full-time</span>
                </div>
              </div>
            </div>

            <div class="job-meta">
              <div class="meta-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                <span>0-2 Years</span>
              </div>
              <div class="meta-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Gurugram, India</span>
              </div>
            </div>

            <button class="btn btn-outline open-modal-btn job-btn">
              View Details
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
          </div>

        </div>

        <div class="openings-cta-wrapper">
          <button class="btn btn-outline btn-lg open-modal-btn">
            View All Openings
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </button>
        </div>

      </div>
    </section>

    <!-- "LIFE AT MMB" Section -->
    <section class="careers-life-section" id="lifeAtMMB">
      <div class="container">
        <div class="life-at-mmb-grid">
          
          <!-- Left Text Content -->
          <div class="life-content-col">
            <div class="pill-badge-red-sm">LIFE AT MMB</div>
            <h2 class="section-title">More Than a Workplace,<br>It's a Place to Grow.</h2>
            <p class="section-subtitle text-left">
              We believe in creating an environment where ideas are heard, creativity is celebrated, and everyone has the opportunity to do their best work.
            </p>
          </div>

          <!-- Right Culture Photo Grid (4 Items) -->
          <div class="culture-photos-grid">
            
            <div class="culture-card">
              <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=400" alt="Collaborative Teams" class="culture-img">
              <div class="culture-caption">Collaborative Teams</div>
            </div>

            <div class="culture-card">
              <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&q=80&w=400" alt="Celebrate Wins" class="culture-img">
              <div class="culture-caption">Celebrate Wins</div>
            </div>

            <div class="culture-card">
              <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&q=80&w=400" alt="Work Chill & Connect" class="culture-img">
              <div class="culture-caption">Work, Chill & Connect</div>
            </div>

            <div class="culture-card">
              <img src="https://images.unsplash.com/photo-1531497865144-0464ef8fb9a9?auto=format&fit=crop&q=80&w=400" alt="Learn Share Grow" class="culture-img">
              <div class="culture-caption">Learn. Share. Grow.</div>
            </div>

          </div>

        </div>
      </div>
    </section>

    <!-- "EMPLOYEE VOICES" Section -->
    <section class="careers-voices-section">
      <div class="container text-center">
        
        <div class="pill-badge-red-sm center-badge">EMPLOYEE VOICES</div>
        <h2 class="section-title">Hear From Our Team</h2>

        <div class="testimonial-carousel-wrapper">
          
          <button class="carousel-arrow prev" id="prevVoiceBtn" aria-label="Previous Voice">‹</button>

          <div class="testimonial-cards-grid">
            
            <!-- Voice 1 -->
            <div class="testimonial-card active">
              <div class="quote-mark">“</div>
              <p class="testimonial-text">
                MMB gave me the platform to learn, experiment, and grow. The team is supportive and the work is truly exciting!
              </p>
              <div class="client-profile">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=150" alt="Priya Mehta" class="client-avatar">
                <div class="client-details">
                  <h4 class="client-name">Priya Mehta</h4>
                  <p class="client-role">Social Media Manager</p>
                </div>
              </div>
            </div>

            <!-- Voice 2 -->
            <div class="testimonial-card">
              <div class="quote-mark">“</div>
              <p class="testimonial-text">
                The culture here is amazing! Ideas are valued, creativity is encouraged, and there's always something new to learn.
              </p>
              <div class="client-profile">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=150" alt="Rohit Sharma" class="client-avatar">
                <div class="client-details">
                  <h4 class="client-name">Rohit Sharma</h4>
                  <p class="client-role">Performance Marketing Head</p>
                </div>
              </div>
            </div>

            <!-- Voice 3 -->
            <div class="testimonial-card">
              <div class="quote-mark">“</div>
              <p class="testimonial-text">
                I love how we're always pushing boundaries and creating impactful campaigns for incredible brands.
              </p>
              <div class="client-profile">
                <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&q=80&w=150" alt="Neha Kapoor" class="client-avatar">
                <div class="client-details">
                  <h4 class="client-name">Neha Kapoor</h4>
                  <p class="client-role">Graphic Designer</p>
                </div>
              </div>
            </div>

          </div>

          <button class="carousel-arrow next" id="nextVoiceBtn" aria-label="Next Voice">›</button>

        </div>

      </div>
    </section>

    <!-- Bottom Dark CTA Banner -->
    <section class="careers-cta-banner-section">
      <div class="container">
        <div class="cta-banner-box">
          <div class="cta-banner-content">
            <div class="cta-rocket-badge">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
            </div>
            <div class="cta-banner-text">
              <h2 class="cta-banner-title">Don't See the Right Role?</h2>
              <p class="cta-banner-sub">We're always looking for passionate people. Send us your resume and let's connect!</p>
            </div>
          </div>

          <div class="cta-banner-buttons">
            <button class="btn btn-primary open-modal-btn btn-lg">
              Send Your Resume
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
            <a href="#openPositions" class="btn btn-white btn-lg">
              Explore Openings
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
