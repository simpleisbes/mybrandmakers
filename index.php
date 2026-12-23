<?php
$page = 'home';
$title = 'My Brand Makers | Performance Marketing Agency for D2C Brands';
$description = 'We drive traffic, build brands, and grow sales for D2C brands through data-driven performance marketing strategies.';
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
</head>
<body class="page-home">

<?php require_once __DIR__ . '/includes/header.php'; ?>

  <!-- Main Content -->
  <main>
    <!-- Hero Section (Redesigned Top View) -->
    <section class="hero-redesign-section" id="hero">
      <div class="container hero-redesign-container">
        <div class="hero-redesign-grid">
          <!-- Hero Left Column -->
          <div class="hero-redesign-content">
            <div class="hero-badge-pill">
              Performance Marketing Agency for D2C &amp; Wellness Brands
            </div>

            <h1 class="hero-main-title">
              Turn Your Brand Into a<br>
              <span class="hero-title-accent">
                Profitable Growth Machine
                <svg class="title-swoosh" viewBox="0 0 280 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M3 11C65 4 195 3 277 7C210 12 95 13 3 11Z" fill="#D60B16"/>
                </svg>
              </span>
            </h1>

            <p class="hero-description">
              We help D2C, Ayurvedic and Wellness brands generate consistent sales, higher ROAS and sustainable growth through performance marketing.
            </p>

            <!-- 4 Micro Value Pillars -->
            <div class="hero-pillars-row">
              <div class="pillar-item">
                <div class="pillar-icon">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D60B16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="13" width="5" height="8" rx="1"/>
                    <rect x="9.5" y="8" width="5" height="13" rx="1"/>
                    <rect x="17" y="3" width="5" height="18" rx="1"/>
                  </svg>
                </div>
                <span class="pillar-label">More Sales</span>
              </div>
              <div class="pillar-divider"></div>

              <div class="pillar-item">
                <div class="pillar-icon">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D60B16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <circle cx="12" cy="12" r="6"/>
                    <circle cx="12" cy="12" r="2"/>
                  </svg>
                </div>
                <span class="pillar-label">Higher ROAS</span>
              </div>
              <div class="pillar-divider"></div>

              <div class="pillar-item">
                <div class="pillar-icon">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D60B16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="3" width="15" height="13" rx="1"/>
                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                    <circle cx="5.5" cy="18.5" r="2.5"/>
                    <circle cx="18.5" cy="18.5" r="2.5"/>
                  </svg>
                </div>
                <span class="pillar-label">Lower RTO</span>
              </div>
              <div class="pillar-divider"></div>

              <div class="pillar-item">
                <div class="pillar-icon">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D60B16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
                    <polyline points="17 6 23 6 23 12"/>
                  </svg>
                </div>
                <span class="pillar-label">Profitable Growth</span>
              </div>
            </div>

            <!-- CTA Actions -->
            <div class="hero-actions-group">
              <button class="btn-growth-primary open-modal-btn">
                Get a Free Growth Plan
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
              </button>
              <a href="./work.php" class="btn-growth-secondary">
                See Our Results
                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 3 20 12 6 21 6 3"/></svg>
              </a>
            </div>
          </div>

          <!-- Hero Right Column — Visual Showcase with Live Oscillating Counters -->
          <div class="hero-visual-column">
            <div class="hero-person-stage" id="heroStage">
              <img src="./assets/images/hero-graphic-clean.png" alt="My Brand Makers Performance Marketing Showcase" class="hero-person-graphic hero-collage-img">
              
              <!-- Floating Counter 1: ROAS (Top Right) -->
              <div class="hero-metric-pill metric-roas" id="pillRoas">
                <div class="metric-icon-box">
                  <!-- Bar chart icon -->
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="#E62E2D">
                    <rect x="2" y="14" width="4" height="7" rx="1"/>
                    <rect x="8" y="10" width="4" height="11" rx="1"/>
                    <rect x="14" y="6" width="4" height="15" rx="1"/>
                    <rect x="20" y="2" width="4" height="19" rx="1"/>
                  </svg>
                </div>
                <div class="metric-text-box">
                  <span class="metric-lbl">ROAS</span>
                  <div class="metric-val-row">
                    <span class="metric-num" id="counterRoas">6.8x</span>
                    <span class="metric-arrow arrow-up">↗</span>
                  </div>
                </div>
              </div>

              <!-- Floating Counter 2: Sales (Middle Left) -->
              <div class="hero-metric-pill metric-sales" id="pillSales">
                <div class="metric-icon-box">
                  <!-- Shopping cart icon -->
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                  </svg>
                </div>
                <div class="metric-text-box">
                  <span class="metric-lbl">Sales</span>
                  <div class="metric-val-row">
                    <span class="metric-num" id="counterSales">+312%</span>
                    <span class="metric-arrow arrow-up">↗</span>
                  </div>
                </div>
              </div>

              <!-- Floating Counter 3: RTO (Bottom Right) -->
              <div class="hero-metric-pill metric-rto" id="pillRto">
                <div class="metric-icon-box">
                  <!-- 3D Box / Package icon -->
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                    <line x1="12" y1="22.08" x2="12" y2="12"/>
                  </svg>
                </div>
                <div class="metric-text-box">
                  <span class="metric-lbl">RTO</span>
                  <div class="metric-val-row">
                    <span class="metric-num" id="counterRto">-60%</span>
                    <span class="metric-arrow arrow-down">↓</span>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>

        <!-- Trusted By Brands Bottom Bar -->
        <div class="hero-bottom-ticker">
          <div class="ticker-left-label">
            <span class="ticker-title">Trusted by</span>
            <span class="ticker-subtitle">Growing Brands</span>
          </div>
          <div class="ticker-divider"></div>
          <div class="ticker-logos-track">
            <a href="https://ashwaveda.com" target="_blank" rel="noopener noreferrer" class="ticker-logo-brand logo-ashwa">
              <svg class="leaf-emblem" viewBox="0 0 24 24" width="22" height="22" fill="#1b4332">
                <path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22l1-2.3A9.49 9.49 0 0 0 12 21c7.73 0 10-9 10-9s-4 0-5-4M6.71 18.5c1.47-3.15 3.32-6.24 7.29-7.5-3.32 3.1-4.8 6.55-5.54 9.15l-1.75-1.65z"/>
              </svg>
              <span>ASHWAVEDA<sup>®</sup></span>
            </a>
            <div class="ticker-logo-brand logo-formula">
              <span>FORMULA 41<sup>®</sup></span>
            </div>
            <div class="ticker-logo-brand logo-alpha">
              <span>Alpha Joshh<sup>®</sup></span>
            </div>
            <div class="ticker-logo-brand logo-splice">
              <span>SPLICE PLY<sup>®</sup></span>
            </div>
            <div class="ticker-logo-brand logo-draax">
              <span class="draax-main">DRAAX<sup>®</sup></span>
              <span class="draax-sub">FASHION</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Services Section (Redesigned Second Section) -->
    <section class="services-redesign-section" id="services">
      <div class="container services-redesign-container">
        <div class="services-redesign-grid">
          <!-- Left Header Column -->
          <div class="services-header-col">
            <div class="services-badge-label">
              <span class="badge-red-dash"></span>
              <span class="badge-label-text">Our Services</span>
            </div>
            <h2 class="services-main-heading">
              Complete Growth<br>
              Solutions for<br>
              <span class="services-accent-text">
                D2C Brands.
                <svg class="services-swoosh" viewBox="0 0 200 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M2 11C48 4 140 3 198 7C148 12 70 13 2 11Z" fill="#D60B16"/>
                </svg>
              </span>
            </h2>
          </div>

          <!-- Right Cards Grid -->
          <div class="services-cards-grid">
            <!-- Card 1: Performance Marketing -->
            <a href="./ecommerce-marketing.php" class="service-growth-card">
              <div class="service-card-top">
                <div class="service-growth-icon">
                  <img src="./assets/images/service-icon-performance-clean.png" alt="Performance Marketing" class="service-icon-img">
                </div>
                <h3 class="service-growth-title">Performance<br>Marketing</h3>
                <p class="service-growth-desc">Sales, ROAS &amp; Profitable Growth</p>
              </div>
              <div class="service-card-bottom">
                <span class="service-arrow-btn" aria-label="Explore Performance Marketing">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
              </div>
            </a>

            <!-- Card 2: Meta & Google Ads -->
            <a href="./social-media-marketing.php" class="service-growth-card">
              <div class="service-card-top">
                <div class="service-growth-icon">
                  <img src="./assets/images/service-icon-meta-google-clean.png" alt="Meta & Google Ads" class="service-icon-img icon-meta-google">
                </div>
                <h3 class="service-growth-title">Meta &amp;<br>Google Ads</h3>
                <p class="service-growth-desc">High-ROI Campaigns That Drive Sales</p>
              </div>
              <div class="service-card-bottom">
                <span class="service-arrow-btn" aria-label="Explore Meta & Google Ads">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
              </div>
            </a>

            <!-- Card 3: Shopify & E-commerce -->
            <a href="./website-designing.php" class="service-growth-card">
              <div class="service-card-top">
                <div class="service-growth-icon">
                  <img src="./assets/images/service-icon-shopify-clean.png" alt="Shopify & E-commerce" class="service-icon-img">
                </div>
                <h3 class="service-growth-title">Shopify &amp;<br>E-commerce</h3>
                <p class="service-growth-desc">Build, Optimize &amp; Scale Your Online Store</p>
              </div>
              <div class="service-card-bottom">
                <span class="service-arrow-btn" aria-label="Explore Shopify & E-commerce">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
              </div>
            </a>

