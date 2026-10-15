<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
?>
<!-- TOP ANNOUNCEMENT BAR (Elsner / Enterprise Style) -->
<div class="bg-brand-navy border-b border-slate-800 text-slate-300 text-xs py-2 px-4 sm:px-8">
  <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
    <div class="flex items-center gap-2">
      <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
      <span class="font-medium">Announcing GoNeo POS Series 4: Real-time Transit Telemetry & Thermal Print Engine</span>
    </div>
    <div class="flex items-center gap-6">
      <span class="flex items-center gap-1">
        <span class="material-symbols-outlined text-[15px] text-brand-orange">verified</span> ISO 9001:2015 Certified
      </span>
      <a href="tel:+917259344345" class="hover:text-white transition-colors flex items-center gap-1 font-semibold text-slate-200">
        <span class="material-symbols-outlined text-[15px] text-brand-orange">call</span> +91 7259344345
      </a>
    </div>
  </div>
</div>

<!-- STICKY HEADER (Elsner Navigation Format) -->
<header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 h-20 flex items-center justify-between gap-6">

    <!-- LOGO -->
    <a href="index.html" class="flex items-center gap-3 shrink-0">
      <img src="assets/images/FOXVIN Logo.png" alt="Foxvin Technologies" class="h-14 sm:h-16 w-auto object-contain">
    </a>

    <!-- NAVIGATION LINKS (Desktop) -->
    <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-700">
      <div class="relative group py-2">
        <a href="services.html" class="<?php echo ($currentPage == 'services.html') ? 'text-brand-orange font-bold' : 'hover:text-brand-orange'; ?> flex items-center gap-1 transition-colors">
          Services <span class="material-symbols-outlined text-[16px] group-hover:rotate-180 transition-transform">expand_more</span>
        </a>
        <div class="absolute top-full -left-4 w-72 bg-white rounded-xl shadow-xl border border-slate-100 p-3 hidden group-hover:block animate-in fade-in slide-in-from-top-1 z-50">
          <a href="services.html" class="block p-2.5 rounded-lg hover:bg-slate-50 transition-colors">
            <div class="font-bold text-slate-900 text-xs">Web Architecture & SaaS</div>
            <div class="text-[11px] text-slate-500">Next.js, Node.js & high-concurrency portals</div>
          </a>
          <a href="services.html" class="block p-2.5 rounded-lg hover:bg-slate-50 transition-colors">
            <div class="font-bold text-slate-900 text-xs">Enterprise Mobile Apps</div>
            <div class="text-[11px] text-slate-500">Native iOS, Android & Flutter codebases</div>
          </a>
          <a href="services.html" class="block p-2.5 rounded-lg hover:bg-slate-50 transition-colors">
            <div class="font-bold text-slate-900 text-xs">AI & Computer Vision</div>
            <div class="text-[11px] text-slate-500">ANPR, optical scanning & private LLMs</div>
          </a>
          <a href="services.html" class="block p-2.5 rounded-lg hover:bg-slate-50 transition-colors">
            <div class="font-bold text-slate-900 text-xs">Connected IoT & Hardware</div>
            <div class="text-[11px] text-slate-500">Rugged terminals, firmware & telemetry</div>
          </a>
        </div>
      </div>

      <a href="index.html#ai-automation" class="hover:text-brand-orange transition-colors">AI Solutions</a>

      <div class="relative group py-2">
        <a href="index.html#products" class="<?php echo in_array($currentPage, ['goneo-pos.html', 'pay-and-park.html']) ? 'text-brand-orange font-bold' : 'hover:text-brand-orange'; ?> flex items-center gap-1 transition-colors">
          Proprietary Products <span class="material-symbols-outlined text-[16px] group-hover:rotate-180 transition-transform">expand_more</span>
        </a>
        <div class="absolute top-full -left-4 w-80 bg-white rounded-xl shadow-xl border border-slate-100 p-3 hidden group-hover:block animate-in fade-in slide-in-from-top-1 z-50">
          <a href="goneo-pos.html" class="block p-2.5 rounded-lg hover:bg-slate-50 transition-colors">
            <span class="inline-block text-[9px] font-bold uppercase tracking-wider bg-orange-100 text-brand-orange px-1.5 py-0.5 rounded mb-1">Hardware POS</span>
            <div class="font-bold text-slate-900 text-xs">GoNeo POS Bus Ticketing</div>
            <div class="text-[11px] text-slate-500">Handheld rugged terminal with thermal printer</div>
          </a>
          <a href="pay-and-park.html" class="block p-2.5 rounded-lg hover:bg-slate-50 transition-colors">
            <span class="inline-block text-[9px] font-bold uppercase tracking-wider bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded mb-1">Smart Mobility</span>
            <div class="font-bold text-slate-900 text-xs">Pay & Park Application</div>
            <div class="text-[11px] text-slate-500">ANPR barrier integration & bay occupancy</div>
          </a>
          <a href="index.html#product-erp" class="block p-2.5 rounded-lg hover:bg-slate-50 transition-colors">
            <span class="inline-block text-[9px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-700 px-1.5 py-0.5 rounded mb-1">Omnichannel ERP</span>
            <div class="font-bold text-slate-900 text-xs">Ecommerce Seller ERP</div>
            <div class="text-[11px] text-slate-500">Multi-channel stock & warehouse reconciliation</div>
          </a>
        </div>
      </div>

      <a href="industries.html" class="<?php echo ($currentPage == 'industries.html') ? 'text-brand-orange font-bold' : 'hover:text-brand-orange'; ?> transition-colors">Industries</a>
      <a href="case-studies.html" class="<?php echo ($currentPage == 'case-studies.html') ? 'text-brand-orange font-bold' : 'hover:text-brand-orange'; ?> transition-colors">Case Studies</a>
      <a href="about.html" class="<?php echo ($currentPage == 'about.html') ? 'text-brand-orange font-bold' : 'hover:text-brand-orange'; ?> transition-colors">About Us</a>
      <a href="contact.html" class="<?php echo ($currentPage == 'contact.html') ? 'text-brand-orange font-bold' : 'hover:text-brand-orange'; ?> transition-colors">Contact</a>
    </nav>

    <!-- CTA & MOBILE MENU TOGGLE -->
    <div class="flex items-center gap-3">
      <a href="index.html#quote-form"
        class="inline-flex items-center gap-2.5 bg-brand-orange hover:bg-brand-hover text-white text-xs sm:text-sm font-bold pl-5 pr-2 py-2 rounded-full shadow-lg shadow-orange-500/25 transition-all transform hover:-translate-y-0.5">
        <span>Get a Free Growth Audit</span>
        <span class="w-7 h-7 rounded-full bg-white text-brand-orange flex items-center justify-center shrink-0">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
            <path d="M5 12h13M13 6l6 6-6 6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
              stroke-linejoin="round" />
          </svg>
        </span>
      </a>

      <!-- Mobile Menu Hamburger Button -->
      <button id="mobile-menu-toggle" type="button" class="lg:hidden p-2 rounded-lg text-slate-700 hover:text-brand-orange hover:bg-slate-100 focus:outline-none" aria-label="Toggle Navigation Menu">
        <span class="material-symbols-outlined text-[28px]">menu</span>
      </button>
    </div>
  </div>

  <!-- MOBILE NAVIGATION DRAWER -->
  <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3 shadow-lg">
    <a href="index.html" class="block py-2 text-sm font-semibold text-slate-700 hover:text-brand-orange">Home</a>
    <a href="services.html" class="block py-2 text-sm font-semibold text-slate-700 hover:text-brand-orange">Services</a>
    <a href="index.html#ai-automation" class="block py-2 text-sm font-semibold text-slate-700 hover:text-brand-orange">AI Solutions</a>
    <div class="pl-3 border-l-2 border-orange-200 space-y-2">
      <div class="text-xs font-bold uppercase text-slate-400">Proprietary Products</div>
      <a href="goneo-pos.html" class="block py-1 text-xs font-semibold text-slate-600 hover:text-brand-orange">GoNeo POS Bus Ticketing</a>
      <a href="pay-and-park.html" class="block py-1 text-xs font-semibold text-slate-600 hover:text-brand-orange">Pay &amp; Park Application</a>
      <a href="index.html#product-erp" class="block py-1 text-xs font-semibold text-slate-600 hover:text-brand-orange">Ecommerce Seller ERP</a>
    </div>
    <a href="industries.html" class="block py-2 text-sm font-semibold text-slate-700 hover:text-brand-orange">Industries</a>
    <a href="case-studies.html" class="block py-2 text-sm font-semibold text-slate-700 hover:text-brand-orange">Case Studies</a>
    <a href="about.html" class="block py-2 text-sm font-semibold text-slate-700 hover:text-brand-orange">About Us</a>
    <a href="contact.html" class="block py-2 text-sm font-semibold text-slate-700 hover:text-brand-orange">Contact</a>
  </div>
</header>

<script>
  (function() {
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    if (toggleBtn && mobileMenu) {
      toggleBtn.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
      });
    }
  })();
</script>
