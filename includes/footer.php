  <!-- Site Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-top-grid">
        <!-- Footer Column 1: Brand Info -->
        <div class="footer-col brand-col">
          <a href="./index.php" class="brand-logo footer-logo">
            <img src="./assets/images/logo-main.jpeg" alt="My Brand Makers" class="footer-logo-img">
          </a>
          <p class="footer-brand-desc">
            A performance marketing agency focused on driving traffic, building brands and growing sales for D2C brands.
          </p>
          <div class="social-links">
            <a href="https://www.linkedin.com/company/my-brand-makers" class="social-icon" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
            </a>
            <a href="https://www.facebook.com/mybrandmakersofficial/" class="social-icon" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
            <a href="https://www.instagram.com/mybrandmakers/" class="social-icon" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            </a>
            <a href="https://www.youtube.com/@MyBrandMakers" class="social-icon" aria-label="YouTube" target="_blank" rel="noopener noreferrer">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>
            </a>
          </div>
        </div>

        <!-- Footer Column 2: Company -->
        <div class="footer-col">
          <h5 class="footer-heading">COMPANY</h5>
          <ul class="footer-menu">
            <li><a href="./about.php">About Us</a></li>
            <li><a href="#">Our Team</a></li>
            <li><a href="./careers.php">Careers</a></li>
            <li><a href="./index.php#blog">Blog</a></li>
          </ul>
        </div>

        <!-- Footer Column 3: Services -->
        <div class="footer-col">
          <h5 class="footer-heading">SERVICES</h5>
          <ul class="footer-menu">
            <li><a href="./ecommerce-marketing.php"<?= $page === 'ecommerce' ? ' class="active-footer-link"' : '' ?>>E-commerce Marketing</a></li>
            <li><a href="./social-media-marketing.php"<?= $page === 'social' ? ' class="active-footer-link"' : '' ?>>Social Media Marketing</a></li>
            <li><a href="./marketplace.php"<?= $page === 'marketplace' ? ' class="active-footer-link"' : '' ?>>Marketplace Management</a></li>
            <li><a href="./website-designing.php"<?= $page === 'webdesign' ? ' class="active-footer-link"' : '' ?>>Website Designing</a></li>
<?php /* Hidden as requested:
            <li><a href="./real-estate-leads.php"<?= $page === 'realestate' ? ' class="active-footer-link"' : '' ?>>Real Estate Leads</a></li>
            <li><a href="./content-creation.php"<?= $page === 'content' ? ' class="active-footer-link"' : '' ?>>Content Creation</a></li>
            <li><a href="./influencer-marketing.php"<?= $page === 'influencer' ? ' class="active-footer-link"' : '' ?>>Influencer Marketing</a></li>
*/ ?>
          </ul>
        </div>

        <!-- Footer Column 4: Courses -->
        <div class="footer-col">
          <h5 class="footer-heading">COURSES</h5>
          <ul class="footer-menu">
            <li><a href="./courses.php">All Courses</a></li>
            <li><a href="./courses.php">Meta Ads Course</a></li>
            <li><a href="./courses.php">Google Ads Course</a></li>
            <li><a href="./courses.php">Performance Marketing</a></li>
            <li><a href="./courses.php">SEO Course</a></li>
          </ul>
        </div>

        <!-- Footer Column 5: Resources -->
        <div class="footer-col">
          <h5 class="footer-heading">RESOURCES</h5>
          <ul class="footer-menu">
            <li><a href="./work.php">Case Studies</a></li>
            <li><a href="#">Guides</a></li>
            <li><a href="#">Tips &amp; Insights</a></li>
            <li><a href="#">FAQ</a></li>
          </ul>
        </div>

        <!-- Footer Column 6: Contact -->
        <div class="footer-col contact-col">
          <h5 class="footer-heading">CONTACT</h5>
          <ul class="footer-contact-list">
            <li>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              <a href="mailto:info@mybrandmakers.com">info@mybrandmakers.com</a>
            </li>
            <li>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              <a href="tel:+919910259612">+91 99102 59612</a>
            </li>
            <li>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#E62E2D" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              <span>Office No. 817, 8th floor, Tower-3, Golden I mall, Greater Noida (U.P)</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom-bar">
        <p class="copyright-text">© 2025 My Brand Makers. All rights reserved.</p>
        <div class="legal-links">
          <a href="#">Privacy Policy</a>
          <span class="sep">|</span>
          <a href="#">Terms &amp; Conditions</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Strategy Call Modal (Book a Strategy Call Popup) -->
  <div class="modal-overlay" id="strategyModal">
    <div class="modal-card">
      <button class="modal-close-btn" id="closeModalBtn" aria-label="Close modal">&times;</button>
      <div class="modal-header">
        <span class="modal-tag">GET STARTED TODAY</span>
        <h3 class="modal-title">Book Your Free Strategy Call</h3>
        <p class="modal-desc">Speak with our D2C growth experts and get a customized performance strategy for your brand.</p>
      </div>

      <form class="modal-form" id="strategyForm" action="./contact-handler.php" method="POST">
        <input type="hidden" name="formType" value="Strategy Call Modal">
        <div class="form-group">
          <label for="fullName">Full Name</label>
          <input type="text" id="fullName" name="fullName" placeholder="e.g. Rahul Sharma" required>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="emailAddr">Business Email</label>
            <input type="email" id="emailAddr" name="workEmail" placeholder="rahul@yourbrand.com" required>
          </div>
          <div class="form-group">
            <label for="phoneNum">Phone Number</label>
            <input type="tel" id="phoneNum" name="phoneNumber" placeholder="+91 98765 43210" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="brandName">Brand / Website Name</label>
            <input type="text" id="brandName" name="brandName" placeholder="Your Brand Name" required>
          </div>
          <div class="form-group">
            <label for="adSpend">Monthly Ad Spend</label>
            <select id="adSpend" name="monthlyBudget">
              <option value="Under ₹1 Lakh">Under ₹1 Lakh</option>
              <option value="₹1 Lakh - ₹5 Lakhs">₹1 Lakh - ₹5 Lakhs</option>
              <option value="₹5 Lakhs - ₹15 Lakhs" selected>₹5 Lakhs - ₹15 Lakhs</option>
              <option value="₹15 Lakhs+">₹15 Lakhs+</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label for="msgNotes">What is your primary growth goal?</label>
          <textarea id="msgNotes" name="growthGoal" rows="3" placeholder="Tell us about your target ROAS or growth targets..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
          Submit &amp; Book Call
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </button>
      </form>

      <div class="modal-success-state" id="modalSuccessState">
        <div class="success-icon-badge">✓</div>
        <h4>Request Submitted Successfully!</h4>
        <p>Thank you! Our growth team will review your brand details and reach out within 24 hours.</p>
        <button class="btn btn-outline" id="closeSuccessBtn">Close Window</button>
      </div>
    </div>
  </div>

  <script src="./assets/js/main.js?v=<?= time() ?>" defer></script>
