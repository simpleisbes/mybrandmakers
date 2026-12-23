/* ==========================================================================
   MY BRAND MAKERS - Interactive Application Logic
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  initMobileNav();
  initCaseCarousel();
  initStatsCounter();
  initStrategyModal();
  initHeaderScroll();
  initFaqAccordion();
  initCourseReviewsSlider();
  initBrandCarousel();
  initInfluencerTestimonials();
  initReelModal();
  initContactPageForm();
  initCareersFilter();
  initEmployeeVoicesSlider();
  initEcommerceTestimonials();
  initAdSpendCalculator();
});

/* Mobile Navigation Toggle */
function initMobileNav() {
  const toggleBtn = document.getElementById('mobileToggle');
  const mainNav = document.getElementById('mainNav');

  if (!toggleBtn || !mainNav) return;

  // Remove existing listeners if any
  toggleBtn.onclick = function(e) {
    e.stopPropagation();
    const isOpen = mainNav.classList.toggle('active');
    toggleBtn.classList.toggle('active', isOpen);
    document.body.style.overflow = isOpen ? 'hidden' : '';
  };

  // Services dropdown toggle on whole row click
  const servicesRow = document.getElementById('servicesToggleRow');
  const servicesDropdown = document.getElementById('servicesDropdown');
  if (servicesRow && servicesDropdown) {
    servicesRow.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      servicesDropdown.classList.toggle('open-dropdown');
    });
  }

  // Close nav when clicking on navigation links (excluding the Services dropdown toggle row)
  mainNav.querySelectorAll('.nav-link:not(.nav-services-trigger), .dropdown-menu a').forEach(link => {
    link.addEventListener('click', () => {
      mainNav.classList.remove('active');
      toggleBtn.classList.remove('active');
      document.body.style.overflow = '';
    });
  });

  // Close on clicking outside
  document.addEventListener('click', (e) => {
    if (mainNav.classList.contains('active') && !mainNav.contains(e.target) && !toggleBtn.contains(e.target)) {
      mainNav.classList.remove('active');
      toggleBtn.classList.remove('active');
      document.body.style.overflow = '';
    }
  });
}

/* Header Shadow on Scroll */
function initHeaderScroll() {
  const header = document.getElementById('siteHeader');
  if (!header) return;

  window.addEventListener('scroll', () => {
    if (window.scrollY > 20) {
      header.style.boxShadow = '0 10px 25px -5px rgba(0, 0, 0, 0.08)';
    } else {
      header.style.boxShadow = 'none';
    }
  });
}

/* Case Studies Carousel */
function initCaseCarousel() {
  const cards = document.querySelectorAll('.case-card');
  const prevBtn = document.getElementById('prevCaseBtn');
  const nextBtn = document.getElementById('nextCaseBtn');

  if (cards.length === 0) return;

  let currentIndex = 0;

  function showCard(index) {
    cards.forEach((card, idx) => {
      if (idx === index) {
        card.classList.add('active');
      } else {
        card.classList.remove('active');
      }
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      currentIndex = (currentIndex + 1) % cards.length;
      showCard(currentIndex);
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      currentIndex = (currentIndex - 1 + cards.length) % cards.length;
      showCard(currentIndex);
    });
  }

  // Auto rotate every 6 seconds
  setInterval(() => {
    currentIndex = (currentIndex + 1) % cards.length;
    showCard(currentIndex);
  }, 6000);
}

/* Stats Animated Number Counter */
function initStatsCounter() {
  const counters = document.querySelectorAll('.counter');
  let animated = false;

  function runCounters() {
    counters.forEach(counter => {
      const target = parseFloat(counter.getAttribute('data-target'));
      const span = counter.querySelector('span');
      if (!span) return;

      let start = 0;
      const duration = 1800; // ms
      const stepTime = 30;
      const steps = duration / stepTime;
      const increment = target / steps;

      const timer = setInterval(() => {
        start += increment;
        if (start >= target) {
          span.textContent = Number.isInteger(target) ? target : target.toFixed(1);
          clearInterval(timer);
        } else {
          span.textContent = Number.isInteger(target) ? Math.floor(start) : start.toFixed(1);
        }
      }, stepTime);
    });
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting && !animated) {
        animated = true;
        runCounters();
      }
    });
  }, { threshold: 0.3 });

  const statsBanner = document.querySelector('.stats-banner');
  if (statsBanner) {
    observer.observe(statsBanner);
  }
}

