<!-- COMPREHENSIVE FOOTER (Elsner & Foxvin Format) -->
<footer class="bg-brand-navy text-slate-400 text-xs py-16 border-t border-slate-800">
  <div class="max-w-7xl mx-auto px-4 sm:px-8">

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-slate-800">

      <!-- Foxvin Overview -->
      <div class="lg:col-span-4 flex flex-col gap-4">
        <div class="flex items-center gap-3">
          <img
            src="assets/images/FOXVIN Logo.png"
            alt="Foxvin Technologies" class="h-10 w-auto object-contain bg-white/10 rounded p-1">
          <div class="flex flex-col">
            <span class="font-heading font-extrabold text-lg text-white tracking-tight">FOXVIN TECHNOLOGIES</span>
            <span class="text-[9px] tracking-widest text-slate-400 font-semibold uppercase">Digital &amp; IoT Systems</span>
          </div>
        </div>
        <p class="text-slate-400 leading-relaxed text-xs">
          Global technology engineering partner delivering custom web architecture, cross-platform mobile systems,
          autonomous industry AI, and proprietary connected IoT devices.
        </p>
      </div>

      <!-- Services Links -->
      <div class="lg:col-span-2 space-y-3">
        <div class="font-heading font-bold text-white text-sm">Services</div>
        <ul class="space-y-2 text-xs">
          <li><a href="services.html" class="hover:text-white transition-colors">Website Development</a></li>
          <li><a href="services.html" class="hover:text-white transition-colors">Web Applications</a></li>
          <li><a href="services.html" class="hover:text-white transition-colors">Mobile Engineering</a></li>
          <li><a href="services.html" class="hover:text-white transition-colors">Cloud &amp; DevOps</a></li>
          <li><a href="services.html" class="hover:text-white transition-colors">Microservices Architecture</a></li>
        </ul>
      </div>

      

      <!-- Products Links -->
      <div class="lg:col-span-2 space-y-3">
        <div class="font-heading font-bold text-white text-sm">Products</div>
        <ul class="space-y-2 text-xs">
          <li><a href="goneo-pos.html" class="hover:text-white transition-colors">GoNeo POS Transit</a></li>
          <li><a href="pay-and-park.html" class="hover:text-white transition-colors">Pay &amp; Park Mobility</a></li>
          <li><a href="index.html#product-erp" class="hover:text-white transition-colors">Ecommerce Seller ERP</a></li>
          <li><a href="index.html#product-residence" class="hover:text-white transition-colors">Residence Association ERP</a></li>
          <li><a href="index.html#products" class="hover:text-white transition-colors">IoT Connected Gateways</a></li>
        </ul>
      </div>

      <!-- Global Locations & Interactive Map -->
      <div class="lg:col-span-4 space-y-3">
        <!-- <div class="font-heading font-bold text-white text-sm flex items-center justify-between">
          <span>Headquarters &amp; Map</span>
          <a href="https://maps.google.com/?q=CM+Mathew+Brothers+Arcade+Chakkorathukulam+Calicut" target="_blank" rel="noopener noreferrer" class="text-[11px] font-normal text-brand-orange hover:underline flex items-center gap-1">
            <span>View on Google Maps</span>
            <span class="material-symbols-outlined text-[13px]">open_in_new</span>
          </a>
        </div> -->
        
        <div class="space-y-1.5 text-xs text-slate-400">
          <div class="flex items-start gap-2">
            <span class="material-symbols-outlined text-brand-orange text-[16px] shrink-0 mt-0.5">location_on</span>
            <div>
              <span class="text-white font-semibold block">Calicut, Kerala (Headquarters)</span>
              <span>5th Floor, CM Mathew Brothers Arcade, Chakkorathukulam, Calicut - 673011</span>
            </div>
          </div>
          
        </div>

        <!-- Embedded Interactive Map -->
        <div class="w-full h-36 rounded-xl overflow-hidden border border-slate-700 shadow-md relative bg-slate-900 group">
          <iframe 
            src="https://maps.google.com/maps?q=CM%20Mathew%20Brothers%20Arcade%2C%20Chakkorathukulam%2C%20Calicut%2C%20Kerala%20673011&t=&z=15&ie=UTF8&iwloc=&output=embed" 
            width="100%" 
            height="100%" 
            style="border:0; filter: contrast(1.05) opacity(0.92);" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade"
            title="Foxvin Technologies Location Map"
            class="w-full h-full">
          </iframe>
          <a href="https://maps.google.com/?q=CM+Mathew+Brothers+Arcade+Chakkorathukulam+Calicut" 
             target="_blank" 
             rel="noopener noreferrer" 
             class="absolute bottom-2 right-2 bg-slate-900/90 hover:bg-brand-orange text-white text-[10px] font-bold px-2.5 py-1 rounded-md border border-slate-700 shadow transition-colors flex items-center gap-1">
            <span>Get Directions</span>
            <span class="material-symbols-outlined text-[12px]">directions</span>
          </a>
        </div>
      </div>

    </div>

    <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-slate-500 text-[11px]">
      <div>
        &copy; 2026 Foxvin Technologies Inc. All rights reserved. Precision engineering and enterprise grade security standards.
      </div>
      <div class="flex items-center gap-6">
        <a href="#" class="hover:text-slate-300 transition-colors">Privacy Policy</a>
        <a href="#" class="hover:text-slate-300 transition-colors">Terms of Service</a>
        <a href="#" class="hover:text-slate-300 transition-colors">Security &amp; Compliance</a>
        <a href="#" class="hover:text-slate-300 transition-colors">Sitemap</a>
      </div>
    </div>

  </div>
</footer>

<!-- Floating WhatsApp Button (Bottom Right) -->
<style>
  @keyframes whatsappPulse {
    0%, 100% {
      transform: scale(1);
      box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.55), 0 10px 20px rgba(37, 211, 102, 0.35);
    }
    50% {
      transform: scale(1.12);
      box-shadow: 0 0 0 14px rgba(37, 211, 102, 0), 0 14px 26px rgba(37, 211, 102, 0.45);
    }
  }

  .whatsapp-float-btn {
    background-color: #25D366;
    animation: whatsappPulse 2s ease-in-out infinite;
  }

  .whatsapp-float-btn:hover {
    animation-play-state: paused;
    transform: scale(1.15);
    box-shadow: 0 14px 28px rgba(37, 211, 102, 0.5);
  }
</style>
<a href="https://wa.me/917259344345" target="_blank" rel="noopener noreferrer"
  aria-label="Chat with Foxvin Technologies on WhatsApp"
  title="Chat on WhatsApp (+91 7259344345)"
  class="whatsapp-float-btn fixed bottom-6 right-6 z-50 w-14 h-14 rounded-full text-white flex items-center justify-center transition-transform duration-200 focus:outline-none group">
  <span class="hidden sm:block absolute right-16 bg-slate-900 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow-md whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity duration-200">
    Chat on WhatsApp
  </span>
  <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
    <path d="M20.52 3.48A11.86 11.86 0 0 0 12.05 0C5.49 0 .16 5.33.16 11.89c0 2.1.55 4.15 1.59 5.95L0 24l6.33-1.66a11.85 11.85 0 0 0 5.72 1.46h.01c6.56 0 11.89-5.33 11.89-11.89 0-3.18-1.24-6.17-3.43-8.43zm-8.47 18.31h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.84 9.84 0 0 1-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.82 9.82 0 0 1 2.89 7c0 5.45-4.44 9.89-9.88 9.89zm5.42-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.48-1.75-1.65-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.08 4.5.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
  </svg>
</a>
