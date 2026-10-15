/**
 * FOXVIN TECHNOLOGIES - MAIN SCRIPT
 * Modular Component Loader & Interactive Functionality
 */

document.addEventListener('DOMContentLoaded', async () => {
  // 1. Load Separate Header and Footer Components
  await loadComponents();

  // 2. Initialize Page-Specific Logic
  initPageSpecifics();

  // 3. Initialize Mobikasa-Inspired Design Effects
  initHeroServiceStage();
  initSpotlightEffect();
  initScrollReveal();
  initDeckSwipeAnimation();
});

/**
 * Loads header.html and footer.html dynamically into designated placeholders
 */
async function loadComponents() {
  const headerPlaceholder = document.getElementById('header-placeholder');
  const footerPlaceholder = document.getElementById('footer-placeholder');

  // Load Header
  if (headerPlaceholder) {
    try {
      const res = await fetch('header.html');
      if (res.ok) {
        headerPlaceholder.innerHTML = await res.text();
      } else {
        // Fallback to includes/
        const resInc = await fetch('includes/header.html');
        if (resInc.ok) headerPlaceholder.innerHTML = await resInc.text();
      }
    } catch (err) {
      console.warn('Header component could not be fetched:', err);
    }
  }

  // Load Footer
  if (footerPlaceholder) {
    try {
      const res = await fetch('footer.html');
      if (res.ok) {
        footerPlaceholder.innerHTML = await res.text();
      } else {
        // Fallback to includes/
        const resInc = await fetch('includes/footer.html');
        if (resInc.ok) footerPlaceholder.innerHTML = await resInc.text();
      }
    } catch (err) {
      console.warn('Footer component could not be fetched:', err);
    }
  }

  // Once header and footer are loaded, bind components
  initNavigation();
  initModals();
  initScrollEffects();
}

/**
 * Binds active navigation link detection and mobile drawer menu
 */
function initNavigation() {
  const currentPath = window.location.pathname;
  let pageName = currentPath.substring(currentPath.lastIndexOf('/') + 1) || 'index.html';
  if (pageName === '') pageName = 'index.html';

  // Highlight active link across navbar and footer
  const navLinks = document.querySelectorAll('.nav-link');
  navLinks.forEach(link => {
    const href = link.getAttribute('href');
    const dataPage = link.getAttribute('data-page');
    if (href === pageName || dataPage === pageName || (pageName === 'index.html' && href === 'index.html')) {
      link.classList.add('active');
    } else {
      link.classList.remove('active');
    }
  });

  // Mobile menu button toggle
  const mobileBtn = document.getElementById('mobileMenuBtn');
  const navMenu = document.getElementById('navMenu');

  if (mobileBtn && navMenu) {
    mobileBtn.addEventListener('click', () => {
      navMenu.classList.toggle('open');
      const expanded = mobileBtn.getAttribute('aria-expanded') === 'true';
      mobileBtn.setAttribute('aria-expanded', !expanded);
    });

    navMenu.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', () => {
        navMenu.classList.remove('open');
        mobileBtn.setAttribute('aria-expanded', 'false');
      });
    });
  }
}

/**
 * Header scroll shadow & Back to Top floating button
 */
