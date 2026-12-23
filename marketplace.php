<?php
$page = 'marketplace';
$title = 'Marketplace Management Services | Grow Across Amazon, Flipkart & More | My Brand Makers';
$description = 'We help brands and businesses seamlessly onboard, manage, and grow across leading online marketplaces like Amazon, Flipkart, Nykaa, Myntra and more.';

// Real Partner Brands of My Brand Makers (16 Real Clients)
$real_partners = [
  [
    'name' => 'Ashwaveda',
    'niche' => 'Ayurvedic Wellness & Himalayan Shilajit',
    'category' => 'ayurveda',
    'img' => './assets/images/ashwaveda.jpeg',
    'platforms' => [
      ['name' => 'Amazon', 'class' => 'amazon'],
      ['name' => 'Flipkart', 'class' => 'flipkart'],
      ['name' => 'Tata 1mg', 'class' => 'tata'],
      ['name' => 'Blinkit', 'class' => 'blinkit'],
    ],
    'metric' => '₹18.4Cr+ GMV • 4.8X Blended ROAS',
    'verified' => 'Amazon BSR #1'
  ],
  [
    'name' => 'Formula 41 Gold',
    'niche' => 'Men\'s Health & Vitality Formulations',
    'category' => 'healthcare',
    'img' => './assets/images/formula-41-gold.jpeg',
    'platforms' => [
      ['name' => 'Amazon Prime', 'class' => 'amazon'],
      ['name' => 'Flipkart Assured', 'class' => 'flipkart'],
      ['name' => 'Tata 1mg', 'class' => 'tata'],
    ],
    'metric' => 'Top 1% Category Rank • 3.8X ROAS',
    'verified' => 'Prime Verified'
  ],
  [
    'name' => 'Fabrio Clothes',
    'niche' => 'Contemporary Apparel & Athleisure',
    'category' => 'fashion',
    'img' => './assets/images/fabrio-clothes.jpeg',
    'platforms' => [
      ['name' => 'Myntra', 'class' => 'myntra'],
      ['name' => 'Flipkart', 'class' => 'flipkart'],
      ['name' => 'Amazon', 'class' => 'amazon'],
      ['name' => 'Meesho', 'class' => 'meesho'],
    ],
    'metric' => '100,000+ Units Shipped • 99.2% Buy Box',
    'verified' => 'Myntra Top Tier'
  ],
  [
    'name' => 'X9 Healthcare',
    'niche' => 'Nutraceuticals & Daily Supplements',
    'category' => 'healthcare',
    'img' => './assets/images/x9-healthcare.jpeg',
    'platforms' => [
      ['name' => 'Amazon', 'class' => 'amazon'],
      ['name' => 'Tata 1mg', 'class' => 'tata'],
      ['name' => 'Flipkart', 'class' => 'flipkart'],
      ['name' => 'Zepto', 'class' => 'blinkit'],
    ],
    'metric' => 'Zero Stockouts • 4.2X Blended ROAS',
    'verified' => 'FBA Certified'
  ],
  [
    'name' => 'KR Ayurveda',
    'niche' => 'Herbal & Ayurvedic Formulations',
    'category' => 'ayurveda',
    'img' => './assets/images/kr-ayurveda.jpeg',
    'platforms' => [
      ['name' => 'Amazon Prime', 'class' => 'amazon'],
      ['name' => 'Flipkart', 'class' => 'flipkart'],
      ['name' => 'Nykaa', 'class' => 'nykaa'],
    ],
    'metric' => '3.9X Amazon ROAS • 4.4★ Rating',
    'verified' => 'Verified Brand'
  ],
  [
    'name' => 'Alpha Joshh',
    'niche' => 'Energy & Vitality Supplements',
    'category' => 'healthcare',
    'img' => './assets/images/alpha-joshh.jpeg',
    'platforms' => [
      ['name' => 'Blinkit', 'class' => 'blinkit'],
      ['name' => 'Zepto', 'class' => 'blinkit'],
      ['name' => 'Amazon', 'class' => 'amazon'],
      ['name' => 'Flipkart', 'class' => 'flipkart'],
    ],
    'metric' => 'Quick-Commerce Top • 12-Min Dispatch',
    'verified' => 'Q-Commerce Top'
  ],
  [
    'name' => 'Fabrio Living',
    'niche' => 'Home Luxury Furnishings & Decor',
    'category' => 'home',
    'img' => './assets/images/fabrio.jpeg',
    'platforms' => [
      ['name' => 'Amazon Home', 'class' => 'amazon'],
      ['name' => 'Flipkart', 'class' => 'flipkart'],
      ['name' => 'Meesho', 'class' => 'meesho'],
    ],
    'metric' => '5,000+ Active SKUs • 98.4% Fulfillment',
    'verified' => 'Top Home Brand'
  ],
  [
    'name' => 'Digi Tech',
    'niche' => 'Smart Electronics & Mobile Accessories',
    'category' => 'lifestyle',
    'img' => './assets/images/digi.jpeg',
    'platforms' => [
      ['name' => 'Amazon', 'class' => 'amazon'],
      ['name' => 'Flipkart', 'class' => 'flipkart'],
      ['name' => 'Blinkit', 'class' => 'blinkit'],
    ],
    'metric' => '4.5X Campaign ROAS • High Volume',
    'verified' => 'Tech Verified'
  ],
  [
    'name' => 'Draax Fashion',
    'niche' => 'Urban Streetwear & Fast Fashion',
    'category' => 'fashion',
    'text_html' => '<div class="client-card-text mark-draax"><span>DRAAX</span><span class="draax-sub">FASHION</span></div>',
    'platforms' => [
      ['name' => 'Myntra', 'class' => 'myntra'],
      ['name' => 'AJIO', 'class' => 'flipkart'],
      ['name' => 'Amazon', 'class' => 'amazon'],
    ],
    'metric' => 'Fast Dispatch • 28% Repeat Purchase',
    'verified' => 'Trending Fashion'
  ],
  [
    'name' => 'Splice Ply',
    'niche' => 'Architectural Plywood & Interiors',
    'category' => 'home',
    'text_html' => '<div class="client-card-text mark-splice"><span class="splice-dot">◈</span> <span>SPLICE PLY</span></div>',
    'platforms' => [
      ['name' => 'Amazon B2B', 'class' => 'amazon'],
      ['name' => 'Flipkart', 'class' => 'flipkart'],
      ['name' => 'JioMart', 'class' => 'flipkart'],
    ],
    'metric' => 'B2B Wholesale Scale • Multi-City Hubs',
    'verified' => 'Verified B2B'
  ],
  [
    'name' => 'Nirvasa',
    'niche' => 'Holistic Wellness & Personal Care',
    'category' => 'ayurveda',
    'text_html' => '<div class="client-card-text mark-nirvasa"><span class="nirv-leaf">🌿</span> <span>nirvasa</span></div>',
    'platforms' => [
      ['name' => 'Amazon', 'class' => 'amazon'],
      ['name' => 'Nykaa', 'class' => 'nykaa'],
      ['name' => 'Flipkart', 'class' => 'flipkart'],
    ],
    'metric' => 'Amazon Launchpad • 4.6X Ad ROAS',
    'verified' => 'Launchpad Brand'
  ],
  [
    'name' => 'Kaamveda',
    'niche' => 'Premium Ayurvedic Wellness Formulations',
    'category' => 'ayurveda',
    'text_html' => '<div class="client-card-text mark-kaamveda"><span class="kaam-sparkle">✦</span> <span>KAAMVEDA</span></div>',
    'platforms' => [
      ['name' => 'Amazon', 'class' => 'amazon'],
      ['name' => 'Tata 1mg', 'class' => 'tata'],
      ['name' => 'Flipkart', 'class' => 'flipkart'],
    ],
    'metric' => '100% Safe-T Claim Recovery Rate',
    'verified' => 'Verified Wellness'
  ],
  [
    'name' => 'Taiiki',
    'niche' => 'Travel Gear, Luggage & Bags',
    'category' => 'lifestyle',
    'text_html' => '<div class="client-card-text mark-taiiki"><span>Taiiki</span><span class="taiiki-sym">●</span></div>',
    'platforms' => [
      ['name' => 'Amazon Global', 'class' => 'amazon'],
      ['name' => 'Flipkart', 'class' => 'flipkart'],
      ['name' => 'Myntra', 'class' => 'myntra'],
    ],
    'metric' => 'Cross-Border Marketplace Fulfillment',
    'verified' => 'Global Brand'
  ],
  [
    'name' => 'UrbanBuild',
    'niche' => 'Modern Infrastructure & Properties',
    'category' => 'home',
    'text_html' => '<div class="client-card-text mark-urbanbuild"><span class="ub-icon">▲</span> <span>URBANBUILD</span></div>',
    'platforms' => [
      ['name' => 'Digital Portals', 'class' => 'flipkart'],
      ['name' => 'Commercial Portals', 'class' => 'amazon'],
    ],
    'metric' => 'High-Ticket Qualified Inquiries',
    'verified' => 'Corporate Partner'
  ],
  [
    'name' => 'GreenVista Realty',
    'niche' => 'Eco-Luxury Residences & Estates',
    'category' => 'home',
    'text_html' => '<div class="client-card-text mark-greenvista"><span class="gv-dot">◆</span> <span>GREENVISTA</span></div>',
    'platforms' => [
      ['name' => 'Exclusive Listings', 'class' => 'tata'],
      ['name' => 'HNW Portals', 'class' => 'nykaa'],
    ],
    'metric' => 'Brand Gating & Buyer Onboarding',
    'verified' => 'Real Estate Brand'
  ],
  [
    'name' => 'HomeSpace',
    'niche' => 'Commercial & Residential Advisory',
    'category' => 'home',
    'text_html' => '<div class="client-card-text mark-homespace"><span class="hs-icon">⌂</span> <span>HOMESPACE</span></div>',
    'platforms' => [
      ['name' => 'Digital Portals', 'class' => 'amazon'],
      ['name' => 'Strategic Advisory', 'class' => 'flipkart'],
    ],
    'metric' => 'Full-Funnel Sales Conversion',
    'verified' => 'Advisory Partner'
  ],
];

