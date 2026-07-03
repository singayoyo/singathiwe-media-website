<!doctype html>
<html <?php language_attributes(); ?> class="scroll-smooth"><head>

<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="disabled-font-classes" content="font-roboto,font-montserrat,font-poppins,font-playfair,font-instrument-serif,font-merriweather,font-bricolage,font-jakarta,font-manrope,font-space-grotesk,font-work-sans,font-pt-serif,font-geist-mono,font-space-mono,font-quicksand,font-nunito">

<style>
@keyframes parallaxElement {
from { transform: translateY(-12%); }
to { transform: translateY(12%); }
}
</style>
<style class="">
@keyframes fadeSlideIn {
0% { opacity: 0; transform: translateY(30px); filter: blur(8px); }
100% { opacity: 1; transform: translateY(0); filter: blur(0px); }
}
</style>
<script>
(function () {
const style = document.createElement("style");
style.textContent = `
.animate-on-scroll { animation-play-state: paused !important; }
.animate-on-scroll.animate { animation-play-state: running !important; }
`;
document.head.appendChild(style);
const once = true;
if (!window.__inViewIO) {
window.__inViewIO = new IntersectionObserver((entries) => {
entries.forEach((entry) => {
if (entry.isIntersecting) {
entry.target.classList.add("animate");
if (once) window.__inViewIO.unobserve(entry.target);
}
});
}, { threshold: 0.2, rootMargin: "0px 0px -10% 0px" });
}
window.initInViewAnimations = function (selector = ".animate-on-scroll") {
document.querySelectorAll(selector).forEach((el) => {
window.__inViewIO.observe(el);
});
};
document.addEventListener("DOMContentLoaded", () => initInViewAnimations());
})();
</script>
<!-- aura-ga4-start -->
<script async="" src="https://www.googletagmanager.com/gtag/js?id=G-2M6V79H761"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', 'G-2M6V79H761');
</script>
<!-- aura-ga4-end -->
<?php wp_head(); ?>
</head>

<body <?php body_class( 'h-full bg-slate-950 text-slate-100 antialiased relative' ); ?> style="font-family: Inter, ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial">
<?php wp_body_open(); ?>

<!-- Global Particles Overlay -->
<div class="fixed inset-0 z-[5] pointer-events-none mix-blend-screen opacity-100">
  <div id="particles-js" class="absolute inset-0 w-full h-full">
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', () => {
          particlesJS('particles-js', {
              particles: {
                  number: { value: 60, density: { enable: true, value_area: 800 } },
                  color: { value: "#ffffff" },
                  shape: { type: "circle" },
                  opacity: { value: 0.5, random: false },
                  size: { value: 3, random: true },
                  line_linked: { enable: true, distance: 150, color: "#ffffff", opacity: 0.4, width: 1 },
                  move: { enable: true, speed: 2, direction: "none", random: false, straight: false, out_mode: "out", bounce: false }
              },
              interactivity: {
                  detect_on: "window",
                  events: { onhover: { enable: true, mode: "grab" }, onclick: { enable: true, mode: "push" }, resize: true },
                  modes: { grab: { distance: 200, line_linked: { opacity: 0.8 } }, bubble: { distance: 400, size: 40, duration: 2, opacity: 8, speed: 3 }, repulse: { distance: 200, duration: 0.4 }, push: { particles_nb: 4 }, remove: { particles_nb: 2 } }
              },
              retina_detect: true
          });
      });
    </script>
  </div>
</div>

<div class="relative h-screen overflow-hidden">
  <!-- Decorative grid lines -->
  <div class="pointer-events-none absolute inset-0 z-0">
    <div class="absolute inset-y-0 left-[12.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-[25%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-[37.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-[50%] w-px bg-gradient-to-b from-transparent via-white/8 to-transparent"></div>
    <div class="absolute inset-y-0 left-[62.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-[75%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-[87.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>

    <div class="absolute inset-x-0 top-[20%] h-px bg-gradient-to-r from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-x-0 top-[40%] h-px bg-gradient-to-r from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-x-0 top-[60%] h-px bg-gradient-to-r from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-x-0 top-[80%] h-px bg-gradient-to-r from-transparent via-white/5 to-transparent"></div>
  </div>

  <!-- Background image -->
  <picture class="pointer-events-none absolute inset-0 block w-full h-full">
    <source
      type="image/webp"
      srcset="<?php echo esc_url( get_theme_file_uri( '/assets/hero-black-female-640.webp' ) ); ?> 640w, <?php echo esc_url( get_theme_file_uri( '/assets/hero-black-female-960.webp' ) ); ?> 960w, <?php echo esc_url( get_theme_file_uri( '/assets/hero-black-female-1440.webp' ) ); ?> 1440w, <?php echo esc_url( get_theme_file_uri( '/assets/hero-black-female-1915.webp' ) ); ?> 1915w"
      sizes="100vw">
    <img src="<?php echo esc_url( get_theme_file_uri( '/assets/hero-black-female.png' ) ); ?>" alt="" width="1915" height="821" fetchpriority="high" decoding="async" class="w-full h-full object-cover absolute top-0 right-0 bottom-0 left-0">
  </picture>

  <div class="absolute top-0 right-0 bottom-0 left-0"></div>

  <!-- Header -->
  <header class="z-20 border-white/5 border-b relative">
    <div class="flex md:px-8 max-w-7xl mr-auto ml-auto pt-5 pr-6 pb-5 pl-6 items-center justify-between">
      <div class="flex md:gap-6 ring-white/5 ring-1 [animation:fadeSlideIn_1s_ease-out_0.1s_both] rounded-full pt-1 pr-1 pb-1 pl-1 gap-x-4 gap-y-4 items-center">
        <!-- Brand -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Singathiwe Media" class="inline-flex items-center justify-center bg-center w-[180px] h-[44px] bg-contain bg-no-repeat rounded-full" style="background-image:url('<?php echo esc_url( get_theme_file_uri( '/assets/singathiwe-media-logo-wordmark.png' ) ); ?>')"></a>

        <nav class="hidden lg:block" aria-label="<?php esc_attr_e( 'Primary navigation', 'singathiwe-media' ); ?>">
          <?php
          wp_nav_menu(
            array(
              'theme_location' => 'primary',
              'container'      => false,
              'menu_class'     => 'primary-menu flex items-center gap-2',
              'fallback_cb'    => 'singathiwe_media_fallback_menu',
              'depth'          => 1,
            )
          );
          ?>
        </nav>
      </div>

      <div class="flex ring-white/5 ring-1 rounded-full pt-1 pr-1 pb-1 pl-1 gap-x-2 gap-y-2 items-center">
        <details class="relative lg:hidden">
          <summary class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/5 ring-1 ring-white/10 cursor-pointer list-none" aria-label="<?php esc_attr_e( 'Open menu', 'singathiwe-media' ); ?>">
            <iconify-icon icon="solar:hamburger-menu-linear" width="18" height="18"></iconify-icon>
          </summary>
          <div class="absolute right-0 top-12 w-56 glass rounded-2xl p-2 z-50">
            <?php singathiwe_media_fallback_menu(); ?>
          </div>
        </details>
        <!-- Language toggle -->
        <button id="langToggle" type="button" class="hidden sm:inline-flex items-center gap-2 transition hover:bg-white/10 hover:ring-white/20 [animation:fadeSlideIn_1s_ease-out_0.2s_both] text-sm font-medium text-white/90 font-geist bg-white/5 ring-white/10 ring-1 rounded-full pt-2 pr-3.5 pb-2 pl-3.5 backdrop-blur-sm cursor-pointer">
          <span class="uppercase tracking-wide text-xs font-bold text-white font-geist" id="langLabel">EN</span>
          <span class="text-white/40">/</span>
          <span class="uppercase tracking-wide text-xs font-medium text-white/50 font-geist" id="langAltLabel">ES</span>
        </button>

        <a href="#start" class="hidden xl:inline-flex items-center gap-2 transition hover:bg-white/10 hover:ring-white/20 [animation:fadeSlideIn_1s_ease-out_0.2s_both] text-sm font-medium text-white/90 font-geist bg-white/5 ring-white/10 ring-1 rounded-full pt-2 pr-3.5 pb-2 pl-3.5 backdrop-blur-sm">
          <span data-i18n="nav.getStarted">Plan a Campaign</span>
        </a>
        <a href="#contact" class="inline-flex items-center gap-2 transition hover:bg-white/15 hover:ring-white/25 ring-white/15 ring-1 [animation:fadeSlideIn_1s_ease-out_0.3s_both] text-sm font-medium text-white/90 font-geist bg-white/10 rounded-full pt-2 pr-3.5 pb-2 pl-3.5 backdrop-blur-sm">
          <span data-i18n="nav.contact">Contact</span>
        </a>
      </div>
    </div>
  </header>

  <!-- Hero Content -->
  <main class="z-20 flex h-[calc(100vh-80px)] relative items-end">
    <section class="md:px-8 md:pb-16 lg:pb-20 w-full max-w-7xl mr-auto ml-auto pr-6 pb-12 pl-6">
      <div class="mb-12 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>

      <div class="grid grid-cols-1 md:grid-cols-12 md:gap-6 lg:gap-10 gap-x-8 gap-y-8 items-center">
        <div class="md:col-span-5 lg:col-span-5 relative">
          <div class="inline-flex text-xs font-medium text-white/80 font-geist bg-white/5 ring-white/10 ring-1 rounded-full mb-5 pt-1.5 pr-3 pb-1.5 pl-3 backdrop-blur-sm gap-x-2 gap-y-2 items-center [animation:fadeSlideIn_1s_ease-out_0.1s_both]">
            <iconify-icon icon="solar:sparkles-linear" width="16" height="16" class="text-white/80"></iconify-icon>
            <span data-i18n="hero.pill">Digital-first media and activations</span>
          </div>

          <h1 class="leading-tight sm:text-5xl md:text-5xl lg:text-6xl [animation:fadeSlideIn_1s_ease-out_0.2s_both] text-4xl tracking-tighter font-geist">
            <span data-i18n="hero.headline">Build campaigns that live</span>
            <span class="block bg-clip-text text-transparent tracking-tighter font-geist bg-gradient-to-r from-white via-white to-white/70" data-i18n="hero.headline2">beyond the moment</span>
          </h1>
        </div>

        <div class="hidden md:block md:col-span-1 lg:col-span-1 relative">
          <div class="absolute left-1/2 top-0 bottom-0 w-px bg-gradient-to-b from-white/20 via-white/10 to-white/5 -translate-x-1/2"></div>
        </div>

        <div class="md:col-span-4 lg:col-span-3 [animation:fadeSlideIn_1s_ease-out_0.3s_both] relative">
          <p class="leading-relaxed md:text-lg text-base text-white/70 font-geist" data-i18n="hero.subheadline">
            Singathiwe means protected. We protect brand attention through digital-first campaigns, activations, content and systems that keep momentum alive online and on the ground.
          </p>
          <div class="border-white/10 border-t mt-6 pt-6">
            <div class="flex gap-4 text-sm text-white/50 gap-x-4 gap-y-4 items-center">
              <div class="flex items-center gap-2">
                <iconify-icon icon="solar:bolt-linear" width="16" height="16" class="opacity-50"></iconify-icon>
                <span class="font-geist" data-i18n="hero.benefit">Campaign-rooted systems</span>
              </div>
            </div>
          </div>
        </div>

        <div class="hidden lg:block lg:col-span-1 relative">
          <div class="absolute left-1/2 top-0 bottom-0 w-px bg-gradient-to-b from-white/20 via-white/10 to-white/5 -translate-x-1/2"></div>
        </div>

        <div class="md:col-span-12 lg:col-span-12 xl:col-span-2 relative">
          <div class="flex flex-row flex-wrap xl:flex-col gap-x-3 gap-y-3 md:justify-end lg:justify-start xl:justify-stretch">
            <a href="#start" class="inline-flex min-w-[176px] items-center justify-center gap-2 transition hover:bg-white/15 hover:ring-white/25 whitespace-nowrap text-sm font-medium text-white/90 font-geist bg-white/10 ring-white/15 ring-1 rounded-full pt-2.5 pr-4 pb-2.5 pl-4 backdrop-blur-sm [animation:fadeSlideIn_1s_ease-out_0.3s_both]">
              <span data-i18n="hero.ctaPrimary">Plan a Campaign</span>
              <iconify-icon icon="solar:arrow-right-linear" width="16" height="16"></iconify-icon>
            </a>
            <a href="#systems" class="inline-flex min-w-[190px] items-center justify-center gap-2 ring-1 ring-white/20 transition hover:bg-neutral-100 whitespace-nowrap [animation:fadeSlideIn_1s_ease-out_0.5s_both] text-sm font-medium text-neutral-900 font-geist bg-white rounded-full pt-2.5 pr-4 pb-2.5 pl-4">
              <span data-i18n="hero.ctaSecondary">Explore Campaign OS</span>
              <iconify-icon icon="solar:calendar-linear" width="16" height="16"></iconify-icon>
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>
</div>

