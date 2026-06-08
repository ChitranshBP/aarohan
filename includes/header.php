<?php
/**
 * Aarohan NGO - Reusable Header
 * PureFlow-inspired design: dark blurred navbar with white logo & links,
 * white pill "Donate Now" CTA, full-bleed hero with overlay card.
 */
$pageTitle ??= 'Aarohan — Empowering Lives, Building Futures';
$pageDescription ??= 'Aarohan is a non-profit organization dedicated to education, healthcare, and sustainable livelihoods for underprivileged communities across India.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>" />
    <meta name="theme-color" content="#0a1f15" />
    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <!-- Preload local stylesheet (highest priority) -->
    <link rel="preload" href="assets/css/style.css" as="style" />
    <link rel="stylesheet" href="assets/css/style.css" />
    <style>
        body { background: #fbf7f0; color: #173828; font-family: 'Inter', system-ui, sans-serif; margin: 0; }
        h1, h2, h3, h4, h5, h6 { font-weight: bold; margin: 0; }
        p { margin: 0; }
        a { text-decoration: none; color: inherit; }
        .text-white { color: #fff !important; }
        .text-forest-900 { color: #173828 !important; }
        .text-forest-950 { color: #0a1f15 !important; }
        .text-cream { color: #fbf7f0 !important; }
        .text-gray-800 { color: #1f2937 !important; }
        .text-gray-900 { color: #111827 !important; }
        .bg-cream { background: #fbf7f0 !important; }
        .bg-forest-900 { background: #173828 !important; }
        .bg-forest-950 { background: #0a1f15 !important; }
        .bg-white { background: #fff !important; }
        .font-serif { font-family: Georgia, serif; }
        .font-sans { font-family: 'Inter', system-ui, sans-serif; }

        /* Fallback for AOS - make all animated content visible by default */
        [data-aos] { opacity: 1 !important; }
    </style>

    <!-- Google Fonts: non-blocking, display=swap so text shows immediately -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700;9..144,800&family=Inter:wght@300;400;500;600;700;800&display=swap"
          media="print" onload="this.media='all'" />
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700;9..144,800&family=Inter:wght@300;400;500;600;700;800&display=swap" />
    </noscript>

    <!-- Favicon: water-droplet to match the PureFlow-inspired branding -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ffffff'%3E%3Cpath d='M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z'/%3E%3C/svg%3E" />

    <!-- AOS (Animate On Scroll) -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js" defer></script>

    <!-- Swiper (carousel) — for the About-section image slider -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
</head>
<body class="font-sans bg-cream text-forest-900 antialiased overflow-x-hidden">

    <!-- ============================================
         HEADER (PureFlow-style floating pill navbar)
         Centered, NOT full-width, with glassmorphism
         ============================================ -->
    <header id="header" class="is-pill fixed top-0 left-0 right-0 z-50 transition-all duration-500 ease-out-cubic">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 sm:pt-6">
            <div class="pill backdrop-blur-xl rounded-full shadow-2xl">
                <nav class="px-3 sm:px-4 lg:px-5">
                    <div class="flex items-center justify-between h-12 sm:h-14">

                        <!-- Logo (Aarohan) — frosted white chip with dark logo -->
                        <a href="index.php" class="flex items-center group flex-shrink-0 px-3 pr-4 py-1.5 shadow-md hover:bg-white transition-all duration-300">
                            <img src="assets/img/aarohan-logo.png" alt="Aarohan Foundation" class="h-6 sm:h-12 w-auto max-w-[100px] object-contain shrink-0 transition-transform duration-300 group-hover:scale-105" />
                        </a>

                        <!-- Desktop Menu (centered, dark text) -->
                        <div class="hidden lg:flex items-center gap-8">
                            <a href="#about" class="text-sm font-semibold text-gray-800 hover:text-orange-600 transition tracking-wide">About</a>
                            <a href="#causes" class="text-sm font-semibold text-gray-800 hover:text-orange-600 transition tracking-wide">Programs</a>
                            <a href="#stories" class="text-sm font-semibold text-gray-800 hover:text-orange-600 transition tracking-wide">Stories</a>
                            <a href="#faq" class="text-sm font-semibold text-gray-800 hover:text-orange-600 transition tracking-wide">FAQ</a>
                            <a href="#contact" class="text-sm font-semibold text-gray-800 hover:text-orange-600 transition tracking-wide">Contact</a>
                        </div>

                        <!-- CTA: Donate Now button (orange, visible on all screens) -->
                        <div class="flex items-center">
                            <a href="#donate" class="inline-flex items-center bg-orange-500 text-white px-4 py-1.5 sm:px-5 sm:py-2 rounded-full text-xs sm:text-sm font-bold hover:bg-orange-600 hover:scale-105 transition-all duration-300 shadow-lg">
                                Donate Now
                            </a>
                            <button id="mobile-menu-btn" class="lg:hidden p-2 ml-2 rounded-full text-gray-800 hover:bg-gray-100 transition" aria-label="Toggle menu">
                                <svg id="menu-icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                            </button>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Mobile Menu (slides down as floating card) -->
            <div id="mobile-menu" class="lg:hidden hidden mt-2">
                <div class="pill backdrop-blur-xl rounded-3xl shadow-2xl p-3">
                    <div class="flex flex-col gap-1">
                        <a href="#about" class="px-4 py-3 text-base font-medium text-gray-900 rounded-xl hover:bg-gray-100 transition">About</a>
                        <a href="#causes" class="px-4 py-3 text-base font-medium text-gray-900 rounded-xl hover:bg-gray-100 transition">Programs</a>
                        <a href="#stories" class="px-4 py-3 text-base font-medium text-gray-900 rounded-xl hover:bg-gray-100 transition">Stories</a>
                        <a href="#faq" class="px-4 py-3 text-base font-medium text-gray-900 rounded-xl hover:bg-gray-100 transition">FAQ</a>
                        <a href="#contact" class="px-4 py-3 text-base font-medium text-gray-900 rounded-xl hover:bg-gray-100 transition">Contact</a>
                        <a href="#donate" class="mt-2 text-center px-4 py-3 bg-orange-500 text-white rounded-xl font-bold hover:bg-orange-600 transition">Donate Now</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