// Marketplace Platforms
$platforms = [
  ['name' => 'Amazon', 'file' => 'platform-6.png'],
  ['name' => 'Flipkart', 'file' => 'platform-5.png'],
  ['name' => 'Nykaa', 'file' => 'platform-2.jpg'],
  ['name' => 'Purplle', 'file' => 'platform-3.svg'],
  ['name' => 'Myntra', 'file' => 'platform-4.png'],
  ['name' => 'Blinkit', 'file' => 'platform-7.png'],
  ['name' => 'Zepto', 'file' => 'platform-8.png'],
  ['name' => 'FirstCry', 'file' => 'platform-9.png'],
  ['name' => 'Tata Cliq', 'file' => 'platform-10.png'],
  ['name' => 'AJIO', 'file' => 'platform-11.jpg'],
  ['name' => 'Meesho', 'file' => 'platform-12.png'],
  ['name' => 'JioMart', 'file' => 'platform-13.png'],
  ['name' => 'Nykaa Man', 'file' => 'platform-14.png'],
  ['name' => 'BigBasket', 'file' => 'platform-15.png'],
  ['name' => 'Swiggy Instamart', 'file' => 'platform-16.png'],
  ['name' => 'Tata 1mg', 'file' => 'platform-17.png'],
  ['name' => 'Specialty Marketplaces', 'file' => 'platform-1.jpg'],
];