function initScrollEffects() {
  const header = document.querySelector('.site-header');
  const backToTopBtn = document.getElementById('backToTopBtn');

  window.addEventListener('scroll', () => {
    if (header) {
      if (window.scrollY > 40) {
        header.style.boxShadow = '0 8px 24px rgba(0,0,0,0.5)';
      } else {
        header.style.boxShadow = 'none';
      }
    }

    if (backToTopBtn) {
      if (window.scrollY > 400) {
        backToTopBtn.classList.add('visible');
      } else {
        backToTopBtn.classList.remove('visible');
      }
    }
  });

  if (backToTopBtn) {
    backToTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
}

/**
 * Interactive Demo & Consultation Modal Handling
 */
function initModals() {
  const demoModal = document.getElementById('demoModal');
  const openModalBtns = document.querySelectorAll('.open-demo-modal');
  const closeModalBtns = document.querySelectorAll('.close-modal-btn');
  const modalProductName = document.getElementById('modalProductField');

  if (demoModal) {
    openModalBtns.forEach(btn => {
      // Remove any duplicate listeners by cloning or direct attachment
      btn.onclick = (e) => {
        e.preventDefault();
        const product = btn.getAttribute('data-product') || 'Custom IT Solution';
        if (modalProductName) {
          modalProductName.value = product;
        }
        demoModal.classList.add('active');
        document.body.style.overflow = 'hidden';
      };
    });

    closeModalBtns.forEach(btn => {
      btn.onclick = () => {
        demoModal.classList.remove('active');
        document.body.style.overflow = '';
      };
    });

    demoModal.onclick = (e) => {
      if (e.target === demoModal) {
        demoModal.classList.remove('active');
        document.body.style.overflow = '';
      }
    };
  }

  const modalForm = document.getElementById('modalDemoForm');
  const modalAlert = document.getElementById('modalAlertSuccess');

  if (modalForm) {
    modalForm.onsubmit = (e) => {
      e.preventDefault();
      const submitBtn = modalForm.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML;

      submitBtn.disabled = true;
      submitBtn.innerHTML = 'Booking Demo...';

      setTimeout(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        if (modalAlert) {
          modalAlert.style.display = 'block';
          modalForm.reset();
          setTimeout(() => {
            modalAlert.style.display = 'none';
            if (demoModal) {
              demoModal.classList.remove('active');
              document.body.style.overflow = '';
            }
          }, 2500);
        }
      }, 1000);
    };
  }
}

/**
 * Page-Specific Features: Estimator, Filters, Contact Form & Counters
 */
function initPageSpecifics() {
  // 1. Products Filter Tabs (on products.html)
  const filterButtons = document.querySelectorAll('.filter-btn');
  const productCards = document.querySelectorAll('.product-filter-item');

  if (filterButtons.length && productCards.length) {
    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        filterButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const category = btn.getAttribute('data-filter');
        productCards.forEach(card => {
          const itemCat = card.getAttribute('data-category');
          if (category === 'all' || itemCat.includes(category)) {
            card.style.display = 'flex';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });
  }

  // 2. Interactive Project Estimator / ROI Calculator
  const calcCheckboxes = document.querySelectorAll('.calc-checkbox');
  const calcPriceDisplay = document.getElementById('calcEstimatedPrice');
  const calcTimeDisplay = document.getElementById('calcEstimatedTime');
  const calcResetBtn = document.getElementById('calcResetBtn');

  function updateEstimate() {
    if (!calcPriceDisplay) return;

    let total = 0;
    let maxDays = 14;

    calcCheckboxes.forEach(cb => {
      if (cb.checked) {
        total += parseInt(cb.dataset.price || '0', 10);
        const days = parseInt(cb.dataset.days || '0', 10);
        if (days > maxDays) maxDays = days;
      }
    });

    if (total === 0) {
      calcPriceDisplay.textContent = '$0';
      if (calcTimeDisplay) calcTimeDisplay.textContent = 'Select items above';
    } else {
      calcPriceDisplay.textContent = '$' + total.toLocaleString();
      const weeks = Math.ceil(maxDays / 7);
      if (calcTimeDisplay) calcTimeDisplay.textContent = `Estimated Timeline: ${weeks}-${weeks + 2} Weeks`;
    }
  }

  if (calcCheckboxes.length) {
    calcCheckboxes.forEach(cb => {
      cb.addEventListener('change', updateEstimate);
    });
    if (calcResetBtn) {
      calcResetBtn.addEventListener('click', () => {
        calcCheckboxes.forEach(cb => cb.checked = false);
        updateEstimate();
      });
    }
    updateEstimate();
  }

  // 3. Contact Form Submission & URL Query Param Prefill
  const contactForm = document.getElementById('contactForm');
  const formSuccessAlert = document.getElementById('formSuccessAlert');

  const urlParams = new URLSearchParams(window.location.search);
  const selectedProduct = urlParams.get('product') || urlParams.get('service');
  const contactSubjectSelect = document.getElementById('contactSubject');
  if (selectedProduct && contactSubjectSelect) {
    for (let i = 0; i < contactSubjectSelect.options.length; i++) {
      if (contactSubjectSelect.options[i].value === selectedProduct) {
        contactSubjectSelect.selectedIndex = i;
        break;
      }
    }
  }

  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML;

      submitBtn.disabled = true;
      submitBtn.innerHTML = 'Sending Details...';

      setTimeout(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        if (formSuccessAlert) {
          formSuccessAlert.style.display = 'flex';
          contactForm.reset();
          setTimeout(() => {
            formSuccessAlert.style.display = 'none';
          }, 8000);
        }
      }, 1000);
    });
  }

  // 4. Animated Counters on Scroll
  const statNumbers = document.querySelectorAll('.stat-number, .achievement-stat');
  
  if (statNumbers.length) {
    if ('IntersectionObserver' in window) {
      const counterObserver = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const stat = entry.target;
            obs.unobserve(stat);
            animateSingleCounter(stat);
          }
        });
      }, { threshold: 0.2 });

      statNumbers.forEach(stat => counterObserver.observe(stat));
    } else {
      statNumbers.forEach(stat => animateSingleCounter(stat));
    }
  }

  function animateSingleCounter(stat) {
    const target = parseInt(stat.getAttribute('data-target') || '0', 10);
    const prefix = stat.getAttribute('data-prefix') || '';
    const suffix = stat.getAttribute('data-suffix') || '';
    let current = 0;
    const duration = 1200; // ms
    const stepTime = 30;
    const totalSteps = duration / stepTime;
    const increment = Math.max(1, Math.ceil(target / totalSteps));

    const timer = setInterval(() => {
      current += increment;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      stat.textContent = `${prefix}${current.toLocaleString()}${suffix}`;
    }, stepTime);
  }
}