<?php /* Hidden as requested (Influencer Marketing card):
            <!-- Card 4: Influencer Marketing -->
            <a href="./influencer-marketing.php" class="service-growth-card">
              <div class="service-card-top">
                <div class="service-growth-icon">
                  <img src="./assets/images/service-icon-influencer-clean.png" alt="Influencer Marketing" class="service-icon-img">
                </div>
                <h3 class="service-growth-title">Influencer<br>Marketing</h3>
                <p class="service-growth-desc">Right Creators for Real Business Growth</p>
              </div>
              <div class="service-card-bottom">
                <span class="service-arrow-btn" aria-label="Explore Influencer Marketing">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
              </div>
            </a>
*/ ?>
          </div>
        </div>
      </div>
    </section>

    <!-- Ad Spend Calculator Section (Redesigned Third Section) -->
    <section class="calculator-section" id="calculator">
      <div class="container">
        <div class="calculator-card">
          <div class="calc-grid">
            
            <!-- Left Column: Controls & Sliders -->
            <div class="calc-controls-col">
              <h2 class="calc-main-title">Ad Spend Calculator</h2>
              <p class="calc-subtitle" id="calcSubtitle">
                Estimate the revenue your ad budget could generate at different ROAS levels.
              </p>

              <!-- Goal Selector Tabs -->
              <div class="calc-goal-group">
                <span class="calc-field-label">Primary goal</span>
                <div class="calc-tabs-row" role="tablist">
                  <button type="button" class="calc-tab-btn active" data-goal="sales" onclick="window.switchCalcGoal('sales', this)" role="tab" aria-selected="true">Sales</button>
                  <button type="button" class="calc-tab-btn" data-goal="apps" onclick="window.switchCalcGoal('apps', this)" role="tab" aria-selected="false">App installs</button>
                </div>
              </div>

              <!-- Shared Slider: Monthly ad spend -->
              <div class="calc-slider-block">
                <div class="calc-slider-header">
                  <span class="calc-slider-label">Monthly ad spend</span>
                  <span class="calc-slider-value" id="valSpend">₹1,50,000</span>
                </div>
                <input type="range" class="calc-range-input" id="inputSpend" min="25000" max="1000000" step="25000" value="150000" oninput="window.updateCalculator()">
              </div>

              <!-- Tab Specific Sliders: Sales Goal -->
              <div class="calc-goal-sliders" id="slidersSales">
                <div class="calc-slider-block">
                  <div class="calc-slider-header">
                    <span class="calc-slider-label">Target ROAS</span>
                    <span class="calc-slider-value" id="valRoas">4.0X</span>
                  </div>
                  <input type="range" class="calc-range-input" id="inputRoas" min="1.5" max="10.0" step="0.1" value="4.0" oninput="window.updateCalculator()">
                </div>
              </div>

              <!-- Tab Specific Sliders: App installs Goal -->
              <div class="calc-goal-sliders" id="slidersApps" style="display: none;">
                <div class="calc-slider-block">
                  <div class="calc-slider-header">
                    <span class="calc-slider-label">Cost per install (CPI)</span>
                    <span class="calc-slider-value" id="valCpi">₹50</span>
                  </div>
                  <input type="range" class="calc-range-input" id="inputCpi" min="10" max="250" step="5" value="50" oninput="window.updateCalculator()">
                </div>
                <div class="calc-slider-block">
                  <div class="calc-slider-header">
                    <span class="calc-slider-label">Install-to-sign-up rate</span>
                    <span class="calc-slider-value" id="valAppRate">30%</span>
                  </div>
                  <input type="range" class="calc-range-input" id="inputAppRate" min="5" max="70" step="1" value="30" oninput="window.updateCalculator()">
                </div>
              </div>
            </div>

            <!-- Right Column: Projection Live Display Box -->
            <div class="calc-projection-col">
              <div class="calc-projection-box">
                <span class="proj-badge-label" id="projHeading">PROJECTED MONTHLY REVENUE</span>
                
                <div class="proj-highlight-number" id="projMainNumber">₹6,00,000</div>
                <div class="proj-subtext" id="projSubtext">≈ ₹4,50,000 above ad spend</div>

                <!-- 3 Metric Tiles -->
                <div class="proj-tiles-row">
                  <div class="proj-tile">
                    <span class="proj-tile-label" id="tile1Label">ROAS</span>
                    <span class="proj-tile-val" id="tile1Val">4.0X</span>
                  </div>
                  <div class="proj-tile">
                    <span class="proj-tile-label" id="tile2Label">AD SPEND</span>
                    <span class="proj-tile-val" id="tile2Val">₹1.5L</span>
                  </div>
                  <div class="proj-tile">
                    <span class="proj-tile-label" id="tile3Label">RETURN PER ₹1</span>
                    <span class="proj-tile-val" id="tile3Val">₹4.0</span>
                  </div>
                </div>

                <!-- Interactive Comparison Bar Chart -->
                <div class="proj-chart-container">
                  <div class="proj-bar-wrapper">
                    <span class="bar-val-label" id="bar1ValLabel">₹1.5L</span>
                    <div class="proj-bar bar-muted" id="bar1Track" style="height: 38px;"></div>
                    <span class="bar-axis-label" id="bar1AxisLabel">Spend</span>
                  </div>
                  <div class="proj-bar-wrapper">
                    <span class="bar-val-label" id="bar2ValLabel">₹6L</span>
                    <div class="proj-bar bar-cyan" id="bar2Track" style="height: 82px;"></div>
                    <span class="bar-axis-label" id="bar2AxisLabel">Revenue</span>
                  </div>
                </div>

                <!-- Action Button -->
                <button type="button" class="btn-calc-cta open-modal-btn">
                  Get my real projection <span>→</span>
                </button>

                <p class="proj-disclaimer">
                  Illustrative estimate, not a guarantee. Actual results vary by industry, offer &amp; creative.
                </p>
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>

    <!-- Immediate Bulletproof Calculator Controller -->
    <script>
    (function() {
      var currentGoal = 'sales';

      window.switchCalcGoal = function(goal, el) {
        currentGoal = goal;
        var tabs = document.querySelectorAll('.calc-tab-btn');
        tabs.forEach(function(t) {
          t.classList.remove('active');
          t.setAttribute('aria-selected', 'false');
        });
        if (el) {
          el.classList.add('active');
          el.setAttribute('aria-selected', 'true');
        }

        var sSales = document.getElementById('slidersSales');
        var sApps = document.getElementById('slidersApps');
        var sub = document.getElementById('calcSubtitle');

        if (sSales) sSales.style.display = (goal === 'sales') ? 'block' : 'none';
        if (sApps) sApps.style.display = (goal === 'apps') ? 'block' : 'none';

        if (sub) {
          if (goal === 'sales') {
            sub.textContent = 'Estimate the revenue your ad budget could generate at different ROAS levels.';
          } else if (goal === 'apps') {
            sub.textContent = 'Estimate how many app installs and sign-ups your budget could drive.';
          }
        }

        window.updateCalculator();
      };

      function formatINR(val) {
        return '₹' + Number(val).toLocaleString('en-IN');
      }

      function formatCompactINR(val) {
        if (val >= 10000000) {
          var cr = (val / 10000000).toFixed(1).replace('.0', '');
          return '₹' + cr + 'Cr';
        }
        if (val >= 100000) {
          var l = (val / 100000).toFixed(1).replace('.0', '');
          return '₹' + l + 'L';
        }
        if (val >= 1000) {
          var k = (val / 1000).toFixed(0);
          return '₹' + k + 'k';
        }
        return '₹' + val;
      }

      function updateSliderFill(input) {
        if (!input) return;
        var min = parseFloat(input.min) || 0;
        var max = parseFloat(input.max) || 100;
        var val = parseFloat(input.value) || 0;
        var percent = ((val - min) / (max - min)) * 100;
        input.style.background = 'linear-gradient(to right, #E62E2D ' + percent + '%, rgba(255, 255, 255, 0.18) ' + percent + '%)';
      }

      window.updateCalculator = function() {
        var inputSpend = document.getElementById('inputSpend');
        var valSpend = document.getElementById('valSpend');

        var projHeading = document.getElementById('projHeading');
        var projMainNumber = document.getElementById('projMainNumber');
        var projSubtext = document.getElementById('projSubtext');

        var tile1Label = document.getElementById('tile1Label');
        var tile1Val = document.getElementById('tile1Val');
        var tile2Label = document.getElementById('tile2Label');
        var tile2Val = document.getElementById('tile2Val');
        var tile3Label = document.getElementById('tile3Label');
        var tile3Val = document.getElementById('tile3Val');

        var bar1ValLabel = document.getElementById('bar1ValLabel');
        var bar1Track = document.getElementById('bar1Track');
        var bar1AxisLabel = document.getElementById('bar1AxisLabel');
        var bar2ValLabel = document.getElementById('bar2ValLabel');
        var bar2Track = document.getElementById('bar2Track');
        var bar2AxisLabel = document.getElementById('bar2AxisLabel');

        if (!inputSpend) return;
        var spend = parseFloat(inputSpend.value) || 150000;
        if (valSpend) valSpend.textContent = formatINR(spend);
        updateSliderFill(inputSpend);

        if (currentGoal === 'sales') {
          var inputRoas = document.getElementById('inputRoas');
          var valRoas = document.getElementById('valRoas');
          var roas = inputRoas ? (parseFloat(inputRoas.value) || 4.0) : 4.0;
          if (valRoas) valRoas.textContent = roas.toFixed(1) + 'X';
          updateSliderFill(inputRoas);

          var revenue = Math.round(spend * roas);
          var profit = revenue - spend;

          if (projHeading) projHeading.textContent = 'PROJECTED MONTHLY REVENUE';
          if (projMainNumber) projMainNumber.textContent = formatINR(revenue);
          if (projSubtext) projSubtext.textContent = '≈ ' + formatINR(profit) + ' above ad spend';

          if (tile1Label) tile1Label.textContent = 'ROAS';
          if (tile1Val) tile1Val.textContent = roas.toFixed(1) + 'X';
          if (tile2Label) tile2Label.textContent = 'AD SPEND';
          if (tile2Val) tile2Val.textContent = formatCompactINR(spend);
          if (tile3Label) tile3Label.textContent = 'RETURN PER ₹1';
          if (tile3Val) tile3Val.textContent = '₹' + roas.toFixed(1);

          if (bar1ValLabel) bar1ValLabel.textContent = formatCompactINR(spend);
          if (bar1AxisLabel) bar1AxisLabel.textContent = 'Spend';
          if (bar1Track) {
            var spendRatio = Math.max(0.18, Math.min(1, spend / Math.max(revenue, 1)));
            bar1Track.style.height = Math.round(spendRatio * 85) + 'px';
          }

          if (bar2ValLabel) bar2ValLabel.textContent = formatCompactINR(revenue);
          if (bar2AxisLabel) bar2AxisLabel.textContent = 'Revenue';
          if (bar2Track) bar2Track.style.height = '85px';

        } else if (currentGoal === 'apps') {
          var inputCpi = document.getElementById('inputCpi');
          var valCpi = document.getElementById('valCpi');
          var inputAppRate = document.getElementById('inputAppRate');
          var valAppRate = document.getElementById('valAppRate');

          var cpi = inputCpi ? (parseFloat(inputCpi.value) || 50) : 50;
          var appRate = inputAppRate ? (parseFloat(inputAppRate.value) || 30) : 30;
          if (valCpi) valCpi.textContent = formatINR(cpi);
          if (valAppRate) valAppRate.textContent = appRate + '%';
          updateSliderFill(inputCpi);
          updateSliderFill(inputAppRate);

          var estInstalls = Math.round(spend / cpi);
          var signups = Math.round(estInstalls * (appRate / 100));
          var cps = signups > 0 ? Math.round(spend / signups) : 0;

          if (projHeading) projHeading.textContent = 'ESTIMATED MONTHLY APP INSTALLS';
          if (projMainNumber) projMainNumber.textContent = estInstalls.toLocaleString('en-IN') + ' installs';
          if (projSubtext) projSubtext.textContent = '≈ ' + signups.toLocaleString('en-IN') + ' sign-ups at ' + appRate + '% install-to-sign-up';

          if (tile1Label) tile1Label.textContent = 'COST PER INSTALL';
          if (tile1Val) tile1Val.textContent = formatINR(cpi);
          if (tile2Label) tile2Label.textContent = 'SIGN-UPS';
          if (tile2Val) tile2Val.textContent = signups.toLocaleString('en-IN');
          if (tile3Label) tile3Label.textContent = 'COST PER SIGN-UP';
          if (tile3Val) tile3Val.textContent = formatINR(cps);

          if (bar1ValLabel) bar1ValLabel.textContent = estInstalls.toLocaleString('en-IN');
          if (bar1AxisLabel) bar1AxisLabel.textContent = 'Installs';
          if (bar1Track) bar1Track.style.height = '85px';

          var signupRatio = Math.max(0.18, Math.min(1, signups / Math.max(estInstalls, 1)));
          if (bar2ValLabel) bar2ValLabel.textContent = signups.toLocaleString('en-IN');
          if (bar2AxisLabel) bar2AxisLabel.textContent = 'Sign-ups';
          if (bar2Track) bar2Track.style.height = Math.round(signupRatio * 85) + 'px';
        }
      };

      // Run on DOM ready or immediate
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', window.updateCalculator);
      } else {
        window.updateCalculator();
      }
    })();
    </script>

    <!-- SECTION 4: DIGITAL MARKETING COURSE (Learn, Build & Launch) -->
    <section class="home-course-feature-section" id="courseSection">
      <div class="container home-feature-container">
        <div class="home-course-feature-card">
          <div class="home-course-grid">
            
            <!-- Left Column: Video Thumbnail with Micro Floating Pills -->
            <div class="home-course-visual-col">
              <div class="home-course-video-thumb">
                <img src="./assets/images/home-course-preview.jpg" alt="Digital Marketing Course Student" class="home-course-img">
                <div class="home-video-play-btn" aria-label="Watch Course Preview">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 3 20 12 6 21 6 3"/></svg>
                </div>
                <!-- Micro Floating Pills -->
                <div class="course-pill-tag tag-start-brand">
                  <span class="pill-tag-icon">🚀</span>
                  <div class="pill-tag-text">
                    <span class="pill-tag-bold">Start</span>
                    <span class="pill-tag-sub">Your Own Brand</span>
                  </div>
                </div>
                <div class="course-pill-tag tag-freelancer">
                  <span class="pill-tag-icon">👥</span>
                  <div class="pill-tag-text">
                    <span class="pill-tag-bold">Work as a</span>
                    <span class="pill-tag-sub">Freelancer</span>
                  </div>
                </div>
                <div class="course-pill-tag tag-income">
                  <span class="pill-tag-icon">📊</span>
                  <div class="pill-tag-text">
                    <span class="pill-tag-bold">Generate</span>
                    <span class="pill-tag-sub">Your Own Income</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Middle Column: Course Details & Checklist -->
            <div class="home-course-details-col">
              <span class="home-badge-tag-red">DIGITAL MARKETING COURSE</span>
              <h2 class="home-card-headline">
                Learn, Build &amp; Launch<br>
                <span class="headline-accent-red">Your Own Brand</span>
              </h2>
              <p class="home-card-subtext">
                A practical, hands-on program to help you master digital marketing, start your own brand and also work as a freelancer to earn independently.
              </p>

              <div class="home-check-list">
                <div class="home-check-item">
                  <span class="home-check-badge">✓</span>
                  <span class="check-item-text"><strong>Launch Your Own Brand</strong> (with our guidance)</span>
                </div>
                <div class="home-check-item">
                  <span class="home-check-badge">✓</span>
                  <span class="check-item-text"><strong>Learn Practical, Real-World Skills</strong> (No online classes)</span>
                </div>
                <div class="home-check-item">
                  <span class="home-check-badge">✓</span>
                  <span class="check-item-text"><strong>Work as a Freelance Marketer</strong> &amp; Earn Independently</span>
                </div>
                <div class="home-check-item">
                  <span class="home-check-badge">✓</span>
                  <span class="check-item-text"><strong>Personal Mentorship</strong> &amp; Business Support</span>
                </div>
              </div>
            </div>

            <!-- Right Column: Batch Info & CTA -->
            <div class="home-course-action-col">
              <div class="course-batch-widget">
                <div class="batch-students-highlight">
                  <div class="batch-icon-users">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D60B16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                      <circle cx="9" cy="7" r="4"/>
                      <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                  </div>
                  <div class="batch-students-text">
                    <span class="batch-only-label">Only</span>
                    <span class="batch-count-num">15 Students</span>
                    <span class="batch-per-label">Per Batch</span>
                  </div>
                </div>

                <div class="batch-start-date-box">
                  <div class="calendar-icon-red">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#D60B16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                      <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                      <line x1="16" y1="2" x2="16" y2="6"/>
                      <line x1="8" y1="2" x2="8" y2="6"/>
                      <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                  </div>
                  <div class="date-details">
                    <span class="date-label">Next Batch Starts</span>
                    <span class="date-value">10th September</span>
                  </div>
                </div>

                <a href="./courses.php" class="home-course-apply-btn">
                  <span>Apply for the Next Batch</span>
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                </a>
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 5: OUR TEAM (The Growth Team Behind Your Brand) -->
    <section class="home-team-feature-section" id="teamSection">
      <div class="container home-feature-container">
        <div class="home-team-feature-card">
          <div class="home-team-grid">
            
            <!-- Left Info Column -->
            <div class="home-team-content-col">
              <span class="home-badge-tag-red">OUR TEAM</span>
              <h2 class="home-card-headline">
                The Growth Team<br>
                Behind Your Brand
              </h2>
              <p class="home-card-subtext team-subtext">
                A team of marketers, strategists, designers and growth experts who are obsessed with one goal — your brand's success.
              </p>
            </div>

            <!-- Right Visual Column: Team Group Photo -->
            <div class="home-team-visual-col">
              <div class="home-team-photo-stage">
                <img src="./assets/images/home-team-showcase.jpg" alt="My Brand Makers Growth Team" class="home-team-img">
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>

    <!-- Online Sales & Conversions Feature Section -->
    <section class="online-sales-section" id="onlineSales">
      <div class="container online-sales-container">
        
        <!-- Top Block: Turn Website Traffic Into Real Sales -->
        <div class="sales-traffic-block">
          <div class="sales-badge-header">
            <span class="badge-accent-dash"></span>
            <span class="sales-badge-text">ONLINE SALES</span>
            <span class="badge-accent-dash"></span>
          </div>

          <h2 class="sales-main-heading">
            Turn Website Traffic Into <span class="sales-accent-word">Real Sales
              <svg class="sales-title-swoosh" viewBox="0 0 160 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2 10C40 3 115 3 158 6C118 10 56 11 2 10Z" fill="#D60B16"/>
              </svg>
            </span>
          </h2>

          <div class="sales-features-grid">
            <!-- Feature Card 1 -->
            <div class="sales-feature-card">
              <div class="sales-card-icon">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#D60B16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10"/>
                  <circle cx="12" cy="12" r="6"/>
                  <circle cx="12" cy="12" r="2"/>
                </svg>
              </div>
              <h3 class="sales-card-title">Retarget<br>Website Visitors</h3>
            </div>

            <!-- Feature Card 2 -->
            <div class="sales-feature-card">
              <div class="sales-card-icon">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#D60B16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/>
                  <path d="M12 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                  <path d="M6 18a6 6 0 0 1 12 0"/>
                </svg>
              </div>
              <h3 class="sales-card-title">Bring Back<br>Interested Customers</h3>
            </div>

            <!-- Feature Card 3 -->
            <div class="sales-feature-card">
              <div class="sales-card-icon">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#D60B16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                </svg>
              </div>
              <h3 class="sales-card-title">Generate Orders<br>via WhatsApp</h3>
            </div>

            <!-- Feature Card 4 -->
            <div class="sales-feature-card">
              <div class="sales-card-icon">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#D60B16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="9" cy="21" r="1"/>
                  <circle cx="20" cy="21" r="1"/>
                  <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
              </div>
              <h3 class="sales-card-title">Recover<br>Abandoned Carts</h3>
            </div>
          </div>
        </div>

        <!-- Bottom Block: The Learning Journey - From Learning to Earning -->
        <div class="learning-journey-block">
          <div class="journey-grid">
            <!-- Left Info Column -->
            <div class="journey-left-col">
              <span class="journey-micro-tag">THE LEARNING JOURNEY</span>
              <h2 class="journey-main-heading">
                From Learning<br>
                to <span class="journey-accent-word">Earning</span>
              </h2>
              <p class="journey-desc">
                A step-by-step, practical journey to help you build skills, launch your brand and start generating income.
              </p>
            </div>

            <!-- Right Steps Row -->
            <div class="journey-steps-track">
              <!-- Step 01 -->
              <div class="journey-step-card">
                <span class="step-badge-number">01</span>
                <div class="journey-card-icon">
                  <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#D60B16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
                    <line x1="8" y1="21" x2="16" y2="21"/>
                    <line x1="12" y1="17" x2="12" y2="21"/>
                  </svg>
                </div>
                <h4 class="journey-step-title">Learn<br>High-Income<br>Skills</h4>
              </div>

              <div class="journey-arrow-indicator" aria-hidden="true">→</div>

              <!-- Step 02 -->
              <div class="journey-step-card">
                <span class="step-badge-number">02</span>
                <div class="journey-card-icon">
                  <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#D60B16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                    <line x1="12" y1="22.08" x2="12" y2="12"/>
                  </svg>
                </div>
                <h4 class="journey-step-title">Build Your<br>Own Brand /<br>Portfolio</h4>
              </div>

              <div class="journey-arrow-indicator" aria-hidden="true">→</div>

              <!-- Step 03 -->
              <div class="journey-step-card">
                <span class="step-badge-number">03</span>
                <div class="journey-card-icon">
                  <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#D60B16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                  </svg>
                </div>
                <h4 class="journey-step-title">Get Clients<br>or Generate<br>Sales</h4>
              </div>

              <div class="journey-arrow-indicator" aria-hidden="true">→</div>

              <!-- Step 04 -->
              <div class="journey-step-card">
                <span class="step-badge-number">04</span>
                <div class="journey-card-icon">
                  <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#D60B16" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="19" x2="12" y2="5"/>
                    <polyline points="5 12 12 5 19 12"/>
                    <path d="M2 20h20"/>
                  </svg>
                </div>
                <h4 class="journey-step-title">Scale Your<br>Income</h4>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- Our Work / Case Studies Section (Hidden as requested) -->
    <!-- <section class="work-section" id="work"> -->
    <section class="work-section" id="work" style="display: none !important;">
      <div class="container">
        <div class="work-grid">
          <!-- Work Left Content -->
          <div class="work-content">
            <span class="section-tag tag-red">OUR WORK</span>
            <h2 class="section-title text-white">Real Brands.<br>Real Results.</h2>
            <p class="work-desc">
              We don't believe in vanity metrics. We focus on what matters — revenue, ROAS and long-term growth.
            </p>
            <a href="#work" class="btn btn-light btn-lg">
              View Case Studies
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M5 12h14M12 5l7 7-7 7" />
              </svg>
            </a>

            <!-- Slider Nav Controls -->
            <div class="carousel-controls">
              <button class="carousel-btn prev-btn" id="prevCaseBtn" aria-label="Previous case study">‹</button>
              <button class="carousel-btn next-btn" id="nextCaseBtn" aria-label="Next case study">›</button>
            </div>
          </div>

          <!-- Work Right Cards Carousel -->
          <div class="case-studies-carousel" id="caseCarousel">
            <!-- Card 1: Ashwaveda -->
            <div class="case-card active">
              <div class="case-card-inner">
                <div class="case-brand-header">
                  <a href="https://ashwaveda.com" aria-disabled="true" target="_blank" rel="noopener noreferrer"
                    class="brand-logo-item ashwaveda" style="font-size: 20px;">ASHWAVEDA</a>
                </div>
                <div class="case-image-wrapper">
                  <img src="./assets/images/ashwa-products.jpeg" alt="Ashwaveda Case Study" class="case-real-img">
                </div>
                <div class="case-stats-grid">
                  <div class="case-stat">
                    <span class="case-stat-value">6.4x</span>
                    <span class="case-stat-label">ROAS Achieved</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">210%</span>
                    <span class="case-stat-label">Increase in Sales</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">180%</span>
                    <span class="case-stat-label">Increase in Revenue</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">32%</span>
                    <span class="case-stat-label">Reduction in CPA</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Card 2: Formula 41 Gold -->
            <div class="case-card">
              <div class="case-card-inner">
                <div class="case-brand-header">
                  <a href="#" target="_blank" aria-disabled="true" rel="noopener noreferrer"
                    class="brand-logo-item formula-gold" style="font-size: 20px;">FORMULA 41 GOLD</a>
                </div>
                <div class="case-image-wrapper">
                  <img src="./assets/images/f-41-products.jpeg" alt="Formula 41 Gold Case Study" class="case-real-img">
                </div>
                <div class="case-stats-grid">
                  <div class="case-stat">
                    <span class="case-stat-value">5.8x</span>
                    <span class="case-stat-label">ROAS Achieved</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">195%</span>
                    <span class="case-stat-label">Increase in Sales</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">165%</span>
                    <span class="case-stat-label">Increase in Revenue</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">28%</span>
                    <span class="case-stat-label">Reduction in CPA</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Card 3: Fabrio -->
            <div class="case-card">
              <div class="case-card-inner">
                <div class="case-brand-header">
                  <a href="#" target="_blank" aria-disabled="true" rel="noopener noreferrer"
                    class="brand-logo-item fabrio" style="font-size: 21px;">FABRIO</a>
                </div>
                <div class="case-image-wrapper">
                  <img src="./assets/images/fabrio.jpeg" alt="Fabrio Clothes Case Study" class="case-real-img">
                </div>
                <div class="case-stats-grid">
                  <div class="case-stat">
                    <span class="case-stat-value">6.1x</span>
                    <span class="case-stat-label">ROAS Achieved</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">240%</span>
                    <span class="case-stat-label">Increase in Sales</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">210%</span>
                    <span class="case-stat-label">Increase in Revenue</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">35%</span>
                    <span class="case-stat-label">Reduction in CPA</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Card 4: X9 Healthcare -->
            <!-- <div class="case-card">
              <div class="case-card-inner">
                <div class="case-brand-header">
                  <a href="#" target="_blank" rel="noopener noreferrer" class="brand-logo-item x9-health"
                    style="font-size: 20px;">X9 HEALTHCARE</a>
                </div>
                <div class="case-image-wrapper">
                  <img src="./assets/images/x9-healthcare.jpeg" alt="X9 Healthcare Case Study" class="case-real-img">
                </div>
                <div class="case-stats-grid">
                  <div class="case-stat">
                    <span class="case-stat-value">5.5x</span>
                    <span class="case-stat-label">ROAS Achieved</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">175%</span>
                    <span class="case-stat-label">Increase in Sales</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">150%</span>
                    <span class="case-stat-label">Increase in Revenue</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">25%</span>
                    <span class="case-stat-label">Reduction in CPA</span>
                  </div>
                </div>
              </div>
            </div> -->

            <!-- Card 5: Alpha Joshh -->
            <div class="case-card">
              <div class="case-card-inner">
                <div class="case-brand-header">
                  <a href="#" target="_blank" rel="noopener noreferrer" class="brand-logo-item alpha-josshh"
                    style="font-size: 21px;">ALPHA JOSHH</a>
                </div>
                <div class="case-image-wrapper">
                  <img src="./assets/images/alpha-joshh.jpeg" alt="Alpha Joshh Case Study" class="case-real-img">
                </div>
                <div class="case-stats-grid">
                  <div class="case-stat">
                    <span class="case-stat-value">6.8x</span>
                    <span class="case-stat-label">ROAS Achieved</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">260%</span>
                    <span class="case-stat-label">Increase in Sales</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">230%</span>
                    <span class="case-stat-label">Increase in Revenue</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">38%</span>
                    <span class="case-stat-label">Reduction in CPA</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Card 6: KR Ayurveda -->
            <div class="case-card">
              <div class="case-card-inner">
                <div class="case-brand-header">
                  <a href="#" target="_blank" rel="noopener noreferrer" class="brand-logo-item kr-ayurveda"
                    style="font-size: 20px;">KR AYURVEDA</a>
                </div>
                <div class="case-image-wrapper">
                  <img src="./assets/images/kr-products.jpeg" alt="KR Ayurveda Case Study" class="case-real-img">
                </div>
                <div class="case-stats-grid">
                  <div class="case-stat">
                    <span class="case-stat-value">5.9x</span>
                    <span class="case-stat-label">ROAS Achieved</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">188%</span>
                    <span class="case-stat-label">Increase in Sales</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">170%</span>
                    <span class="case-stat-label">Increase in Revenue</span>
                  </div>
                  <div class="case-stat">
                    <span class="case-stat-value">30%</span>
                    <span class="case-stat-label">Reduction in CPA</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Our Process Section -->
    <section class="process-section" id="process">
      <div class="container">
        <div class="text-center section-header-centered">
          <span class="section-tag">OUR PROCESS</span>
          <h2 class="section-title">Our Proven 4-Step Growth Framework</h2>
        </div>

        <div class="process-stepper">
          <div class="stepper-line"></div>
          
          <!-- Step 1 -->
          <div class="step-item">
            <div class="step-icon-wrapper">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
            <h4 class="step-title">01. Discover</h4>
            <p class="step-desc">We understand your brand, audience & market.</p>
          </div>

          <!-- Step 2 -->
          <div class="step-item">
            <div class="step-icon-wrapper">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/><path d="M9 14l2 2 4-4"/></svg>
            </div>
            <h4 class="step-title">02. Strategize</h4>
            <p class="step-desc">We create a data-backed growth strategy.</p>
          </div>

          <!-- Step 3 -->
          <div class="step-item">
            <div class="step-icon-wrapper">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
            </div>
            <h4 class="step-title">03. Execute</h4>
            <p class="step-desc">We launch high-performing campaigns.</p>
          </div>

          <!-- Step 4 -->
          <div class="step-item">
            <div class="step-icon-wrapper">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/><path d="M3 20h18"/></svg>
            </div>
            <h4 class="step-title">04. Scale</h4>
            <p class="step-desc">We optimize, scale & maximize your ROI.</p>
          </div>
        </div>
      </div>
    </section>