<!-- Features Section -->
    <section class="relative z-10 py-32 px-6 lg:px-12" id="activations">
  <div class="max-w-7xl mr-auto ml-auto">
    <!-- Header Area -->
    <div class="flex flex-col lg:flex-row justify-between items-start mb-16 gap-12">
      <h2 class="text-5xl md:text-6xl font-semibold tracking-tighter text-white max-w-4xl leading-[0.95]" data-i18n="features.header">
        Campaigns, media and systems
      </h2>
      <div class="max-w-md flex flex-col gap-6 lg:pt-2">
        <p class="text-lg text-neutral-400 font-light leading-relaxed" data-i18n="features.sub">
          We connect the live energy of activations with the digital engines that capture demand, tell the story and keep the relationship moving.
        </p>
        <a href="#" class="group inline-flex items-center text-white font-medium hover:text-neutral-300 transition-colors">
          <span data-i18n="features.link">View the model</span>
          <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"></path></svg>
        </a>
      </div>
    </div>

    <!-- Cards Grid: Side by Side (4 columns) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
  
  <!-- Card 1: Strategy & Branding -->
  <div class="group relative h-96 rounded-[2rem] bg-[#0A0A0A] overflow-hidden border border-white/5 transition-colors duration-500 hover:bg-[#111] hover:border-white/10">
    <!-- Visual: Stacked Layers -->
    <div class="absolute inset-0 flex items-center justify-center opacity-80 perspective-[1000px]">
      <div class="relative w-32 h-32 transform transition-transform duration-700 ease-out group-hover:scale-105 group-hover:translate-y-[-10px]">
        <!-- Layer 1 -->
        <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent border border-white/10 rounded-2xl transform -translate-x-4 -translate-y-2 -rotate-[15deg] backdrop-blur-[2px] transition-transform duration-500 ease-out group-hover:-translate-x-8 group-hover:-rotate-[20deg]"></div>
        <!-- Layer 2 -->
        <div class="absolute inset-0 bg-gradient-to-br from-white/15 to-transparent border border-white/15 rounded-2xl transform translate-x-0 translate-y-0 -rotate-[5deg] backdrop-blur-[4px] transition-transform duration-500 delay-75 ease-out group-hover:rotate-0"></div>
        <!-- Layer 3 -->
        <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent border border-white/20 rounded-2xl transform translate-x-4 translate-y-2 rotate-[5deg] backdrop-blur-[6px] shadow-2xl transition-transform duration-500 delay-150 ease-out group-hover:translate-x-8 group-hover:rotate-[15deg] flex items-center justify-center">
            <div class="w-12 h-12 rounded-full bg-indigo-500/20 blur-xl"></div>
        </div>
      </div>
    </div>
    
    <!-- Content -->
    <div class="absolute bottom-0 left-0 right-0 p-8 flex items-end justify-between z-10">
      <div class="flex flex-col gap-2 max-w-[70%]">
        <h3 class="text-xl font-medium text-white tracking-tight leading-none group-hover:text-indigo-200 transition-colors" data-i18n="card1.title">Campaign Strategy</h3>
        <p class="text-xs text-neutral-500 line-clamp-2 leading-relaxed" data-i18n="card1.desc">Ideas, audiences, rollout plans and brand moments built with intent.</p>
      </div>
      <button class="w-12 h-12 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-neutral-400 transition-all duration-300 group-hover:bg-white group-hover:text-black group-hover:scale-110">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus"><path d="M5 12h14"></path><path d="M12 5v14"></path></svg>
      </button>
    </div>
  </div>

  <!-- Card 2: Design -->
  <div class="group relative h-96 rounded-[2rem] bg-[#0A0A0A] overflow-hidden border border-white/5 transition-colors duration-500 hover:bg-[#111] hover:border-white/10">
    <!-- Visual: Speed/Motion Lines -->
    <div class="absolute inset-0 overflow-hidden flex items-center justify-center">
        <div class="relative w-full h-full opacity-40 group-hover:opacity-60 transition-opacity duration-500">
             <!-- Animated Dashes -->
             <div class="absolute top-1/4 left-[-20%] w-[140%] h-px bg-gradient-to-r from-transparent via-white/40 to-transparent transform -rotate-12 translate-x-[-10%] group-hover:translate-x-[10%] transition-transform duration-[2s] ease-in-out"></div>
             <div class="absolute top-1/3 left-[-20%] w-[140%] h-px bg-gradient-to-r from-transparent via-white/20 to-transparent transform -rotate-12 translate-x-[-20%] group-hover:translate-x-[5%] transition-transform duration-[2.5s] ease-in-out delay-75"></div>
             <div class="absolute top-1/2 left-[-20%] w-[140%] h-px bg-gradient-to-r from-transparent via-white/50 to-transparent transform -rotate-12 translate-x-[-15%] group-hover:translate-x-[15%] transition-transform duration-[1.8s] ease-in-out delay-100"></div>
             <div class="absolute top-2/3 left-[-20%] w-[140%] h-px bg-gradient-to-r from-transparent via-white/30 to-transparent transform -rotate-12 translate-x-[-5%] group-hover:translate-x-[20%] transition-transform duration-[2.2s] ease-in-out delay-150"></div>
             
             <!-- Glow Spot -->
             <div class="absolute top-1/2 left-1/2 w-40 h-40 bg-emerald-500/10 rounded-full blur-[60px] transform -translate-x-1/2 -translate-y-1/2 group-hover:bg-emerald-500/20 transition-colors duration-500"></div>
             <div class="absolute top-[40%] right-[20%] text-[10px] font-mono text-emerald-500/60 opacity-0 group-hover:opacity-00">
                120fps
             </div>
        </div>
    </div>
    
    <!-- Content -->
    <div class="absolute bottom-0 left-0 right-0 p-8 flex items-end justify-between z-10">
      <div class="flex flex-col gap-2 max-w-[70%]">
        <h3 class="text-xl font-medium text-white tracking-tight leading-none group-hover:text-emerald-200 transition-colors" data-i18n="card2.title">Digital Marketing</h3>
        <p class="text-xs text-neutral-500 line-clamp-2 leading-relaxed" data-i18n="card2.desc">Social rollouts, paid media, creators, community and always-on growth.</p>
      </div>
      <button class="w-12 h-12 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-neutral-400 transition-all duration-300 group-hover:bg-white group-hover:text-black group-hover:scale-110">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus"><path d="M5 12h14"></path><path d="M12 5v14"></path></svg>
      </button>
    </div>
  </div>

  <!-- Card 3: Development -->
  <div class="group relative h-96 rounded-[2rem] bg-[#0A0A0A] overflow-hidden border border-white/5 transition-colors duration-500 hover:bg-[#111] hover:border-white/10">
    <!-- Visual: Isometric Grid -->
    <div class="absolute inset-0 flex items-center justify-center perspective-[800px] overflow-hidden">
       <div class="relative transform rotate-x-[60deg] rotate-z-[45deg] scale-75 group-hover:scale-90 transition-transform duration-700 ease-out">
          <!-- Grid Base -->
          <div class="w-48 h-48 border border-white/10 bg-white/5 grid grid-cols-4 grid-rows-4 rounded-lg shadow-2xl">
              <div class="border-r border-b border-white/5"></div><div class="border-r border-b border-white/5"></div><div class="border-r border-b border-white/5"></div><div class="border-b border-white/5"></div>
              <div class="border-r border-b border-white/5"></div><div class="border-r border-b border-white/5 bg-rose-500/10 transition-colors duration-300 group-hover:bg-rose-500/20"></div><div class="border-r border-b border-white/5"></div><div class="border-b border-white/5"></div>
              <div class="border-r border-b border-white/5"></div><div class="border-r border-b border-white/5"></div><div class="border-r border-b border-white/5"></div><div class="border-b border-white/5"></div>
              <div class="border-r border-white/5"></div><div class="border-r border-white/5"></div><div class="border-r border-white/5"></div><div></div>
          </div>
          <!-- Floating UI Elements -->
          <div class="absolute -top-10 left-10 w-16 h-16 bg-[#1A1A1A] border border-white/20 rounded-xl shadow-2xl transform translate-z-20 group-hover:translate-z-40 transition-transform duration-500 ease-out flex items-center justify-center">
             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-rose-400"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
          </div>
          <!-- Connector Lines -->
          <div class="absolute top-1/2 left-1/2 w-0.5 h-20 bg-gradient-to-b from-rose-500/50 to-transparent transform -translate-x-1/2 -translate-y-1/2 group-hover:h-32 transition-all duration-700 ease-out origin-top"></div>
       </div>
    </div>

    <!-- Content -->
    <div class="absolute bottom-0 left-0 right-0 p-8 flex items-end justify-between z-10">
      <div class="flex flex-col gap-2 max-w-[70%]">
        <h3 class="text-xl font-medium text-white tracking-tight leading-none group-hover:text-rose-200 transition-colors" data-i18n="card3.title">Activations</h3>
        <p class="text-xs text-neutral-500 line-clamp-2 leading-relaxed" data-i18n="card3.desc">Launches, pop-ups, field moments and experiences people remember.</p>
      </div>
      <button class="w-12 h-12 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-neutral-400 transition-all duration-300 group-hover:bg-white group-hover:text-black group-hover:scale-110">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus"><path d="M5 12h14"></path><path d="M12 5v14"></path></svg>
      </button>
    </div>
  </div>

  <!-- Card 4: Production -->
  <div class="group relative h-96 rounded-[2rem] bg-[#0A0A0A] overflow-hidden border border-white/5 transition-colors duration-500 hover:bg-[#111] hover:border-white/10">
    <!-- Visual: Lens/Focus -->
    <div class="absolute inset-0 flex items-center justify-center">
        <div class="relative w-40 h-40 flex items-center justify-center">
            <!-- Concentric Rings -->
            <div class="absolute inset-0 rounded-full border border-white/5 scale-100 group-hover:scale-125 transition-transform duration-700 ease-out"></div>
            <div class="absolute inset-4 rounded-full border border-white/5 scale-100 group-hover:scale-110 transition-transform duration-700 delay-75 ease-out"></div>
            <div class="absolute inset-8 rounded-full border border-white/10 scale-100 group-hover:scale-105 transition-transform duration-700 delay-150 ease-out border-dashed opacity-50"></div>
            
            <!-- Rotating Brackets -->
            <div class="absolute inset-0 animate-[spin_12s_linear_infinite] group-hover:animate-[spin_4s_linear_infinite] opacity-30">
                <div class="absolute top-0 left-1/2 w-0.5 h-2 bg-white -translate-x-1/2"></div>
                <div class="absolute bottom-0 left-1/2 w-0.5 h-2 bg-white -translate-x-1/2"></div>
                <div class="absolute left-0 top-1/2 w-2 h-0.5 bg-white -translate-y-1/2"></div>
                <div class="absolute right-0 top-1/2 w-2 h-0.5 bg-white -translate-y-1/2"></div>
            </div>

            <!-- Central Glow -->
            <div class="w-16 h-16 rounded-full bg-blue-500/10 blur-xl group-hover:bg-blue-500/20 transition-colors duration-500"></div>
            <div class="w-2 h-2 rounded-full bg-white shadow-[0_0_15px_rgba(255,255,255,0.8)] z-10"></div>
        </div>
    </div>

    <!-- Content -->
    <div class="absolute bottom-0 left-0 right-0 p-8 flex items-end justify-between z-10">
      <div class="flex flex-col gap-2 max-w-[70%]">
        <h3 class="text-xl font-medium text-white tracking-tight leading-none group-hover:text-blue-200 transition-colors" data-i18n="card4.title">Digital Systems</h3>
        <p class="text-xs text-neutral-500 line-clamp-2 leading-relaxed" data-i18n="card4.desc">Landing pages, lead capture, automations, dashboards and AI workflows.</p>
      </div>
      <button class="w-12 h-12 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-neutral-400 transition-all duration-300 group-hover:bg-white group-hover:text-black group-hover:scale-110">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus"><path d="M5 12h14"></path><path d="M12 5v14"></path></svg>
      </button>
    </div>
  </div>