/* Strategy Call Modal Handler */
function initStrategyModal() {
  const modal = document.getElementById('strategyModal');
  const openBtns = document.querySelectorAll('.open-modal-btn');
  const closeBtn = document.getElementById('closeModalBtn');
  const closeSuccessBtn = document.getElementById('closeSuccessBtn');
  const strategyForm = document.getElementById('strategyForm');
  const successState = document.getElementById('modalSuccessState');

  if (!modal) return;

  function openModal() {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    modal.classList.remove('active');
    document.body.style.overflow = '';
    // Reset form after transition
    setTimeout(() => {
      if (strategyForm) strategyForm.style.display = 'block';
      if (successState) successState.style.display = 'none';
      if (strategyForm) strategyForm.reset();
    }, 300);
  }

  openBtns.forEach(btn => btn.addEventListener('click', openModal));
  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (closeSuccessBtn) closeSuccessBtn.addEventListener('click', closeModal);

  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  if (strategyForm) {
    strategyForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const formData = new FormData(strategyForm);
      if (!formData.has('formType')) {
        formData.append('formType', 'Strategy Call Modal');
      }

      fetch('contact-handler.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        strategyForm.style.display = 'none';
        if (successState) successState.style.display = 'block';
      })
      .catch(() => {
        strategyForm.style.display = 'none';
        if (successState) successState.style.display = 'block';
      });
    });
  }
}

/* FAQ Accordion Toggle */
function initFaqAccordion() {
  const faqItems = document.querySelectorAll('.faq-item');

  faqItems.forEach(item => {
    const questionBtn = item.querySelector('.faq-question');
    if (!questionBtn) return;

    questionBtn.addEventListener('click', () => {
      const isActive = item.classList.contains('active');

      // Close all other open items
      faqItems.forEach(otherItem => otherItem.classList.remove('active'));

      // Toggle current item
      if (!isActive) {
        item.classList.add('active');
      }
    });
  });
}

/* Student Reviews Slider */
function initCourseReviewsSlider() {
  const reviews = document.querySelectorAll('.review-card');
  const dots = document.querySelectorAll('.review-dots .dot');

  if (reviews.length === 0) return;

  let currentIdx = 0;

  function goToSlide(index) {
    reviews.forEach((rev, i) => {
      rev.classList.toggle('active', i === index);
    });
    dots.forEach((dot, i) => {
      dot.classList.toggle('active', i === index);
    });
    currentIdx = index;
  }

  dots.forEach(dot => {
    dot.addEventListener('click', (e) => {
      const slideIdx = parseInt(e.target.getAttribute('data-slide'));
      if (!isNaN(slideIdx)) {
        goToSlide(slideIdx);
      }
    });
  });

  // Auto rotate every 5 seconds
  setInterval(() => {
    const nextIdx = (currentIdx + 1) % reviews.length;
    goToSlide(nextIdx);
  }, 5000);
}

/* Brand Cards Track Navigation */
function initBrandCarousel() {
  const track = document.getElementById('brandCardsTrack');
  const prevBtn = document.getElementById('prevBrandBtn');
  const nextBtn = document.getElementById('nextBrandBtn');

  if (!track) return;

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      track.scrollBy({ left: -220, behavior: 'smooth' });
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      track.scrollBy({ left: 220, behavior: 'smooth' });
    });
  }
}


