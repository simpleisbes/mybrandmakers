<?php
$page = 'contact';
$title = 'Contact Us | My Brand Makers';
$description = 'Get in touch with My Brand Makers. Book a free strategy call with our digital marketing experts.';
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
  <link rel="stylesheet" href="./assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
</head>
<body>

<?php require_once __DIR__ . '/includes/header.php'; ?>

  <!-- Main Content -->
  <main>

    <!-- Reference Two-Card Contact Layout Section -->
    <section class="contact-layout-section">
      <div class="container contact-container-wide">
        <div class="contact-layout-box">
          

          <!-- Right Column Card (Form) -->
          <div class="contact-right-card">
            <form id="contactPageForm" class="contact-grid-form">
              <input type="hidden" name="formType" value="Contact Page Form">

              <!-- Full Name -->
              <div class="form-item-block">
                <label class="form-item-label" for="fullName">Full Name <span class="req">*</span></label>
                <div class="form-input-container">
                  <input type="text" id="fullName" name="fullName" class="form-text-input" placeholder="Rohit Verma" required>
                </div>
              </div>

              <!-- Business Email ID -->
              <div class="form-item-block">
                <label class="form-item-label" for="workEmail">Business Email ID <span class="req">*</span></label>
                <div class="form-input-container has-icon">
                  <span class="input-icon-glyph">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                  </span>
                  <input type="email" id="workEmail" name="workEmail" class="form-text-input with-glyph" placeholder="info@mybrandmakers.com" required>
                </div>
              </div>

              <!-- Phone No. -->
              <div class="form-item-block">
                <label class="form-item-label" for="phoneNumber">Phone No. <span class="req">*</span></label>
                <div class="phone-prefix-wrap">
                  <div class="country-flag-badge">
                    <svg width="18" height="13" viewBox="0 0 900 600" class="flag-svg-icon" style="border-radius: 2px; box-shadow: 0 0 1px rgba(0,0,0,0.3);">
                      <rect width="900" height="600" fill="#ffffff"/>
                      <rect width="900" height="200" fill="#FF9933"/>
                      <rect y="400" width="900" height="200" fill="#128807"/>
                      <circle cx="450" cy="300" r="80" fill="#000080"/>
                      <circle cx="450" cy="300" r="68" fill="#ffffff"/>
                      <circle cx="450" cy="300" r="16" fill="#000080"/>
                    </svg>
                    <span class="flag-chevron">▾</span>
                  </div>
                  <input type="tel" id="phoneNumber" name="phoneNumber" class="form-text-input phone-field" placeholder="+918800000000" pattern="[\+]?[0-9]{10,13}" required>
                </div>
              </div>

              <!-- Your Website Link? -->
              <div class="form-item-block">
                <label class="form-item-label" for="websiteLink">Your Website Link? <span class="req">*</span></label>
                <div class="form-input-container">
                  <input type="text" id="websiteLink" name="websiteLink" class="form-text-input" placeholder="www.nykaa.com" required>
                </div>
                <span class="form-item-hint">&ldquo;This will help us come prepared on the call.&rdquo;</span>
              </div>

              <!-- City, State Name -->
              <div class="form-item-block">
                <label class="form-item-label" for="cityState">City, State Name <span class="req">*</span></label>
                <div class="form-input-container">
                  <input type="text" id="cityState" name="cityState" class="form-text-input" placeholder="Gurugram, Haryana" required>
                </div>
              </div>

              <!-- What services are you interested in? -->
              <div class="form-item-block">
                <label class="form-item-label">What services are you interested in? <span class="req">*</span></label>
                <div class="services-checkbox-stack">
                  <label class="service-check-row">
                    <input type="checkbox" name="services[]" value="Performance Marketing (Meta & Google Ads)">
                    <span class="check-indicator"></span>
                    <span class="check-row-text">Performance Marketing (Meta & Google Ads)</span>
                  </label>
                  <label class="service-check-row">
                    <input type="checkbox" name="services[]" value="Website Design & Development">
                    <span class="check-indicator"></span>
                    <span class="check-row-text">Website Design & Development</span>
                  </label>
                  <label class="service-check-row">
                    <input type="checkbox" name="services[]" value="SEO (Search Engine Optimization)">
                    <span class="check-indicator"></span>
                    <span class="check-row-text">SEO (Search Engine Optimization)</span>
                  </label>
                  <label class="service-check-row">
                    <input type="checkbox" name="services[]" value="Social Media Management">
                    <span class="check-indicator"></span>
                    <span class="check-row-text">Social Media Management</span>
                  </label>
                  <label class="service-check-row">
                    <input type="checkbox" name="services[]" value="Marketplace Management (Ajio, Myntra, Nykaa, etc.)">
                    <span class="check-indicator"></span>
                    <span class="check-row-text">Marketplace Management (Ajio, Myntra, Nykaa, etc.)</span>
                  </label>
                  <label class="service-check-row">
                    <input type="checkbox" name="services[]" value="Branding">
                    <span class="check-indicator"></span>
                    <span class="check-row-text">Branding</span>
                  </label>
                  <label class="service-check-row">
                    <input type="checkbox" name="services[]" value="UGC">
                    <span class="check-indicator"></span>
                    <span class="check-row-text">UGC</span>
                  </label>
                </div>
              </div>

              <!-- What is your current monthly revenue? -->
              <div class="form-item-block">
                <label class="form-item-label">What is your current monthly revenue? <span class="req">*</span></label>
                <div class="options-radio-stack">
                  <label class="option-radio-row">
                    <input type="radio" name="monthlyRevenue" value="Below ₹5L / month" required>
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">Below ₹5L / month</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="monthlyRevenue" value="₹5L – ₹20L / month">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">₹5L – ₹20L / month</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="monthlyRevenue" value="₹20L – ₹50L / month">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">₹20L – ₹50L / month</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="monthlyRevenue" value="₹50L – ₹1CR / month">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">₹50L – ₹1CR / month</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="monthlyRevenue" value="₹1CR+ / month">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">₹1CR+ / month</span>
                  </label>
                </div>
              </div>

              <!-- What's your current Ads Spend Budget? -->
              <div class="form-item-block">
                <label class="form-item-label">What's your current Ads Spend Budget? <span class="req">*</span></label>
                <div class="options-radio-stack">
                  <label class="option-radio-row">
                    <input type="radio" name="adsBudget" value="Below 2 Lakhs" required>
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">Below 2 Lakhs</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="adsBudget" value="2 Lakhs to 10 lakhs">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">2 Lakhs to 10 lakhs</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="adsBudget" value="10 Lakhs to 30 Lakhs">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">10 Lakhs to 30 Lakhs</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="adsBudget" value="30 Lakhs to 90 Lakhs">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">30 Lakhs to 90 Lakhs</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="adsBudget" value="90 Lakhs & Above">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">90 Lakhs & Above</span>
                  </label>
                </div>
              </div>

              <!-- What one struggle we should talk about in this call to help you grow more in your business? -->
              <div class="form-item-block">
                <label class="form-item-label">What one struggle we should talk about in this call to help you grow more in your business? <span class="req">*</span></label>
                <div class="options-radio-stack">
                  <label class="option-radio-row">
                    <input type="radio" name="mainStruggle" value="Scaling Meta Ads" required>
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">Scaling Meta Ads</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="mainStruggle" value="Scaling Google Ads">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">Scaling Google Ads</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="mainStruggle" value="CAC too high">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">CAC too high</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="mainStruggle" value="No Retention Marketing">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">No Retention Marketing</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="mainStruggle" value="No Fixed Funnel or strategy">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">No Fixed Funnel or strategy</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="mainStruggle" value="Need a full-funnel growth partner">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">Need a full-funnel growth partner</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="mainStruggle" value="Creative Fatigue">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">Creative Fatigue</span>
                  </label>
                  <label class="option-radio-row">
                    <input type="radio" name="mainStruggle" value="Starting E-commerce">
                    <span class="radio-indicator"></span>
                    <span class="radio-row-text">Starting E-commerce</span>
                  </label>
                </div>
              </div>

              <!-- What is one big problem you are facing right now in your business? -->
              <div class="form-item-block">
                <label class="form-item-label" for="bigProblem">What is one big problem you are facing right now in your business? <span class="req">*</span></label>
                <div class="form-input-container">
                  <textarea id="bigProblem" name="bigProblem" class="form-textarea-input" rows="4" placeholder="" required></textarea>
                </div>
              </div>

              <!-- Submit Button -->
              <div class="form-submit-row">
                <button type="submit" class="form-action-btn" id="contactSubmitBtn">
                  <span>Schedule My Growth Call</span>
                </button>
              </div>
            </form>

            <!-- Success State -->
            <div class="contact-success-box" id="contactFormSuccess" style="display: none;">
              <div class="success-glyph">✓</div>
              <h3>Thank You!</h3>
              <p>Your details have been submitted. Our team will review your website and prepare for the call shortly.</p>
            </div>
          </div>

          <!-- Address & Information Card (After Contact Form) -->
          <div class="contact-left-card contact-info-card">
            <div class="contact-team-img-wrap">
              <div class="contact-branded-visual">
                <img src="./assets/images/team.jpeg" alt="My Brand Makers Team" class="contact-team-img">
              </div>
            </div>

            <div class="contact-social-block">
              <h4 class="social-block-title">Follow Us</h4>
              <div class="social-block-icons">
                <a href="https://instagram.com" target="_blank" rel="noopener" class="social-circle-btn instagram" aria-label="Instagram">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                  </svg>
                </a>
                <a href="https://linkedin.com" target="_blank" rel="noopener" class="social-circle-btn linkedin" aria-label="LinkedIn">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                  </svg>
                </a>
              </div>
            </div>

            <div class="contact-location-info">
              <p><strong>Address:</strong> Office No. 817, 8th floor, Tower-3, Golden I mall, Greater Noida (U.P)</p>
              <p class="contact-email-line"><strong>Email Us:</strong> <a href="mailto:info@mybrandmakers.com">info@mybrandmakers.com</a></p>
              <p class="contact-phone-line"><strong>Call Us:</strong> <a href="tel:+919910259612">+91 99102 59612</a></p>
            </div>

            <div class="contact-map-wrap">
              <a href="https://maps.google.com/?q=Golden+I+mall+Greater+Noida" target="_blank" rel="noopener" class="map-open-badge">
                Open in Maps
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/></svg>
              </a>
              <iframe
                src="https://maps.google.com/maps?q=Golden+I+mall+Greater+Noida&t=&z=14&ie=UTF8&iwloc=&output=embed"
                width="100%"
                height="180"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                title="My Brand Makers Office Location">
              </iframe>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Real Client Brands Showcase Section (Grid Cards) -->
    <section class="clients-showcase-section" id="clientsShowcase">
      <div class="container text-center">
        <div class="clients-showcase-header">
          <div class="pill-badge-red-sm center-badge">BRANDS WE'VE WORKED WITH</div>
          <h2 class="clients-showcase-title">
            Trusted by Real <span class="highlight-red">Brands & Scale-Ups</span>
          </h2>
          <p class="clients-showcase-sub">
            Real results for real clients across D2C wellness, fashion, healthcare, and real estate.
          </p>
        </div>

        <div class="clients-cards-grid">
          <!-- 1. Ashwaveda -->
          <a href="https://ashwaveda.com" target="_blank" rel="noopener noreferrer" class="client-brand-card" title="Ashwaveda">
            <img src="./assets/images/ashwaveda.jpeg" alt="Ashwaveda" class="client-card-img">
          </a>

          <!-- 2. Formula 41 Gold -->
          <a href="./work.php" class="client-brand-card" title="Formula 41 Gold">
            <img src="./assets/images/formula-41-gold.jpeg" alt="Formula 41 Gold" class="client-card-img">
          </a>

          <!-- 3. Fabrio Clothes -->
          <a href="./work.php" class="client-brand-card" title="Fabrio Clothes">
            <img src="./assets/images/fabrio-clothes.jpeg" alt="Fabrio Clothes" class="client-card-img">
          </a>

          <!-- 4. X9 Healthcare -->
          <a href="./ecommerce-marketing.php" class="client-brand-card" title="X9 Healthcare">
            <img src="./assets/images/x9-healthcare.jpeg" alt="X9 Healthcare" class="client-card-img">
          </a>

          <!-- 5. KR Ayurveda -->
          <a href="./ecommerce-marketing.php" class="client-brand-card" title="KR Ayurveda">
            <img src="./assets/images/kr-ayurveda.jpeg" alt="KR Ayurveda" class="client-card-img">
          </a>

          <!-- 6. Alpha Joshh -->
          <a href="./ecommerce-marketing.php" class="client-brand-card" title="Alpha Joshh">
            <div class="client-card-text mark-alpha-joshh">
              <span class="mark-icon-bolt">⚡</span>
              <span>ALPHA <strong>JOSHH</strong></span>
            </div>
          </a>

          <!-- 7. Draax Fashion -->
          <a href="./work.php" class="client-brand-card" title="Draax Fashion">
            <div class="client-card-text mark-draax">
              <span>DRAAX</span><span class="draax-sub">FASHION</span>
            </div>
          </a>

          <!-- 8. Splice Ply -->
          <a href="./work.php" class="client-brand-card" title="Splice Ply">
            <div class="client-card-text mark-splice">
              <span class="splice-dot">◈</span>
              <span>SPLICE PLY</span>
            </div>
          </a>

          <!-- 9. Nirvasa -->
          <a href="./work.php" class="client-brand-card" title="Nirvasa">
            <div class="client-card-text mark-nirvasa">
              <span class="nirv-leaf">🌿</span>
              <span>nirvasa</span>
            </div>
          </a>

          <!-- 10. Kaamveda -->
          <a href="./ecommerce-marketing.php" class="client-brand-card" title="Kaamveda">
            <div class="client-card-text mark-kaamveda">
              <span class="kaam-sparkle">✦</span>
              <span>KAAMVEDA</span>
            </div>
          </a>

          <!-- 11. Taiiki -->
          <a href="./work.php" class="client-brand-card" title="Taiiki">
            <div class="client-card-text mark-taiiki">
              <span>Taiiki</span><span class="taiiki-sym">●</span>
            </div>
          </a>

          <!-- 12. UrbanBuild Developers -->
          <a href="./marketplace.php" class="client-brand-card" title="UrbanBuild Developers">
            <div class="client-card-text mark-urbanbuild">
              <span class="ub-icon">▲</span>
              <span>URBANBUILD</span>
            </div>
          </a>

          <!-- 13. GreenVista Realty -->
          <a href="./marketplace.php" class="client-brand-card" title="GreenVista Realty">
            <div class="client-card-text mark-greenvista">
              <span class="gv-dot">◆</span>
              <span>GREENVISTA</span>
            </div>
          </a>

          <!-- 14. HomeSpace Consultants -->
          <a href="./marketplace.php" class="client-brand-card" title="HomeSpace Consultants">
            <div class="client-card-text mark-homespace">
              <span class="hs-icon">⌂</span>
              <span>HOMESPACE</span>
            </div>
          </a>

          <!-- 15. Fabrio Living -->
          <a href="./ecommerce-marketing.php" class="client-brand-card" title="Fabrio Living">
            <div class="client-card-text mark-fabrio-living">
              <span class="fl-dot">●</span>
              <span>FABRIO <strong>LIVING</strong></span>
            </div>
          </a>
        </div>
      </div>
    </section>

    <!-- CASE STUDY SECTION (Real Client Growth Results) -->
    <section class="contact-case-studies-section" id="caseStudies">
      <div class="container">
        
        <!-- Header -->
        <div class="case-studies-header">
          <div class="case-studies-badge">PROVEN TRACK RECORD</div>
          <h2 class="case-studies-main-title">CASE STUDY</h2>
          <p class="case-studies-main-sub">
            Real performance figures, transparent attribution, and aggressive scale engineered for India's fastest-growing direct-to-consumer brands.
          </p>
        </div>

        <!-- Case Studies List -->
        <div class="case-study-showcase-list">

          <!-- 1. Ashwaveda (Ayurvedic Wellness) -->
          <article class="case-study-dark-card">
            <div class="case-study-info">
              <span class="case-study-brand-tag">
                <i class="fa-solid fa-seedling"></i> Ashwaveda • Ayurvedic Wellness
              </span>
              <h3 class="case-study-title">
                Ayurvedic Wellness D2C Brand – Scaled to ₹18.4 Crores+ Revenue at 4.8X Blended ROAS
              </h3>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">Problem Statement:</h4>
                <p class="case-study-subhead" style="font-size:13.5px; color:#9CA3AF; margin-bottom:6px;">The brand was facing challenges in:</p>
                <ul class="case-study-list">
                  <li>Scaling aggressively while sustaining profitable acquisition ROAS in the hyper-competitive Shilajit market</li>
                  <li>High customer acquisition costs (CAC) due to generic creative messaging and lack of funnel segmentation</li>
                  <li>Limited repeat customer retention with zero automated post-purchase communication</li>
                  <li>High COD Return-to-Origin (RTO) rates hurting operating margins and inventory turnaround</li>
                </ul>
              </div>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">About the Brand:</h4>
                <ul class="case-study-list">
                  <li>Premium authentic Himalayan Shilajit and Ayurvedic vitality formulations with an AOV of ₹1,650+</li>
                </ul>
              </div>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">Growth with My Brand Makers:</h4>
                <ul class="case-study-list">
                  <li>Onboarded with low 7-figure monthly sales → scaled rapidly to ₹1.85 Crores/month within 14 months</li>
                  <li>Total gross revenue achieved of ₹18.4+ Crores with steady 4.8X blended ROAS across Meta & Google Ads</li>
                  <li>Returning customer rate lifted to 28.6%, powered by automated WhatsApp and email lifecycle flows</li>
                  <li>Built a predictive creative pipeline testing 20+ hooks weekly, lowering overall CAC by 34%</li>
                </ul>
              </div>
            </div>

            <!-- Dashboard Analytics Card -->
            <div class="case-study-dashboard">
              <div class="dash-topbar">
                <div class="dash-heading">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
                  <span>Analytics</span>
                </div>
                <div class="dash-filters">
                  <span class="dash-pill-btn"><i class="fa-regular fa-calendar"></i> Last 365 days</span>
                  <span class="dash-pill-btn">₹ INR</span>
                </div>
              </div>

              <div class="dash-metrics-grid">
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Gross sales</span>
                  <div class="dash-metric-val">₹18,42,10,480<span class="dash-metric-badge">↗ 412%</span></div>
                </div>
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Returning rate</span>
                  <div class="dash-metric-val">28.6%<span class="dash-metric-badge">↗ 42%</span></div>
                </div>
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Orders fulfilled</span>
                  <div class="dash-metric-val">1,11,640<span class="dash-metric-badge">↗ 328%</span></div>
                </div>
              </div>

              <div class="dash-chart-container">
                <div class="dash-chart-title-row">
                  <span class="dash-chart-title">Total sales over time</span>
                  <div class="dash-chart-big-num">₹18,42,10,480.00 <span>↗ 412%</span></div>
                </div>
                <svg viewBox="0 0 500 130" class="dash-svg-chart" preserveAspectRatio="none">
                  <defs>
                    <linearGradient id="ashwaGrad" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#0284C7" stop-opacity="0.25"/>
                      <stop offset="100%" stop-color="#0284C7" stop-opacity="0.0"/>
                    </linearGradient>
                  </defs>
                  <line x1="0" y1="25" x2="500" y2="25" stroke="#F1F5F9" stroke-width="1"/>
                  <line x1="0" y1="65" x2="500" y2="65" stroke="#F1F5F9" stroke-width="1"/>
                  <line x1="0" y1="105" x2="500" y2="105" stroke="#F1F5F9" stroke-width="1"/>
                  <!-- Previous Period -->
                  <path d="M0,115 Q80,108 160,110 T320,95 T500,88" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="4,4"/>
                  <!-- Current Period Area -->
                  <path d="M0,110 Q70,105 140,82 T280,50 T400,28 T500,16 L500,125 L0,125 Z" fill="url(#ashwaGrad)"/>
                  <!-- Current Period Stroke -->
                  <path d="M0,110 Q70,105 140,82 T280,50 T400,28 T500,16" fill="none" stroke="#0284C7" stroke-width="2.5"/>
                  <circle cx="500" cy="16" r="4.5" fill="#0284C7" stroke="#FFFFFF" stroke-width="2"/>
                </svg>
                <div class="dash-legend-row">
                  <span class="legend-item"><span class="legend-dot-cyan"></span> Current Period (₹18.4 Cr)</span>
                  <span class="legend-item"><span class="legend-dot-dashed"></span> Previous Period</span>
                </div>
              </div>

              <div class="dash-footer-bar">
                <span class="dash-status-pill"><span class="dash-status-dot"></span> 4.8X Blended ROAS</span>
                <span>Avg Order Value: ₹1,650</span>
              </div>
            </div>
          </article>

          <!-- 2. Draax Fashion (Streetwear & Apparel) - Reverse Layout -->
          <article class="case-study-dark-card reverse-layout">
            <div class="case-study-info">
              <span class="case-study-brand-tag">
                <i class="fa-solid fa-shirt"></i> Draax Fashion • Streetwear & Apparel
              </span>
              <h3 class="case-study-title">
                Streetwear & Apparel Brand – Scaled to ₹12.6 Crores+ in 12 Months at 4.5X ROAS
              </h3>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">Problem Statement:</h4>
                <p class="case-study-subhead" style="font-size:13.5px; color:#9CA3AF; margin-bottom:6px;">The brand was facing challenges in:</p>
                <ul class="case-study-list">
                  <li>Scaling daily ad spend past ₹25,000 without experiencing immediate performance drop and fatigue</li>
                  <li>Low single-cart order value due to lack of cross-merchandising and tiered product bundles</li>
                  <li>Over 70% cart abandonment on mobile traffic without active abandoned checkout recovery</li>
                  <li>Fierce price wars from fast-fashion aggregator websites diluting brand authority</li>
                </ul>
              </div>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">About the Brand:</h4>
                <ul class="case-study-list">
                  <li>Premium oversized streetwear, acid-wash hoodies, and unisex tees with an AOV of ₹1,420+</li>
                </ul>
              </div>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">Growth with My Brand Makers:</h4>
                <ul class="case-study-list">
                  <li>Revamped the full funnel architecture (TOF video lookalikes, MOF unboxings, BOF catalog DPA)</li>
                  <li>Boosted AOV from ₹890 to ₹1,420 (+59%) via smart "Buy 2 Get 1" dynamic cart gamification</li>
                  <li>Grew monthly gross sales from ₹12 Lakhs to ₹1.15 Crores+ at a consistent 4.5X ROAS</li>
                  <li>Orders fulfilled crossed 89,000+ units nationwide with customer satisfaction score at 94%</li>
                </ul>
              </div>
            </div>

            <!-- Dashboard Analytics Card -->
            <div class="case-study-dashboard">
              <div class="dash-topbar">
                <div class="dash-heading">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
                  <span>Analytics</span>
                </div>
                <div class="dash-filters">
                  <span class="dash-pill-btn"><i class="fa-regular fa-calendar"></i> Last 365 days</span>
                  <span class="dash-pill-btn">₹ INR</span>
                </div>
              </div>

              <div class="dash-metrics-grid">
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Gross sales</span>
                  <div class="dash-metric-val">₹12,64,30,810<span class="dash-metric-badge">↗ 385%</span></div>
                </div>
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Returning rate</span>
                  <div class="dash-metric-val">24.2%<span class="dash-metric-badge">↗ 31%</span></div>
                </div>
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Orders fulfilled</span>
                  <div class="dash-metric-val">89,030<span class="dash-metric-badge">↗ 270%</span></div>
                </div>
              </div>

              <div class="dash-chart-container">
                <div class="dash-chart-title-row">
                  <span class="dash-chart-title">Total sales over time</span>
                  <div class="dash-chart-big-num">₹12,64,30,810.00 <span>↗ 385%</span></div>
                </div>
                <svg viewBox="0 0 500 130" class="dash-svg-chart" preserveAspectRatio="none">
                  <defs>
                    <linearGradient id="draaxGrad" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#0284C7" stop-opacity="0.25"/>
                      <stop offset="100%" stop-color="#0284C7" stop-opacity="0.0"/>
                    </linearGradient>
                  </defs>
                  <line x1="0" y1="25" x2="500" y2="25" stroke="#F1F5F9" stroke-width="1"/>
                  <line x1="0" y1="65" x2="500" y2="65" stroke="#F1F5F9" stroke-width="1"/>
                  <line x1="0" y1="105" x2="500" y2="105" stroke="#F1F5F9" stroke-width="1"/>
                  <path d="M0,118 Q90,112 180,104 T360,98 T500,90" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="4,4"/>
                  <path d="M0,112 Q80,95 160,80 T300,42 T420,24 T500,14 L500,125 L0,125 Z" fill="url(#draaxGrad)"/>
                  <path d="M0,112 Q80,95 160,80 T300,42 T420,24 T500,14" fill="none" stroke="#0284C7" stroke-width="2.5"/>
                  <circle cx="500" cy="14" r="4.5" fill="#0284C7" stroke="#FFFFFF" stroke-width="2"/>
                </svg>
                <div class="dash-legend-row">
                  <span class="legend-item"><span class="legend-dot-cyan"></span> Current Period (₹12.6 Cr)</span>
                  <span class="legend-item"><span class="legend-dot-dashed"></span> Previous Period</span>
                </div>
              </div>

              <div class="dash-footer-bar">
                <span class="dash-status-pill"><span class="dash-status-dot"></span> 4.5X Blended ROAS</span>
                <span>Avg Order Value: ₹1,420</span>
              </div>
            </div>
          </article>

          <!-- 3. Formula 41 Gold (Men's Performance & Wellness) -->
          <article class="case-study-dark-card">
            <div class="case-study-info">
              <span class="case-study-brand-tag">
                <i class="fa-solid fa-medal"></i> Formula 41 Gold • Men's Health & Wellness
              </span>
              <h3 class="case-study-title">
                Men's Vitality Brand – Scaled to ₹9.8 Crores+ Revenue at 5.2X Blended ROAS
              </h3>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">Problem Statement:</h4>
                <p class="case-study-subhead" style="font-size:13.5px; color:#9CA3AF; margin-bottom:6px;">The brand was struggling with:</p>
                <ul class="case-study-list">
                  <li>Strict ad compliance and policy flags on Meta and Google for sensitive men's vitality formulations</li>
                  <li>Customer trust barriers and long decision cycles before completing the first order</li>
                  <li>High bounce rates on standard product pages lacking clinical proof and customer video reviews</li>
                  <li>Zero subscription or re-order mechanism to capture high repeat consumption lifetime value</li>
                </ul>
              </div>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">About the Brand:</h4>
                <ul class="case-study-list">
                  <li>High-grade herbal vitality supplements and natural stamina solutions with an AOV of ₹2,150+</li>
                </ul>
              </div>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">Growth with My Brand Makers:</h4>
                <ul class="case-study-list">
                  <li>Crafted 100% policy-compliant educational advertorial funnels and doctor-led video trust creative</li>
                  <li>Introduced 3-month and 6-month treatment courses, increasing customer 90-day LTV by 88%</li>
                  <li>Scaled monthly revenue from ₹8 Lakhs to ₹92 Lakhs while maintaining an exceptional 5.2X blended ROAS</li>
                  <li>Integrated an automated post-purchase WhatsApp health concierge, driving repeat purchase rate to 33.4%</li>
                </ul>
              </div>
            </div>

            <!-- Dashboard Analytics Card -->
            <div class="case-study-dashboard">
              <div class="dash-topbar">
                <div class="dash-heading">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
                  <span>Analytics</span>
                </div>
                <div class="dash-filters">
                  <span class="dash-pill-btn"><i class="fa-regular fa-calendar"></i> Last 365 days</span>
                  <span class="dash-pill-btn">₹ INR</span>
                </div>
              </div>

              <div class="dash-metrics-grid">
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Gross sales</span>
                  <div class="dash-metric-val">₹9,82,54,320<span class="dash-metric-badge">↗ 448%</span></div>
                </div>
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Returning rate</span>
                  <div class="dash-metric-val">33.4%<span class="dash-metric-badge">↗ 56%</span></div>
                </div>
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Orders fulfilled</span>
                  <div class="dash-metric-val">45,690<span class="dash-metric-badge">↗ 295%</span></div>
                </div>
              </div>

              <div class="dash-chart-container">
                <div class="dash-chart-title-row">
                  <span class="dash-chart-title">Total sales over time</span>
                  <div class="dash-chart-big-num">₹9,82,54,320.00 <span>↗ 448%</span></div>
                </div>
                <svg viewBox="0 0 500 130" class="dash-svg-chart" preserveAspectRatio="none">
                  <defs>
                    <linearGradient id="f41Grad" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#0284C7" stop-opacity="0.25"/>
                      <stop offset="100%" stop-color="#0284C7" stop-opacity="0.0"/>
                    </linearGradient>
                  </defs>
                  <line x1="0" y1="25" x2="500" y2="25" stroke="#F1F5F9" stroke-width="1"/>
                  <line x1="0" y1="65" x2="500" y2="65" stroke="#F1F5F9" stroke-width="1"/>
                  <line x1="0" y1="105" x2="500" y2="105" stroke="#F1F5F9" stroke-width="1"/>
                  <path d="M0,115 Q100,110 200,106 T400,95 T500,90" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="4,4"/>
                  <path d="M0,115 Q90,102 170,72 T310,38 T420,20 T500,12 L500,125 L0,125 Z" fill="url(#f41Grad)"/>
                  <path d="M0,115 Q90,102 170,72 T310,38 T420,20 T500,12" fill="none" stroke="#0284C7" stroke-width="2.5"/>
                  <circle cx="500" cy="12" r="4.5" fill="#0284C7" stroke="#FFFFFF" stroke-width="2"/>
                </svg>
                <div class="dash-legend-row">
                  <span class="legend-item"><span class="legend-dot-cyan"></span> Current Period (₹9.8 Cr)</span>
                  <span class="legend-item"><span class="legend-dot-dashed"></span> Previous Period</span>
                </div>
              </div>

              <div class="dash-footer-bar">
                <span class="dash-status-pill"><span class="dash-status-dot"></span> 5.2X Blended ROAS</span>
                <span>Avg Order Value: ₹2,150</span>
              </div>
            </div>
          </article>

          <!-- 4. Fabrio Clothes & Living - Reverse Layout -->
          <article class="case-study-dark-card reverse-layout">
            <div class="case-study-info">
              <span class="case-study-brand-tag">
                <i class="fa-solid fa-couch"></i> Fabrio • Contemporary Lifestyle & Apparel
              </span>
              <h3 class="case-study-title">
                Apparel & Home Lifestyle Brand – Achieved 7.2X Festive ROAS & ₹6.9 Crores Revenue
              </h3>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">Problem Statement:</h4>
                <p class="case-study-subhead" style="font-size:13.5px; color:#9CA3AF; margin-bottom:6px;">The brand was facing challenges in:</p>
                <ul class="case-study-list">
                  <li>Extreme seasonal demand drops after major festival spikes due to lack of everyday collection positioning</li>
                  <li>Inability to cross-sell between apparel buyers and home decor purchasers</li>
                  <li>Inflated cost-per-click on generic search terms and low conversion on non-branded traffic</li>
                  <li>Sub-optimal mobile site speed causing drop-offs prior to product catalogue page loads</li>
                </ul>
              </div>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">About the Brand:</h4>
                <ul class="case-study-list">
                  <li>Modern sustainable ethnic wear and premium artisanal home accents with an AOV of ₹2,400+</li>
                </ul>
              </div>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">Growth with My Brand Makers:</h4>
                <ul class="case-study-list">
                  <li>Engineered cross-category upsell mechanics that connected apparel and home decor checkout flows</li>
                  <li>Deployed Meta Advantage+ Shopping and Google Performance Max campaigns achieving peak 7.2X ROAS</li>
                  <li>Scaled total gross sales to ₹6.9+ Crores with overall acquisition CPA declining by 38%</li>
                  <li>Upgraded storefront performance, cutting page load time by 52% and elevating mobile conversion by 26%</li>
                </ul>
              </div>
            </div>

            <!-- Dashboard Analytics Card -->
            <div class="case-study-dashboard">
              <div class="dash-topbar">
                <div class="dash-heading">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
                  <span>Analytics</span>
                </div>
                <div class="dash-filters">
                  <span class="dash-pill-btn"><i class="fa-regular fa-calendar"></i> Last 365 days</span>
                  <span class="dash-pill-btn">₹ INR</span>
                </div>
              </div>

              <div class="dash-metrics-grid">
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Gross sales</span>
                  <div class="dash-metric-val">₹6,91,48,750<span class="dash-metric-badge">↗ 295%</span></div>
                </div>
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Returning rate</span>
                  <div class="dash-metric-val">21.8%<span class="dash-metric-badge">↗ 27%</span></div>
                </div>
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Orders fulfilled</span>
                  <div class="dash-metric-val">28,810<span class="dash-metric-badge">↗ 215%</span></div>
                </div>
              </div>

              <div class="dash-chart-container">
                <div class="dash-chart-title-row">
                  <span class="dash-chart-title">Total sales over time</span>
                  <div class="dash-chart-big-num">₹6,91,48,750.00 <span>↗ 295%</span></div>
                </div>
                <svg viewBox="0 0 500 130" class="dash-svg-chart" preserveAspectRatio="none">
                  <defs>
                    <linearGradient id="fabrioGrad" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#0284C7" stop-opacity="0.25"/>
                      <stop offset="100%" stop-color="#0284C7" stop-opacity="0.0"/>
                    </linearGradient>
                  </defs>
                  <line x1="0" y1="25" x2="500" y2="25" stroke="#F1F5F9" stroke-width="1"/>
                  <line x1="0" y1="65" x2="500" y2="65" stroke="#F1F5F9" stroke-width="1"/>
                  <line x1="0" y1="105" x2="500" y2="105" stroke="#F1F5F9" stroke-width="1"/>
                  <path d="M0,116 Q100,108 200,100 T400,94 T500,88" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="4,4"/>
                  <path d="M0,110 Q90,92 180,68 T320,40 T420,26 T500,16 L500,125 L0,125 Z" fill="url(#fabrioGrad)"/>
                  <path d="M0,110 Q90,92 180,68 T320,40 T420,26 T500,16" fill="none" stroke="#0284C7" stroke-width="2.5"/>
                  <circle cx="500" cy="16" r="4.5" fill="#0284C7" stroke="#FFFFFF" stroke-width="2"/>
                </svg>
                <div class="dash-legend-row">
                  <span class="legend-item"><span class="legend-dot-cyan"></span> Current Period (₹6.9 Cr)</span>
                  <span class="legend-item"><span class="legend-dot-dashed"></span> Previous Period</span>
                </div>
              </div>

              <div class="dash-footer-bar">
                <span class="dash-status-pill"><span class="dash-status-dot"></span> 7.2X Festive ROAS</span>
                <span>Avg Order Value: ₹2,400</span>
              </div>
            </div>
          </article>

          <!-- 5. X9 Healthcare (Nutraceuticals) -->
          <article class="case-study-dark-card">
            <div class="case-study-info">
              <span class="case-study-brand-tag">
                <i class="fa-solid fa-heart-pulse"></i> X9 Healthcare • Clinical Nutraceuticals
              </span>
              <h3 class="case-study-title">
                Nutraceuticals Brand – Scaled from ₹4 Lakhs/mo to ₹68 Lakhs/mo at 4.2X ROAS
              </h3>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">Problem Statement:</h4>
                <p class="case-study-subhead" style="font-size:13.5px; color:#9CA3AF; margin-bottom:6px;">The brand was struggling with:</p>
                <ul class="case-study-list">
                  <li>Complex clinical terminology making ads unapproachable for everyday health-conscious shoppers</li>
                  <li>Poor conversion rates on standard shop pages with no ingredient breakdown or doctor validation</li>
                  <li>Low refill frequency despite patients seeing noticeable health results after 30 days</li>
                  <li>Inability to identify top-performing traffic channels due to fragmented pixel setup</li>
                </ul>
              </div>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">About the Brand:</h4>
                <ul class="case-study-list">
                  <li>Doctor-backed clinical nutraceuticals, daily multivitamins, and immunity boosters with an AOV of ₹1,780+</li>
                </ul>
              </div>

              <div class="case-study-block">
                <h4 class="case-study-block-heading">Growth with My Brand Makers:</h4>
                <ul class="case-study-list">
                  <li>Translated scientific clinical trials into high-converting visual infographics and customer testimonial videos</li>
                  <li>Scaled monthly revenue from ₹4 Lakhs to ₹68 Lakhs in 10 months with a profitable 4.2X ROAS</li>
                  <li>Implemented automated 30-day WhatsApp refill reminders, pushing repeat customer rate to 35.2%</li>
                  <li>Constructed a first-party data attribution model, unlocking profitable budget scaling across Google & Meta</li>
                </ul>
              </div>
            </div>

            <!-- Dashboard Analytics Card -->
            <div class="case-study-dashboard">
              <div class="dash-topbar">
                <div class="dash-heading">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
                  <span>Analytics</span>
                </div>
                <div class="dash-filters">
                  <span class="dash-pill-btn"><i class="fa-regular fa-calendar"></i> Last 365 days</span>
                  <span class="dash-pill-btn">₹ INR</span>
                </div>
              </div>

              <div class="dash-metrics-grid">
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Gross sales</span>
                  <div class="dash-metric-val">₹5,84,12,600<span class="dash-metric-badge">↗ 520%</span></div>
                </div>
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Returning rate</span>
                  <div class="dash-metric-val">35.2%<span class="dash-metric-badge">↗ 68%</span></div>
                </div>
                <div class="dash-metric-card">
                  <span class="dash-metric-label">Orders fulfilled</span>
                  <div class="dash-metric-val">32,810<span class="dash-metric-badge">↗ 390%</span></div>
                </div>
              </div>

              <div class="dash-chart-container">
                <div class="dash-chart-title-row">
                  <span class="dash-chart-title">Total sales over time</span>
                  <div class="dash-chart-big-num">₹5,84,12,600.00 <span>↗ 520%</span></div>
                </div>
                <svg viewBox="0 0 500 130" class="dash-svg-chart" preserveAspectRatio="none">
                  <defs>
                    <linearGradient id="x9Grad" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#0284C7" stop-opacity="0.25"/>
                      <stop offset="100%" stop-color="#0284C7" stop-opacity="0.0"/>
                    </linearGradient>
                  </defs>
                  <line x1="0" y1="25" x2="500" y2="25" stroke="#F1F5F9" stroke-width="1"/>
                  <line x1="0" y1="65" x2="500" y2="65" stroke="#F1F5F9" stroke-width="1"/>
                  <line x1="0" y1="105" x2="500" y2="105" stroke="#F1F5F9" stroke-width="1"/>
                  <path d="M0,120 Q100,115 200,110 T400,102 T500,95" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="4,4"/>
                  <path d="M0,116 Q85,102 170,78 T310,44 T420,24 T500,14 L500,125 L0,125 Z" fill="url(#x9Grad)"/>
                  <path d="M0,116 Q85,102 170,78 T310,44 T420,24 T500,14" fill="none" stroke="#0284C7" stroke-width="2.5"/>
                  <circle cx="500" cy="14" r="4.5" fill="#0284C7" stroke="#FFFFFF" stroke-width="2"/>
                </svg>
                <div class="dash-legend-row">
                  <span class="legend-item"><span class="legend-dot-cyan"></span> Current Period (₹5.8 Cr)</span>
                  <span class="legend-item"><span class="legend-dot-dashed"></span> Previous Period</span>
                </div>
              </div>

              <div class="dash-footer-bar">
                <span class="dash-status-pill"><span class="dash-status-dot"></span> 4.2X Blended ROAS</span>
                <span>Avg Order Value: ₹1,780</span>
              </div>
            </div>
          </article>

        </div>
      </div>
    </section>

    <!-- "WHY CONNECT WITH US?" Section -->
    <section class="contact-why-section">
      <div class="container">
        <div class="why-connect-banner">
          
          <div class="why-connect-left">
            <div class="pill-badge-red-sm">WHY CONNECT WITH US?</div>
            <h2 class="why-connect-title">
              Your Brand's Growth<br>
              Starts with a <span class="highlight-red">Conversation.</span>
            </h2>
            <p class="why-connect-sub">
              Whether you're a startup, an established business, or an ambitious entrepreneur — we're here to help you reach the next level.
            </p>
          </div>

          <div class="why-connect-right">
            
            <div class="why-connect-item">
              <div class="why-connect-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
              </div>
              <h4 class="why-connect-item-title">Understand<br>Your Goals</h4>
              <p class="why-connect-item-desc">We listen, analyze and understand your brand inside out.</p>
            </div>

            <div class="why-connect-item">
              <div class="why-connect-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
              </div>
              <h4 class="why-connect-item-title">Create Custom<br>Strategies</h4>
              <p class="why-connect-item-desc">Tailored strategies designed to deliver real results.</p>
            </div>

            <div class="why-connect-item">
              <div class="why-connect-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
              </div>
              <h4 class="why-connect-item-title">Execute with<br>Excellence</h4>
              <p class="why-connect-item-desc">We implement, optimize and scale with performance.</p>
            </div>

            <div class="why-connect-item">
              <div class="why-connect-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
              </div>
              <h4 class="why-connect-item-title">Grow Your<br>Business</h4>
              <p class="why-connect-item-desc">More reach, more customers and more revenue for your brand.</p>
            </div>

          </div>

        </div>
      </div>
    </section>

    <!-- Bottom Dark CTA Banner -->
    <section class="contact-cta-banner-section">
      <div class="container">
        <div class="cta-banner-box">
          <div class="cta-banner-content">
            <div class="cta-rocket-badge">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-3.05 11a22.35 22.35 0 0 1-3.95 2z"/></svg>
            </div>
            <div class="cta-banner-text">
              <h2 class="cta-banner-title">Ready to Grow Your Brand?</h2>
              <p class="cta-banner-sub">Book a free strategy call with our experts today.</p>
            </div>
          </div>

          <div class="cta-banner-buttons">
            <button class="btn btn-primary open-modal-btn btn-lg">
              Book a Free Strategy Call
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