</div></div></section>

<!-- Logos row -->
<section class="z-10 fade-in fade-in-delay-4 sm:pb-12 sm:pt-12 pt-8 pb-8 relative animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.5s_both]" style="opacity: 1; transform: translateY(0px);">
  <div class="sm:px-6 lg:px-8 max-w-7xl mr-auto ml-auto pr-4 pl-4">
    <div class="text-center mb-12">
      <p class="uppercase text-xs font-medium text-zinc-500 tracking-wide" data-i18n="logos.title">Built for brands moving through</p>
    </div>

    <div class="overflow-hidden relative" style="mask-image: linear-gradient(to right, transparent, black 15%, black 85%, transparent); -webkit-mask-image: linear-gradient(to right, transparent, black 15%, black 85%, transparent);">
      <div class="z-10 pointer-events-none bg-gradient-to-r from-black via-black/80 to-transparent w-20 absolute top-0 bottom-0 left-0" style="visibility: hidden;"></div>

      <div class="ticker-track flex gap-16 pt-2 pb-2 gap-x-16 gap-y-16 items-center">
        <div class="flex gap-16 shrink-0 gap-x-16 gap-y-16 items-center">
          <div class="flex items-center gap-3 text-zinc-400 hover:text-white transition-colors duration-300">
            <span class="text-lg font-normal tracking-tighter" data-i18n="logos.l1">Culture</span>
          </div>
          <div class="flex items-center gap-3 text-zinc-400 hover:text-white transition-colors duration-300">
            <span class="text-lg font-bold tracking-tighter font-bricolage" data-i18n="logos.l2">Communities</span>
          </div>
          <div class="flex items-center gap-3 text-zinc-400 hover:text-white transition-colors duration-300">
            <span class="text-lg font-semibold tracking-tighter font-merriweather" data-i18n="logos.l3">Launches</span>
          </div>
          <div class="flex items-center gap-3 text-zinc-400 hover:text-white transition-colors duration-300">
            <span class="text-lg font-normal tracking-tighter font-instrument-serif" data-i18n="logos.l4">Digital platforms</span>
          </div>
          <div class="flex items-center gap-3 text-zinc-400 hover:text-white transition-colors duration-300">
            <span class="text-lg font-semibold tracking-tighter font-playfair" data-i18n="logos.l5">Activations</span>
          </div>
          <div class="flex items-center gap-3 text-zinc-400 hover:text-white transition-colors duration-300">
            <span class="text-lg font-normal tracking-tighter" data-i18n="logos.l6">Creators</span>
          </div>
          <div class="flex items-center gap-3 text-zinc-400 hover:text-white transition-colors duration-300">
            <span class="text-lg font-bold tracking-tighter" data-i18n="logos.l7">Campaigns</span>
          </div>
        </div>

        <div class="flex items-center gap-16 shrink-0">
          <div class="flex items-center gap-3 text-zinc-400 hover:text-white transition-colors duration-300">
            <span class="text-lg font-normal tracking-tighter" data-i18n="logos.l1">Culture</span>
          </div>
          <div class="flex items-center gap-3 text-zinc-400 hover:text-white transition-colors duration-300">
            <span class="text-lg font-bold tracking-tighter font-bricolage" data-i18n="logos.l2">Communities</span>
          </div>
          <div class="flex items-center gap-3 text-zinc-400 hover:text-white transition-colors duration-300">
            <span class="text-lg font-semibold tracking-tighter font-merriweather" data-i18n="logos.l3">Launches</span>
          </div>
          <div class="flex items-center gap-3 text-zinc-400 hover:text-white transition-colors duration-300">
            <span class="text-lg font-normal tracking-tighter font-instrument-serif" data-i18n="logos.l4">Digital platforms</span>
          </div>
          <div class="flex items-center gap-3 text-zinc-400 hover:text-white transition-colors duration-300">
            <span class="text-lg font-semibold tracking-tighter font-playfair" data-i18n="logos.l5">Activations</span>
          </div>
          <div class="flex items-center gap-3 text-zinc-400 hover:text-white transition-colors duration-300">
            <span class="text-lg font-normal tracking-tighter" data-i18n="logos.l6">Creators</span>
          </div>
          <div class="flex items-center gap-3 text-zinc-400 hover:text-white transition-colors duration-300">
            <span class="text-lg font-bold tracking-tighter" data-i18n="logos.l7">Campaigns</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <style>
    @keyframes ticker { 0% { transform: translateX(0); } 100% { transform: translateX(-100%); } }
    .ticker-track { animation: ticker 40s linear infinite; width: calc(200% + 16px); }
    .ticker-track:hover { animation-play-state: paused; }
  </style>
</section>



<!-- About / POV section -->
<section class="overflow-hidden lg:py-24 bg-[url(https://hoirqrkdgbmvpwutwuwj.supabase.co/storage/v1/object/public/assets/assets/d521c037-f8b6-43a7-ae68-c6c1d0215733_3840w.webp)] bg-cover pt-16 pb-16 relative z-20" id="about">
  <div class="pointer-events-none z-0 absolute inset-0">
    <div class="absolute inset-y-0 left-[12.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-[37.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-1/2 w-px bg-gradient-to-b from-transparent via-white/8 to-transparent"></div>
    <div class="absolute inset-y-0 left-[62.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-x-0 top-1/2 h-px bg-gradient-to-r from-transparent via-white/5 to-transparent"></div>
  </div>

  <div class="hidden lg:block absolute right-8 top-10 z-10">
    <div class="rounded-xl overflow-hidden ring-1 ring-white/10 bg-white/5 backdrop-blur-sm">
      <img src="https://hoirqrkdgbmvpwutwuwj.supabase.co/storage/v1/object/public/assets/assets/20253914-1507-436f-a56d-f7abbc5d0c73_800w.webp" alt="Team portrait" class="w-48 h-36 object-cover">
    </div>
    <p class="text-[11px] text-slate-400 font-geist mt-2" data-i18n="pov.portrait">Singathiwe Media — campaign systems team</p>
  </div>

  <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 gap-x-8 gap-y-8 items-center">
      <div class="lg:col-span-7">
        <div class="aspect-[16/11] md:aspect-[5/4] overflow-hidden rounded-3xl relative">
          <img src="https://hoirqrkdgbmvpwutwuwj.supabase.co/storage/v1/object/public/assets/assets/2bad1237-d4b7-4abc-a4ff-4bb6e105b47d_1600w.png" alt="Generative systems visual" class="[animation:parallaxElement_linear_both] [animation-timeline:view()] [animation-range:entry_0%_entry_100%] w-full h-full object-cover">
        </div>
      </div>

      <div class="lg:col-span-5">
        <div class="inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1.5 text-xs font-medium text-white/80 ring-1 ring-white/10 font-geist animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.05s_both] w-fit">
          <span data-i18n="pov.pill">What Singathiwe means</span>
        </div>

        <h2 class="animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.15s_both] sm:text-5xl md:text-6xl md:font-normal md:tracking-tighter text-4xl font-semibold tracking-tight font-geist mt-4">
          <span data-i18n="pov.title">Protected attention. Protected momentum.</span>
        </h2>

        <p class="md:mt-5 md:text-lg leading-relaxed animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.25s_both] text-base text-white/70 font-geist mt-5" data-i18n="pov.desc">
          Singathiwe means protected in Zulu. For us, that translates into disciplined campaign delivery: clear strategy, accountable execution and digital systems that continue creating value after launch.
        </p>

        <a href="#systems" class="group inline-flex items-center gap-2 mt-6 text-sm font-medium font-geist text-white underline decoration-white/30 underline-offset-4 hover:decoration-white/60 animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.35s_both]">
          <span data-i18n="pov.link">Explore Campaign OS</span>
          <iconify-icon icon="solar:arrow-right-linear" width="16" height="16" class="transition-transform duration-200 group-hover:translate-x-0.5"></iconify-icon>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Services / Details section -->
