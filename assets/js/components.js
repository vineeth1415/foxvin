/**
 * Components loader for Foxvin Technologies
 * Dynamically loads header.html and footer.html on static hosts like Firebase Hosting
 */
(function() {
  function getCleanPageName() {
    const path = window.location.pathname;
    let page = path.split('/').pop().split('#')[0].split('?')[0];
    if (!page || page === '') {
      page = 'index.html';
    }
    return page;
  }

  async function fetchWithFallback(paths) {
    for (const p of paths) {
      try {
        const res = await fetch(p);
        if (res.ok) {
          return await res.text();
        }
      } catch (e) {
        // try next path
      }
    }
    return null;
  }

  async function loadHeader() {
    const headerEl = document.getElementById('site-header');
    if (!headerEl) return;

    const html = await fetchWithFallback(['includes/header.html', '/includes/header.html']);
    if (!html) {
      console.error('Foxvin: Failed to load includes/header.html');
      return;
    }

    headerEl.innerHTML = html;

    // Mobile menu toggle
    const toggleBtn = headerEl.querySelector('#mobile-menu-toggle');
    const mobileMenu = headerEl.querySelector('#mobile-menu');
    if (toggleBtn && mobileMenu) {
      toggleBtn.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
      });
    }

    // Active link highlighting
    const currentPage = getCleanPageName();

    // Highlight main nav (top-level links and dropdown triggers)
    const navLinks = headerEl.querySelectorAll('nav > a, nav > div > a');
    navLinks.forEach(link => {
      const href = link.getAttribute('href');
      const dataNav = link.getAttribute('data-nav');

      const isCurrent = (href === currentPage) || 
                        (dataNav === currentPage) ||
                        (dataNav === 'products' && (currentPage === 'goneo-pos.html' || currentPage === 'pay-and-park.html'));

      if (isCurrent) {
        link.classList.add('text-brand-orange', 'font-bold');
        link.classList.remove('hover:text-brand-orange');
      }
    });

    // Highlight mobile menu links
    const mobileLinks = headerEl.querySelectorAll('#mobile-menu a');
    mobileLinks.forEach(link => {
      const href = link.getAttribute('href');
      if (href === currentPage) {
        link.classList.add('text-brand-orange', 'font-bold');
      }
    });
  }

  async function loadFooter() {
    const footerEl = document.getElementById('site-footer');
    if (!footerEl) return;

    const html = await fetchWithFallback(['includes/footer.html', '/includes/footer.html']);
    if (!html) {
      console.error('Foxvin: Failed to load includes/footer.html');
      return;
    }

    footerEl.innerHTML = html;
  }

  function init() {
    loadHeader();
    loadFooter();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