/**
 * 5. Mobikasa-Inspired Hero Interactive Service Stage Switcher
 * Manages the 6 service tabs and smooth transition between active simulation screens
 */
function initHeroServiceStage() {
  const stageConsole = document.querySelector('.hero-stage-console');
  const tabs = document.querySelectorAll('.stage-tab-btn');
  const items = document.querySelectorAll('.stage-item');

  if (!tabs.length || !items.length) return;

  let currentIndex = 0;
  let autoTimer = null;
  let isHovered = false;

  function activateTab(index) {
    currentIndex = index;
    tabs.forEach((tab, i) => {
      const isActive = i === index;
      tab.classList.toggle('active', isActive);
      tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
    });

    items.forEach((item, i) => {
      item.classList.toggle('active', i === index);
    });
  }

  tabs.forEach((tab, index) => {
    tab.addEventListener('click', (e) => {
      e.preventDefault();
      activateTab(index);
    });

    tab.addEventListener('mouseenter', () => {
      activateTab(index);
    });
  });

  // Auto-cycle through services every 4.5 seconds if user is not hovering console
  if (stageConsole) {
    stageConsole.addEventListener('mouseenter', () => {
      isHovered = true;
    });
    stageConsole.addEventListener('mouseleave', () => {
      isHovered = false;
    });
  }

  autoTimer = setInterval(() => {
    if (!isHovered) {
      const nextIndex = (currentIndex + 1) % tabs.length;
      activateTab(nextIndex);
    }
  }, 4500);
}

/**
 * 6. Mobikasa-Inspired Interactive Spotlight Glow Effect on Cards
 * Tracks cursor coordinates across cards and casts a glowing radial aura
 */