<section class="overflow-hidden lg:py-24 bg-[url(https://hoirqrkdgbmvpwutwuwj.supabase.co/storage/v1/object/public/assets/assets/72c90007-7638-4902-8dda-5a6c20e92741_3840w.jpg)] bg-cover pt-16 pb-16 relative z-20" id="systems">
  <div class="pointer-events-none z-0 absolute inset-0">
    <div class="absolute inset-y-0 left-[12.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-[37.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-1/2 w-px bg-gradient-to-b from-transparent via-white/8 to-transparent"></div>
    <div class="absolute inset-y-0 left-[62.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-x-0 top-1/2 h-px bg-gradient-to-r from-transparent via-white/5 to-transparent"></div>
  </div>

  <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-8">
    <div class="max-w-3xl">
      <div class="inline-flex text-[11px] ring-1 ring-white/10 animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.05s_both] font-medium text-white/70 font-geist bg-white/5 rounded-full pt-1.5 pr-3 pb-1.5 pl-3 gap-x-2 gap-y-2 items-center">
        <span data-i18n="details.pill">Campaign OS</span>
      </div>
      <h2 class="mt-4 sm:text-5xl md:text-6xl text-4xl font-normal tracking-tighter font-geist animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.15s_both]">
        <span data-i18n="details.title">The system behind the campaign</span>
      </h2>
      <p class="md:mt-4 mt-3 md:text-lg text-base text-white/70 leading-relaxed font-geist animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.25s_both]" data-i18n="details.subtitle">
        A campaign should not disappear after launch week. We build the pages, content engines, data capture, automations and reporting that turn attention into an asset.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 mt-10 gap-x-6 gap-y-6">
      <div class="md:p-6 overflow-hidden animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.2s_both] bg-slate-900/50 ring-white/10 ring-1 rounded-3xl pt-5 pr-5 pb-5 pl-5 backdrop-blur-md">
        <h3 class="text-xl md:text-2xl font-normal tracking-tighter font-geist" data-i18n="details.c1Title">Campaign Landing Pages</h3>
        <p class="mt-2 text-sm text-slate-400 font-geist" data-i18n="details.c1Desc">
          Fast, mobile-first pages for launches, activations, lead capture, RSVPs, product drops and audience journeys.
        </p>

        <div class="mt-5 rounded-2xl bg-black/30 ring-1 ring-white/10 p-4">
          <div class="flex items-center justify-between">
            <div class="inline-flex items-center gap-2 text-xs text-slate-300 font-geist">
              <iconify-icon icon="solar:chart-square-linear" width="16" height="16" class="opacity-80"></iconify-icon>
              <span data-i18n="details.c1Mini">Campaign signals</span>
            </div>
            <div class="inline-flex items-center gap-2 bg-white/5 ring-1 ring-white/10 px-2 py-1 rounded-full">
              <div class="w-1.5 h-1.5 rounded-full bg-orange-300"></div>
              <span class="text-[10px] text-slate-200 font-geist" data-i18n="details.c1MiniTag">Live</span>
            </div>
          </div>
          <div class="mt-3 space-y-2">
            <div class="text-[11px] text-slate-300/90 font-geist" data-i18n="details.c1Line1">Launch pages</div>
            <div class="text-[11px] text-slate-300/90 font-geist" data-i18n="details.c1Line2">RSVP and lead capture</div>
            <div class="text-[11px] text-slate-300/90 font-geist" data-i18n="details.c1Line3">Campaign tracking</div>
            <div class="text-[11px] text-slate-300/90 font-geist" data-i18n="details.c1Line4">Audience handoff</div>
          </div>
        </div>
      </div>

      <div class="relative rounded-3xl overflow-hidden ring-1 ring-white/15 bg-gradient-to-b from-white/10 to-white/5 backdrop-blur-md animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.28s_both]">
        <div class="absolute inset-0">
          <img src="https://hoirqrkdgbmvpwutwuwj.supabase.co/storage/v1/object/public/assets/assets/459579f4-e2d0-4218-a12d-f974a4b89651_800w.jpg" alt="Seamless connection" class="opacity-70 w-full h-full object-cover">
          <div class="bg-gradient-to-t from-slate-950/80 via-slate-950/30 to-transparent absolute top-0 right-0 bottom-0 left-0"></div>
        </div>
        <div class="relative p-5 md:p-6">
          <h3 class="text-xl md:text-2xl font-normal tracking-tighter font-geist" data-i18n="details.c2Title">Always-on Rollout Engine</h3>
          <p class="mt-2 text-sm text-slate-200/80 font-geist" data-i18n="details.c2Desc">
            Social calendars, paid media journeys, creator content, WhatsApp follow-ups and reporting loops that keep the campaign alive.
          </p>
        </div>
        <div class="relative p-5 md:p-6 pt-0">
          <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-[11px] text-white/80 ring-1 ring-white/15 font-geist">
            <iconify-icon icon="solar:bolt-linear" width="14" height="14"></iconify-icon>
            <span data-i18n="details.c2Tag">Content • media • community • follow-up</span>
          </div>
        </div>
      </div>

      <div class="md:p-6 overflow-hidden animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.36s_both] bg-slate-900/50 ring-white/10 ring-1 rounded-3xl pt-5 pr-5 pb-5 pl-5 backdrop-blur-md">
        <h3 class="text-xl md:text-2xl font-normal tracking-tighter font-geist" data-i18n="details.c3Title">Systems &amp; Automation</h3>
        <p class="mt-2 text-sm text-slate-400 font-geist" data-i18n="details.c3Desc">
          CRM setups, dashboards, AI workflows and internal tools that help your team manage the demand a strong campaign creates.
        </p>

        <div class="mt-5 rounded-2xl bg-[radial-gradient(ellipse_at_top_left,rgba(255,255,255,0.06),rgba(2,6,23,0.6))] ring-1 ring-white/10 p-4">
          <div class="flex items-center gap-2">
            <div class="w-7 h-7 rounded-lg bg-white/10 ring-1 ring-white/10 flex items-center justify-center">
              <iconify-icon icon="solar:server-square-linear" width="16" height="16" class="text-slate-200"></iconify-icon>
            </div>
            <div>
              <p class="text-sm font-normal text-slate-200 font-geist" data-i18n="details.c3MiniTitle">Campaign command centre</p>
              <p class="text-[11px] text-slate-400 font-geist" data-i18n="details.c3MiniDesc">Leads • reports • workflows</p>
            </div>
          </div>

          <div class="mt-4 grid grid-cols-2 gap-3 text-[11px] text-slate-300 font-geist">
            <div class="flex items-center gap-2">
              <iconify-icon icon="solar:widget-2-linear" width="14" height="14" class="opacity-80"></iconify-icon>
              <span data-i18n="details.c3Line1">Protected leads</span>
            </div>
            <div class="flex items-center gap-2">
              <iconify-icon icon="solar:shield-check-linear" width="14" height="14"></iconify-icon>
              <span data-i18n="details.c3Line2">Clear reporting</span>
            </div>
          </div>

          <div class="mt-4 space-y-2">
            <p class="text-[11px] text-slate-400 font-geist"><span class="text-slate-300" data-i18n="details.c3SubjectStrong">Includes:</span> <span data-i18n="details.c3Subject">landing pages, CRMs, automations, AI, dashboards</span></p>
            <p class="text-[11px] text-slate-400 font-geist"><span class="text-slate-300" data-i18n="details.c3FocusStrong">Built for:</span> <span data-i18n="details.c3Focus">campaigns, activations, launches, always-on growth</span></p>
          </div>
        </div>
      </div>
    </div>

    <div class="flex flex-wrap animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.4s_both] mt-10 gap-x-3 gap-y-3" id="contact">
      <a href="#start" class="inline-flex items-center gap-2 rounded-full bg-white text-neutral-900 ring-1 ring-white/20 px-4 py-2.5 text-sm font-medium font-geist hover:bg-neutral-100 transition">
        <span data-i18n="details.cta1">Build Campaign OS</span>
        <iconify-icon icon="solar:arrow-right-linear" width="16" height="16"></iconify-icon>
      </a>
      <a href="#activations" class="inline-flex items-center gap-2 rounded-full bg-white/10 text-white ring-1 ring-white/15 px-4 py-2.5 text-sm font-medium font-geist hover:bg-white/15 transition">
        <span data-i18n="details.cta2">View Activations</span>
        <iconify-icon icon="solar:bolt-linear" width="16" height="16"></iconify-icon>
      </a>
      <a href="#marketing" class="group inline-flex items-center gap-2 text-sm font-medium font-geist text-white/90 underline decoration-white/30 underline-offset-4 hover:decoration-white/60">
        <span data-i18n="details.cta3">Digital marketing engine</span>
        <iconify-icon icon="solar:arrow-right-linear" width="16" height="16" class="transition-transform duration-200 group-hover:translate-x-0.5"></iconify-icon>
      </a>
    </div>
  </div>
</section>