// Seventeen Steps Data
$steps = [
  [
    'num' => 1,
    'title' => 'Brand Registration',
    'desc' => 'Secure your brand identity with quick and hassle-free marketplace registration.',
    'icon' => './assets/images/marketplace/step-1-brand-reg.png'
  ],
  [
    'num' => 2,
    'title' => 'Listing (Including Variations)',
    'desc' => 'List products with all variations for better reach, optimal catalog depth and customer choice.',
    'icon' => './assets/images/marketplace/step-2-listing.png'
  ],
  [
    'num' => 3,
    'title' => 'Sales Boost',
    'desc' => 'Increase your sales with smart campaigns, better organic visibility, and proven growth strategies.',
    'icon' => './assets/images/marketplace/step-3-sales-boost.png'
  ],
  [
    'num' => 4,
    'title' => 'Category / Brand Approval',
    'desc' => 'Get quick approvals for gated brands and restricted categories to start selling without delays.',
    'icon' => './assets/images/marketplace/step-4-approval.png'
  ],
  [
    'num' => 5,
    'title' => 'Daily Health Check Up',
    'desc' => 'Monitor your marketplace account daily to keep performance metrics, orders, and compliance on track.',
    'icon' => './assets/images/marketplace/step-5-health.png'
  ],
  [
    'num' => 6,
    'title' => 'Inventory Management',
    'desc' => 'Track and manage your stock across platforms in real time to avoid overselling and stockouts.',
    'icon' => './assets/images/marketplace/step-6-inventory.png'
  ],
  [
    'num' => 7,
    'title' => 'Buyer Communication',
    'desc' => 'Stay connected with your customers through quick responses and clear updates to build lasting trust.',
    'icon' => './assets/images/marketplace/step-7-communication.png'
  ],
  [
    'num' => 8,
    'title' => 'Keywords Management',
    'desc' => 'Deploy high-intent keywords to improve organic product visibility and rank higher in search algorithms.',
    'icon' => './assets/images/marketplace/step-8-keywords.png'
  ],
  [
    'num' => 9,
    'title' => 'Competition Analysis',
    'desc' => 'Understand market trends and benchmark competitor pricing and promotions to stay consistently ahead.',
    'icon' => './assets/images/marketplace/step-9-competitor.png'
  ],
  [
    'num' => 10,
    'title' => 'Rank Improvement',
    'desc' => 'Boost Best Seller Rank (BSR) through strategic velocity tactics for higher visibility and runaway sales.',
    'icon' => './assets/images/marketplace/step-10-rank.png'
  ],
  [
    'num' => 11,
    'title' => 'FBA Registration & Shipment',
    'desc' => 'Get your products registered for FBA / Flipkart Smart and ensure timely shipments to reach buyers faster.',
    'icon' => './assets/images/marketplace/step-11-fba.png'
  ],
  [
    'num' => 12,
    'title' => 'Deals & Promotion',
    'desc' => 'Participate in lightning deals, mega sales events, and targeted promotions to boost conversion spikes.',
    'icon' => './assets/images/marketplace/step-12-deals.png'
  ],
  [
    'num' => 13,
    'title' => 'Safe-T Claims',
    'desc' => 'Ensure maximum reimbursement with accurate, hassle-free claims for lost, damaged, or swapped returns.',
    'icon' => './assets/images/marketplace/step-13-claims.png'
  ],
  [
    'num' => 14,
    'title' => 'Payment Reconciliation',
    'desc' => 'Track settlement reports, commission fees, and deductions to keep your books crystal clear and leak-proof.',
    'icon' => './assets/images/marketplace/step-14-payment.png'
  ],
  [
    'num' => 15,
    'title' => 'Return Reconciliation',
    'desc' => 'Manage and reconcile courier returns (RTO) and customer returns efficiently to protect your margins.',
    'icon' => './assets/images/marketplace/step-15-return.png'
  ],
  [
    'num' => 16,
    'title' => 'Dedicated Account Manager',
    'desc' => 'Get an assigned marketplace growth specialist to guide you, resolve tickets, and drive weekly execution.',
    'icon' => './assets/images/marketplace/step-16-manager.png'
  ],
];

