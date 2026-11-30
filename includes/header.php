<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
?>
<style>
  .bg-brand-navy { background-color: #0B1120; }
  .bg-brand-orange { background-color: #FF5E00; }
  .bg-brand-hover { background-color: #E05300; }
  .text-brand-orange { color: #FF5E00; }
  .hover\:text-brand-orange:hover { color: #FF5E00; }
  .hover\:bg-brand-hover:hover { background-color: #E05300; }
  .border-brand-orange { border-color: #FF5E00; }
  .group:hover .group-hover\:text-brand-orange {
    color: #FF5E00 !important;
  }
  .product-dropdown-item {
    transition: all 0.2s ease-in-out;
  }
  .product-dropdown-item:hover,
  .product-dropdown-item:focus {
    background-color: #FF5E00 !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(255, 94, 0, 0.25);
  }
</style>

<!-- TOP HEADER BAR: Contact Information & Social Media Icons -->
<div class="bg-brand-navy border-b border-slate-800 text-slate-300 text-xs py-2 px-4 sm:px-8">
  <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2.5">
    
    <!-- Left: Contact Details (Email & Phone Number) -->
    <div class="flex items-center flex-wrap justify-center sm:justify-start gap-4 sm:gap-6">
      <a href="mailto:sales@foxvintechnologies.com" class="hover:text-white transition-colors flex items-center gap-1.5 font-medium text-slate-300">
        <span class="material-symbols-outlined text-[15px] text-brand-orange">mail</span>
        <span>sales@foxvintechnologies.com</span>
      </a>
      <span class="text-slate-700 hidden sm:inline">|</span>
      <a href="tel:+917259344345" class="hover:text-white transition-colors flex items-center gap-1.5 font-semibold text-slate-200">
        <span class="material-symbols-outlined text-[15px] text-brand-orange">call</span>
        <span>+91 7259344345</span>
      </a>
    </div>

    <!-- Right: Social Media Icons & Verification Badge -->
    <div class="flex items-center gap-3 sm:gap-4">
      <span class="text-slate-400 text-[11px] hidden md:inline">Follow Us:</span>
      <div class="flex items-center gap-2">
        <!-- LinkedIn -->
        <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"
          class="w-7 h-7 rounded-full bg-slate-800/80 hover:bg-brand-orange text-slate-300 hover:text-white flex items-center justify-center transition-colors">
          <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
          </svg>
        </a>
        <!-- X / Twitter -->
        <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter)"
          class="w-7 h-7 rounded-full bg-slate-800/80 hover:bg-brand-orange text-slate-300 hover:text-white flex items-center justify-center transition-colors">
          <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 24.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
          </svg>
        </a>
        <!-- Facebook -->
        <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
          class="w-7 h-7 rounded-full bg-slate-800/80 hover:bg-brand-orange text-slate-300 hover:text-white flex items-center justify-center transition-colors">
          <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
          </svg>
        </a>
        <!-- Instagram -->
        <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
          class="w-7 h-7 rounded-full bg-slate-800/80 hover:bg-brand-orange text-slate-300 hover:text-white flex items-center justify-center transition-colors">
          <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
          </svg>
        </a>
        <!-- YouTube -->
        <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube"
          class="w-7 h-7 rounded-full bg-slate-800/80 hover:bg-brand-orange text-slate-300 hover:text-white flex items-center justify-center transition-colors">
          <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
          </svg>
        </a>
      </div>
      <span class="text-slate-700 hidden lg:inline">|</span>
      <span class="hidden lg:flex items-center gap-1 text-[11px] text-slate-400">
        <span class="material-symbols-outlined text-[14px] text-brand-orange">verified</span> ISO 9001:2015
      </span>
    </div>

  </div>
</div>

<!-- STICKY MAIN HEADER -->
<header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 h-20 flex items-center justify-between gap-6">

    <!-- 1. LOGO: Clicking displays Home Page -->
    <a href="index.html" class="flex items-center gap-3 shrink-0" aria-label="Foxvin Technologies Home">
      <img src="assets/images/FOXVIN Logo.png" alt="Foxvin Technologies" class="h-14 sm:h-16 w-auto object-contain">
    </a>

    <!-- 2-6. DESKTOP NAVIGATION LINKS: about, products, services, case studies, contact -->
    <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-700">
      
      <!-- 2. About -->
      <a href="about.html" class="<?php echo ($currentPage == 'about.html') ? 'text-brand-orange font-bold' : 'hover:text-brand-orange'; ?> transition-colors">About</a>

      <!-- 3. Products (Dropdown) -->
      <div class="relative group py-2">
        <a href="index.html#products" class="<?php echo in_array($currentPage, ['goneo-pos.html', 'pay-and-park.html']) ? 'text-brand-orange font-bold' : 'group-hover:text-brand-orange hover:text-brand-orange'; ?> flex items-center gap-1 transition-colors">
          Products <span class="material-symbols-outlined text-[16px] group-hover:rotate-180 transition-transform">expand_more</span>
        </a>
        <div class="absolute top-full -left-4 w-60 bg-white rounded-xl shadow-xl border border-slate-100 py-2 px-1.5 hidden group-hover:block animate-in fade-in slide-in-from-top-1 z-50">
          <a href="goneo-pos.html" class="product-dropdown-item block px-3.5 py-2.5 rounded-lg text-xs font-semibold text-slate-700 hover:bg-brand-orange hover:text-white transition-all whitespace-nowrap">
            GoNeo POS Bus Ticketing
          </a>
          <a href="pay-and-park.html" class="product-dropdown-item block px-3.5 py-2.5 rounded-lg text-xs font-semibold text-slate-700 hover:bg-brand-orange hover:text-white transition-all whitespace-nowrap">
            Pay &amp; Park Application
          </a>
          <a href="index.html#product-erp" class="product-dropdown-item block px-3.5 py-2.5 rounded-lg text-xs font-semibold text-slate-700 hover:bg-brand-orange hover:text-white transition-all whitespace-nowrap">
            Ecommerce Seller ERP
          </a>
        </div>
      </div>

      <!-- 4. Services (Dropdown) -->
      <div class="relative group py-2">
        <a href="services.html" class="<?php echo ($currentPage == 'services.html') ? 'text-brand-orange font-bold' : 'group-hover:text-brand-orange hover:text-brand-orange'; ?> flex items-center gap-1 transition-colors">
          Services <span class="material-symbols-outlined text-[16px] group-hover:rotate-180 transition-transform">expand_more</span>
        </a>
        <div class="absolute top-full -left-4 w-64 bg-white rounded-xl shadow-xl border border-slate-100 py-2 px-1.5 hidden group-hover:block animate-in fade-in slide-in-from-top-1 z-50">
          <a href="services.html" class="product-dropdown-item block px-3.5 py-2.5 rounded-lg text-xs font-semibold text-slate-700 hover:bg-brand-orange hover:text-white transition-all whitespace-nowrap">
            Web Architecture &amp; SaaS
          </a>
          <a href="services.html" class="product-dropdown-item block px-3.5 py-2.5 rounded-lg text-xs font-semibold text-slate-700 hover:bg-brand-orange hover:text-white transition-all whitespace-nowrap">
            Enterprise Mobile Apps
          </a>
          <a href="services.html" class="product-dropdown-item block px-3.5 py-2.5 rounded-lg text-xs font-semibold text-slate-700 hover:bg-brand-orange hover:text-white transition-all whitespace-nowrap">
            AI &amp; Computer Vision
          </a>
          <a href="services.html" class="product-dropdown-item block px-3.5 py-2.5 rounded-lg text-xs font-semibold text-slate-700 hover:bg-brand-orange hover:text-white transition-all whitespace-nowrap">
            Connected IoT &amp; Hardware
          </a>
        </div>
      </div>

      <!-- 5. Case Studies -->
      <a href="case-studies.html" class="<?php echo ($currentPage == 'case-studies.html') ? 'text-brand-orange font-bold' : 'hover:text-brand-orange'; ?> transition-colors">Case Studies</a>

      <!-- 6. Contact -->
      <a href="contact.html" class="<?php echo ($currentPage == 'contact.html') ? 'text-brand-orange font-bold' : 'hover:text-brand-orange'; ?> transition-colors">Contact</a>

    </nav>

    <!-- 7. CTA & MOBILE MENU TOGGLE: Get a Quote (link to contact) -->
    <div class="flex items-center gap-3">
      <a href="contact.html"
        class="inline-flex items-center gap-2.5 bg-brand-orange hover:bg-brand-hover text-white text-xs sm:text-sm font-bold pl-5 pr-2 py-2 rounded-full shadow-lg shadow-orange-500/25 transition-all transform hover:-translate-y-0.5">
        <span>Get a Quote</span>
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
    <a href="about.html" class="block py-2 text-sm font-semibold text-slate-700 hover:text-brand-orange">About</a>
    
    <div class="pl-3 border-l-2 border-orange-200 space-y-2">
      <div class="text-xs font-bold uppercase text-slate-400">Products</div>
      <a href="goneo-pos.html" class="block py-1 text-xs font-semibold text-slate-600 hover:text-brand-orange">GoNeo POS Bus Ticketing</a>
      <a href="pay-and-park.html" class="block py-1 text-xs font-semibold text-slate-600 hover:text-brand-orange">Pay &amp; Park Application</a>
      <a href="index.html#product-erp" class="block py-1 text-xs font-semibold text-slate-600 hover:text-brand-orange">Ecommerce Seller ERP</a>
    </div>

    <div class="pl-3 border-l-2 border-slate-200 space-y-2">
      <div class="text-xs font-bold uppercase text-slate-400">Services</div>
      <a href="services.html" class="block py-1 text-xs font-semibold text-slate-600 hover:text-brand-orange">Web Architecture &amp; SaaS</a>
      <a href="services.html" class="block py-1 text-xs font-semibold text-slate-600 hover:text-brand-orange">Enterprise Mobile Apps</a>
      <a href="services.html" class="block py-1 text-xs font-semibold text-slate-600 hover:text-brand-orange">AI &amp; Computer Vision</a>
      <a href="services.html" class="block py-1 text-xs font-semibold text-slate-600 hover:text-brand-orange">Connected IoT &amp; Hardware</a>
    </div>

    <a href="case-studies.html" class="block py-2 text-sm font-semibold text-slate-700 hover:text-brand-orange">Case Studies</a>
    <a href="contact.html" class="block py-2 text-sm font-semibold text-slate-700 hover:text-brand-orange">Contact</a>

    <div class="pt-3 border-t border-slate-200 space-y-3">
      <a href="contact.html"
        class="flex items-center justify-center gap-2 bg-brand-orange hover:bg-brand-hover text-white text-sm font-bold py-2.5 px-4 rounded-xl shadow transition-colors">
        <span>Get a Quote</span>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
          <path d="M5 12h13M13 6l6 6-6 6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
            stroke-linejoin="round" />
        </svg>
      </a>

      <!-- Mobile Top Bar Info: Email, Phone & Socials -->
      <div class="pt-2 text-xs text-slate-600 space-y-2">
        <a href="mailto:sales@foxvintechnologies.com" class="flex items-center gap-2 hover:text-brand-orange">
          <span class="material-symbols-outlined text-[16px] text-brand-orange">mail</span>
          <span>sales@foxvintechnologies.com</span>
        </a>
        <a href="tel:+917259344345" class="flex items-center gap-2 font-semibold hover:text-brand-orange">
          <span class="material-symbols-outlined text-[16px] text-brand-orange">call</span>
          <span>+91 7259344345</span>
        </a>
        <div class="flex items-center gap-2 pt-2">
          <!-- LinkedIn -->
          <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"
            class="w-7 h-7 rounded-full bg-slate-100 hover:bg-brand-orange text-slate-600 hover:text-white flex items-center justify-center transition-colors">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
            </svg>
          </a>
          <!-- X / Twitter -->
          <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter)"
            class="w-7 h-7 rounded-full bg-slate-100 hover:bg-brand-orange text-slate-600 hover:text-white flex items-center justify-center transition-colors">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 24.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
            </svg>
          </a>
          <!-- Facebook -->
          <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
            class="w-7 h-7 rounded-full bg-slate-100 hover:bg-brand-orange text-slate-600 hover:text-white flex items-center justify-center transition-colors">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
            </svg>
          </a>
          <!-- Instagram -->
          <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
            class="w-7 h-7 rounded-full bg-slate-100 hover:bg-brand-orange text-slate-600 hover:text-white flex items-center justify-center transition-colors">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
            </svg>
          </a>
          <!-- YouTube -->
          <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube"
            class="w-7 h-7 rounded-full bg-slate-100 hover:bg-brand-orange text-slate-600 hover:text-white flex items-center justify-center transition-colors">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
            </svg>
          </a>
        </div>
      </div>
    </div>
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
