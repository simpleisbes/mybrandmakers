<?php
// $page should be set in the including file to mark which nav link is active
// Possible values: 'home', 'about', 'services', 'work', 'courses', 'blog', 'contact', 'careers'
// Service sub-page values: 'ecommerce', 'social', 'marketplace', 'webdesign'
if (!isset($page)) $page = '';
?>
  <!-- Top Utility Bar (Hidden on desktop for homepage, visible on mobile & all other pages) -->
  <div class="site-top-bar<?= $page === 'home' ? ' home-top-bar' : '' ?>">
    <div class="container top-bar-container">
      <a href="tel:+919910259612" class="top-bar-link">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.02-.24 11.72 11.72 0 003.68.59 1 1 0 011 1v3.5a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.72 11.72 0 00.59 3.68 1 1 0 01-.24 1.02l-2.23 2.09z"/></svg>
        <span>+91 99102 59612</span>
      </a>
      <a href="mailto:info@mybrandmakers.com" class="top-bar-link">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        <span>info@mybrandmakers.com</span>
      </a>
    </div>
  </div>

  <!-- Header / Navigation -->
  <header class="site-header" id="siteHeader">
    <div class="container header-container">
      <a href="./index.php" class="brand-logo" aria-label="My Brand Makers Home">
        <img src="./assets/images/brand-m-icon.png" alt="My Brand Makers" class="brand-logo-icon">
        <div class="brand-logo-text">
          <span class="brand-title">My Brand Makers<span class="trademark">®</span></span>
          <span class="brand-subtitle">Performance Marketing Agency</span>
        </div>
      </a>

      <nav class="main-nav" id="mainNav">
        <a href="./index.php" class="nav-link<?= $page === 'home' ? ' active' : '' ?>">Home</a>
        <div class="nav-item-dropdown<?= in_array($page, ['services','ecommerce','social','webdesign','marketplace']) ? ' active' : '' ?>" id="servicesDropdown">
          <div class="nav-link-dropdown-wrapper" id="servicesToggleRow">
            <span class="nav-link nav-services-trigger<?= in_array($page, ['services','ecommerce','social','webdesign','marketplace']) ? ' active' : '' ?>">Services</span>
            <span class="dropdown-arrow-btn" aria-hidden="true">
              <span class="chevron-down">▾</span>
            </span>
          </div>
          <div class="dropdown-menu">
            <a href="./ecommerce-marketing.php"<?= $page === 'ecommerce' ? ' class="active"' : '' ?>>E-commerce Marketing</a>
            <a href="./social-media-marketing.php"<?= $page === 'social' ? ' class="active"' : '' ?>>Social Media Marketing</a>
            <a href="./marketplace.php"<?= $page === 'marketplace' ? ' class="active"' : '' ?>>Marketplace Management</a>
            <a href="./website-designing.php"<?= $page === 'webdesign' ? ' class="active"' : '' ?>>Website Designing</a>
<?php /* Hidden as requested:
            <a href="./real-estate-leads.php"<?= $page === 'realestate' ? ' class="active"' : '' ?>>Real Estate Leads</a>
            <a href="./content-creation.php"<?= $page === 'content' ? ' class="active"' : '' ?>>Content Creation</a>
            <a href="./influencer-marketing.php"<?= $page === 'influencer' ? ' class="active"' : '' ?>>Influencer Marketing</a>
*/ ?>
          </div>
        </div>
        <a href="./courses.php" class="nav-link<?= $page === 'courses' ? ' active' : '' ?>">Course</a>
        <a href="./work.php" class="nav-link<?= $page === 'work' ? ' active' : '' ?>">Work</a>
        <a href="./about.php#team" class="nav-link<?= $page === 'team' ? ' active' : '' ?>">Team</a>
        <a href="./about.php" class="nav-link<?= $page === 'about' ? ' active' : '' ?>">About</a>
        <a href="./contact.php" class="nav-link<?= $page === 'contact' ? ' active' : '' ?>">Contact</a>
      </nav>

      <div class="header-right-group">
        <div class="header-actions">
          <button class="btn btn-primary open-modal-btn header-growth-cta">
            <span class="cta-text-full">Book a Growth Call</span>
            <span class="cta-text-short">Book Call</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
          </button>
        </div>

        <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle navigation" type="button">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>
  <script>
    (function() {
      function attachToggle() {
        var btn = document.getElementById('mobileToggle');
        var nav = document.getElementById('mainNav');
        var servicesRow = document.getElementById('servicesToggleRow');
        var servicesDropdown = document.getElementById('servicesDropdown');

        if (btn && nav) {
          btn.onclick = function(e) {
            e.stopPropagation();
            var isOpen = nav.classList.toggle('active');
            btn.classList.toggle('active', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';
          };
        }

        if (servicesRow && servicesDropdown) {
          servicesRow.onclick = function(e) {
            e.preventDefault();
            e.stopPropagation();
            servicesDropdown.classList.toggle('open-dropdown');
          };
        }
      }
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', attachToggle);
      } else {
        attachToggle();
      }
    })();
  </script>