// Things We Do (14 items divided into left & right)
$things_we_do_left = [
  [
    'q' => 'Product Listing & Catalogue Management',
    'a' => 'Quality check of product listing & other details which includes product title, description, key features, search keywords, images, and A+ / EBC content.'
  ],
  [
    'q' => 'Daily Performance Analysis & Monitoring',
    'a' => 'Monitoring daily performance, dispatch breaches, seller cancellation, seller fulfilment rates, and active & inactive listings.'
  ],
  [
    'q' => 'Brand Infringement Protection',
    'a' => 'Provide Brand Protection for your products so unauthorized sellers cannot hijack or map to your listings or copy your creative assets.'
  ],
  [
    'q' => 'Monthly Keywords Update for Visibility',
    'a' => 'Monthly updating and optimizing product keywords and backend search terms based on high-converting trending search queries.'
  ],
  [
    'q' => 'Flipkart Assured (FA) & Smart Fulfilment',
    'a' => 'Strategic guidance on acquiring FA badges, Amazon Prime / FBA status, and inventory placement across regional fulfillment centers.'
  ],
  [
    'q' => 'Price & Inventory Management',
    'a' => 'Inventory and price management for promotional events, Buy Box ownership, and automated restock alerts for top-selling SKUs.'
  ],
  [
    'q' => 'Monthly Sales & Performance Report',
    'a' => 'Provide granular monthly reports detailing sales velocity, category growth, margin insights, and strategic listing improvements.'
  ],
];

$things_we_do_right = [
  [
    'q' => 'Growth Ideas & Product Suggestions',
    'a' => 'Regularly providing sales boost insights, trend identification, bundle ideas, and alerts on platform policy and algorithm updates.'
  ],
  [
    'q' => 'Return Management & Claims Recovery',
    'a' => 'End-to-end customer return & courier return (RTO) tracking and filing Safe-T / SPF claims for damaged, missing, or fraudulent returns.'
  ],
  [
    'q' => 'In-depth Competitor Analysis',
    'a' => 'Continuous tracking of direct competitors to provide actionable visibility into pricing changes, review trends, and ad positioning.'
  ],
  [
    'q' => 'Ticket Management & RCA (Root Cause Analysis)',
    'a' => 'Monitoring, escalation, and resolution of seller support tickets, listing suppressions, and dispatch breach appeals.'
  ],
  [
    'q' => 'Promotion & Festive Planning',
    'a' => 'Planning and executing participation in platform deal events, Big Billion Days, Prime Day, seasonal discounts, and brand coupons.'
  ],
  [
    'q' => 'PLA & Sponsored Ads Creation',
    'a' => 'High-converting Product Listing Ads (PLA), Sponsored Brands, and Display campaigns designed to maximize sales while maintaining tight ACoS.'
  ],
  [
    'q' => 'Self-ship & Order Dispatch Tracking',
    'a' => 'End-to-end tracking and follow-up of self-shipped / merchant-fulfilled orders from warehouse pickup to final destination delivery.'
  ],
];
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
  <link rel="stylesheet" href="./assets/css/marketplace.css?v=<?= time() ?>">
  <style>
    /* Strict 2-Column Mobile Grid for Seventeen Steps Section */
    @media (max-width: 991px) {
      .mp-steps-grid {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 12px !important;
        align-items: stretch !important;
      }
      .mp-step-card {
        height: 100% !important;
        min-width: 0 !important;
        width: 100% !important;
        box-sizing: border-box !important;
      }
    }
    @media (max-width: 480px) {
      .mp-steps-grid {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 10px !important;
      }
      .mp-step-card {
        padding: 14px 8px 12px !important;
      }
      .mp-step-number {
        width: 22px !important;
        height: 22px !important;
        font-size: 0.68rem !important;
      }
      .mp-step-icon-wrap {
        width: 42px !important;
        height: 42px !important;
        margin: 6px 0 8px !important;
      }
      .mp-step-icon-wrap img {
        max-width: 24px !important;
        max-height: 24px !important;
      }
      .mp-step-title-pill {
        font-size: 0.8rem !important;
        word-break: break-word !important;
        overflow-wrap: break-word !important;
      }
      .mp-step-desc {
        font-size: 0.7rem !important;
        line-height: 1.4 !important;
        word-break: break-word !important;
        overflow-wrap: break-word !important;
      }
    }
  </style>
