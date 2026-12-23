<?php
$page = 'work';
$title = 'Our Work | Case Studies | My Brand Makers';
$description = 'Explore our portfolio of successful campaigns, case studies, and client success stories.';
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
  <link rel="stylesheet" href="./assets/css/style.css?v=<?= time() ?>">
  <style>
    /* ==========================================================================
       OUR WORK PAGE CRITICAL STYLES (INLINE TO PREVENT CDN/BROWSER CACHE DELAYS)
       ========================================================================== */

    /* Hero Section */
    .work-hero-section {
      padding: 50px 0 60px 0;
      background: #FFFFFF;
      overflow: hidden;
      position: relative;
      width: 100%;
    }

    .work-hero-grid {
      display: grid !important;
      grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr) !important;
      gap: 48px !important;
      align-items: center !important;
      width: 100% !important;
    }

    .work-hero-content {
      min-width: 0 !important;
      width: 100% !important;
    }

    .work-hero-badge {
      display: inline-block;
      font-size: 11px;
      font-weight: 700;
      color: #E62E2D;
      background: rgba(230, 46, 45, 0.06);
      border: 1px solid rgba(230, 46, 45, 0.25);
      padding: 5px 14px;
      border-radius: 9999px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 22px;
      width: fit-content;
    }

    .work-title-wrap {
      position: relative;
      display: block;
      max-width: 100%;
    }

    .work-hero-title {
      font-size: 54px;
      font-weight: 800;
      line-height: 1.1;
      letter-spacing: -0.025em;
      color: #111111;
      font-family: 'Outfit', sans-serif;
      margin-bottom: 22px;
    }

    .hero-dot-pattern {
      position: absolute;
      top: 10px;
      right: 15px;
      display: grid;
      grid-template-columns: repeat(5, 5px);
      gap: 13px;
      opacity: 0.35;
      pointer-events: none;
    }

    .hero-dot-pattern span {
      width: 4px;
      height: 4px;
      background-color: #64748B;
      border-radius: 50%;
    }

    .work-hero-subtitle {
      font-size: 16px;
      color: #555555;
      line-height: 1.6;
      margin-bottom: 32px;
      max-width: 500px;
    }

    .hero-cta-group {
      display: flex;
      gap: 14px;
      align-items: center;
      flex-wrap: wrap;
    }

    .hero-cta-group .btn {
      white-space: nowrap;
    }

    .work-hero-visual {
      min-width: 0 !important;
      width: 100% !important;
      max-width: 100% !important;
      position: relative !important;
    }

    .work-hero-visual .hero-visual-card {
      width: 100% !important;
      max-width: 100% !important;
      height: 440px !important;
      min-height: 440px !important;
      max-height: 440px !important;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 20px 48px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(0, 0, 0, 0.06);
      position: relative;
      background-color: #F1F5F9;
    }

    .work-hero-img {
      width: 100% !important;
      height: 100% !important;
      max-width: 100% !important;
      max-height: 100% !important;
      object-fit: cover !important;
      object-position: center !important;
      display: block !important;
    }

    /* 6 Metrics Banner */
    .work-metrics-banner {
      background: #FFFFFF;
      border: 1px solid #ECEEF2;
      border-radius: 18px;
      padding: 26px 20px;
      display: grid !important;
      grid-template-columns: repeat(6, minmax(0, 1fr)) !important;
      gap: 16px;
      align-items: center;
      text-align: center;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
      margin-top: 48px;
      position: relative;
      z-index: 5;
    }

    .work-metric-item {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .work-metric-icon {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 10px;
      height: 32px;
    }

    .work-metric-num {
      font-size: 26px;
      font-weight: 800;
      color: #111111;
      font-family: 'Outfit', sans-serif;
      line-height: 1.1;
    }

    .work-metric-lbl {
      font-size: 11.5px;
      font-weight: 600;
      color: #64748B;
      margin-top: 5px;
      line-height: 1.3;
    }

    /* Case Studies Section */
    .work-case-studies-section {
      padding: 70px 0 60px 0;
      background: #FAFBFD;
    }

    .section-tag-red {
      font-size: 12px;
      font-weight: 800;
      color: #E62E2D;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      margin-bottom: 8px;
      text-align: center;
    }

    .work-section-title {
      font-size: 34px;
      font-weight: 800;
      color: #111111;
      font-family: 'Outfit', sans-serif;
      text-align: center;
      margin-bottom: 40px;
    }

    .case-studies-grid {
      display: grid !important;
      grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
      gap: 20px !important;
    }

    .work-case-card {
      background: #FFFFFF;
      border: 1px solid #EBECEF;
      border-radius: 16px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: all 0.25s ease;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
    }

    .work-case-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 32px rgba(0, 0, 0, 0.08);
      border-color: #DDE2EC;
    }

    .case-card-visual {
      position: relative;
      height: 205px;
      overflow: hidden;
      background: #0E0F14;
    }

    .case-card-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      opacity: 0.85;
      transition: transform 0.4s ease, opacity 0.4s ease;
    }

    .work-case-card:hover .case-card-img {
      transform: scale(1.04);
      opacity: 0.95;
    }

    .case-brand-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(14, 15, 20, 0.35) 0%, rgba(14, 15, 20, 0.75) 100%);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 16px;
      color: #FFFFFF;
      pointer-events: none;
    }

    .case-brand-title {
      font-size: 20px;
      font-weight: 800;
      letter-spacing: 0.06em;
      font-family: 'Outfit', sans-serif;
      line-height: 1.15;
    }

    .case-brand-tagline {
      font-size: 9.5px;
      font-weight: 700;
      letter-spacing: 0.12em;
      color: rgba(255, 255, 255, 0.8);
      margin-top: 5px;
    }

    .case-card-body {
      padding: 20px;
      display: flex;
      flex-direction: column;
      flex: 1;
      text-align: left;
    }

    .case-category-badge {
      display: inline-block;
      font-size: 11px;
      font-weight: 700;
      color: #E62E2D;
      background: rgba(230, 46, 45, 0.08);
      padding: 4px 11px;
      border-radius: 9999px;
      margin-bottom: 12px;
      width: fit-content;
    }

    .case-card-title {
      font-size: 17px;
      font-weight: 800;
      color: #111111;
      margin-bottom: 6px;
      font-family: 'Outfit', sans-serif;
    }

    .case-card-desc {
      font-size: 12.5px;
      color: #64748B;
      line-height: 1.5;
      margin-bottom: 18px;
      min-height: 52px;
    }

    .case-metrics-row {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 6px;
      padding: 11px 8px;
      background: #FAFBFD;
      border: 1px solid #EDF0F5;
      border-radius: 10px;
      margin-bottom: 18px;
      text-align: center;
    }

    .case-metric-box {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .metric-val {
      font-size: 15px;
      font-weight: 800;
      color: #111111;
      font-family: 'Outfit', sans-serif;
    }

    .metric-lbl {
      font-size: 10px;
      font-weight: 600;
      color: #718096;
      margin-top: 2px;
      line-height: 1.2;
    }

    .case-study-text-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      font-weight: 700;
      color: #111111;
      text-decoration: none;
      margin-top: auto;
      cursor: pointer;
      transition: color 0.2s ease, gap 0.2s ease;
    }

    .case-study-text-link:hover {
      color: #E62E2D;
      gap: 9px;
    }

    /* Approach Section */
    .work-approach-section {
      padding: 40px 0 60px 0;
    }

    .approach-banner-box {
      background: #0B0C10;
      border-radius: 20px;
      padding: 44px 48px;
      display: grid !important;
      grid-template-columns: 1fr 1.8fr !important;
      gap: 40px !important;
      align-items: center;
      color: #FFFFFF;
    }

    .approach-tag-red {
      font-size: 11px;
      font-weight: 800;
      color: #E62E2D;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      margin-bottom: 10px;
    }

    .approach-title {
      font-size: 32px;
      font-weight: 800;
      line-height: 1.2;
      color: #FFFFFF;
      font-family: 'Outfit', sans-serif;
      margin-bottom: 12px;
    }

    .approach-sub {
      font-size: 14px;
      color: #A0A5B5;
      line-height: 1.6;
    }

    .approach-right {
      position: relative !important;
      display: grid !important;
      grid-template-columns: repeat(4, 1fr) !important;
      gap: 16px !important;
      width: 100% !important;
    }

    .approach-right::before {
      content: '';
      position: absolute;
      top: 22px;
      left: 12%;
      right: 12%;
      height: 2px;
      background: repeating-linear-gradient(to right, #E62E2D 0, #E62E2D 4px, transparent 4px, transparent 8px);
      z-index: 1;
    }

    .approach-step-node {
      display: flex !important;
      flex-direction: column !important;
      align-items: center !important;
      text-align: center !important;
      position: relative !important;
      z-index: 2 !important;
    }

    .approach-icon-circle {
      width: 44px !important;
      height: 44px !important;
      border-radius: 50% !important;
      background: #FFFFFF !important;
      color: #E62E2D !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      margin: 0 auto 14px auto !important;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35) !important;
      flex-shrink: 0 !important;
    }

    .approach-node-title {
      font-size: 13px;
      font-weight: 800;
      color: #FFFFFF;
      margin-bottom: 6px;
      line-height: 1.3;
      font-family: 'Outfit', sans-serif;
    }

    .approach-node-desc {
      font-size: 11px;
      color: #8E95A5;
      line-height: 1.4;
    }

    /* Brands Worked With */
    .work-brands-strip-section {
      padding: 50px 0 45px 0;
      background: #FFFFFF;
    }

    .brands-strip-row {
      display: flex !important;
      flex-direction: row !important;
      align-items: center !important;
      justify-content: space-between !important;
      gap: 20px !important;
      flex-wrap: nowrap !important;
      margin-top: 32px;
      max-width: 1040px;
      margin-left: auto;
      margin-right: auto;
      width: 100%;
    }

    .brand-item-card {
      display: flex !important;
      flex-direction: column !important;
      align-items: center !important;
      justify-content: center !important;
      text-align: center !important;
      padding: 8px 12px;
      color: #222222;
      flex: 1;
    }

    .brand-item-title {
      font-size: 18px;
      font-weight: 900;
      letter-spacing: 0.08em;
      font-family: 'Outfit', sans-serif;
      line-height: 1.1;
      white-space: nowrap;
    }

    .brand-item-sub {
      font-size: 8px;
      font-weight: 700;
      letter-spacing: 0.12em;
      color: #888888;
      margin-top: 3px;
      white-space: nowrap;
    }

    .brand-f41 {
      font-size: 15px;
      letter-spacing: 0.05em;
    }

    .brand-splice {
      font-size: 16px;
      letter-spacing: 0.05em;
    }

    .brand-nirvasa {
      font-size: 19px;
      font-weight: 600;
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .brand-nirvasa .leaf-icon {
      font-size: 14px;
      margin-right: 4px;
      vertical-align: middle;
    }

    .brand-kaamveda {
      font-size: 16px;
      font-weight: 800;
      letter-spacing: 0.1em;
    }

    .brand-kaamveda .star-icon {
      font-size: 14px;
      color: #222222;
      margin-right: 4px;
    }

    .brand-taiiki {
      font-size: 19px;
      font-weight: 700;
      font-family: 'Outfit', sans-serif;
    }

    .brand-taiiki .dot-icon {
      color: #E62E2D;
      font-size: 10px;
      margin-left: 2px;
    }

    /* What Our Clients Say */
    .work-testimonials-section {
      padding: 50px 0 60px 0;
      background: #FFFFFF;
    }

    .work-testimonial-slider-box {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 32px !important;
      max-width: 820px;
      margin: 30px auto 0 auto;
    }

    .slider-circle-btn {
      width: 42px !important;
      height: 42px !important;
      border-radius: 50% !important;
      border: 1px solid #E2E8F0 !important;
      background: #FFFFFF !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      cursor: pointer;
      color: #4A5568;
      transition: all 0.2s ease;
      flex-shrink: 0 !important;
    }

    .slider-circle-btn:hover {
      border-color: #CBD5E1 !important;
      background: #F8FAFC !important;
      color: #111111 !important;
    }

    .testimonial-single-card {
      flex: 1;
      text-align: center;
      max-width: 640px;
      display: block !important;
    }

    .quote-icon-container {
      display: flex;
      justify-content: center;
      margin-bottom: 8px;
    }

    .quote-mark-red {
      font-size: 38px;
      color: #E62E2D;
      font-family: serif;
      line-height: 1;
      font-weight: 900;
    }

    .testimonial-main-text {
      font-size: 16px;
      font-weight: 500;
      color: #2D3748;
      line-height: 1.6;
      margin-bottom: 22px;
      transition: opacity 0.15s ease;
    }

    .client-author-block {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      text-align: left;
    }

    .client-avatar-round {
      width: 44px !important;
      height: 44px !important;
      border-radius: 50% !important;
      object-fit: cover !important;
      border: 2px solid #EDF2F7;
      flex-shrink: 0 !important;
    }

    .client-person-name {
      font-size: 14.5px;
      font-weight: 800;
      color: #111111;
      font-family: 'Outfit', sans-serif;
      line-height: 1.2;
    }

    .client-person-role {
      font-size: 12px;
      color: #718096;
      margin-top: 2px;
    }

    /* Bottom CTA Banner */
    .work-cta-banner-section {
      padding: 20px 0 70px 0;
    }

    .cta-banner-box {
      background: #0B0C10;
      border-radius: 18px;
      padding: 32px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
    }

    .cta-banner-content {
      display: flex;
      align-items: center;
      gap: 18px;
    }

    .cta-rocket-badge {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: #E62E2D;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .cta-banner-title {
      font-size: 21px;
      font-weight: 800;
      color: #FFFFFF;
      font-family: 'Outfit', sans-serif;
      line-height: 1.2;
    }

    .cta-banner-sub {
      font-size: 13.5px;
      color: #9CA3AF;
      margin-top: 4px;
    }

    .cta-banner-buttons {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-shrink: 0;
    }

    .btn-white {
      background: #FFFFFF !important;
      color: #111111 !important;
      border: 1px solid #FFFFFF;
    }

    .btn-white:hover {
      background: #F3F4F6 !important;
    }

    /* Media Queries for Our Work Page */
    @media (max-width: 1200px) {
      .case-studies-grid {
        grid-template-columns: repeat(2, 1fr) !important;
      }
    }

    @media (max-width: 1024px) {
      .work-hero-grid,
      .approach-banner-box {
        grid-template-columns: 1fr !important;
        gap: 40px !important;
      }

      .work-hero-visual .hero-visual-card {
        height: 380px !important;
        min-height: 380px !important;
        max-height: 380px !important;
      }

      .work-metrics-banner {
        grid-template-columns: repeat(3, 1fr) !important;
        gap: 20px !important;
      }

      .approach-right {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 24px !important;
      }

      .approach-right::before {
        display: none !important;
      }

      .brands-strip-row {
        flex-wrap: wrap !important;
        justify-content: center !important;
        gap: 20px !important;
      }

      .cta-banner-box {
        flex-direction: column;
        text-align: center;
      }

      .cta-banner-content {
        flex-direction: column;
        text-align: center;
      }

      .cta-banner-buttons {
        flex-direction: column;
        width: 100%;
      }

      .cta-banner-buttons .btn {
        width: 100%;
      }
    }

    @media (max-width: 640px) {
      .work-hero-title {
        font-size: 34px;
      }

      .work-hero-visual .hero-visual-card {
        height: 280px !important;
        min-height: 280px !important;
        max-height: 280px !important;
      }

      .work-metrics-banner,
      .case-studies-grid,
      .approach-right {
        grid-template-columns: 1fr !important;
      }

      .hero-dot-pattern {
        display: none;
      }
    }
  </style>
</head>
<body>

<?php require_once __DIR__ . '/includes/header.php'; ?>

  <!-- Main Content -->
  <main>

    <!-- Hero Section -->
    <section class="work-hero-section">
      <div class="container">
        <div class="work-hero-grid">
          
          <!-- Hero Left Column -->
          <div class="work-hero-content">
            <div class="work-hero-badge">
              OUR WORK
            </div>

            <div class="work-title-wrap">
              <h1 class="work-hero-title">
                Real Brands.<br>
                Real Results.<br>
                <span class="highlight-red">Real Impact.</span>
              </h1>
              
              <!-- Subtle 5x5 decorative dot pattern -->
              <div class="hero-dot-pattern" aria-hidden="true">
                <span></span><span></span><span></span><span></span><span></span>
                <span></span><span></span><span></span><span></span><span></span>
                <span></span><span></span><span></span><span></span><span></span>
                <span></span><span></span><span></span><span></span><span></span>
                <span></span><span></span><span></span><span></span><span></span>
              </div>
            </div>

            <p class="work-hero-subtitle">
              We partner with ambitious brands and turn challenges into growth stories. From strategy to execution, we deliver work that drives results.
            </p>

            <div class="hero-cta-group">
              <a href="#caseStudies" class="btn btn-primary btn-lg">
                View Case Studies
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
              <button class="btn btn-outline btn-lg open-modal-btn">
                Work With Us
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </button>
            </div>
          </div>

          <!-- Hero Right Column: Team Visual -->
          <div class="work-hero-visual">
            <div class="hero-visual-card">
              <img src="./assets/images/team.jpeg" alt="My Brand Makers Team" class="work-hero-img" width="560" height="440" loading="eager" fetchpriority="high">
            </div>
          </div>

        </div>

        <!-- 6-Metrics Bar Floating Banner -->
        <div class="work-metrics-banner">
          
          <div class="work-metric-item">
            <div class="work-metric-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
            </div>
            <div class="work-metric-num">250+</div>
            <div class="work-metric-lbl">Projects Delivered</div>
          </div>

          <div class="work-metric-item">
            <div class="work-metric-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div class="work-metric-num">100+</div>
            <div class="work-metric-lbl">Happy Clients</div>
          </div>

          <div class="work-metric-item">
            <div class="work-metric-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </div>
            <div class="work-metric-num">3.5X</div>
            <div class="work-metric-lbl">Average ROI Generated</div>
          </div>

          <div class="work-metric-item">
            <div class="work-metric-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
            </div>
            <div class="work-metric-num">98%</div>
            <div class="work-metric-lbl">Client Retention Rate</div>
          </div>

          <div class="work-metric-item">
            <div class="work-metric-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
            </div>
            <div class="work-metric-num">10M+</div>
            <div class="work-metric-lbl">Ad Impressions Managed</div>
          </div>

          <div class="work-metric-item">
            <div class="work-metric-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <div class="work-metric-num">₹50Cr+</div>
            <div class="work-metric-lbl">Revenue Generated<br>for Our Clients</div>
          </div>

        </div>

      </div>
    </section>

    <!-- "FEATURED CASE STUDIES" Section -->
    <section class="work-case-studies-section" id="caseStudies">
      <div class="container text-center">
        
        <div class="section-tag-red">FEATURED CASE STUDIES</div>
        <h2 class="work-section-title">Work That Speaks for Itself</h2>

        <div class="case-studies-grid">
          
          <!-- Card 1: Ashwaveda Shilajit -->
          <div class="work-case-card">
            <div class="case-card-visual">
              <img src="https://images.unsplash.com/photo-1608248597263-0057e57b4524?auto=format&fit=crop&q=80&w=600" alt="Ashwaveda Shilajit Case Study" class="case-card-img" width="300" height="205" loading="lazy">
            </div>

            <div class="case-card-body">
              <div class="case-category-badge">Health & Wellness</div>
              <h3 class="case-card-title">Ashwaveda Shilajit</h3>
              <p class="case-card-desc">Performance marketing & landing page optimization to scale online sales.</p>

              <div class="case-metrics-row">
                <div class="case-metric-box">
                  <span class="metric-val">4.2X</span>
                  <span class="metric-lbl">ROAS</span>
                </div>
                <div class="case-metric-box">
                  <span class="metric-val">200%</span>
                  <span class="metric-lbl">Revenue Growth</span>
                </div>
                <div class="case-metric-box">
                  <span class="metric-val">40%</span>
                  <span class="metric-lbl">CPA Reduced</span>
                </div>
              </div>

              <a href="#contact" class="case-study-text-link open-modal-btn">
                View Case Study
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>

          <!-- Card 2: Draax Fashion -->
          <div class="work-case-card">
            <div class="case-card-visual">
              <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&q=80&w=600" alt="Draax Fashion Case Study" class="case-card-img" width="300" height="205" loading="lazy">
              <div class="case-brand-overlay">
                <span class="case-brand-title">DRAAX</span>
                <span class="case-brand-tagline">FASHION</span>
              </div>
            </div>

            <div class="case-card-body">
              <div class="case-category-badge">Fashion</div>
              <h3 class="case-card-title">Draax Fashion</h3>
              <p class="case-card-desc">Full funnel marketing & influencer collaborations to boost brand visibility.</p>

              <div class="case-metrics-row">
                <div class="case-metric-box">
                  <span class="metric-val">300%</span>
                  <span class="metric-lbl">Increase in Sales</span>
                </div>
                <div class="case-metric-box">
                  <span class="metric-val">2.5X</span>
                  <span class="metric-lbl">ROAS</span>
                </div>
                <div class="case-metric-box">
                  <span class="metric-val">150K+</span>
                  <span class="metric-lbl">New Audience</span>
                </div>
              </div>

              <a href="#contact" class="case-study-text-link open-modal-btn">
                View Case Study
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>

          <!-- Card 3: Formula 41 Gold -->
          <div class="work-case-card">
            <div class="case-card-visual">
              <img src="https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&q=80&w=600" alt="Formula 41 Gold Case Study" class="case-card-img" width="300" height="205" loading="lazy">
              <div class="case-brand-overlay">
                <span class="case-brand-title">FORMULA<br>41 GOLD</span>
              </div>
            </div>

            <div class="case-card-body">
              <div class="case-category-badge">Men's Wellness</div>
              <h3 class="case-card-title">Formula 41 Gold</h3>
              <p class="case-card-desc">Meta ads & CRO strategy for direct sales growth on website.</p>

              <div class="case-metrics-row">
                <div class="case-metric-box">
                  <span class="metric-val">5X</span>
                  <span class="metric-lbl">ROAS</span>
                </div>
                <div class="case-metric-box">
                  <span class="metric-val">180%</span>
                  <span class="metric-lbl">Revenue Growth</span>
                </div>
                <div class="case-metric-box">
                  <span class="metric-val">60%</span>
                  <span class="metric-lbl">Lower CPA</span>
                </div>
              </div>

              <a href="#contact" class="case-study-text-link open-modal-btn">
                View Case Study
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>

          <!-- Card 4: Splice Ply -->
          <div class="work-case-card">
            <div class="case-card-visual">
              <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=600" alt="Splice Ply Case Study" class="case-card-img" width="300" height="205" loading="lazy">
              <div class="case-brand-overlay">
                <span class="case-brand-title">SPLICE<br>PLY</span>
                <span class="case-brand-tagline">CALIBRATED TO PERFECTION</span>
              </div>
            </div>

            <div class="case-card-body">
              <div class="case-category-badge">Home Improvement</div>
              <h3 class="case-card-title">Splice Ply</h3>
              <p class="case-card-desc">Brand positioning & digital marketing to dominate the plywood segment.</p>

              <div class="case-metrics-row">
                <div class="case-metric-box">
                  <span class="metric-val">250%</span>
                  <span class="metric-lbl">Sales Growth</span>
                </div>
                <div class="case-metric-box">
                  <span class="metric-val">3X</span>
                  <span class="metric-lbl">ROAS</span>
                </div>
                <div class="case-metric-box">
                  <span class="metric-val">120%</span>
                  <span class="metric-lbl">Brand Visibility</span>
                </div>
              </div>

              <a href="#contact" class="case-study-text-link open-modal-btn">
                View Case Study
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- "OUR APPROACH, YOUR GROWTH" Section -->
    <section class="work-approach-section">
      <div class="container">
        <div class="approach-banner-box">
          
          <div class="approach-left">
            <div class="approach-tag-red">OUR APPROACH, YOUR GROWTH.</div>
            <h2 class="approach-title">Strategy. Execution. Results.</h2>
            <p class="approach-sub">
              Our proven process helps brands grow consistently with data-backed strategies and creative excellence.
            </p>
          </div>

          <div class="approach-right">
            <div class="approach-step-node">
              <div class="approach-icon-circle">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              </div>
              <h4 class="approach-node-title">Research & Analysis</h4>
              <p class="approach-node-desc">Understanding your brand, audience & competition</p>
            </div>

            <div class="approach-step-node">
              <div class="approach-icon-circle">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2.5"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
              </div>
              <h4 class="approach-node-title">Strategy & Planning</h4>
              <p class="approach-node-desc">Building data-driven strategies tailored to your goals</p>
            </div>

            <div class="approach-step-node">
              <div class="approach-icon-circle">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2.5"><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/><circle cx="12" cy="12" r="4"/></svg>
              </div>
              <h4 class="approach-node-title">Execution & Optimization</h4>
              <p class="approach-node-desc">Launching campaigns & optimizing for best results</p>
            </div>

            <div class="approach-step-node">
              <div class="approach-icon-circle">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2.5"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
              </div>
              <h4 class="approach-node-title">Measure & Scale</h4>
              <p class="approach-node-desc">Tracking performance and scaling what works</p>
            </div>

          </div>

        </div>
      </div>
    </section>

    <!-- "BRANDS WE'VE WORKED WITH" Section -->
    <section class="work-brands-strip-section" id="workBrands">
      <div class="container text-center">
        
        <div class="section-tag-red">BRANDS WE'VE WORKED WITH</div>

        <div class="brands-strip-row">
          <!-- 1. Ashwaveda -->
          <div class="brand-item-card">
            <span class="brand-item-title">ASHWAVEDA</span>
            <span class="brand-item-sub">PURE. POWERFUL. PERFORMANCE</span>
          </div>

          <!-- 2. Formula 41 Gold -->
          <div class="brand-item-card">
            <span class="brand-item-title brand-f41">FORMULA<br>41 GOLD</span>
          </div>

          <!-- 3. Draax Fashion -->
          <div class="brand-item-card">
            <span class="brand-item-title">DRAAX</span>
            <span class="brand-item-sub">FASHION</span>
          </div>

          <!-- 4. Splice Ply -->
          <div class="brand-item-card">
            <span class="brand-item-title brand-splice">SPLICE<br>PLY</span>
          </div>

          <!-- 5. Nirvasa -->
          <div class="brand-item-card">
            <span class="brand-item-title brand-nirvasa">
              <span class="leaf-icon">🌿</span>nirvāsa
            </span>
          </div>

          <!-- 6. Kaamveda -->
          <div class="brand-item-card">
            <span class="brand-item-title brand-kaamveda">
              <span class="star-icon">✦</span>KAAMVEDA
            </span>
          </div>

          <!-- 7. Taiiki -->
          <div class="brand-item-card">
            <span class="brand-item-title brand-taiiki">
              Taiiki <span class="dot-icon">●</span>
            </span>
          </div>
        </div>

      </div>
    </section>

    <!-- "WHAT OUR CLIENTS SAY" Section -->
    <section class="work-testimonials-section">
      <div class="container text-center">
        
        <div class="section-tag-red">WHAT OUR CLIENTS SAY</div>

        <div class="work-testimonial-slider-box">
          <button class="slider-circle-btn prev-btn" id="prevClientBtn" aria-label="Previous Testimonial">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
          </button>

          <div class="testimonial-single-card">
            <div class="quote-icon-container">
              <span class="quote-mark-red">“</span>
            </div>
            <p class="testimonial-main-text">
              My Brand Makers understood our vision and turned it into impressive results. Their strategies, communication, and execution are top-notch. Highly recommended!
            </p>
            <div class="client-author-block">
              <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=150" alt="Rohit Sharma" class="client-avatar-round" width="44" height="44" loading="lazy">
              <div class="client-text-info">
                <h4 class="client-person-name">Rohit Sharma</h4>
                <p class="client-person-role">Founder, Formula 41</p>
              </div>
            </div>
          </div>

          <button class="slider-circle-btn next-btn" id="nextClientBtn" aria-label="Next Testimonial">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
          </button>
        </div>

      </div>
    </section>

    <!-- Bottom Dark CTA Banner -->
    <section class="work-cta-banner-section">
      <div class="container">
        <div class="cta-banner-box">
          <div class="cta-banner-content">
            <div class="cta-rocket-badge">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </div>
            <div class="cta-banner-text">
              <h2 class="cta-banner-title">Let's Build Your Next Success Story</h2>
              <p class="cta-banner-sub">Have a project in mind? Let's create impact together.</p>
            </div>
          </div>

          <div class="cta-banner-buttons">
            <button class="btn btn-primary open-modal-btn btn-lg">
              Book a Free Strategy Call
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
            <button class="btn btn-white open-modal-btn btn-lg">
              Work With Us
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
          </div>
        </div>
      </div>
    </section>

  </main>

  <script>
    // Testimonial Carousel Script for "WHAT OUR CLIENTS SAY"
    document.addEventListener('DOMContentLoaded', function() {
      const testimonials = [
        {
          quote: "My Brand Makers understood our vision and turned it into impressive results. Their strategies, communication, and execution are top-notch. Highly recommended!",
          name: "Rohit Sharma",
          role: "Founder, Formula 41",
          avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=150"
        },
        {
          quote: "Working with My Brand Makers scaled our direct-to-consumer sales beyond our forecasts. Their performance marketing team is truly exceptional.",
          name: "Amit Patel",
          role: "Co-Founder, Ashwaveda",
          avatar: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=150"
        },
        {
          quote: "From creative design to media buying, they execute like a true growth partner. Our ROAS saw an immediate and sustained 3.5X surge.",
          name: "Pooja Verma",
          role: "Marketing Head, Draax Fashion",
          avatar: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&q=80&w=150"
        }
      ];

      let currentIndex = 0;
      const quoteEl = document.querySelector('.testimonial-main-text');
      const nameEl = document.querySelector('.client-person-name');
      const roleEl = document.querySelector('.client-person-role');
      const avatarEl = document.querySelector('.client-avatar-round');
      const prevBtn = document.getElementById('prevClientBtn');
      const nextBtn = document.getElementById('nextClientBtn');

      function updateTestimonial(index) {
        if (!quoteEl || !nameEl || !roleEl || !avatarEl) return;
        const t = testimonials[index];
        quoteEl.style.opacity = 0;
        setTimeout(() => {
          quoteEl.textContent = t.quote;
          nameEl.textContent = t.name;
          roleEl.textContent = t.role;
          avatarEl.src = t.avatar;
          quoteEl.style.opacity = 1;
        }, 150);
      }

      if (prevBtn) {
        prevBtn.addEventListener('click', () => {
          currentIndex = (currentIndex - 1 + testimonials.length) % testimonials.length;
          updateTestimonial(currentIndex);
        });
      }

      if (nextBtn) {
        nextBtn.addEventListener('click', () => {
          currentIndex = (currentIndex + 1) % testimonials.length;
          updateTestimonial(currentIndex);
        });
      }
    });
  </script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