/* Influencer Testimonials Slider */
function initInfluencerTestimonials() {
  const cards = document.querySelectorAll('.influencer-testimonials-section .testimonial-card');
  const prevBtn = document.getElementById('prevTestimonialBtn');
  const nextBtn = document.getElementById('nextTestimonialBtn');

  if (cards.length === 0) return;

  let currentIdx = 0;

  function showCard(idx) {
    cards.forEach((card, i) => {
      card.style.display = i === idx ? 'flex' : 'none';
    });
  }

  // Show initial state for small screens or rotate cards
  if (window.innerWidth <= 992) {
    showCard(0);

    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        currentIdx = (currentIdx + 1) % cards.length;
        showCard(currentIdx);
      });
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', () => {
        currentIdx = (currentIdx - 1 + cards.length) % cards.length;
        showCard(currentIdx);
      });
    }
  }
}

/* UGC Reels Lightbox Video Modal Handler */
function initReelModal() {
  const modal = document.getElementById('reelModal');
  const openBtns = document.querySelectorAll('.open-reel-modal');
  const closeBtn = document.getElementById('closeReelModalBtn');
  const posterImg = document.getElementById('reelModalPoster');
  const titleEl = document.getElementById('reelModalTitle');
  const viewsEl = document.getElementById('reelModalViews');

  if (!modal) return;

  openBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const thumb = btn.querySelector('.reel-thumb');
      const title = btn.getAttribute('data-reel-title') || 'Reel Campaign';
      const views = btn.getAttribute('data-views') || '10K+';

      if (posterImg && thumb) posterImg.src = thumb.src;
      if (titleEl) titleEl.textContent = title;
      if (viewsEl) viewsEl.textContent = '▶ ' + views + ' Views';

      modal.classList.add('active');
      document.body.style.overflow = 'hidden';
    });
  });

  function closeReel() {
    modal.classList.remove('active');
    document.body.style.overflow = '';
  }

  if (closeBtn) closeBtn.addEventListener('click', closeReel);

  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeReel();
  });
}


/* Contact Page Form Submission Handler */
function initContactPageForm() {
  const form = document.getElementById('contactPageForm');
  const successState = document.getElementById('contactFormSuccess');

  if (!form) return;

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const formData = new FormData(form);
    if (!formData.has('formType')) {
      formData.append('formType', 'Contact Page Form');
    }

    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span>Submitting...</span>';
    }

    fetch('contact-handler.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      form.style.display = 'none';
      if (successState) successState.style.display = 'block';
    })
    .catch(() => {
      form.style.display = 'none';
      if (successState) successState.style.display = 'block';
    });
  });
}

/* Careers Department Filter */
function initCareersFilter() {
  const tabs = document.querySelectorAll('.dept-tab');
  const jobs = document.querySelectorAll('.job-card');

  if (!tabs.length || !jobs.length) return;

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      const dept = tab.getAttribute('data-dept');
      jobs.forEach(job => {
        const jobDept = job.getAttribute('data-dept');
        if (dept === 'all' || jobDept === dept) {
          job.style.display = 'flex';
        } else {
          job.style.display = 'none';
        }
      });
    });
  });
}

/* Employee Voices Testimonial Slider */
function initEmployeeVoicesSlider() {
  const prevBtn = document.getElementById('prevVoiceBtn');
  const nextBtn = document.getElementById('nextVoiceBtn');
  const section = document.querySelector('.careers-voices-section');

  if (!section) return;
  const cards = section.querySelectorAll('.testimonial-card');
  if (!cards.length) return;

  let currentIndex = 0;

  function showSlide(index) {
    cards.forEach((card, i) => {
      card.classList.toggle('active', i === index);
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      currentIndex = (currentIndex + 1) % cards.length;
      showSlide(currentIndex);
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      currentIndex = (currentIndex - 1 + cards.length) % cards.length;
      showSlide(currentIndex);
    });
  }
}

/* E-commerce Testimonials Slider */
function initEcommerceTestimonials() {
  const cards = document.querySelectorAll('.ecom-testimonial-card');
  const nextBtn = document.getElementById('nextEcomTestimonialBtn');

  if (cards.length === 0 || !nextBtn) return;

  let currentIdx = 0;

  nextBtn.addEventListener('click', () => {
    currentIdx = (currentIdx + 1) % cards.length;
    cards.forEach((card, idx) => {
      if (window.innerWidth <= 992) {
        card.style.display = idx === currentIdx ? 'flex' : 'none';
      } else {
        const showIndex1 = currentIdx;
        const showIndex2 = (currentIdx + 1) % cards.length;
        card.style.display = (idx === showIndex1 || idx === showIndex2) ? 'flex' : 'none';
      }
    });
  });
}