<!-- Pricing section repurposed into Target Audience (kept layout) -->
<section class="overflow-hidden lg:py-24 pt-16 pb-16 relative z-20" id="marketing">
  <div class="pointer-events-none z-0 absolute inset-0">
    <div class="absolute inset-y-0 left-[12.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-[37.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-1/2 w-px bg-gradient-to-b from-transparent via-white/8 to-transparent"></div>
    <div class="absolute inset-y-0 left-[62.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-x-0 top-1/2 h-px bg-gradient-to-r from-transparent via-white/5 to-transparent"></div>
  </div>

  <div class="z-10 md:px-8 max-w-7xl mr-auto ml-auto pr-6 pl-6 relative">
    <div class="text-center max-w-3xl mx-auto">
      <div class="inline-flex text-[11px] ring-1 ring-white/10 animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.05s_both] font-medium text-white/70 font-geist bg-white/5 rounded-full pt-1.5 pr-3 pb-1.5 pl-3 gap-x-2 gap-y-2 items-center">
        <iconify-icon icon="solar:layers-minimalistic-linear" width="14" height="14"></iconify-icon>
        <span data-i18n="aud2.pill">Built for</span>
      </div>
      <h2 class="mt-4 sm:text-5xl md:text-6xl text-4xl font-normal tracking-tighter font-geist animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.15s_both]">
        <span data-i18n="aud2.title">Brands that move through culture</span>
      </h2>
      <p class="md:mt-4 mt-3 md:text-lg text-base text-white/70 leading-relaxed font-geist animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.25s_both]" data-i18n="aud2.desc">
        From street-level activations to social campaigns and digital systems, Singathiwe Media helps brands meet people where attention is already alive.
      </p>
    </div>

    <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
      <div class="rounded-3xl bg-slate-900/50 ring-1 ring-white/10 backdrop-blur-md p-6 md:p-8 flex flex-col animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.2s_both]">
        <div class="flex-1">
          <h3 class="text-xl font-normal tracking-tight font-geist" data-i18n="aud2.c1Title">Brand Launches</h3>
          <p class="mt-2 text-sm text-slate-400 font-geist" data-i18n="aud2.c1Desc">Introduce products, services and stories with a rollout people can feel and follow.</p>
          <ul class="mt-8 space-y-3">
            <li class="flex items-start gap-3 text-sm text-slate-300 font-geist">
              <iconify-icon icon="solar:check-circle-linear" width="20" height="20" class="text-blue-300 shrink-0 mt-0.5"></iconify-icon>
              <span data-i18n="aud2.c1L1">Launch concept and rollout</span>
            </li>
            <li class="flex items-start gap-3 text-sm text-slate-300 font-geist">
              <iconify-icon icon="solar:check-circle-linear" width="20" height="20" class="text-blue-300 shrink-0 mt-0.5"></iconify-icon>
              <span data-i18n="aud2.c1L2">Landing page and content plan</span>
            </li>
            <li class="flex items-start gap-3 text-sm text-slate-300 font-geist">
              <iconify-icon icon="solar:check-circle-linear" width="20" height="20" class="text-blue-300 shrink-0 mt-0.5"></iconify-icon>
              <span data-i18n="aud2.c1L3">Creator and media amplification</span>
            </li>
          </ul>
        </div>

        <a href="#start" class="mt-8 inline-flex items-center justify-center gap-2 rounded-full bg-white/10 text-white ring-1 ring-white/15 px-4 py-2.5 text-sm font-medium font-geist hover:bg-white/15 transition w-full">
          <span data-i18n="aud2.c1Cta">Start</span>
        </a>
      </div>

      <div class="relative rounded-3xl overflow-hidden ring-2 ring-blue-400/50 bg-gradient-to-b from-white/10 to-white/5 backdrop-blur-md p-6 md:p-8 flex flex-col animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.28s_both]">
        <div class="absolute top-4 right-4">
          <span class="inline-flex items-center gap-1 rounded-full bg-blue-400/20 ring-1 ring-blue-400/40 px-2.5 py-1 text-[10px] font-medium text-blue-200 font-geist" data-i18n="aud2.badge">
            CORE
          </span>
        </div>

        <div class="flex-1">
          <h3 class="text-xl font-normal tracking-tight font-geist" data-i18n="aud2.c2Title">Activations &amp; Events</h3>
          <p class="mt-2 text-sm text-slate-200/80 font-geist" data-i18n="aud2.c2Desc">Physical moments designed for digital memory, audience capture and post-event momentum.</p>
          <ul class="mt-8 space-y-3">
            <li class="flex items-start gap-3 text-sm text-slate-200 font-geist">
              <iconify-icon icon="solar:check-circle-linear" width="20" height="20" class="text-blue-300 shrink-0 mt-0.5"></iconify-icon>
              <span data-i18n="aud2.c2L1">Pop-ups and field activations</span>
            </li>
            <li class="flex items-start gap-3 text-sm text-slate-200 font-geist">
              <iconify-icon icon="solar:check-circle-linear" width="20" height="20" class="text-blue-300 shrink-0 mt-0.5"></iconify-icon>
              <span data-i18n="aud2.c2L2">On-site content capture</span>
            </li>
            <li class="flex items-start gap-3 text-sm text-slate-200 font-geist">
              <iconify-icon icon="solar:check-circle-linear" width="20" height="20" class="text-blue-300 shrink-0 mt-0.5"></iconify-icon>
              <span data-i18n="aud2.c2L3">Lead and RSVP capture</span>
            </li>
            <li class="flex items-start gap-3 text-sm text-slate-200 font-geist">
              <iconify-icon icon="solar:check-circle-linear" width="20" height="20" class="text-blue-300 shrink-0 mt-0.5"></iconify-icon>
              <span data-i18n="aud2.c2L4">Recap and follow-up systems</span>
            </li>
          </ul>
        </div>

        <a href="#start" class="mt-8 inline-flex items-center justify-center gap-2 rounded-full bg-white text-neutral-900 ring-1 ring-white/20 px-4 py-2.5 text-sm font-medium font-geist hover:bg-neutral-100 transition w-full">
          <span data-i18n="aud2.c2Cta">Plan an activation</span>
        </a>
      </div>

      <div class="rounded-3xl bg-slate-900/50 ring-1 ring-white/10 backdrop-blur-md p-6 md:p-8 flex flex-col animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.36s_both]">
        <div class="flex-1">
          <h3 class="text-xl font-normal tracking-tight font-geist" data-i18n="aud2.c3Title">Growing Businesses</h3>
          <p class="mt-2 text-sm text-slate-400 font-geist" data-i18n="aud2.c3Desc">Turn campaign traffic into a digital system your team can keep using.</p>
          <ul class="mt-8 space-y-3">
            <li class="flex items-start gap-3 text-sm text-slate-300 font-geist">
              <iconify-icon icon="solar:check-circle-linear" width="20" height="20" class="text-blue-300 shrink-0 mt-0.5"></iconify-icon>
              <span data-i18n="aud2.c3L1">Websites and lead flows</span>
            </li>
            <li class="flex items-start gap-3 text-sm text-slate-300 font-geist">
              <iconify-icon icon="solar:check-circle-linear" width="20" height="20" class="text-blue-300 shrink-0 mt-0.5"></iconify-icon>
              <span data-i18n="aud2.c3L2">CRM and follow-up automation</span>
            </li>
            <li class="flex items-start gap-3 text-sm text-slate-300 font-geist">
              <iconify-icon icon="solar:check-circle-linear" width="20" height="20" class="text-blue-300 shrink-0 mt-0.5"></iconify-icon>
              <span data-i18n="aud2.c3L3">Reporting dashboards</span>
            </li>
            <li class="flex items-start gap-3 text-sm text-slate-300 font-geist">
              <iconify-icon icon="solar:check-circle-linear" width="20" height="20" class="text-blue-300 shrink-0 mt-0.5"></iconify-icon>
              <span data-i18n="aud2.c3L4">AI-assisted workflows</span>
            </li>
          </ul>
        </div>

        <a href="#start" class="mt-8 inline-flex items-center justify-center gap-2 rounded-full bg-white/10 text-white ring-1 ring-white/15 px-4 py-2.5 text-sm font-medium font-geist hover:bg-white/15 transition w-full">
          <span data-i18n="aud2.c3Cta">Start</span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Creatives section -->
<section class="overflow-hidden lg:py-24 pt-16 pb-16 relative z-20 bg-[url(https://hoirqrkdgbmvpwutwuwj.supabase.co/storage/v1/object/public/assets/assets/32b67867-f241-44ab-a57c-c87e60b99c25_3840w.webp)] bg-cover bg-center" id="creatives">
  <div class="pointer-events-none z-0 absolute inset-0 bg-slate-950/55"></div>
  <div class="pointer-events-none z-0 absolute inset-0 opacity-45 bg-[radial-gradient(circle_at_18%_22%,rgba(255,255,255,0.9)_0_1px,transparent_1.8px),radial-gradient(circle_at_76%_18%,rgba(255,255,255,0.7)_0_1px,transparent_1.6px),radial-gradient(circle_at_62%_72%,rgba(255,255,255,0.75)_0_1px,transparent_1.7px),radial-gradient(circle_at_32%_84%,rgba(255,255,255,0.55)_0_1px,transparent_1.5px),radial-gradient(circle_at_88%_58%,rgba(255,255,255,0.5)_0_1px,transparent_1.5px)]"></div>
  <div class="pointer-events-none z-0 absolute top-0 right-0 w-[32rem] h-[32rem] bg-blue-400/15 rounded-full blur-3xl"></div>
  <div class="pointer-events-none z-0 absolute bottom-0 left-0 w-[28rem] h-[28rem] bg-cyan-300/10 rounded-full blur-3xl"></div>
  <div class="pointer-events-none z-0 absolute inset-0">
    <div class="absolute inset-y-0 left-[12.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-[37.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-1/2 w-px bg-gradient-to-b from-transparent via-white/8 to-transparent"></div>
    <div class="absolute inset-y-0 left-[62.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
  </div>

  <div class="z-10 md:px-8 max-w-7xl mx-auto px-6 relative">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
      <div class="lg:col-span-5">
        <div class="inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1.5 text-xs font-medium text-white/80 ring-1 ring-white/10 font-geist animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.05s_both]">
          <iconify-icon icon="solar:stars-line-linear" width="14" height="14"></iconify-icon>
          <span data-i18n="creative.pill">Creative Network</span>
        </div>

        <h2 class="mt-4 text-4xl sm:text-5xl md:text-6xl font-normal tracking-tighter font-geist animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.15s_both]">
          <span data-i18n="creative.title">Where campaigns get their hands, eyes and voice</span>
        </h2>

        <p class="mt-5 text-base md:text-lg text-white/70 leading-relaxed font-geist animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.25s_both]" data-i18n="creative.desc">
          Singathiwe Media works with a trusted network of photographers, videographers, designers, editors, copywriters, creators, stylists and production crews to make every campaign feel lived-in, local and beautifully executed.
        </p>
      </div>

      <div class="lg:col-span-7 grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="rounded-3xl bg-white/[0.04] ring-1 ring-white/10 p-6 backdrop-blur-md animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.2s_both]">
          <div class="w-11 h-11 rounded-full bg-white/10 ring-1 ring-white/10 flex items-center justify-center text-white/80">
            <iconify-icon icon="solar:camera-linear" width="20" height="20"></iconify-icon>
          </div>
          <h3 class="mt-6 text-xl font-normal tracking-tight font-geist" data-i18n="creative.c1Title">Visual Storytellers</h3>
          <p class="mt-2 text-sm leading-relaxed text-slate-400 font-geist" data-i18n="creative.c1Desc">Photography, video, reels, edits and recap films that turn moments into memory.</p>
        </div>

        <div class="rounded-3xl bg-white/[0.06] ring-1 ring-white/10 p-6 backdrop-blur-md animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.28s_both]">
          <div class="w-11 h-11 rounded-full bg-white/10 ring-1 ring-white/10 flex items-center justify-center text-white/80">
            <iconify-icon icon="solar:pen-new-square-linear" width="20" height="20"></iconify-icon>
          </div>
          <h3 class="mt-6 text-xl font-normal tracking-tight font-geist" data-i18n="creative.c2Title">Design &amp; Voice</h3>
          <p class="mt-2 text-sm leading-relaxed text-slate-400 font-geist" data-i18n="creative.c2Desc">Designers, writers and art direction that make the campaign language feel sharp and ownable.</p>
        </div>

        <div class="rounded-3xl bg-white/[0.04] ring-1 ring-white/10 p-6 backdrop-blur-md animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.36s_both]">
          <div class="w-11 h-11 rounded-full bg-white/10 ring-1 ring-white/10 flex items-center justify-center text-white/80">
            <iconify-icon icon="solar:users-group-rounded-linear" width="20" height="20"></iconify-icon>
          </div>
          <h3 class="mt-6 text-xl font-normal tracking-tight font-geist" data-i18n="creative.c3Title">Creators &amp; Culture</h3>
          <p class="mt-2 text-sm leading-relaxed text-slate-400 font-geist" data-i18n="creative.c3Desc">Creators, hosts and community voices who help brands enter culture with respect and relevance.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Closing section (kept visuals; only text/CTA changed) -->