<?php /* Hidden as requested (Influencer Marketing section):
    <!-- Influencer Marketing Section (UPDATED / NEW) -->
    <section class="influencer-section" id="influencer">
      <div class="container">
        <div class="influencer-card-box">
          <div class="influencer-grid">
            <!-- Left Content -->
            <div class="influencer-content">
              <div class="influencer-badge">
                <span class="badge-dot"></span>
                <span class="badge-text">INFLUENCER MARKETING</span>
              </div>

              <h2 class="influencer-title">
                GET THE RIGHT INFLUENCERS<br>
                FOR <span class="highlight-red">YOUR BRAND</span>
              </h2>

              <p class="influencer-subtitle">
                We connect your brand with the right influencers who engage, inspire, and drive real results.
              </p>

              <!-- 4 Key Metrics Bar -->
              <div class="influencer-metrics-row">
                <div class="inf-metric-item">
                  <div class="inf-icon-wrap">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                  </div>
                  <div class="inf-metric-info">
                    <strong>10K+</strong>
                    <span>Verified Influencers</span>
                  </div>
                </div>

                <div class="inf-metric-item">
                  <div class="inf-icon-wrap">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                  </div>
                  <div class="inf-metric-info">
                    <strong>50+</strong>
                    <span>Niches Covered</span>
                  </div>
                </div>

                <div class="inf-metric-item">
                  <div class="inf-icon-wrap">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M23 6l-9.5 9.5-5-5L1 18"/><path d="M17 6h6v6"/></svg>
                  </div>
                  <div class="inf-metric-info">
                    <strong>3X</strong>
                    <span>Higher Engagement</span>
                  </div>
                </div>

                <div class="inf-metric-item">
                  <div class="inf-icon-wrap">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                  </div>
                  <div class="inf-metric-info">
                    <strong>100%</strong>
                    <span>Authentic Audience</span>
                  </div>
                </div>
              </div>

              <!-- 6 Feature Checkmarks -->
              <div class="influencer-features-grid">
                <div class="inf-feature-check">
                  <span class="check-icon">✓</span>
                  <span>Influencer Research & Shortlisting</span>
                </div>
                <div class="inf-feature-check">
                  <span class="check-icon">✓</span>
                  <span>Content Collaboration</span>
                </div>
                <div class="inf-feature-check">
                  <span class="check-icon">✓</span>
                  <span>Transparent Pricing</span>
                </div>
                <div class="inf-feature-check">
                  <span class="check-icon">✓</span>
                  <span>Campaign Strategy & Planning</span>
                </div>
                <div class="inf-feature-check">
                  <span class="check-icon">✓</span>
                  <span>Performance Tracking & Reporting</span>
                </div>
                <div class="inf-feature-check">
                  <span class="check-icon">✓</span>
                  <span>Long-Term Partnerships</span>
                </div>
              </div>

              <!-- CTA Buttons -->
              <div class="influencer-cta-group">
                <button class="btn btn-primary open-modal-btn btn-lg">
                  Get Influencers For Your Brand
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
                <a href="#work" class="btn btn-outline btn-lg">
                  View Case Studies
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
              </div>
            </div>

            <!-- Right Creator Cards Showcase Visual -->
            <div class="influencer-creators-visual">
              <div class="creators-canvas">
                <!-- Center Card (Lifestyle - Main Highlight) -->
                <div class="creator-card card-center">
                  <img src="./assets/images/lifestyle.jpeg" alt="Lifestyle Influencer - 128K Followers, 6.2% Engagement" class="creator-card-img">
                </div>

                <!-- Top Left (Tech) -->
                <div class="creator-card card-top-left">
                  <img src="./assets/images/tech.jpeg" alt="Tech Influencer - 96K Followers, 5.8% Engagement" class="creator-card-img">
                </div>

                <!-- Top Right (Fitness) -->
                <div class="creator-card card-top-right">
                  <img src="./assets/images/fitness.jpeg" alt="Fitness Influencer - 82K Followers, 6.1% Engagement" class="creator-card-img">
                </div>

                <!-- Bottom Left (Fashion) -->
                <div class="creator-card card-bottom-left">
                  <img src="./assets/images/fashion.jpeg" alt="Fashion Influencer - 75K Followers, 4.9% Engagement" class="creator-card-img">
                </div>

                <!-- Bottom Right (Travel) -->
                <div class="creator-card card-bottom-right">
                  <img src="./assets/images/travel.jpeg" alt="Travel Influencer - 68K Followers, 5.3% Engagement" class="creator-card-img">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
*/ ?>

    <!-- Courses Section -->
    <section class="courses-section" id="courses">
      <div class="container">
        <div class="courses-grid">
          <!-- Courses Left Graphic -->
          <div class="courses-graphic-col">
            <img src="./assets/images/digi.jpeg" alt="Digital Marketing Expert with Meta Ads, Google Ads & Sales metrics" class="courses-graphic-img">
          </div>

          <!-- Courses Middle Content -->
          <div class="courses-content-col">
            <span class="section-tag">LEARN. IMPLEMENT. GROW.</span>
            <h2 class="section-title">Digital Marketing Courses<br>That Get You Results</h2>
            <p class="courses-desc">
              Practical, industry-level training to help you master digital marketing and build a career or grow your business.
            </p>

            <div class="course-features-grid">
              <div class="course-feature-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                <div class="feature-text">
                  <strong>Practical</strong>
                  <span>Project Learning</span>
                </div>
              </div>
              <div class="course-feature-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                <div class="feature-text">
                  <strong>Live Projects</strong>
                  <span>& Case Studies</span>
                </div>
              </div>

              <div class="course-feature-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <div class="feature-text">
                  <strong>Mentorship</strong>
                  <span>by Industry Experts</span>
                </div>
              </div>

              <div class="course-feature-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                <div class="feature-text">
                  <strong>Placement</strong>
                  <span>Assistance</span>
                </div>
              </div>
            </div>

            <a href="./courses.php" class="btn btn-primary btn-lg">
              Explore Courses
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>

          <!-- Courses Right Workshop Video Card -->
          <div class="courses-video-col">
            <div class="workshop-video-card">
              <div class="dummy-image-container workshop-placeholder">
                <div class="workshop-illustration">
                  <div class="conference-table">👥 Class Workshop Training Session</div>
                </div>
                <button class="play-btn-overlay" aria-label="Play video preview">
                  <span class="play-triangle">▶</span>
                </button>
                <span class="placeholder-label">Workshop Video (Dummy Image)</span>
              </div>
              <div class="students-trained-bar">
                <div class="students-count-group">
                  <strong>10,000+</strong>
                  <span>Students Trained</span>
                </div>
                <div class="avatars-stack">
                  <span class="avatar av-1">🧑</span>
                  <span class="avatar av-2">👩</span>
                  <span class="avatar av-3">👨</span>
                  <span class="avatar av-plus">+</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Free Consultation & Ad Audit Section (Leaked Ad Spend) -->
    <section class="ad-audit-section" id="adAudit">
      <div class="container ad-audit-container">
        <div class="ad-audit-card">
          <!-- Background Glow Orbs & Grid -->
          <div class="audit-glow-orb audit-glow-1"></div>
          <div class="audit-glow-orb audit-glow-2"></div>
          <div class="audit-grid-mesh"></div>

          <div class="ad-audit-grid">
            <!-- Left Column: Copy & Value Proposition -->
            <div class="ad-audit-content">
              <div class="audit-badge-pill">
                <span class="audit-badge-dot"></span>
                <span>FREE CONSULTATION &amp; AD AUDIT</span>
              </div>

              <h2 class="audit-main-title">
                Let's find the <span class="highlight-accent">leaks</span> in your ad spend.
              </h2>

              <p class="audit-description">
                Our performance marketing audit service reviews your Google or Meta ad account for free, including a full ad account audit for ecommerce brands. We'll show you where budget is being wasted and what we'd change.
              </p>

              <div class="audit-features-row">
                <div class="audit-feature-item">
                  <span class="audit-check-icon">✓</span>
                  <span>DATA-DRIVEN</span>
                </div>
                <div class="audit-feature-item">
                  <span class="audit-check-icon">✓</span>
                  <span>TRANSPARENT REPORTING</span>
                </div>
                <div class="audit-feature-item">
                  <span class="audit-check-icon">✓</span>
                  <span>ALL IN-HOUSE TEAM</span>
                </div>
              </div>

              <div class="audit-phone-callout">
                Prefer to talk to a performance marketing consultant? Call <a href="tel:+919910259612" class="audit-phone-link">+91 99102 59612</a>
              </div>
            </div>

            <!-- Right Column: Interactive Consultation Card -->
            <div class="ad-audit-form-col">
              <div class="audit-form-card">
                <div class="audit-form-header">
                  <h3 class="audit-form-title">Book your free consultation</h3>
                  <p class="audit-form-subtitle">Takes 30 seconds. We'll reply within one business day.</p>
                </div>

                <form id="auditForm" class="audit-form" onsubmit="handleAuditSubmit(event)">
                  <div class="audit-input-group">
                    <input type="text" id="auditName" name="name" class="audit-input" placeholder="Your name" required autocomplete="name">
                  </div>

                  <div class="audit-input-group">
                    <input type="tel" id="auditPhone" name="phone" class="audit-input" placeholder="Phone / WhatsApp" required autocomplete="tel">
                  </div>

                  <div class="audit-input-group">
                    <input type="email" id="auditEmail" name="email" class="audit-input" placeholder="Email" required autocomplete="email">
                  </div>

                  <div class="audit-input-group">
                    <input type="text" id="auditGoal" name="goal" class="audit-input" placeholder="Primary goal (e.g. 4X ROAS, Lower RTO, Scale Sales)">
                  </div>

                  <div class="audit-input-group">
                    <select id="auditBudget" name="budget" class="audit-input audit-select">
                      <option value="" disabled selected>Monthly ad budget..</option>
                      <option value="Under ₹1 Lakh">Under ₹1 Lakh</option>
                      <option value="₹1 Lakh - ₹3 Lakhs">₹1 Lakh - ₹3 Lakhs</option>
                      <option value="₹3 Lakhs - ₹10 Lakhs">₹3 Lakhs - ₹10 Lakhs</option>
                      <option value="₹10 Lakhs - ₹25 Lakhs">₹10 Lakhs - ₹25 Lakhs</option>
                      <option value="₹25 Lakhs+">₹25 Lakhs+</option>
                    </select>
                  </div>

                  <button type="submit" id="auditSubmitBtn" class="audit-submit-btn">
                    <span>Get my free audit</span>
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                  </button>

                  <div class="audit-form-footer-note">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                    <span>Opens WhatsApp with your details pre-filled.</span>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Bottom CTA Banner Section -->
    <section class="cta-banner-section">
      <div class="container">
        <div class="cta-banner-card">
          <div class="cta-glow-orb cta-glow-1"></div>
          <div class="cta-glow-orb cta-glow-2"></div>
          <div class="cta-grid-pattern"></div>
          <div class="cta-watermark">M</div>
          <div class="cta-banner-content">
            <div class="cta-badge">
              <span class="cta-badge-dot"></span>
              <span>Let's Build Your Success Story</span>
            </div>
            <h2 class="cta-title">Ready to <span class="highlight-red">Scale</span> Your D2C Brand?</h2>
            <p class="cta-subtitle">
              Let's build high-performing campaigns that drive traffic, improve conversions &amp; maximize your profits.
            </p>
            <div class="cta-action-wrap">
              <button class="cta-main-btn open-modal-btn">
                <span>Book Your Free Strategy Call</span>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
              </button>
              <div class="cta-trust-badges">
                <div class="cta-trust-item">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span>Free 30-Min Growth Audit</span>
                </div>
                <div class="cta-trust-item">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span>Tailored Performance Strategy</span>
                </div>
                <div class="cta-trust-item">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span>Zero Obligation</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
  <script>
    // Live Dynamic Oscillating Counters for Hero Section Badges
    (function initHeroCounters() {
      var roasElem = document.getElementById('counterRoas');
      var salesElem = document.getElementById('counterSales');
      var rtoElem = document.getElementById('counterRto');

      if (!roasElem || !salesElem || !rtoElem) return;

      // Realistic variation targets
      // ROAS: oscillates between 6.4x and 7.6x (default 6.8x)
      // Sales: oscillates between +285% and +360% (default +312%)
      // RTO: oscillates between -52% and -68% (default -60%)

      var roasState = { current: 6.8, target: 7.2, min: 6.2, max: 7.8, step: 0.1 };
      var salesState = { current: 312, target: 338, min: 285, max: 365, step: 1 };
      var rtoState = { current: 60, target: 64, min: 52, max: 68, step: 1 };

      // Micro step every 120ms for ultra-smooth realistic movement
      setInterval(function() {
        // ROAS
        if (Math.abs(roasState.current - roasState.target) < 0.08) {
          // Pick new target
          var nextRoas = roasState.min + Math.random() * (roasState.max - roasState.min);
          roasState.target = Math.round(nextRoas * 10) / 10;
        } else {
          var roasDir = roasState.target > roasState.current ? 0.04 : -0.04;
          roasState.current = Math.round((roasState.current + roasDir) * 100) / 100;
          roasElem.textContent = roasState.current.toFixed(1) + 'x';
        }

        // Sales (+%)
        if (Math.abs(salesState.current - salesState.target) < 2) {
          salesState.target = Math.floor(salesState.min + Math.random() * (salesState.max - salesState.min));
        } else {
          var salesDir = salesState.target > salesState.current ? 1 : -1;
          salesState.current += salesDir;
          salesElem.textContent = '+' + salesState.current + '%';
        }

        // RTO (-%)
        if (Math.abs(rtoState.current - rtoState.target) < 2) {
          rtoState.target = Math.floor(rtoState.min + Math.random() * (rtoState.max - rtoState.min));
        } else {
          var rtoDir = rtoState.target > rtoState.current ? 1 : -1;
          rtoState.current += rtoDir;
          rtoElem.textContent = '-' + rtoState.current + '%';
        }
      }, 130);
    })();

    function handleAuditSubmit(e) {
      e.preventDefault();
      var name = (document.getElementById('auditName') || {}).value || '';
      var phone = (document.getElementById('auditPhone') || {}).value || '';
      var email = (document.getElementById('auditEmail') || {}).value || '';
      var goal = (document.getElementById('auditGoal') || {}).value || 'Performance Audit';
      var budget = (document.getElementById('auditBudget') || {}).value || 'Not specified';

      var btn = document.getElementById('auditSubmitBtn');
      if (btn) {
        btn.innerHTML = '<span>Opening WhatsApp...</span>';
        btn.style.opacity = '0.85';
      }

      var text = "Hi My Brand Makers Team! 👋%0A%0A" +
                 "I would like to request a *Free Ad Account Audit & Consultation*.%0A%0A" +
                 "📌 *Name:* " + encodeURIComponent(name) + "%0A" +
                 "📞 *Phone:* " + encodeURIComponent(phone) + "%0A" +
                 "✉️ *Email:* " + encodeURIComponent(email) + "%0A" +
                 "🎯 *Primary Goal:* " + encodeURIComponent(goal) + "%0A" +
                 "💰 *Monthly Ad Budget:* " + encodeURIComponent(budget);

      var waUrl = "https://wa.me/919910259612?text=" + text;

      // Submit via fetch to contact-handler in background if available
      try {
        var formData = new FormData();
        formData.append('name', name);
        formData.append('phone', phone);
        formData.append('email', email);
        formData.append('growthGoal', goal);
        formData.append('monthlyBudget', budget);
        formData.append('source', 'Ad Audit Banner');
        fetch('contact-handler.php', { method: 'POST', body: formData }).catch(function(){});
      } catch(err) {}

      setTimeout(function() {
        window.open(waUrl, '_blank');
        if (btn) {
          btn.innerHTML = '<span>✓ Request Sent!</span>';
          btn.style.backgroundColor = '#10B981';
        }
      }, 400);
    }
  </script>
</body>
</html>