</head>
<body class="marketplace-body">

<?php require_once __DIR__ . '/includes/header.php'; ?>

  <!-- Main Content -->
  <main>

    <!-- 1. Hero Section -->
    <section class="mp-hero-section">
      <div class="container mp-hero-container">
        
        <!-- Left: Text Content -->
        <div class="mp-hero-content">
          <div class="mp-hero-badge">
            <span class="mp-hero-badge-dot"></span>
            <span>Marketplace Growth Partner</span>
          </div>

          <h1 class="mp-hero-title">
            Grow Across Every Marketplace with Ease.
          </h1>

          <p class="mp-hero-desc">
            We help brands and businesses seamlessly onboard, manage, and grow across leading online marketplaces. From product listings to performance optimization, our team ensures your brand stands out and reaches the right customers.
          </p>

          <button class="mp-hero-cta open-modal-btn">
            <span>Book a call with us</span>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </button>
        </div>

        <!-- Right: Market Growth Graphic -->
        <div class="mp-hero-visual">
          <div class="mp-hero-card">
            <img src="./assets/images/marketplace/market-growth-hero.jpg" alt="Market Growth Analytics & Marketplace Scale">
          </div>
        </div>

      </div>
    </section>

    <!-- 2. Platforms Section: WE KEEP A GOOD COMPANY! -->
    <section class="mp-platforms-section">
      <div class="container">
        <h2 class="mp-section-title">WE KEEP A GOOD COMPANY!</h2>
        <p class="mp-section-subtitle">
          Scale your catalogue across India's most high-converting marketplace ecosystems with our certified operational support.
        </p>

        <div class="mp-platforms-grid">
          <?php foreach ($platforms as $platform): ?>
            <div class="mp-platform-card" title="<?= htmlspecialchars($platform['name']) ?>">
              <img src="./assets/images/marketplace/platforms/<?= htmlspecialchars($platform['file']) ?>" alt="<?= htmlspecialchars($platform['name']) ?> Logo" loading="lazy">
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 3. Business Process Steps: Seventeen Steps For Boost Your E-Commerce Business -->
    <section class="mp-process-section">
      <div class="container">
        <div class="text-center">
          <h2 class="mp-section-title">Seventeen Steps For Boost Your E-Commerce Business</h2>
          <p class="mp-section-subtitle">
            Our battle-tested roadmap guarantees smooth onboarding, flawless day-to-day operations, and aggressive sales acceleration.
          </p>
        </div>

        <div class="mp-steps-grid">
          <?php foreach ($steps as $step): ?>
            <div class="mp-step-card">
              <span class="mp-step-number"><?= $step['num'] ?></span>
              <div class="mp-step-icon-wrap">
                <img src="<?= htmlspecialchars($step['icon']) ?>" alt="<?= htmlspecialchars($step['title']) ?> Icon" loading="lazy">
              </div>
              <h3 class="mp-step-title-pill"><?= htmlspecialchars($step['title']) ?></h3>
              <p class="mp-step-desc"><?= htmlspecialchars($step['desc']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 4. Advantages Section (3D Flip Cards) -->
    <section class="mp-advantages-section">
      <div class="container">
        <div class="text-center">
          <div class="mp-advantages-badge">
            <span class="mp-partners-badge-dot"></span>
            <span>THE MBM ADVANTAGE</span>
          </div>
          <h2 class="mp-section-title">MY BRAND MAKERS <span class="gradient-text">ADVANTAGES</span></h2>
          <p class="mp-section-subtitle">
            Why leading D2C brands trust us to manage their marketplace accounts from inception to top-tier category leaders.
          </p>
        </div>

        <div class="mp-flip-grid">
          
          <!-- Card 1: Deep Expertise -->
          <div class="mp-flip-card-wrapper">
            <div class="mp-flip-card mp-card-blue" onclick="this.classList.toggle('flipped')">
              <div class="mp-flip-inner">
                <div class="mp-flip-front">
                  <span class="mp-adv-pill blue">DOMAIN MASTERY</span>
                  <img src="./assets/images/marketplace/adv-deep-expertise.png" alt="Deep Expertise Illustration" loading="lazy">
                  <h4 class="mp-flip-card-title">DEEP EXPERTISE</h4>
                  <span class="mp-flip-hint-front">Click / Hover to flip ↻</span>
                </div>
                <div class="mp-flip-back">
                  <h3>DEEP EXPERTISE</h3>
                  <p>Understanding Of Strengths And Opportunities Of Various Marketplaces Paired With Brandstores Learning</p>
                  <span class="mp-flip-hint-back">Tap again to flip ↺</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Card 2: Flexibility -->
          <div class="mp-flip-card-wrapper">
            <div class="mp-flip-card mp-card-red" onclick="this.classList.toggle('flipped')">
              <div class="mp-flip-inner">
                <div class="mp-flip-front">
                  <span class="mp-adv-pill red">CUSTOM PLAYBOOK</span>
                  <img src="./assets/images/marketplace/adv-flexibility.png" alt="Flexibility Illustration" loading="lazy">
                  <h4 class="mp-flip-card-title">FLEXIBILITY</h4>
                  <span class="mp-flip-hint-front">Click / Hover to flip ↻</span>
                </div>
                <div class="mp-flip-back">
                  <h3>FLEXIBILITY</h3>
                  <p>Customizable Process To Seamlessly Mold As Per Your Individual Brand’s Unique Need</p>
                  <span class="mp-flip-hint-back">Tap again to flip ↺</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Card 3: Reliability -->
          <div class="mp-flip-card-wrapper">
            <div class="mp-flip-card mp-card-green" onclick="this.classList.toggle('flipped')">
              <div class="mp-flip-inner">
                <div class="mp-flip-front">
                  <span class="mp-adv-pill green">99.8% SLA BACKED</span>
                  <img src="./assets/images/marketplace/adv-reliability.png" alt="Reliability Illustration" loading="lazy">
                  <h4 class="mp-flip-card-title">RELIABILITY</h4>
                  <span class="mp-flip-hint-front">Click / Hover to flip ↻</span>
                </div>
                <div class="mp-flip-back">
                  <h3>RELIABILITY</h3>
                  <p>Evolved Workflows With Multiple Checkpoints And Triggers To Ensure High Service Levels</p>
                  <span class="mp-flip-hint-back">Tap again to flip ↺</span>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- 5. Things We Do (Double FAQ Accordion) -->
    <section class="mp-faq-section">
      <div class="container">
        <div class="text-center">
          <h2 class="mp-section-title">THINGS WE DO</h2>
          <p class="mp-section-subtitle">
            A comprehensive overview of day-to-day operations and strategic management we deliver for your marketplace accounts.
          </p>
        </div>

        <div class="mp-faq-wrapper">
          
          <!-- Left Column -->
          <div class="mp-faq-block">
            <h3 class="mp-faq-block-title">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
              Catalog &amp; Operations
            </h3>
            <div class="mp-faq-list">
              <?php foreach ($things_we_do_left as $index => $item): ?>
                <div class="mp-faq-item<?= $index === 0 ? ' active' : '' ?>">
                  <button class="mp-faq-question" type="button">
                    <span><?= htmlspecialchars($item['q']) ?></span>
                    <span class="mp-faq-toggle">+</span>
                  </button>
                  <div class="mp-faq-answer">
                    <p><?= htmlspecialchars($item['a']) ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Right Column -->
          <div class="mp-faq-block">
            <h3 class="mp-faq-block-title">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
              Growth &amp; Intelligence
            </h3>
            <div class="mp-faq-list">
              <?php foreach ($things_we_do_right as $index => $item): ?>
                <div class="mp-faq-item">
                  <button class="mp-faq-question" type="button">
                    <span><?= htmlspecialchars($item['q']) ?></span>
                    <span class="mp-faq-toggle">+</span>
                  </button>
                  <div class="mp-faq-answer">
                    <p><?= htmlspecialchars($item['a']) ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- 6. Real Brand Partners Section -->
    <section class="mp-partners-section">
      <div class="container">
        
        <div class="mp-partners-header">
          <div class="mp-partners-badge">
            <span class="mp-partners-badge-dot"></span>
            <span>REAL CLIENT SCALE</span>
          </div>
          <h2 class="mp-section-title">Brands Scaled Across Marketplaces</h2>
          <p class="mp-section-subtitle">
            From Amazon Best Seller Rank to Flipkart Assured and Quick-Commerce rollouts, here are the real D2C leaders grown by My Brand Makers.
          </p>

          <!-- Category Filters -->
          <div class="mp-partners-tabs" role="tablist">
            <button class="mp-tab-filter-btn active" data-filter="all" type="button">All Partners (16)</button>
            <button class="mp-tab-filter-btn" data-filter="ayurveda" type="button">Ayurveda &amp; Wellness</button>
            <button class="mp-tab-filter-btn" data-filter="fashion" type="button">Fashion &amp; Apparel</button>
            <button class="mp-tab-filter-btn" data-filter="healthcare" type="button">Healthcare &amp; Nutrition</button>
            <button class="mp-tab-filter-btn" data-filter="home" type="button">Home &amp; Real Estate</button>
            <button class="mp-tab-filter-btn" data-filter="lifestyle" type="button">Lifestyle &amp; Tech</button>
          </div>
        </div>

        <!-- Real Brand Cards Grid -->
        <div class="mp-real-brands-grid">
          <?php foreach ($real_partners as $partner): ?>
            <div class="mp-brand-card" data-category="<?= htmlspecialchars($partner['category']) ?>">
              
              <div class="mp-brand-card-top">
                <div class="mp-brand-logo-area">
                  <?php if (!empty($partner['img'])): ?>
                    <img src="<?= htmlspecialchars($partner['img']) ?>" alt="<?= htmlspecialchars($partner['name']) ?>" loading="lazy">
                  <?php else: ?>
                    <?= $partner['text_html'] ?>
                  <?php endif; ?>
                </div>
                <span class="mp-brand-verified">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                  <?= htmlspecialchars($partner['verified']) ?>
                </span>
              </div>

              <h4 class="mp-brand-title"><?= htmlspecialchars($partner['name']) ?></h4>
              <p class="mp-brand-niche"><?= htmlspecialchars($partner['niche']) ?></p>

              <div class="mp-brand-platforms-row">
                <?php foreach ($partner['platforms'] as $plat): ?>
                  <span class="mp-plat-pill <?= htmlspecialchars($plat['class']) ?>"><?= htmlspecialchars($plat['name']) ?></span>
                <?php endforeach; ?>
              </div>

              <div class="mp-brand-metric-bar">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                <span><?= htmlspecialchars($partner['metric']) ?></span>
              </div>

            </div>
          <?php endforeach; ?>
        </div>

        <!-- Mobile Show More Button (Visible on mobile only) -->
        <div class="mp-brands-show-more-wrap" id="mpBrandsShowMoreWrap">
          <button type="button" class="mp-brands-show-more-btn" id="mpBrandsShowMoreBtn">
            <span>Show More Brands</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
        </div>

        <!-- Bottom Impact Metrics Trust Banner -->
        <div class="mp-partners-stats-banner">
          <div class="mp-stat-item">
            <div class="mp-stat-item-number">100+</div>
            <div class="mp-stat-item-label">D2C Brands Scaled</div>
          </div>
          <div class="mp-stat-item">
            <div class="mp-stat-item-number">₹500Cr+</div>
            <div class="mp-stat-item-label">Marketplace GMV Generated</div>
          </div>
          <div class="mp-stat-item">
            <div class="mp-stat-item-number">4.5X</div>
            <div class="mp-stat-item-label">Average Ad ROAS Delivered</div>
          </div>
          <div class="mp-stat-item">
            <div class="mp-stat-item-number">99.2%</div>
            <div class="mp-stat-item-label">Buy Box Ownership Rate</div>
          </div>
        </div>

      </div>
    </section>

    <!-- 7. Calling Section: Ready to Take This Forward? Let's Schedule Call. -->
    <section class="mp-calling-section">
      <div class="container">
        
        <div class="mp-calling-header">
          <h2>Ready to Take This Forward?</h2>
          <h2>Let’s <span class="gradient-text">Schedule Call</span>.</h2>
        </div>

        <div class="mp-calling-grid">
          
          <!-- Left Block -->
          <div class="left-block">
            <div class="mp-call-type-card">
              <p>On boarding Call</p>
              <div class="mp-call-avatars">
                <img src="./assets/images/marketplace/avatar-6.png" alt="Team member 1">
                <img src="./assets/images/marketplace/avatar-4.png" alt="Team member 2">
                <img src="./assets/images/marketplace/avatar-11.png" alt="Team member 3">
              </div>
            </div>

            <div class="mp-call-type-card">
              <p>Discovery Call</p>
              <div class="mp-call-avatars">
                <img src="./assets/images/marketplace/avatar-12.png" alt="Discovery specialist 1">
                <img src="./assets/images/marketplace/avatar-13.png" alt="Discovery specialist 2">
                <img src="./assets/images/marketplace/avatar-2.png" alt="Discovery specialist 3">
              </div>
            </div>
          </div>

          <!-- Center Video Box -->
          <div class="center-block">
            <div class="mp-video-card">
              <img class="mp-video-img" src="./assets/images/marketplace/calling-video.png" alt="Video Call Preview">
              
              <div class="mp-video-participant">
                <img src="./assets/images/marketplace/calling-participant.png" alt="Participant preview">
              </div>

              <div class="mp-booking-call-cta">
                <button class="mp-booking-btn open-modal-btn">
                  <span>Book a Call</span>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Right Block -->
          <div class="right-block">
            <div class="mp-call-type-card">
              <p>Regular Catchup</p>
              <div class="mp-call-avatars">
                <img src="./assets/images/marketplace/avatar-3.png" alt="Account Manager 1">
                <img src="./assets/images/marketplace/avatar-10.png" alt="Account Manager 2">
                <img src="./assets/images/marketplace/avatar-1.png" alt="Account Manager 3">
              </div>
            </div>

            <div class="mp-call-type-card">
              <p>Final Delivery Call</p>
              <div class="mp-call-avatars">
                <img src="./assets/images/marketplace/avatar-8.png" alt="Delivery Specialist 1">
                <img src="./assets/images/marketplace/avatar-5.png" alt="Delivery Specialist 2">
                <img src="./assets/images/marketplace/avatar-7.png" alt="Delivery Specialist 3">
              </div>
            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- 8. Bottom CTA Banner -->
    <section class="ecommerce-cta-section" style="padding: 60px 0 80px;">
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
              <h2 class="cta-banner-title">Ready to Dominate Marketplaces?</h2>
              <p class="cta-banner-sub">Speak with our marketplace growth strategists and unlock exponential brand scale today.</p>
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

  <!-- Interactive Scripts for Marketplace Page -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      
      // 1. FAQ Accordion Functionality
      const faqQuestions = document.querySelectorAll('.mp-faq-question');
      faqQuestions.forEach(btn => {
        btn.addEventListener('click', function() {
          const parentItem = this.closest('.mp-faq-item');
          const isOpen = parentItem.classList.contains('active');

          // Optional: close other items in the same block for accordion feel
          const siblingItems = parentItem.parentElement.querySelectorAll('.mp-faq-item');
          siblingItems.forEach(item => item.classList.remove('active'));

          if (!isOpen) {
            parentItem.classList.add('active');
          }
        });
      });

      // 2. Real Brand Partners Category Filter & Mobile 4-Card Limit with Show More
      const filterBtns = document.querySelectorAll('.mp-tab-filter-btn');
      const brandCards = document.querySelectorAll('.mp-brand-card');
      const showMoreWrap = document.getElementById('mpBrandsShowMoreWrap');
      const showMoreBtn = document.getElementById('mpBrandsShowMoreBtn');

      let isBrandsExpanded = false;
      let currentFilter = 'all';

      function renderBrandsVisibility() {
        const isMobile = window.innerWidth <= 768;
        let matchingCards = [];

        brandCards.forEach(card => {
          const category = card.getAttribute('data-category');
          if (currentFilter === 'all' || category === currentFilter) {
            matchingCards.push(card);
          } else {
            card.style.display = 'none';
          }
        });

        if (isMobile) {
          if (matchingCards.length > 4) {
            if (showMoreWrap) showMoreWrap.style.display = 'flex';
            matchingCards.forEach((card, index) => {
              if (!isBrandsExpanded && index >= 4) {
                card.style.display = 'none';
              } else {
                card.style.display = 'flex';
              }
            });
            if (showMoreBtn) {
              const remainingCount = matchingCards.length - 4;
              showMoreBtn.innerHTML = isBrandsExpanded 
                ? `<span>Show Less</span> <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"/></svg>`
                : `<span>Show More Brands (${remainingCount} More)</span> <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>`;
            }
          } else {
            if (showMoreWrap) showMoreWrap.style.display = 'none';
            matchingCards.forEach(card => card.style.display = 'flex');
          }
        } else {
          // Desktop: show all matching cards
          if (showMoreWrap) showMoreWrap.style.display = 'none';
          matchingCards.forEach(card => card.style.display = 'flex');
        }
      }

      filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
          filterBtns.forEach(b => b.classList.remove('active'));
          this.classList.add('active');
          currentFilter = this.getAttribute('data-filter');
          isBrandsExpanded = false; // Reset to 4 cards on filter change
          renderBrandsVisibility();
        });
      });

      if (showMoreBtn) {
        showMoreBtn.addEventListener('click', function() {
          isBrandsExpanded = !isBrandsExpanded;
          renderBrandsVisibility();
          if (!isBrandsExpanded) {
            const grid = document.querySelector('.mp-real-brands-grid');
            if (grid) {
              grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
          }
        });
      }

      window.addEventListener('resize', renderBrandsVisibility);
      renderBrandsVisibility();

      // 3. Mobile / Touch Support for 3D Flip Cards
      const flipCards = document.querySelectorAll('.mp-flip-card');
      flipCards.forEach(card => {
        card.addEventListener('click', function(e) {
          // Check if clicking inside without hover
          this.classList.toggle('flipped');
        });
      });

    });
  </script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