<section class="overflow-hidden lg:py-24 bg-[url(https://hoirqrkdgbmvpwutwuwj.supabase.co/storage/v1/object/public/assets/assets/32b67867-f241-44ab-a57c-c87e60b99c25_3840w.webp)] bg-cover pt-16 pb-16 relative z-20" id="start">
  <div class="pointer-events-none z-0 absolute inset-0">
    <div class="absolute inset-y-0 left-[12.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-[37.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-1/2 w-px bg-gradient-to-b from-transparent via-white/8 to-transparent"></div>
    <div class="absolute inset-y-0 left-[62.5%] w-px bg-gradient-to-b from-transparent via-white/5 to-transparent"></div>
  </div>

  <div class="z-10 md:px-8 animate-on-scroll [animation:fadeSlideIn_1s_ease-out_0.1s_both] max-w-7xl mr-auto ml-auto pr-6 pl-6 relative">
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900/90 to-slate-950/90 ring-1 ring-white/10 backdrop-blur-md">
      <div class="absolute inset-0 opacity-30">
        <div class="absolute top-0 right-0 w-96 h-96 bg-blue-400/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-blue-400/10 rounded-full blur-3xl"></div>
      </div>

      <div class="relative px-6 py-16 md:px-12 md:py-20 lg:px-16 lg:py-24">
        <div class="max-w-3xl mx-auto text-center">
          <div class="inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1.5 text-xs font-medium text-white/80 ring-1 ring-white/10 font-geist mb-6">
            <iconify-icon icon="solar:rocket-linear" width="16" height="16"></iconify-icon>
            <span data-i18n="close.pill">Ready to protect the momentum?</span>
          </div>

          <h2 class="text-4xl sm:text-5xl md:text-6xl font-normal tracking-tighter font-geist" data-i18n="close.title">
            Turn your next campaign into lasting momentum
          </h2>
          <p class="mt-6 text-lg text-slate-300 leading-relaxed font-geist" data-i18n="close.desc">
            From activations and content to landing pages, automations and reporting, Singathiwe Media builds the media engine around your next move.
          </p>

          <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#contact" class="inline-flex items-center justify-center gap-2 rounded-full bg-white text-neutral-900 ring-1 ring-white/20 px-6 py-3 text-base font-medium font-geist hover:bg-neutral-100 transition">
              <span data-i18n="close.cta">Start a Campaign</span>
              <iconify-icon icon="solar:arrow-right-linear" width="20" height="20"></iconify-icon>
            </a>
            <a href="#systems" class="inline-flex items-center justify-center gap-2 rounded-full bg-white/10 text-white ring-1 ring-white/15 px-6 py-3 text-base font-medium font-geist hover:bg-white/15 transition">
              <span data-i18n="close.cta2">View Campaign OS</span>
              <iconify-icon icon="solar:calendar-linear" width="20" height="20"></iconify-icon>
            </a>
          </div>

          <div class="mt-8 flex items-center justify-center gap-6 text-sm text-slate-400 font-geist">
            <div class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-linear" width="16" height="16" class="text-blue-300"></iconify-icon>
              <span data-i18n="close.b1">Campaign strategy</span>
            </div>
            <div class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-linear" width="16" height="16" class="text-blue-300"></iconify-icon>
              <span data-i18n="close.b2">Media + activations</span>
            </div>
            <div class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-linear" width="16" height="16" class="text-blue-300"></iconify-icon>
              <span data-i18n="close.b3">Systems that follow through</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="overflow-hidden bg-slate-950 border-white/5 border-t relative z-20">
  <div class="pointer-events-none z-0 absolute inset-0">
    <div class="absolute inset-y-0 left-[12.5%] w-px bg-gradient-to-b from-white/5 via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-[37.5%] w-px bg-gradient-to-b from-white/5 via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-1/2 w-px bg-gradient-to-b from-white/8 via-white/5 to-transparent"></div>
    <div class="absolute inset-y-0 left-[62.5%] w-px bg-gradient-to-b from-white/5 via-white/5 to-transparent"></div>
  </div>

  <div class="z-10 md:px-8 lg:py-20 max-w-7xl mr-auto ml-auto pt-16 pr-6 pb-16 pl-6 relative">
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8 lg:gap-12">
      <div class="col-span-2">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Singathiwe Media" class="inline-flex items-center justify-center bg-center w-[190px] h-[50px] bg-contain bg-no-repeat rounded-full" style="background-image:url('<?php echo esc_url( get_theme_file_uri( '/assets/singathiwe-media-logo-wordmark.png' ) ); ?>')"></a>
        <p class="mt-4 text-sm text-slate-400 leading-relaxed font-geist max-w-xs" data-i18n="footer.blurb">
          Singathiwe Media is a South African digital-first media and activations agency building protected campaign momentum through content, experiences and digital systems.
        </p>
        <div class="mt-6 flex items-center gap-3">
          <a href="#" class="w-9 h-9 rounded-full bg-white/5 ring-1 ring-white/10 flex items-center justify-center text-slate-400 hover:bg-white/10 hover:text-white transition" aria-label="Social 1">
            <iconify-icon icon="solar:star-linear" width="18" height="18"></iconify-icon>
          </a>
          <a href="#" class="w-9 h-9 rounded-full bg-white/5 ring-1 ring-white/10 flex items-center justify-center text-slate-400 hover:bg-white/10 hover:text-white transition" aria-label="Social 2">
            <iconify-icon icon="solar:global-linear" width="18" height="18"></iconify-icon>
          </a>
          <a href="#" class="w-9 h-9 rounded-full bg-white/5 ring-1 ring-white/10 flex items-center justify-center text-slate-400 hover:bg-white/10 hover:text-white transition" aria-label="Social 3">
            <iconify-icon icon="solar:letter-linear" width="18" height="18"></iconify-icon>
          </a>
        </div>
      </div>

      <div>
        <h3 class="text-sm font-medium text-white font-geist" data-i18n="footer.col1Title">Studio</h3>
        <ul class="mt-4 space-y-3">
          <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="text-sm text-slate-400 hover:text-white transition font-geist" data-i18n="footer.col1L1">About Us</a></li>
          <li><a href="<?php echo esc_url( home_url( '/activations/' ) ); ?>" class="text-sm text-slate-400 hover:text-white transition font-geist" data-i18n="footer.col1L2">Activations</a></li>
          <li><a href="<?php echo esc_url( home_url( '/marketing/' ) ); ?>" class="text-sm text-slate-400 hover:text-white transition font-geist" data-i18n="footer.col1L3">Marketing</a></li>
          <li><a href="<?php echo esc_url( home_url( '/creatives/' ) ); ?>" class="text-sm text-slate-400 hover:text-white transition font-geist" data-i18n="footer.col1L4">Creatives</a></li>
        </ul>
      </div>

      <div>
        <h3 class="text-sm font-medium text-white font-geist" data-i18n="footer.col2Title">Capabilities</h3>
        <ul class="mt-4 space-y-3">
          <li><a href="<?php echo esc_url( home_url( '/activations/' ) ); ?>" class="text-sm text-slate-400 hover:text-white transition font-geist" data-i18n="footer.col2L1">Campaign Strategy</a></li>
          <li><a href="<?php echo esc_url( home_url( '/marketing/' ) ); ?>" class="text-sm text-slate-400 hover:text-white transition font-geist" data-i18n="footer.col2L2">Digital Marketing</a></li>
          <li><a href="<?php echo esc_url( home_url( '/digital-systems/' ) ); ?>" class="text-sm text-slate-400 hover:text-white transition font-geist" data-i18n="footer.col2L3">Campaign OS</a></li>
          <li><a href="#start" class="text-sm text-slate-400 hover:text-white transition font-geist" data-i18n="footer.col2L4">Start</a></li>
        </ul>
      </div>

      <div>
        <h3 class="text-sm font-medium text-white font-geist" data-i18n="footer.col3Title">Built For</h3>
        <ul class="mt-4 space-y-3">
          <li><a href="<?php echo esc_url( home_url( '/marketing/' ) ); ?>" class="text-sm text-slate-400 hover:text-white transition font-geist" data-i18n="footer.col3L1">Brand Launches</a></li>
          <li><a href="<?php echo esc_url( home_url( '/activations/' ) ); ?>" class="text-sm text-slate-400 hover:text-white transition font-geist" data-i18n="footer.col3L2">Activations &amp; Events</a></li>
          <li><a href="<?php echo esc_url( home_url( '/creatives/' ) ); ?>" class="text-sm text-slate-400 hover:text-white transition font-geist" data-i18n="footer.col3L3">Creators &amp; Communities</a></li>
          <li><a href="<?php echo esc_url( home_url( '/digital-systems/' ) ); ?>" class="text-sm text-slate-400 hover:text-white transition font-geist" data-i18n="footer.col3L4">Growing Businesses</a></li>
        </ul>
      </div>

      <div class="col-span-2 md:col-span-2 lg:col-span-1">
        <h3 class="text-sm font-medium text-white font-geist" data-i18n="footer.col4Title">Contact</h3>
        <ul class="mt-4 space-y-3">
          <li>
            <a href="mailto:ads@singathiwemedia.co.za" class="text-sm text-slate-400 hover:text-white transition font-geist inline-flex items-center gap-2">
              <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10">
                <iconify-icon icon="solar:letter-linear" width="14" height="14" class="text-slate-300"></iconify-icon>
              </span>
              <span>ads@singathiwemedia.co.za</span>
            </a>
          </li>
          <li>
            <a href="tel:+27000000000" class="text-sm text-slate-400 hover:text-white transition font-geist inline-flex items-center gap-2">
              <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10">
                <iconify-icon icon="solar:phone-linear" width="14" height="14" class="text-slate-300"></iconify-icon>
              </span>
              <span data-i18n="footer.phone">+27 (000) 000-0000</span>
            </a>
          </li>
          <li>
            <a href="#contact" class="text-sm text-slate-400 hover:text-white transition font-geist inline-flex items-center gap-2">
              <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10">
                <iconify-icon icon="solar:chat-round-linear" width="14" height="14" class="text-slate-300"></iconify-icon>
              </span>
              <span data-i18n="footer.contactLink">Get in touch</span>
            </a>
          </li>
        </ul>

        <div class="mt-6">
          <p class="text-[11px] text-slate-500 font-geist" data-i18n="footer.note">
            Response times typically within 1–2 business days.
          </p>
        </div>
      </div>
    </div>

    <div class="mt-14 pt-8 border-t border-white/5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
      <p class="text-xs text-slate-500 font-geist">
        <span>© </span><span id="year"></span><span> Singathiwe Media</span>
        <span class="text-slate-600"> • </span>
        <span data-i18n="footer.rights">All rights reserved.</span>
      </p>

      <div class="flex flex-wrap items-center gap-3">
        <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="text-xs text-slate-500 hover:text-white transition font-geist" data-i18n="footer.linkAbout">About</a>
        <span class="text-slate-700">•</span>
        <a href="<?php echo esc_url( home_url( '/activations/' ) ); ?>" class="text-xs text-slate-500 hover:text-white transition font-geist" data-i18n="footer.linkActivations">Activations</a>
        <span class="text-slate-700">•</span>
        <a href="<?php echo esc_url( home_url( '/creatives/' ) ); ?>" class="text-xs text-slate-500 hover:text-white transition font-geist" data-i18n="footer.linkCreatives">Creatives</a>
        <span class="text-slate-700">•</span>
        <a href="<?php echo esc_url( home_url( '/digital-systems/' ) ); ?>" class="text-xs text-slate-500 hover:text-white transition font-geist" data-i18n="footer.linkSystems">Digital Systems</a>
      </div>
    </div>
  </div>