function initSpotlightEffect() {
  const spotlightCards = document.querySelectorAll(
    '.hero-stage-console, .bento-card, .stack-feature-card, .mbk-stack-card, .pillar-card, .achievement-card, .service-card, .product-card, .about-feature-box, .calculator-card, .contact-info-card'
  );

  spotlightCards.forEach(card => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      card.style.setProperty('--mouse-x', `${x}px`);
      card.style.setProperty('--mouse-y', `${y}px`);
    });
  });
}

/**
 * 7. Mobikasa-Inspired Scroll-Triggered Reveal Animations
 * Smooth ease-out fade up and staggered card appearances on scroll
 */
function initScrollReveal() {
  const revealElements = document.querySelectorAll('[data-reveal], [data-reveal-stagger]');

  if (!revealElements.length) return;

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
          obs.unobserve(entry.target);
        }
      });
    }, {
      rootMargin: '0px 0px -50px 0px',
      threshold: 0.08
    });

    revealElements.forEach(el => observer.observe(el));
  } else {
    // Fallback if IntersectionObserver not supported
    revealElements.forEach(el => el.classList.add('revealed'));
  }
}

/**
 * 8. Overlapping Solutions Stack Deck Swipe Animation Effect on Scroll
 * Handles sticky card stacking, 3D depth scale/dimming interpolation,
 * interactive navigation pills, and touch swipe gestures
 */