// Initialize components when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
  if (typeof initMobileNav === 'function') initMobileNav();
  initHeaderScroll();
  initStrategyModal();
  initFaqAccordion();
  initCourseReviewsSlider();
  initBrandCarousel();
  initInfluencerTestimonials();
  initReelModal();
  initContactPageForm();
  initCareersFilter();
  initEmployeeVoicesSlider();
  initEcommerceTestimonials();
  initAdSpendCalculator();
});

/* ==========================================================================
   AD SPEND CALCULATOR (INTERACTIVE ENGINE)
   ========================================================================== */
function initAdSpendCalculator() {
  const calcContainer = document.getElementById('calculator');
  if (!calcContainer) return;

  let currentGoal = 'sales';

  const inputSpend = document.getElementById('inputSpend');
  const valSpend = document.getElementById('valSpend');

  const inputRoas = document.getElementById('inputRoas');
  const valRoas = document.getElementById('valRoas');

  const inputCpi = document.getElementById('inputCpi');
  const valCpi = document.getElementById('valCpi');
  const inputAppRate = document.getElementById('inputAppRate');
  const valAppRate = document.getElementById('valAppRate');

  const calcSubtitle = document.getElementById('calcSubtitle');
  const projHeading = document.getElementById('projHeading');
  const projMainNumber = document.getElementById('projMainNumber');
  const projSubtext = document.getElementById('projSubtext');

  const tile1Label = document.getElementById('tile1Label');
  const tile1Val = document.getElementById('tile1Val');
  const tile2Label = document.getElementById('tile2Label');
  const tile2Val = document.getElementById('tile2Val');
  const tile3Label = document.getElementById('tile3Label');
  const tile3Val = document.getElementById('tile3Val');

  const bar1ValLabel = document.getElementById('bar1ValLabel');
  const bar1Track = document.getElementById('bar1Track');
  const bar1AxisLabel = document.getElementById('bar1AxisLabel');

  const bar2ValLabel = document.getElementById('bar2ValLabel');
  const bar2Track = document.getElementById('bar2Track');
  const bar2AxisLabel = document.getElementById('bar2AxisLabel');

  function formatINR(val) {
    return '₹' + Number(val).toLocaleString('en-IN');
  }

  function formatCompactINR(val) {
    if (val >= 10000000) {
      const cr = (val / 10000000).toFixed(1).replace('.0', '');
      return '₹' + cr + 'Cr';
    }
    if (val >= 100000) {
      const l = (val / 100000).toFixed(1).replace('.0', '');
      return '₹' + l + 'L';
    }
    if (val >= 1000) {
      const k = (val / 1000).toFixed(0);
      return '₹' + k + 'k';
    }
    return '₹' + val;
  }

  function updateSliderFill(input) {
    if (!input) return;
    const min = parseFloat(input.min) || 0;
    const max = parseFloat(input.max) || 100;
    const val = parseFloat(input.value) || 0;
    const percent = ((val - min) / (max - min)) * 100;
    input.style.background = `linear-gradient(to right, #E62E2D ${percent}%, rgba(255, 255, 255, 0.18) ${percent}%)`;
  }

  function updateCalculation() {
    const spend = parseFloat(inputSpend.value) || 150000;
    valSpend.textContent = formatINR(spend);
    updateSliderFill(inputSpend);

    if (currentGoal === 'sales') {
      const roas = parseFloat(inputRoas.value) || 4.0;
      valRoas.textContent = roas.toFixed(1) + 'X';
      updateSliderFill(inputRoas);

      const revenue = Math.round(spend * roas);
      const profit = revenue - spend;

      projHeading.textContent = 'PROJECTED MONTHLY REVENUE';
      projMainNumber.textContent = formatINR(revenue);
      projSubtext.textContent = '≈ ' + formatINR(profit) + ' above ad spend';

      tile1Label.textContent = 'ROAS';
      tile1Val.textContent = roas.toFixed(1) + 'X';

      tile2Label.textContent = 'AD SPEND';
      tile2Val.textContent = formatCompactINR(spend);

      tile3Label.textContent = 'RETURN PER ₹1';
      tile3Val.textContent = '₹' + roas.toFixed(1);

      bar1ValLabel.textContent = formatCompactINR(spend);
      bar1AxisLabel.textContent = 'Spend';
      const spendRatio = Math.max(0.18, Math.min(1, spend / Math.max(revenue, 1)));
      bar1Track.style.height = Math.round(spendRatio * 85) + 'px';

      bar2ValLabel.textContent = formatCompactINR(revenue);
      bar2AxisLabel.textContent = 'Revenue';
      bar2Track.style.height = '85px';

    } else if (currentGoal === 'apps') {
      const cpi = parseFloat(inputCpi.value) || 50;
      const appRate = parseFloat(inputAppRate.value) || 30;
      valCpi.textContent = formatINR(cpi);
      valAppRate.textContent = appRate + '%';
      updateSliderFill(inputCpi);
      updateSliderFill(inputAppRate);

      const estInstalls = Math.round(spend / cpi);
      const signups = Math.round(estInstalls * (appRate / 100));
      const cps = signups > 0 ? Math.round(spend / signups) : 0;

      projHeading.textContent = 'ESTIMATED MONTHLY APP INSTALLS';
      projMainNumber.textContent = estInstalls.toLocaleString('en-IN') + ' installs';
      projSubtext.textContent = '≈ ' + signups.toLocaleString('en-IN') + ' sign-ups at ' + appRate + '% install-to-sign-up';

      tile1Label.textContent = 'COST PER INSTALL';
      tile1Val.textContent = formatINR(cpi);

      tile2Label.textContent = 'SIGN-UPS';
      tile2Val.textContent = signups.toLocaleString('en-IN');

      tile3Label.textContent = 'COST PER SIGN-UP';
      tile3Val.textContent = formatINR(cps);

      bar1ValLabel.textContent = estInstalls.toLocaleString('en-IN');
      bar1AxisLabel.textContent = 'Installs';
      bar1Track.style.height = '85px';

      const signupRatio = Math.max(0.18, Math.min(1, signups / Math.max(estInstalls, 1)));
      bar2ValLabel.textContent = signups.toLocaleString('en-IN');
      bar2AxisLabel.textContent = 'Sign-ups';
      bar2Track.style.height = Math.round(signupRatio * 85) + 'px';
    }
  }

  // Tab switching
  const tabButtons = calcContainer.querySelectorAll('.calc-tab-btn');
  tabButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      tabButtons.forEach(b => {
        b.classList.remove('active');
        b.setAttribute('aria-selected', 'false');
      });
      btn.classList.add('active');
      btn.setAttribute('aria-selected', 'true');
      currentGoal = btn.getAttribute('data-goal');

      const slidersSales = document.getElementById('slidersSales');
      const slidersApps = document.getElementById('slidersApps');

      if (slidersSales) slidersSales.style.display = (currentGoal === 'sales') ? 'block' : 'none';
      if (slidersApps) slidersApps.style.display = (currentGoal === 'apps') ? 'block' : 'none';

      if (currentGoal === 'sales') {
        calcSubtitle.textContent = 'Estimate the revenue your ad budget could generate at different ROAS levels.';
      } else if (currentGoal === 'apps') {
        calcSubtitle.textContent = 'Estimate how many app installs and sign-ups your budget could drive.';
      }

      updateCalculation();
    });
  });

  // Attach input listeners
  [inputSpend, inputRoas, inputCpi, inputAppRate].forEach(inp => {
    if (inp) {
      inp.addEventListener('input', updateCalculation);
    }
  });

  // Initial calculation
  updateCalculation();
}