</footer>

<script>
  // Footer year
  document.getElementById("year").textContent = new Date().getFullYear();

  // Language Toggle Logic
  const langToggle = document.getElementById('langToggle');
  const langLabel = document.getElementById('langLabel');
  const langAltLabel = document.getElementById('langAltLabel');
  let currentLang = 'en';

  const i18n = {
    en: {
      "nav.about": "About Us",
      "nav.activations": "Activations",
      "nav.marketing": "Marketing",
      "nav.creatives": "Creatives",
      "nav.systems": "Digital Systems",
      "nav.getStarted": "Plan a Campaign",
      "nav.contact": "Contact",

      "hero.pill": "Digital-first media and activations",
      "hero.headline": "Build campaigns that live",
      "hero.headline2": "beyond the moment",
      "hero.subheadline": "Singathiwe means protected. We protect brand attention through digital-first campaigns, activations, content and systems that keep momentum alive online and on the ground.",
      "hero.benefit": "Campaign-rooted systems",
      "hero.ctaPrimary": "Plan a Campaign",
      "hero.ctaSecondary": "Explore Campaign OS",

      "features.header": "Campaigns, media and systems",
      "features.sub": "We connect the live energy of activations with the digital engines that capture demand, tell the story and keep the relationship moving.",
      "features.link": "View the model",
      "card1.title": "Campaign Strategy",
      "card1.desc": "Ideas, audiences, rollout plans and brand moments built with intent.",
      "card2.title": "Digital Marketing",
      "card2.desc": "Social rollouts, paid media, creators, community and always-on growth.",
      "card3.title": "Activations",
      "card3.desc": "Launches, pop-ups, field moments and experiences people remember.",
      "card4.title": "Digital Systems",
      "card4.desc": "Landing pages, lead capture, automations, dashboards and AI workflows.",

      "logos.title": "Built for brands moving through",
      "logos.l1": "Culture",
      "logos.l2": "Communities",
      "logos.l3": "Launches",
      "logos.l4": "Digital platforms",
      "logos.l5": "Activations",
      "logos.l6": "Creators",
      "logos.l7": "Campaigns",

      "pov.portrait": "Singathiwe Media — campaign systems team",
      "pov.pill": "What Singathiwe means",
      "pov.title": "Protected attention. Protected momentum.",
      "pov.desc": "Singathiwe means protected in Zulu. For us, that translates into disciplined campaign delivery: clear strategy, accountable execution and digital systems that continue creating value after launch.",
      "pov.link": "Explore Campaign OS",

      "details.pill": "Campaign OS",
      "details.title": "The system behind the campaign",
      "details.subtitle": "A campaign should not disappear after launch week. We build the pages, content engines, data capture, automations and reporting that turn attention into an asset.",
      "details.c1Title": "Campaign Landing Pages",
      "details.c1Desc": "Fast, mobile-first pages for launches, activations, lead capture, RSVPs, product drops and audience journeys.",
      "details.c1Mini": "Campaign signals",
      "details.c1MiniTag": "Live",
      "details.c1Line1": "Launch pages",
      "details.c1Line2": "RSVP and lead capture",
      "details.c1Line3": "Campaign tracking",
      "details.c1Line4": "Audience handoff",

      "details.c2Title": "Always-on Rollout Engine",
      "details.c2Desc": "Social calendars, paid media journeys, creator content, WhatsApp follow-ups and reporting loops that keep the campaign alive.",
      "details.c2Tag": "Content • media • community • follow-up",

      "details.c3Title": "Systems & Automation",
      "details.c3Desc": "CRM setups, dashboards, AI workflows and internal tools that help your team manage the demand a strong campaign creates.",
      "details.c3MiniTitle": "Campaign command centre",
      "details.c3MiniDesc": "Leads • reports • workflows",
      "details.c3Line1": "Protected leads",
      "details.c3Line2": "Clear reporting",
      "details.c3SubjectStrong": "Includes:",
      "details.c3Subject": "landing pages, CRMs, automations, AI, dashboards",
      "details.c3FocusStrong": "Built for:",
      "details.c3Focus": "campaigns, activations, launches, always-on growth",
      "details.cta1": "Build Campaign OS",
      "details.cta2": "View Activations",
      "details.cta3": "Digital marketing engine",

      "aud2.pill": "Built for",
      "aud2.title": "Brands that move through culture",
      "aud2.desc": "From street-level activations to social campaigns and digital systems, Singathiwe Media helps brands meet people where attention is already alive.",
      "aud2.c1Title": "Brand Launches",
      "aud2.c1Desc": "Introduce products, services and stories with a rollout people can feel and follow.",
      "aud2.c1L1": "Launch concept and rollout",
      "aud2.c1L2": "Landing page and content plan",
      "aud2.c1L3": "Creator and media amplification",
      "aud2.c1Cta": "Start",

      "aud2.badge": "CORE",
      "aud2.c2Title": "Activations & Events",
      "aud2.c2Desc": "Physical moments designed for digital memory, audience capture and post-event momentum.",
      "aud2.c2L1": "Pop-ups and field activations",
      "aud2.c2L2": "On-site content capture",
      "aud2.c2L3": "Lead and RSVP capture",
      "aud2.c2L4": "Recap and follow-up systems",
      "aud2.c2Cta": "Plan an activation",

      "aud2.c3Title": "Growing Businesses",
      "aud2.c3Desc": "Turn campaign traffic into a digital system your team can keep using.",
      "aud2.c3L1": "Websites and lead flows",
      "aud2.c3L2": "CRM and follow-up automation",
      "aud2.c3L3": "Reporting dashboards",
      "aud2.c3L4": "AI-assisted workflows",
      "aud2.c3Cta": "Start",

      "creative.pill": "Creative Network",
      "creative.title": "Where campaigns get their hands, eyes and voice",
      "creative.desc": "Singathiwe Media works with a trusted network of photographers, videographers, designers, editors, copywriters, creators, stylists and production crews to make every campaign feel lived-in, local and beautifully executed.",
      "creative.c1Title": "Visual Storytellers",
      "creative.c1Desc": "Photography, video, reels, edits and recap films that turn moments into memory.",
      "creative.c2Title": "Design & Voice",
      "creative.c2Desc": "Designers, writers and art direction that make the campaign language feel sharp and ownable.",
      "creative.c3Title": "Creators & Culture",
      "creative.c3Desc": "Creators, hosts and community voices who help brands enter culture with respect and relevance.",

      "close.pill": "Ready to protect the momentum?",
      "close.title": "Turn your next campaign into lasting momentum",
      "close.desc": "From activations and content to landing pages, automations and reporting, Singathiwe Media builds the media engine around your next move.",
      "close.cta": "Start a Campaign",
      "close.cta2": "View Campaign OS",
      "close.b1": "Campaign strategy",
      "close.b2": "Media + activations",
      "close.b3": "Systems that follow through",

      "footer.blurb": "Singathiwe Media is a South African digital-first media and activations agency building protected campaign momentum through content, experiences and digital systems.",
      "footer.col1Title": "Studio",
      "footer.col1L1": "About Us",
      "footer.col1L2": "Activations",
      "footer.col1L3": "Marketing",
      "footer.col1L4": "Creatives",
      "footer.col2Title": "Capabilities",
      "footer.col2L1": "Campaign Strategy",
      "footer.col2L2": "Digital Marketing",
      "footer.col2L3": "Campaign OS",
      "footer.col2L4": "Start",
      "footer.col3Title": "Built For",
      "footer.col3L1": "Brand Launches",
      "footer.col3L2": "Activations & Events",
      "footer.col3L3": "Creators & Communities",
      "footer.col3L4": "Growing Businesses",
      "footer.col4Title": "Contact",
      "footer.phone": "+27 (000) 000-0000",
      "footer.contactLink": "Get in touch",
      "footer.note": "Response times typically within 1–2 business days.",
      "footer.rights": "All rights reserved.",
      "footer.linkAbout": "About",
      "footer.linkActivations": "Activations",
      "footer.linkCreatives": "Creatives",
      "footer.linkSystems": "Digital Systems"
    },
    es: {
      "nav.about": "Sobre Nosotros",
      "nav.activations": "Activaciones",
      "nav.marketing": "Marketing",
      "nav.creatives": "Creativos",
      "nav.systems": "Sistemas Digitales",
      "nav.getStarted": "Planear Campaña",
      "nav.contact": "Contacto",

      "hero.pill": "Medios digitales y activaciones",
      "hero.headline": "Construye campañas que viven",
      "hero.headline2": "más allá del momento",
      "hero.subheadline": "Singathiwe significa protegido en Zulu. Protegemos la atención de marca con campañas digitales, activaciones, contenido y sistemas que mantienen el impulso online y en terreno.",
      "hero.benefit": "Sistemas nacidos de campaña",
      "hero.ctaPrimary": "Planear Campaña",
      "hero.ctaSecondary": "Explorar Campaign OS",

      "features.header": "Campañas, medios y sistemas",
      "features.sub": "Conectamos la energía viva de las activaciones con motores digitales que capturan demanda, cuentan la historia y mantienen la relación en movimiento.",
      "features.link": "Ver el modelo",
      "card1.title": "Estrategia de Campaña",
      "card1.desc": "Ideas, audiencias, planes de lanzamiento y momentos de marca con intención.",
      "card2.title": "Marketing Digital",
      "card2.desc": "Redes sociales, pauta, creadores, comunidad y crecimiento always-on.",
      "card3.title": "Activaciones",
      "card3.desc": "Lanzamientos, pop-ups, momentos de campo y experiencias memorables.",
      "card4.title": "Sistemas Digitales",
      "card4.desc": "Landing pages, captura de leads, automatizaciones, dashboards y flujos IA.",

      "logos.title": "Para marcas que se mueven por",
      "logos.l1": "Cultura",
      "logos.l2": "Comunidades",
      "logos.l3": "Lanzamientos",
      "logos.l4": "Plataformas digitales",
      "logos.l5": "Activaciones",
      "logos.l6": "Creadores",
      "logos.l7": "Campañas",

      "pov.portrait": "Singathiwe Media — equipo de sistemas de campaña",
      "pov.pill": "Qué significa Singathiwe",
      "pov.title": "Atención protegida. Impulso protegido.",
      "pov.desc": "Singathiwe significa protegido en Zulu. Para nosotros, eso se traduce en una ejecución disciplinada: estrategia clara, entrega responsable y sistemas digitales que siguen creando valor después del lanzamiento.",
      "pov.link": "Explorar Campaign OS",

      "details.pill": "Campaign OS",
      "details.title": "El sistema detrás de la campaña",
      "details.subtitle": "Una campaña no debería desaparecer después del lanzamiento. Construimos páginas, motores de contenido, captura de datos, automatizaciones y reportes que convierten la atención en un activo.",
      "details.c1Title": "Landing Pages de Campaña",
      "details.c1Desc": "Páginas móviles y rápidas para lanzamientos, activaciones, captura de leads, RSVPs, drops y recorridos de audiencia.",
      "details.c1Mini": "Señales de campaña",
      "details.c1MiniTag": "En vivo",
      "details.c1Line1": "Páginas de lanzamiento",
      "details.c1Line2": "RSVP y captura de leads",
      "details.c1Line3": "Tracking de campaña",
      "details.c1Line4": "Traspaso de audiencia",

      "details.c2Title": "Motor Always-on",
      "details.c2Desc": "Calendarios sociales, paid media, contenido de creadores, seguimientos por WhatsApp y reportes que mantienen viva la campaña.",
      "details.c2Tag": "Contenido • media • comunidad • seguimiento",

      "details.c3Title": "Sistemas y Automatización",
      "details.c3Desc": "CRMs, dashboards, flujos IA y herramientas internas para gestionar la demanda que crea una campaña fuerte.",
      "details.c3MiniTitle": "Centro de campaña",
      "details.c3MiniDesc": "Leads • reportes • flujos",
      "details.c3Line1": "Leads protegidos",
      "details.c3Line2": "Reportes claros",
      "details.c3SubjectStrong": "Incluye:",
      "details.c3Subject": "landing pages, CRMs, automatizaciones, IA, dashboards",
      "details.c3FocusStrong": "Para:",
      "details.c3Focus": "campañas, activaciones, lanzamientos, crecimiento always-on",
      "details.cta1": "Construir Campaign OS",
      "details.cta2": "Ver Activaciones",
      "details.cta3": "Motor de marketing digital",

      "aud2.pill": "Construido para",
      "aud2.title": "Marcas que se mueven por cultura",
      "aud2.desc": "Desde activaciones en la calle hasta campañas sociales y sistemas digitales, Singathiwe Media ayuda a las marcas a encontrarse con la atención donde ya está viva.",
      "aud2.c1Title": "Lanzamientos de Marca",
      "aud2.c1Desc": "Presenta productos, servicios e historias con un rollout que la gente puede sentir y seguir.",
      "aud2.c1L1": "Concepto y rollout de lanzamiento",
      "aud2.c1L2": "Landing page y plan de contenido",
      "aud2.c1L3": "Amplificación con creadores y medios",
      "aud2.c1Cta": "Empezar",

      "aud2.badge": "CORE",
      "aud2.c2Title": "Activaciones y Eventos",
      "aud2.c2Desc": "Momentos físicos diseñados para memoria digital, captura de audiencia e impulso posterior al evento.",
      "aud2.c2L1": "Pop-ups y activaciones de campo",
      "aud2.c2L2": "Captura de contenido en sitio",
      "aud2.c2L3": "Captura de leads y RSVPs",
      "aud2.c2L4": "Recaps y sistemas de seguimiento",
      "aud2.c2Cta": "Planear activación",

      "aud2.c3Title": "Negocios en Crecimiento",
      "aud2.c3Desc": "Convierte el tráfico de campaña en un sistema digital que tu equipo puede seguir usando.",
      "aud2.c3L1": "Websites y flujos de leads",
      "aud2.c3L2": "CRM y automatización de seguimiento",
      "aud2.c3L3": "Dashboards de reporte",
      "aud2.c3L4": "Flujos asistidos por IA",
      "aud2.c3Cta": "Empezar",

      "creative.pill": "Red Creativa",
      "creative.title": "Donde las campañas encuentran manos, ojos y voz",
      "creative.desc": "Singathiwe Media trabaja con una red confiable de fotógrafos, videógrafos, diseñadores, editores, copywriters, creadores, estilistas y equipos de producción para que cada campaña se sienta vivida, local y bellamente ejecutada.",
      "creative.c1Title": "Narradores Visuales",
      "creative.c1Desc": "Fotografía, video, reels, edición y recap films que convierten momentos en memoria.",
      "creative.c2Title": "Diseño y Voz",
      "creative.c2Desc": "Diseñadores, escritores y dirección de arte que hacen que el lenguaje de campaña se sienta claro y propio.",
      "creative.c3Title": "Creadores y Cultura",
      "creative.c3Desc": "Creadores, hosts y voces de comunidad que ayudan a las marcas a entrar en la cultura con respeto y relevancia.",

      "close.pill": "¿Listo para proteger el impulso?",
      "close.title": "Convierte tu próxima campaña en impulso duradero",
      "close.desc": "Desde activaciones y contenido hasta landing pages, automatizaciones y reportes, Singathiwe Media construye el motor de medios alrededor de tu próximo movimiento.",
      "close.cta": "Iniciar Campaña",
      "close.cta2": "Ver Campaign OS",
      "close.b1": "Estrategia de campaña",
      "close.b2": "Medios + activaciones",
      "close.b3": "Sistemas que dan seguimiento",

      "footer.blurb": "Singathiwe Media es una agencia sudafricana digital-first de medios y activaciones que construye impulso de campaña protegido a través de contenido, experiencias y sistemas digitales.",
      "footer.col1Title": "Estudio",
      "footer.col1L1": "Sobre Nosotros",
      "footer.col1L2": "Activaciones",
      "footer.col1L3": "Marketing",
      "footer.col1L4": "Creativos",
      "footer.col2Title": "Capacidades",
      "footer.col2L1": "Estrategia de Campaña",
      "footer.col2L2": "Marketing Digital",
      "footer.col2L3": "Campaign OS",
      "footer.col2L4": "Empezar",
      "footer.col3Title": "Para",
      "footer.col3L1": "Lanzamientos de Marca",
      "footer.col3L2": "Activaciones y Eventos",
      "footer.col3L3": "Creadores y Comunidades",
      "footer.col3L4": "Negocios en Crecimiento",
      "footer.col4Title": "Contacto",
      "footer.phone": "+27 (000) 000-0000",
      "footer.contactLink": "Hablemos",
      "footer.note": "Tiempos de respuesta típicos de 1-2 días hábiles.",
      "footer.rights": "Todos los derechos reservados.",
      "footer.linkAbout": "Sobre Nosotros",
      "footer.linkActivations": "Activaciones",
      "footer.linkCreatives": "Creativos",
      "footer.linkSystems": "Sistemas Digitales"
    }
  };

  function updateLanguage(lang) {
    currentLang = lang;
    
    // Update Text Content
    document.querySelectorAll('[data-i18n]').forEach(element => {
      const key = element.getAttribute('data-i18n');
      if (i18n[lang][key]) {
        element.textContent = i18n[lang][key];
      }
    });

    // Update Toggle UI (Opacity/Font Weight)
    if (lang === 'en') {
      langLabel.className = "uppercase tracking-wide text-xs font-bold text-white font-geist";
      langAltLabel.className = "uppercase tracking-wide text-xs font-medium text-white/50 font-geist";
    } else {
      langLabel.className = "uppercase tracking-wide text-xs font-medium text-white/50 font-geist";
      langAltLabel.className = "uppercase tracking-wide text-xs font-bold text-white font-geist";
    }
  }

  langToggle.addEventListener('click', () => {
    updateLanguage(currentLang === 'en' ? 'es' : 'en');
  });
</script>

<?php wp_footer(); ?>
</body></html>