function initDeckSwipeAnimation() {
  const deckSection = document.getElementById('solutions-deck');
  if (!deckSection) return;

  const cards = Array.from(deckSection.querySelectorAll('.mbk-stack-card'));
  const pills = Array.from(deckSection.querySelectorAll('.deck-pill'));
  if (cards.length === 0) return;

  // Helper: Get sticky top offsets depending on viewport width
  function getStickyTops() {
    const isMobile = window.innerWidth <= 768;
    return isMobile ? [75, 95, 115] : [95, 125, 155];
  }

  // Calculate target page scroll offset to bring card[index] into sticky focus
  function getScrollTargetForCard(index) {
    const stickyTops = getStickyTops();
    const card = cards[index];
    if (!card) return window.scrollY;
    
    // Natural offset in document:
    const cardRect = card.getBoundingClientRect();
    const currentScroll = window.scrollY || window.pageYOffset;
    const targetStickyTop = stickyTops[index] || 100;
    
    // If the card is currently pinned, its rect.top is targetStickyTop.
    // Calculate scroll target based on deckSection start + index offset
    const sectionRect = deckSection.getBoundingClientRect();
    const sectionTop = sectionRect.top + currentScroll;
    
    // Each card is spaced by ~35vh in normal flow
    const cardOffset = index * (window.innerHeight * 0.38);
    return sectionTop + cardOffset - targetStickyTop + 50;
  }

  // Bind click on navigation pills
  pills.forEach((pill, idx) => {
    pill.addEventListener('click', (e) => {
      e.preventDefault();
      const targetY = getScrollTargetForCard(idx);
      window.scrollTo({
        top: Math.max(0, targetY),
        behavior: 'smooth'
      });
    });
  });

  let ticking = false;

  function updateDeckState() {
    ticking = false;
    const stickyTops = getStickyTops();
    const viewportHeight = window.innerHeight;

    // Check if deck is anywhere near viewport
    const deckRect = deckSection.getBoundingClientRect();
    if (deckRect.bottom < -200 || deckRect.top > viewportHeight + 200) {
      return;
    }

    // Card 0 vs Card 1:
    const card0 = cards[0];
    const card1 = cards[1];
    const card2 = cards[2];

    let activeIndex = 0;

    // Overlap progress of Card 1 over Card 0 (0 to 1)
    let progress1 = 0;
    if (card1) {
      const rect1 = card1.getBoundingClientRect();
      const targetTop1 = stickyTops[1];
      const startOverlap1 = viewportHeight * 0.9;
      progress1 = (startOverlap1 - rect1.top) / (startOverlap1 - targetTop1);
      progress1 = Math.max(0, Math.min(1, progress1));

      if (rect1.top <= targetTop1 + 15) {
        activeIndex = 1;
      }
    }

    // Overlap progress of Card 2 over Card 1 (0 to 1)
    let progress2 = 0;
    if (card2) {
      const rect2 = card2.getBoundingClientRect();
      const targetTop2 = stickyTops[2];
      const startOverlap2 = viewportHeight * 0.9;
      progress2 = (startOverlap2 - rect2.top) / (startOverlap2 - targetTop2);
      progress2 = Math.max(0, Math.min(1, progress2));

      if (rect2.top <= targetTop2 + 15) {
        activeIndex = 2;
      }
    }

    // Apply depth transforms to Card 0
    if (card0) {
      // First wave: scaled down by card 1
      let scale0 = 1 - (progress1 * 0.05);
      let translateY0 = -(progress1 * 14);
      let brightness0 = 1 - (progress1 * 0.35);

      // Second wave: scaled down further by card 2
      if (progress2 > 0) {
        scale0 = scale0 - (progress2 * 0.04);
        translateY0 = translateY0 - (progress2 * 10);
        brightness0 = brightness0 - (progress2 * 0.15);
      }

      card0.style.transform = `scale(${scale0.toFixed(3)}) translateY(${translateY0.toFixed(1)}px)`;
      card0.style.filter = `brightness(${brightness0.toFixed(2)})`;
    }

    // Apply depth transforms to Card 1
    if (card1) {
      let scale1 = 1 - (progress2 * 0.05);
      let translateY1 = -(progress2 * 12);
      let brightness1 = 1 - (progress2 * 0.3);

      card1.style.transform = `scale(${scale1.toFixed(3)}) translateY(${translateY1.toFixed(1)}px)`;
      card1.style.filter = `brightness(${brightness1.toFixed(2)})`;
    }

    // Card 2 remains scale 1
    if (card2) {
      card2.style.transform = 'scale(1) translateY(0px)';
      card2.style.filter = 'brightness(1)';
    }

    // Update active nav pill
    pills.forEach((p, idx) => {
      if (idx === activeIndex) {
        p.classList.add('active');
      } else {
        p.classList.remove('active');
      }
    });
  }

  function requestTick() {
    if (!ticking) {
      requestAnimationFrame(updateDeckState);
      ticking = true;
    }
  }

  window.addEventListener('scroll', requestTick, { passive: true });
  window.addEventListener('resize', requestTick, { passive: true });
  
  // Initial run
  requestTick();

  // Touch Swipe Gesture Support
  let touchStartY = 0;
  let touchStartX = 0;
  let touchTime = 0;

  deckSection.addEventListener('touchstart', (e) => {
    if (e.touches.length === 1) {
      touchStartY = e.touches[0].clientY;
      touchStartX = e.touches[0].clientX;
      touchTime = Date.now();
    }
  }, { passive: true });

  deckSection.addEventListener('touchend', (e) => {
    if (e.changedTouches.length === 1) {
      const touchEndY = e.changedTouches[0].clientY;
      const touchEndX = e.changedTouches[0].clientX;
      const diffY = touchStartY - touchEndY;
      const diffX = touchStartX - touchEndX;
      const timeDiff = Date.now() - touchTime;

      // Ensure gesture was primarily vertical and fast enough
      if (Math.abs(diffY) > 50 && Math.abs(diffY) > Math.abs(diffX) && timeDiff < 600) {
        const activePill = deckSection.querySelector('.deck-pill.active');
        let currentIdx = activePill ? parseInt(activePill.getAttribute('data-card-index') || '0', 10) : 0;

        if (diffY > 0 && currentIdx < cards.length - 1) {
          // Swiped up -> go to next card
          const targetY = getScrollTargetForCard(currentIdx + 1);
          window.scrollTo({ top: targetY, behavior: 'smooth' });
        } else if (diffY < 0 && currentIdx > 0) {
          // Swiped down -> go to previous card
          const targetY = getScrollTargetForCard(currentIdx - 1);
          window.scrollTo({ top: targetY, behavior: 'smooth' });
        }
      }
    }
  }, { passive: true });
}

