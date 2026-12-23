<?php
// Hidden as requested — redirect direct access to homepage
header('Location: ./index.php', true, 302);
exit;

$page = 'content';
$title = 'Content Creation Solutions | High Converting Ad Videos | My Brand Makers';
$description = 'Scroll-stopping ad videos, reels, shorts, product videos, UGC, and brand films designed to drive clicks and boost sales.';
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
    <section class="content-hero-section">
      <div class="container">
        <div class="content-hero-grid">
          
          <!-- Hero Left Column -->
          <div class="content-hero-content">
            <div class="pill-badge-red-outline">
              <span class="pill-badge-text">OUR SERVICE</span>
            </div>

            <h1 class="content-hero-title">
              Content Creation<br>
              <span class="highlight-red">That Converts.</span>
            </h1>

            <p class="hero-tagline">
              We help you create high converting ad videos for your brand.
            </p>

            <p class="hero-description">
              From scroll-stopping hooks to powerful storytelling, we create content that grabs attention and drives results.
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
            <div class="content-value-props">
              <div class="cvp-item">
                <div class="cvp-icon">🎯</div>
                <div class="cvp-text">
                  <strong class="cvp-title">High-Converting</strong>
                  <span class="cvp-sub">Content That Sells</span>
                </div>
              </div>

              <div class="cvp-item">
                <div class="cvp-icon">📈</div>
                <div class="cvp-text">
                  <strong class="cvp-title">Trend Focused</strong>
                  <span class="cvp-sub">Always Ahead</span>
                </div>
              </div>

              <div class="cvp-item">
                <div class="cvp-icon">⚡</div>
                <div class="cvp-text">
                  <strong class="cvp-title">Fast Turnaround</strong>
                  <span class="cvp-sub">Without Compromise</span>
                </div>
              </div>

              <div class="cvp-item">
                <div class="cvp-icon">📊</div>
                <div class="cvp-text">
                  <strong class="cvp-title">ROI Driven</strong>
                  <span class="cvp-sub">Results That Matter</span>
                </div>
              </div>
            </div>

          </div>

          <!-- Hero Right Column Visual (Studio Shoot Composite) -->
          <div class="content-hero-visual">
            <div class="content-hero-composite">
              
              <!-- Main Studio Photo Frame -->
              <div class="studio-img-card">
                <img src="https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?auto=format&fit=crop&q=80&w=1000" alt="Video Content Studio Production" class="studio-hero-img">
                <div class="studio-img-overlay"></div>
              </div>

              <!-- Floating Dark Glass Badge -->
              <div class="content-glass-play-badge">
                <div class="red-play-circle">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                </div>
                <p class="glass-play-text">
                  We Don't Just<br>
                  Create Videos,<br>
                  We Create <span class="highlight-red">Results.</span>
                </p>
              </div>

            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Metrics Stats Banner Bar -->
    <section class="content-metrics-bar-section">
      <div class="container">
        
        <div class="content-metrics-banner">
          <div class="cm-stat-item">
            <span class="cm-icon">🎬</span>
            <div class="cm-info">
              <span class="cm-val">500+</span>
              <span class="cm-lbl">Ad Videos Created</span>
            </div>
          </div>

          <div class="cm-divider"></div>

          <div class="cm-stat-item">
            <span class="cm-icon">🛍️</span>
            <div class="cm-info">
              <span class="cm-val">100+</span>
              <span class="cm-lbl">Brands Served</span>
            </div>
          </div>

          <div class="cm-divider"></div>

          <div class="cm-stat-item">
            <span class="cm-icon">👁️</span>
            <div class="cm-info">
              <span class="cm-val">3.5M+</span>
              <span class="cm-lbl">Views Generated</span>
            </div>
          </div>

          <div class="cm-divider"></div>

          <div class="cm-stat-item">
            <span class="cm-icon">📈</span>
            <div class="cm-info">
              <span class="cm-val">2X – 10X</span>
              <span class="cm-lbl">ROAS Achieved</span>
            </div>
          </div>

          <div class="cm-divider"></div>

          <div class="cm-stat-item">
            <span class="cm-icon">⭐</span>
            <div class="cm-info">
              <span class="cm-val">98%</span>
              <span class="cm-lbl">Client Satisfaction</span>
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- Content Offerings Section -->
    <section class="content-offerings-section" id="contentServices">
      <div class="container">
        
        <div class="section-header-center">
          <span class="section-sub-badge">WHAT WE CREATE</span>
          <h2 class="section-title">High Impact Content For Every Goal</h2>
        </div>

        <div class="content-types-grid">

          <!-- Card 1 -->
          <div class="content-type-card">
            <div class="content-type-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18"></rect>
                <line x1="7" y1="2" x2="7" y2="22"></line>
                <line x1="17" y1="2" x2="17" y2="22"></line>
                <line x1="2" y1="12" x2="22" y2="12"></line>
                <polygon points="10 8 16 12 10 16 10 8" fill="currentColor"></polygon>
              </svg>
            </div>
            <h3 class="content-type-title">Ad Videos</h3>
            <p class="content-type-desc">
              Performance-focused videos that drive clicks, leads & sales.
            </p>
          </div>

          <!-- Card 2 -->
          <div class="content-type-card">
            <div class="content-type-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                <line x1="12" y1="18" x2="12.01" y2="18"></line>
              </svg>
            </div>
            <h3 class="content-type-title">Reels & Shorts</h3>
            <p class="content-type-desc">
              Scroll-stopping vertical content for Instagram, YouTube & more.
            </p>
          </div>

          <!-- Card 3 -->
          <div class="content-type-card">
            <div class="content-type-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                <line x1="12" y1="22.08" x2="12" y2="12"></line>
              </svg>
            </div>
            <h3 class="content-type-title">Product Videos</h3>
            <p class="content-type-desc">
              Showcase your product features & benefits that convert.
            </p>
          </div>

          <!-- Card 4 -->
          <div class="content-type-card">
            <div class="content-type-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
              </svg>
            </div>
            <h3 class="content-type-title">UGC Videos</h3>
            <p class="content-type-desc">
              Authentic user generated content that builds trust and boosts sales.
            </p>
          </div>

          <!-- Card 5 -->
          <div class="content-type-card">
            <div class="content-type-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
                <path d="M15.54 8.46a5 5 0 1 0 0 7.07"></path>
              </svg>
            </div>
            <h3 class="content-type-title">Brand Films</h3>
            <p class="content-type-desc">
              Story-driven videos that build strong brand identity & emotion.
            </p>
          </div>

        </div>

      </div>
    </section>

    <!-- Reel Showcase Section -->
    <section class="reel-showcase-section">
      <div class="container">
        
        <div class="section-header-center">
          <span class="section-sub-badge">REEL SHOWCASE</span>
          <h2 class="section-title">Reels That Get Attention. Results That Matter.</h2>
        </div>

        <div class="reels-portrait-row">
          
          <!-- Reel Card 1 -->
          <div class="reel-card open-reel-modal" data-reel-title="Product Photography Campaign" data-views="1.2M">
            <div class="reel-thumb-wrapper">
              <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&q=80&w=600" alt="Product Photography Reel" class="reel-thumb">
              <div class="reel-play-overlay">
                <div class="play-btn-icon">▶</div>
              </div>
              <div class="reel-views-badge">▶ 1.2M</div>
            </div>
          </div>

          <!-- Reel Card 2 -->
          <div class="reel-card open-reel-modal" data-reel-title="Creator UGC Review" data-views="890K">
            <div class="reel-thumb-wrapper">
              <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=600" alt="Creator UGC Review Reel" class="reel-thumb">
              <div class="reel-play-overlay">
                <div class="play-btn-icon">▶</div>
              </div>
              <div class="reel-views-badge">▶ 890K</div>
            </div>
          </div>

          <!-- Reel Card 3 -->
          <div class="reel-card open-reel-modal" data-reel-title="Serum Drop Close-up Shot" data-views="2.1M">
            <div class="reel-thumb-wrapper">
              <img src="https://images.unsplash.com/photo-1608248597261-e4d990f0c0f8?auto=format&fit=crop&q=80&w=600" alt="Serum Close-up Reel" class="reel-thumb">
              <div class="reel-play-overlay">
                <div class="play-btn-icon">▶</div>
              </div>
              <div class="reel-views-badge">▶ 2.1M</div>
            </div>
          </div>

          <!-- Reel Card 4 -->
          <div class="reel-card open-reel-modal" data-reel-title="Beauty Creator Unboxing" data-views="1M">
            <div class="reel-thumb-wrapper">
              <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=600" alt="Beauty Unboxing Reel" class="reel-thumb">
              <div class="reel-play-overlay">
                <div class="play-btn-icon">▶</div>
              </div>
              <div class="reel-views-badge">▶ 1M</div>
            </div>
          </div>

          <!-- Reel Card 5 -->
          <div class="reel-card open-reel-modal" data-reel-title="Luxury Brand Packaging Show" data-views="745K">
            <div class="reel-thumb-wrapper">
              <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&q=80&w=600" alt="Luxury Packaging Reel" class="reel-thumb">
              <div class="reel-play-overlay">
                <div class="play-btn-icon">▶</div>
              </div>
              <div class="reel-views-badge">▶ 745K</div>
            </div>
          </div>

        </div>

        <div class="reels-cta-center">
          <a href="./work.php" class="btn btn-outline btn-lg">
            View More Work
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>

      </div>
    </section>

    <!-- Our Process Section -->
    <section class="content-process-section">
      <div class="container">
        
        <div class="light-process-card">
          <div class="section-header-center">
            <span class="section-sub-badge">OUR CONTENT CREATION PROCESS</span>
            <h2 class="section-title">From Idea to Impact</h2>
          </div>

          <div class="process-steps-container">
            
            <!-- Step 01 -->
            <div class="process-step-node">
              <div class="step-circle-icon soft-red">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="11" cy="11" r="8"></circle>
                  <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
              </div>
              <h4 class="step-node-title text-dark">01. Understand</h4>
              <p class="step-node-desc text-muted-dark">We understand your brand, audience & campaign goals.</p>
            </div>

            <div class="process-arrow-divider light-arrow">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </div>

            <!-- Step 02 -->
            <div class="process-step-node">
              <div class="step-circle-icon soft-red">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                  <polyline points="14 2 14 8 20 8"></polyline>
                </svg>
              </div>
              <h4 class="step-node-title text-dark">02. Ideate</h4>
              <p class="step-node-desc text-muted-dark">We brainstorm hooks, concepts & scripts that grab attention.</p>
            </div>

            <div class="process-arrow-divider light-arrow">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </div>

            <!-- Step 03 -->
            <div class="process-step-node">
              <div class="step-circle-icon soft-red">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M23 7l-7 5 7 5V7z"></path>
                  <rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
                </svg>
              </div>
              <h4 class="step-node-title text-dark">03. Produce</h4>
              <p class="step-node-desc text-muted-dark">We shoot high-quality videos with creative excellence.</p>
            </div>

            <div class="process-arrow-divider light-arrow">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </div>

            <!-- Step 04 -->
            <div class="process-step-node">
              <div class="step-circle-icon soft-red">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="6" cy="6" r="3"></circle>
                  <circle cx="6" cy="18" r="3"></circle>
                  <line x1="20" y1="4" x2="8.12" y2="15.88"></line>
                  <line x1="14.47" y1="14.48" x2="20" y2="20"></line>
                </svg>
              </div>
              <h4 class="step-node-title text-dark">04. Edit</h4>
              <p class="step-node-desc text-muted-dark">We edit engaging, scroll-stopping content that converts.</p>
            </div>

            <div class="process-arrow-divider light-arrow">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </div>

            <!-- Step 05 -->
            <div class="process-step-node">
              <div class="step-circle-icon soft-red">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                  <polyline points="17 6 23 6 23 12"></polyline>
                </svg>
              </div>
              <h4 class="step-node-title text-dark">05. Optimize</h4>
              <p class="step-node-desc text-muted-dark">We optimize for different platforms to maximize performance.</p>
            </div>

          </div>

        </div>

      </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="content-why-us-section">
      <div class="container">
        
        <div class="dark-why-us-card">
          <div class="why-us-grid">
            
            <!-- Left Text Column -->
            <div class="why-us-intro">
              <span class="red-pill-tag">WHY CHOOSE US?</span>
              <h2 class="why-us-title">
                Creative Videos.<br>
                Real Business Impact.
              </h2>
              <p class="why-us-sub">
                We combine creativity, strategy & performance to create content that doesn't just look good, it performs exceptionally.
              </p>
            </div>

            <!-- Right 6 Feature Cards Grid -->
            <div class="why-us-features-grid">
              
              <!-- Feature 1 -->
              <div class="why-feature-card">
                <div class="why-feature-icon">🎯</div>
                <div class="why-feature-text">
                  <h4>Conversion Focused</h4>
                  <p>Every video is made to drive measurable results.</p>
                </div>
              </div>

              <!-- Feature 2 -->
              <div class="why-feature-card">
                <div class="why-feature-icon">📱</div>
                <div class="why-feature-text">
                  <h4>Platform Optimized</h4>
                  <p>Content tailored for Meta, YouTube, TikTok & more.</p>
                </div>
              </div>

              <!-- Feature 3 -->
              <div class="why-feature-card">
                <div class="why-feature-icon">👥</div>
                <div class="why-feature-text">
                  <h4>Expert Team</h4>
                  <p>Creative directors, scriptwriters, editors & strategists.</p>
                </div>
              </div>

              <!-- Feature 4 -->
              <div class="why-feature-card">
                <div class="why-feature-icon">⚡</div>
                <div class="why-feature-text">
                  <h4>Fast & Reliable</h4>
                  <p>Quick turnaround, without compromising on quality.</p>
                </div>
              </div>

              <!-- Feature 5 -->
              <div class="why-feature-card">
                <div class="why-feature-icon">📊</div>
                <div class="why-feature-text">
                  <h4>Data Backed</h4>
                  <p>We create what works, not just what looks good.</p>
                </div>
              </div>

              <!-- Feature 6 -->
              <div class="why-feature-card">
                <div class="why-feature-icon">🛠️</div>
                <div class="why-feature-text">
                  <h4>End-to-End Service</h4>
                  <p>From concept to final cut, we handle everything.</p>
                </div>
              </div>

            </div>

          </div>
        </div>

      </div>
    </section>

    <!-- Testimonials Section -->
    <section class="content-testimonials-section">
      <div class="container">
        
        <div class="section-header-center">
          <span class="section-sub-badge">WHAT OUR CLIENTS SAY</span>
          <h2 class="section-title">Loved By Brands</h2>
        </div>

        <div class="content-testimonials-slider-wrapper">
          <div class="content-testimonials-grid">
            
            <!-- Card 1 -->
            <div class="content-testimonial-card">
              <div class="quote-mark">“</div>
              <p class="quote-text">
                The ad videos created by My Brand Makers gave us 4X ROAS in our first campaign. Highly recommended!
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
            <div class="content-testimonial-card">
              <div class="quote-mark">“</div>
              <p class="quote-text">
                They understand what the audience wants and create videos that convert. Our sales increased by 200%.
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
            <div class="content-testimonial-card">
              <div class="quote-mark">“</div>
              <p class="quote-text">
                Professional team, creative ideas and super fast delivery. Our go-to content partner now!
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

          <button class="slider-nav-prev" aria-label="Previous Testimonial">‹</button>
          <button class="slider-nav-next" aria-label="Next Testimonial">›</button>
        </div>

      </div>
    </section>

    <!-- Bottom CTA Banner Section -->
    <section class="content-cta-section">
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
              <h2 class="cta-banner-title text-white">Ready to Create High Converting Videos That Drive Real Results?</h2>
            </div>
          </div>

          <div class="red-cta-actions">
            <button class="btn btn-light open-modal-btn btn-lg">
              Book a Free Consultation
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
