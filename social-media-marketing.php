<?php
$page = 'social';
$title = 'Social Media Marketing Agency | Build Brands & Drive Results | My Brand Makers';
$description = 'We help brands build a powerful social presence, engage the right audience, and drive real business results through smart strategy and consistent execution.';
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
  <link rel="stylesheet" href="./assets/css/social-marketing.css?v=<?= time() ?>">
</head>
<body>

<?php require_once __DIR__ . '/includes/header.php'; ?>

  <!-- Main Content -->
  <main>

    <!-- 1. Hero Section -->
    <section class="social-hero-section">
      <div class="container">
        <div class="social-hero-grid">
          
          <!-- Hero Left Column -->
          <div class="social-hero-content">
            <div class="pill-badge-red-outline">
              <span class="pill-badge-text">OUR SERVICE</span>
            </div>

            <h1 class="social-hero-title">
              Social Media<br>
              Marketing That<br>
              <span class="text-red">Builds Brands.<br>Drives Results.</span>
            </h1>

            <p class="social-hero-desc">
              We help brands build a powerful social presence, engage the right audience, and drive real business results through smart strategy and consistent execution.
            </p>

            <div class="social-hero-cta">
              <button class="btn btn-primary open-modal-btn">
                Book a Free Consultation
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </button>
              <a href="./work.php" class="btn btn-outline">
                View Our Work
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>

            <!-- 4 Value Props Row -->
            <div class="social-hero-features">
              <div class="social-feat-item">
                <div class="social-feat-icon-box">🎯</div>
                <div class="social-feat-title">Strategy First</div>
                <div class="social-feat-sub">Goal-oriented social strategy</div>
              </div>

              <div class="social-feat-item">
                <div class="social-feat-icon-box">✍️</div>
                <div class="social-feat-title">Creative Content</div>
                <div class="social-feat-sub">Scroll-stopping content that connects</div>
              </div>

              <div class="social-feat-item">
                <div class="social-feat-icon-box">💬</div>
                <div class="social-feat-title">Community Driven</div>
                <div class="social-feat-sub">Engage, respond &amp; build relationships</div>
              </div>

              <div class="social-feat-item">
                <div class="social-feat-icon-box">📈</div>
                <div class="social-feat-title">Result Focused</div>
                <div class="social-feat-sub">Data-backed growth that matters</div>
              </div>
            </div>

          </div>

          <!-- Hero Right Column: Composite Mockup -->
          <div class="social-hero-visual-wrapper">
            
            <!-- Floating Social Brand Icons -->
            <div class="floating-social-icon icon-instagram" title="Instagram">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
            </div>
            <div class="floating-social-icon icon-facebook" title="Facebook">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
            </div>
            <div class="floating-social-icon icon-linkedin" title="LinkedIn">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
            </div>

            <!-- Center Phone Mockup (Instagram Profile UI) -->
            <div class="social-phone-card">
              <div class="phone-notch-bar">
                <div class="phone-dynamic-island"></div>
              </div>

              <!-- Top App Header -->
              <div class="insta-app-header">
                <div class="insta-handle">
                  mybrandmakers <span class="insta-verified">✓</span>
                </div>
                <div class="insta-header-icons">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                </div>
              </div>

              <!-- Profile Meta Row -->
              <div class="insta-profile-meta">
                <div class="insta-avatar">
                  <div class="insta-avatar-inner">M</div>
                </div>
                <div class="insta-stats-row">
                  <div class="insta-stat-item">
                    <span class="insta-stat-num">910</span>
                    <span class="insta-stat-lbl">Posts</span>
                  </div>
                  <div class="insta-stat-item">
                    <span class="insta-stat-num">24.7k</span>
                    <span class="insta-stat-lbl">Followers</span>
                  </div>
                  <div class="insta-stat-item">
                    <span class="insta-stat-num">180</span>
                    <span class="insta-stat-lbl">Following</span>
                  </div>
                </div>
              </div>

              <!-- Bio -->
              <div class="insta-bio-block">
                <div class="insta-bio-title">My Brand Makers</div>
                <div class="insta-bio-cat">Digital Marketing Agency</div>
                <div class="insta-bio-text">
                  We build brands. Grow traffic.<br>
                  Build trust. Drive sales.
                </div>
              </div>

              <!-- Buttons -->
              <div class="insta-action-btns">
                <div class="insta-btn-blue">Follow</div>
                <div class="insta-btn-gray">Message</div>
              </div>

              <!-- Posts Grid (2x3) -->
              <div class="insta-posts-grid">
                <div class="insta-post-thumb">
                  <img src="https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&q=80&w=200" alt="Social Post 1">
                  <span class="insta-post-overlay-tag">▶ 12k</span>
                </div>
                <div class="insta-post-thumb">
                  <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&q=80&w=200" alt="Social Post 2">
                  <span class="insta-post-overlay-tag">♥ 3.4k</span>
                </div>
                <div class="insta-post-thumb">
                  <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&q=80&w=200" alt="Social Post 3">
                  <span class="insta-post-overlay-tag">▶ 45k</span>
                </div>
                <div class="insta-post-thumb">
                  <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&q=80&w=200" alt="Social Post 4">
                  <span class="insta-post-overlay-tag">♥ 2.8k</span>
                </div>
                <div class="insta-post-thumb">
                  <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=200" alt="Social Post 5">
                  <span class="insta-post-overlay-tag">▶ 89k</span>
                </div>
                <div class="insta-post-thumb">
                  <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&q=80&w=200" alt="Social Post 6">
                  <span class="insta-post-overlay-tag">♥ 5.1k</span>
                </div>
              </div>
            </div>

            <!-- Floating Side Cards (Right Stack) -->
            <div class="social-floating-stack">
              <!-- Card 1 -->
              <div class="social-side-card">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=300" alt="Strategy Growth">
                <div class="side-card-content">
                  <span class="side-card-title">
                    STRATEGY<br>CREATES<br><span class="highlight-red">GROWTH</span>
                  </span>
                </div>
                <div class="floating-notif-bubble bubble-red">♥</div>
              </div>

              <!-- Card 2 -->
              <div class="social-side-card">
                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=300" alt="Building Brands">
                <div class="side-card-content">
                  <span class="side-card-title">
                    BUILDING<br>BRANDS<br><span class="highlight-red">THAT PEOPLE<br>REMEMBER.</span>
                  </span>
                </div>
                <div class="floating-notif-bubble bubble-blue">👍</div>
              </div>

              <!-- Card 3 -->
              <div class="social-side-card">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=300" alt="Content That Connects">
                <div class="side-card-content">
                  <span class="side-card-title">
                    CONTENT THAT<br>CONNECTS.<br><span class="highlight-red">RESULTS THAT<br>SPEAK.</span>
                  </span>
                </div>
              </div>
            </div>

          </div>

        </div>
      </div>
    </section>

    <!-- 2. Dark Stats Ribbon -->
    <section class="social-metrics-ribbon-section">
      <div class="container">
        <div class="social-metrics-ribbon">
          
          <div class="social-metric-box">
            <div class="metric-icon-circle">🏆</div>
            <div class="metric-meta">
              <span class="metric-number">250+</span>
              <span class="metric-label">Brands Managed</span>
            </div>
          </div>

          <div class="social-metric-box">
            <div class="metric-icon-circle">👥</div>
            <div class="metric-meta">
              <span class="metric-number">3.5M+</span>
              <span class="metric-label">Followers Generated</span>
            </div>
          </div>

          <div class="social-metric-box">
            <div class="metric-icon-circle">🚀</div>
            <div class="metric-meta">
              <span class="metric-number">1B+</span>
              <span class="metric-label">Impressions Delivered</span>
            </div>
          </div>

          <div class="social-metric-box">
            <div class="metric-icon-circle">🛡️</div>
            <div class="metric-meta">
              <span class="metric-number">98%</span>
              <span class="metric-label">Client Retention Rate</span>
            </div>
          </div>

          <div class="social-metric-box">
            <div class="metric-icon-circle">📈</div>
            <div class="metric-meta">
              <span class="metric-number">2X – 8X</span>
              <span class="metric-label">Avg. Engagement Growth</span>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- 3. Services Grid Section: "WHAT WE DO" -->
    <section class="social-services-section">
      <div class="container text-center">
        
        <span class="section-sub-badge">WHAT WE DO</span>
        <h2 class="section-title">End-to-End Social Media Marketing Services</h2>

        <div class="social-services-grid">
          
          <!-- Card 1: Social Media Strategy -->
          <div class="social-service-card text-left">
            <div class="social-service-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            </div>
            <h3 class="social-service-card-title">Social Media Strategy</h3>
            <p class="social-service-card-desc">We create platform-specific strategies aligned with your brand goals and audience behavior.</p>
            <ul class="social-service-checklist">
              <li><span class="chk-red">✓</span> Audience Research</li>
              <li><span class="chk-red">✓</span> Competitor Analysis</li>
              <li><span class="chk-red">✓</span> Content Strategy</li>
              <li><span class="chk-red">✓</span> Growth Roadmap</li>
            </ul>
          </div>

          <!-- Card 2: Content Creation -->
          <div class="social-service-card text-left">
            <div class="social-service-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/></svg>
            </div>
            <h3 class="social-service-card-title">Content Creation</h3>
            <p class="social-service-card-desc">High-quality, engaging content that captures attention and drives action.</p>
            <ul class="social-service-checklist">
              <li><span class="chk-red">✓</span> Reels &amp; Shorts</li>
              <li><span class="chk-red">✓</span> Static Posts &amp; Carousels</li>
              <li><span class="chk-red">✓</span> Captions &amp; Copywriting</li>
              <li><span class="chk-red">✓</span> Branded Templates</li>
            </ul>
          </div>

          <!-- Card 3: Social Media Management -->
          <div class="social-service-card text-left">
            <div class="social-service-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <h3 class="social-service-card-title">Social Media Management</h3>
            <p class="social-service-card-desc">We handle your social channels while you focus on running your business.</p>
            <ul class="social-service-checklist">
              <li><span class="chk-red">✓</span> Daily Posting</li>
              <li><span class="chk-red">✓</span> Community Engagement</li>
              <li><span class="chk-red">✓</span> DM &amp; Comment Management</li>
              <li><span class="chk-red">✓</span> Profile Optimization</li>
            </ul>
          </div>

          <!-- Card 4: Paid Social Advertising -->
          <div class="social-service-card text-left">
            <div class="social-service-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <h3 class="social-service-card-title">Paid Social Advertising</h3>
            <p class="social-service-card-desc">Targeted ad campaigns that generate inquiries, sales and brand awareness.</p>
            <ul class="social-service-checklist">
              <li><span class="chk-red">✓</span> Meta (FB &amp; IG) Ads</li>
              <li><span class="chk-red">✓</span> Audience Targeting</li>
              <li><span class="chk-red">✓</span> Retargeting Campaigns</li>
              <li><span class="chk-red">✓</span> Performance Optimization</li>
            </ul>
          </div>

          <!-- Card 5: Influencer & Collaboration -->
          <div class="social-service-card text-left">
            <div class="social-service-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <h3 class="social-service-card-title">Influencer &amp; Collaboration</h3>
            <p class="social-service-card-desc">Partner with the right influencers &amp; creators to expand reach and build trust.</p>
            <ul class="social-service-checklist">
              <li><span class="chk-red">✓</span> Influencer Research</li>
              <li><span class="chk-red">✓</span> Campaign Management</li>
              <li><span class="chk-red">✓</span> UGC &amp; Creator Content</li>
              <li><span class="chk-red">✓</span> Performance Tracking</li>
            </ul>
          </div>

          <!-- Card 6: Analytics & Reporting -->
          <div class="social-service-card text-left">
            <div class="social-service-icon-box">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </div>
            <h3 class="social-service-card-title">Analytics &amp; Reporting</h3>
            <p class="social-service-card-desc">Data-driven insights to measure performance and plan for consistent growth.</p>
            <ul class="social-service-checklist">
              <li><span class="chk-red">✓</span> Monthly Reports</li>
              <li><span class="chk-red">✓</span> Engagement Analysis</li>
              <li><span class="chk-red">✓</span> Content Performance</li>
              <li><span class="chk-red">✓</span> Growth Recommendations</li>
            </ul>
          </div>

        </div>

      </div>
    </section>

    <!-- 4. Process Section (Dark Card Flow) -->
    <section class="social-process-section">
      <div class="container">
        <div class="social-process-container-card">
          
          <span class="section-sub-badge" style="color: #FF5E5E;">OUR SOCIAL MEDIA MARKETING PROCESS</span>
          <h2 class="section-title">A Proven Process to Drive Real Growth</h2>

          <div class="social-process-flow">
            
            <div class="process-step-node">
              <div class="process-icon-circle">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              </div>
              <h4 class="process-step-number-title">01. Discover</h4>
              <p class="process-step-desc">We understand your brand, model, audience &amp; goals.</p>
            </div>

            <div class="process-step-node">
              <div class="process-icon-circle">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
              </div>
              <h4 class="process-step-number-title">02. Strategize</h4>
              <p class="process-step-desc">We build a custom roadmap for your brand.</p>
            </div>

            <div class="process-step-node">
              <div class="process-icon-circle">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/></svg>
              </div>
              <h4 class="process-step-number-title">03. Create</h4>
              <p class="process-step-desc">We create content that connects &amp; converts.</p>
            </div>

            <div class="process-step-node">
              <div class="process-icon-circle">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              </div>
              <h4 class="process-step-number-title">04. Publish &amp; Engage</h4>
              <p class="process-step-desc">We post consistently and engage with your audience.</p>
            </div>

            <div class="process-step-node">
              <div class="process-icon-circle">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
              </div>
              <h4 class="process-step-number-title">05. Analyze</h4>
              <p class="process-step-desc">We track performance and optimize for better results.</p>
            </div>

            <div class="process-step-node">
              <div class="process-icon-circle">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/></svg>
              </div>
              <h4 class="process-step-number-title">06. Scale</h4>
              <p class="process-step-desc">We scale what works and maximize your growth.</p>
            </div>

          </div>

        </div>
      </div>
    </section>

    <!-- 5. Platforms We Work On & Value Section -->
    <section class="social-platforms-section">
      <div class="container">
        <div class="social-platforms-grid">
          
          <!-- Left Column -->
          <div class="social-platforms-intro">
            <span class="section-sub-badge">PLATFORMS WE WORK ON</span>
            <h2 class="platforms-intro-title">
              Strong Presence.<br>
              Stronger Connections.
            </h2>
            <p class="platforms-intro-desc">
              We help you grow across all major social media platforms with tailored content and strategies that drive engagement, conversions and sales.
            </p>

            <div class="platform-icons-row">
              <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="platform-circle-btn btn-ig" title="Instagram">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path></svg>
              </a>
              <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="platform-circle-btn btn-fb" title="Facebook">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
              </a>
              <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="platform-circle-btn btn-li" title="LinkedIn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
              </a>
              <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="platform-circle-btn btn-yt" title="YouTube">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="#FFF"/></svg>
              </a>
              <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" class="platform-circle-btn btn-tw" title="X / Twitter">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
              </a>
              <a href="https://pinterest.com" target="_blank" rel="noopener noreferrer" class="platform-circle-btn btn-pin" title="Pinterest">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0a12 12 0 0 0-4.37 23.18c-.06-.98-.12-2.48.02-3.55l.89-3.79s-.22-.45-.22-1.12c0-1.05.61-1.84 1.36-1.84.64 0 .95.48.95 1.06 0 .65-.41 1.62-.63 2.51-.18.75.37 1.36 1.11 1.36 1.33 0 2.36-1.41 2.36-3.44 0-1.8-1.29-3.06-3.14-3.06-2.29 0-3.64 1.72-3.64 3.5 0 .69.27 1.44.6 1.84.07.08.08.15.06.24l-.23.94c-.04.14-.13.17-.3.1-1.12-.52-1.82-2.16-1.82-3.48 0-2.83 2.06-5.43 5.94-5.43 3.12 0 5.54 2.22 5.54 5.19 0 3.1-1.95 5.59-4.66 5.59-.91 0-1.77-.47-2.06-1.03l-.56 2.14c-.2 1.78-.74 4.02-1.1 5.37A12 12 0 1 0 12 0z"/></svg>
              </a>
              <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="platform-circle-btn btn-tt" title="TikTok">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-1.01-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
              </a>
            </div>
          </div>

          <!-- Middle Box: "What You Get" -->
          <div class="what-you-get-box">
            <h3 class="what-you-get-title">What You Get</h3>
            <ul class="what-you-get-list">
              <li><span class="chk-red">✓</span> High-quality content &amp; creatives</li>
              <li><span class="chk-red">✓</span> Consistent posting &amp; engagement</li>
              <li><span class="chk-red">✓</span> Organic growth &amp; audience building</li>
              <li><span class="chk-red">✓</span> Audience conversion &amp; sales growth</li>
              <li><span class="chk-red">✓</span> Monthly performance reports</li>
              <li><span class="chk-red">✓</span> Dedicated account manager</li>
            </ul>
          </div>

          <!-- Right Box: Trio Phone Mockup -->
          <div class="phones-trio-showcase">
            
            <!-- Left Side Phone -->
            <div class="trio-phone-item phone-side-left">
              <span class="phone-floating-pill pill-left">👥 15k</span>
              <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=260" alt="Social Post Left">
            </div>

            <!-- Center Phone -->
            <div class="trio-phone-item phone-center-main">
              <span class="phone-floating-pill pill-center">♥ 21k</span>
              <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=350" alt="Social Reel Center">
            </div>

            <!-- Right Side Phone -->
            <div class="trio-phone-item phone-side-right">
              <span class="phone-floating-pill pill-right">♥ 8k</span>
              <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&q=80&w=260" alt="Social Post Right">
            </div>

          </div>

        </div>
      </div>
    </section>

    <!-- 6. Testimonials Section -->
    <section class="social-testimonials-section">
      <div class="container text-center">
        
        <span class="section-sub-badge">WHAT OUR CLIENTS SAY</span>
        <h2 class="section-title">Real Results. Real Relationships.</h2>

        <div class="social-testimonials-grid">
          
          <!-- Testimonial 1 -->
          <div class="social-testimonial-card text-left">
            <div class="social-quote-icon">“</div>
            <p class="social-quote-text">
              My Brand Makers completely transformed our social media presence. Our engagement increased by 300% in just 3 months!
            </p>
            <div class="social-author-row">
              <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=150" alt="Rohit Sharma" class="social-author-avatar">
              <div class="social-author-meta">
                <h4>Rohit Sharma</h4>
                <p>Founder, Formula 41</p>
              </div>
            </div>
          </div>

          <!-- Testimonial 2 -->
          <div class="social-testimonial-card text-left">
            <div class="social-quote-icon">“</div>
            <p class="social-quote-text">
              Their content strategy and consistency helped us grow our followers and boost sales from social media by 2X.
            </p>
            <div class="social-author-row">
              <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=150" alt="Neha Kapoor" class="social-author-avatar">
              <div class="social-author-meta">
                <h4>Neha Kapoor</h4>
                <p>Co-founder, Draax Fashion</p>
              </div>
            </div>
          </div>

          <!-- Testimonial 3 -->
          <div class="social-testimonial-card text-left">
            <div class="social-quote-icon">“</div>
            <p class="social-quote-text">
              Professional team, creative ideas and amazing execution. Highly recommended for any growing brand!
            </p>
            <div class="social-author-row">
              <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=150" alt="Aman Verma" class="social-author-avatar">
              <div class="social-author-meta">
                <h4>Aman Verma</h4>
                <p>Founder, Ashwaveda</p>
              </div>
            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- 7. Brands Section: "BRANDS WE'VE GROWN" -->
    <section class="ecommerce-brands-section">
      <div class="container">
        
        <div class="brands-header-center">
          <span class="section-sub-badge">BRANDS WE'VE GROWN</span>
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

          <!-- 4. Splice Ply -->
          <div class="brand-logo-item" title="Splice Ply">
            <div class="brand-splice">
              <span class="brand-name-splice">SPLICE<br>PLY</span>
            </div>
          </div>

          <!-- 5. Nirvasa -->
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

    <!-- 8. Call to Action Banner (Red) -->
    <section class="social-cta-section">
      <div class="container">
        <div class="social-cta-banner">
          
          <div class="social-cta-left">
            <div class="social-cta-icon-badge">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="22" y1="2" x2="11" y2="13"></line>
                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
              </svg>
            </div>
            <div>
              <h3 class="social-cta-heading">Ready to Grow Your Brand on Social Media?</h3>
              <p class="social-cta-sub">Let's build your brand, engage your audience, and drive real results.</p>
            </div>
          </div>

          <div class="social-cta-actions">
            <button class="btn btn-white open-modal-btn">
              Book a Free Consultation
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
            <a href="./work.php" class="btn btn-ghost">
              View Our Work
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>

        </div>
      </div>
    </section>

  </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
