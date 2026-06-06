<?php
/**
 * Aarohan NGO — Homepage
 * https://aarohanngo.org/
 */
$pageTitle = 'Aarohan — Empowering Lives, Building Futures';
$pageDescription = 'Aarohan Foundation is a non-profit transforming lives through education, healthcare, and sustainable livelihoods across India. Join us in rising together.';

require_once __DIR__ . '/includes/header.php';

/**
 * Inline SVG icon helper — removes the need for an external icon library
 * that could block page load.
 */
function icon(string $name, int $size = 20, string $extraClass = ''): string {
    $icons = [
        'heart' => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
        'arrow-right' => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'play-circle' => '<circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8" fill="currentColor"/>',
        'graduation-cap' => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 1.7 3.6 3 6 3s6-1.3 6-3v-5"/>',
        'trending-up' => '<polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/>',
        'leaf' => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19.2 2.96c1.4 1 2 5.04 2 7.04 0 5.52-4.48 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6"/>',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'home' => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'shield-check' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
        'target' => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
        'eye' => '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
        'heart-handshake' => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="m12 15 2 2 4-4"/>',
        'book-open' => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
        'heart-pulse' => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M3 12h4l2-3 3 6 2-3h7"/>',
        'sprout' => '<path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/>',
        'arrow-up-right' => '<path d="M7 7h10v10"/><path d="M7 17 17 7"/>',
        'quote' => '<path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/>',
        'star' => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" fill="currentColor"/>',
        'credit-card' => '<rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>',
        'git-branch' => '<line x1="6" x2="6" y1="3" y2="15"/><circle cx="18" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M18 9a9 9 0 0 1-9 9"/>',
        'compass' => '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" fill="currentColor"/>',
        'bar-chart-3' => '<path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>',
        'lock' => '<rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'file-check-2' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="m9 15 2 2 4-4"/>',
        'refresh-cw' => '<path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/>',
        'send' => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
        'map-pin' => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
        'mail' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'phone' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.37 1.9.72 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.35 1.85.59 2.81.72A2 2 0 0 1 22 16.92z"/>',
    ];
    $svg = $icons[$name] ?? '';
    return "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\" width=\"{$size}\" height=\"{$size}\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" class=\"{$extraClass}\" aria-hidden=\"true\">{$svg}</svg>";
}
?>

<!-- ============================================
     HERO SECTION  (PureFlow-inspired: full-bleed image, text embedded directly)
     ============================================ -->
<section class="relative w-full h-screen min-h-[600px] overflow-hidden">

    <!-- Full-bleed background image -->
    <div class="absolute inset-0 w-full h-full">
        <img
            src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=2000&auto=format&fit=crop&q=80"
            alt="Children learning in a classroom supported by Aarohan"
            class="absolute inset-0 w-full h-full object-cover"
            loading="eager"
        />
        <!-- Dark gradient overlay (deeper on left so text reads) -->
        <div class="absolute inset-0 w-full h-full" style="background: linear-gradient(135deg, rgba(10,31,21,0.75) 0%, rgba(10,31,21,0.45) 50%, rgba(10,31,21,0.25) 100%);"></div>
    </div>

    <!-- Hero content (text embedded directly over the image) -->
    <div class="relative w-full h-full min-h-[100svh] flex flex-col pt-24 sm:pt-28">

        <!-- Main hero body: text wrapped in a single glassmorphism card -->
        <div class="flex-1 flex items-center py-10">
            <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl" data-aos="fade-up">

                    <!-- Glassmorphism card holding all the text -->
                    <div class="relative rounded-3xl bg-white/10 backdrop-blur-xl border border-white/25 shadow-2xl p-7 sm:p-9">

                        <!-- Subtle inner highlight (top edge) -->
                        <div class="absolute inset-x-0 top-0 h-px rounded-t-3xl" style="background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent);"></div>

                        <!-- Eyebrow tag -->
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/15 backdrop-blur-md border border-white/25 rounded-full mb-5">
                            <span class="w-1.5 h-1.5 rounded-full bg-saffron-400 animate-pulse"></span>
                            <span class="text-[11px] font-semibold tracking-widest uppercase text-white/90">Since 2012 · 14 Years of Impact</span>
                        </div>

                        <!-- Headline -->
                        <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-bold text-white leading-[1.05] tracking-tight" style="color: white; font-weight: bold;">
                            Rising together,<br />
                            <span class="italic text-saffron-400">uplifting</span> every life.
                        </h1>

                        <!-- Sub -->
                        <p class="mt-5 text-base sm:text-lg lg:text-xl text-white leading-relaxed max-w-xl">
                            Aarohan Foundation works on the ground to bring education, healthcare, and sustainable livelihoods to India's most underserved communities.
                        </p>

                        <!-- CTAs -->
                        <div class="mt-7 flex flex-wrap items-center gap-3">
                            <a href="#donate" class="group inline-flex items-center gap-2 bg-saffron-500 hover:bg-saffron-600 text-forest-950 px-6 py-3.5 rounded-full text-base font-bold transition-all duration-300 shadow-lg shadow-saffron-500/30 hover:shadow-xl hover:shadow-saffron-500/40 hover:scale-105">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                                Donate Now
                            </a>
                            <a href="#causes" class="group inline-flex items-center gap-2 px-6 py-3.5 rounded-full text-base font-semibold text-white border-2 border-white/40 hover:border-white hover:bg-white hover:text-forest-950 transition-all duration-300">
                                See our work
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:translate-x-1"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>

                        <!-- Quick stats row inside the glass card -->
                        <div class="mt-7 pt-6 border-t border-white/20 flex items-stretch gap-3 sm:gap-4 flex-wrap">
                            <div>
                                <p class="font-serif text-2xl sm:text-3xl font-bold text-white leading-none">
                                    <span class="counter" data-target="50" data-suffix="K+">0</span>
                                </p>
                                <p class="text-[10px] sm:text-[11px] text-white/80 font-medium uppercase tracking-wider mt-1.5">Lives touched</p>
                            </div>
                            <div class="w-px h-10 bg-white/20"></div>
                            <div>
                                <p class="font-serif text-2xl sm:text-3xl font-bold text-white leading-none">
                                    <span class="counter" data-target="320" data-suffix="">0</span>
                                </p>
                                <p class="text-[10px] sm:text-[11px] text-white/80 font-medium uppercase tracking-wider mt-1.5">Villages</p>
                            </div>
                            <div class="w-px h-10 bg-white/20"></div>
                            <div>
                                <p class="font-serif text-2xl sm:text-3xl font-bold text-white leading-none">
                                    <span class="counter" data-target="98" data-suffix="%">0</span>
                                </p>
                                <p class="text-[10px] sm:text-[11px] text-white/80 font-medium uppercase tracking-wider mt-1.5">To programs</p>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <!-- Trust strip (over the image, very bottom) -->
        <div class="relative pb-6 sm:pb-8 flex-shrink-0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-white/70">
                    <p class="text-[11px] font-semibold tracking-widest uppercase">Trusted by</p>
                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2" style="opacity: 0.85;">
                        <span class="font-serif font-bold text-lg">UNESCO</span>
                        <span class="font-serif italic font-bold text-lg">NITI Aayog</span>
                        <span class="font-sans font-extrabold text-lg tracking-tight">GiveIndia</span>
                        <span class="font-serif font-bold text-lg">UNICEF</span>
                        <span class="font-sans font-bold text-lg tracking-widest">TATA</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wave divider -->
    <div class="absolute bottom-0 left-0 right-0 pointer-events-none">
        <svg viewBox="0 0 1440 80" class="w-full h-10 sm:h-12" preserveAspectRatio="none">
            <path d="M0,40 C480,80 960,0 1440,40 L1440,80 L0,80 Z" fill="#fbf7f0"/>
        </svg>
    </div>
</section>

<!-- ============================================
     ABOUT / MISSION SECTION
     ============================================ -->
<section id="about" class="py-20 sm:py-28 relative overflow-hidden" style="background: #fff7ed;">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- TOP: Two-column header (label + headline  |  description + CTA) -->
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-20 items-start mb-16 sm:mb-20" data-aos="fade-up">

            <!-- Left: Eyebrow + Headline -->
            <div>
                <div class="inline-flex items-center gap-2 mb-6">
                    <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                    <span class="text-xs font-bold tracking-widest uppercase text-orange-700">About Us</span>
                </div>
                <h2 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-bold leading-[1.05] tracking-tight" style="color: #431407;">
                    Together, we rise to <span class="italic" style="color: #ea580c;">empower</span> every life.
                </h2>
            </div>

            <!-- Right: Description + CTA -->
            <div class="lg:pt-12">
                <p class="text-lg leading-relaxed mb-8" style="color: #7c2d12;">
                    Every child deserves a chance to learn, every family deserves care, every community deserves a future. At Aarohan Foundation, we partner with India's most underserved communities to deliver education, healthcare, and sustainable livelihoods that endure.
                </p>
                <a href="#causes" class="inline-flex items-center px-7 py-3.5 rounded-full border-2 font-semibold transition-all duration-300" style="border-color: #c2410c; color: #c2410c;" onmouseover="this.style.background='#c2410c'; this.style.color='#fff7ed';" onmouseout="this.style.background='transparent'; this.style.color='#c2410c';">
                    Our Mission
                </a>
            </div>
        </div>

        <!-- MIDDLE: Three stat cards (PureFlow-style white rounded cards) -->
        <div class="grid md:grid-cols-3 gap-5 sm:gap-6 mb-16 sm:mb-20">
            <div class="bg-white rounded-3xl p-8 sm:p-10 text-center shadow-sm border border-orange-100" data-aos="fade-up" data-aos-delay="0">
                <p class="font-serif text-5xl sm:text-6xl font-bold leading-none mb-3" style="color: #ea580c;">50K+</p>
                <p class="text-sm font-semibold uppercase tracking-wider" style="color: #9a3412;">Lives Touched</p>
            </div>
            <div class="bg-white rounded-3xl p-8 sm:p-10 text-center shadow-sm border border-orange-100" data-aos="fade-up" data-aos-delay="100">
                <p class="font-serif text-5xl sm:text-6xl font-bold leading-none mb-3" style="color: #ea580c;">320</p>
                <p class="text-sm font-semibold uppercase tracking-wider" style="color: #9a3412;">Villages Reached</p>
            </div>
            <div class="bg-white rounded-3xl p-8 sm:p-10 text-center shadow-sm border border-orange-100" data-aos="fade-up" data-aos-delay="200">
                <p class="font-serif text-5xl sm:text-6xl font-bold leading-none mb-3" style="color: #ea580c;">14+</p>
                <p class="text-sm font-semibold uppercase tracking-wider" style="color: #9a3412;">Years of Trust</p>
            </div>
        </div>

        <!-- BOTTOM: Full-width image slider (Swiper) -->
        <?php
        $about_slides = [
            [
                'img' => 'https://aarohanngo.org/wp-content/uploads/2022/12/MG_6988-1-scaled.jpg',
                'alt' => 'Aarohan Foundation field work',
                'caption' => 'On the ground, every day.',
            ],
            [
                'img' => 'assets\img\aarohan-2nd-image-final.webp',
                'alt' => 'Aarohan Foundation community work',
                'caption' => 'Communities, not just beneficiaries.',
            ],
        ];
        ?>

        <div class="relative rounded-3xl overflow-hidden shadow-xl h-[300px] sm:h-[380px] lg:h-[460px] group" data-aos="fade-up">

            <!-- Swiper container -->
            <div class="swiper about-swiper h-full">
                <div class="swiper-wrapper">
                    <?php foreach ($about_slides as $s): ?>
                    <div class="swiper-slide relative">
                        <img
                            src="<?= $s['img'] ?>"
                            alt="<?= htmlspecialchars($s['alt']) ?>"
                            class="w-full h-full object-cover"
                            loading="lazy"
                        />
                        <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to top, rgba(124, 45, 18, 0.55) 0%, rgba(124, 45, 18, 0.15) 35%, transparent 65%);"></div>
                        <?php if (!empty($s['caption'])): ?>
                        <div class="absolute inset-x-0 bottom-0 p-5 sm:p-7 lg:p-9 pointer-events-none">
                            <p class="text-[10px] sm:text-xs font-bold tracking-widest uppercase text-white/80 mb-1">Aarohan Foundation</p>
                            <h3 class="font-serif text-xl sm:text-2xl lg:text-3xl font-bold text-white leading-snug max-w-2xl">
                                <?= htmlspecialchars($s['caption']) ?>
                            </h3>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Arrows -->
                <div class="swiper-button-prev !w-10 !h-10 sm:!w-12 sm:!h-12 !bg-white/90 !backdrop-blur-md !rounded-full !text-forest-900 hover:!bg-white !transition !shadow-lg after:!text-base after:!font-bold" style="color: #7c2d12;"></div>
                <div class="swiper-button-next !w-10 !h-10 sm:!w-12 sm:!h-12 !bg-white/90 !backdrop-blur-md !rounded-full !text-forest-900 hover:!bg-white !transition !shadow-lg after:!text-base after:!font-bold" style="color: #7c2d12;"></div>

                <!-- Dots -->
                <div class="swiper-pagination !bottom-3 sm:!bottom-4"></div>
            </div>
        </div>

    </div>
</section>

<!-- ============================================
     FEATURED PROJECTS  (Reference-style: cream bg, eyebrow + headline + description header, 4 full-bleed image cards)
     ============================================ -->
<section id="causes" class="py-20 sm:py-28 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header: eyebrow + headline on left | description on right -->
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-16 items-end mb-12 sm:mb-16" data-aos="fade-up">

            <!-- Left: Eyebrow + Headline -->
            <div>
                <div class="inline-flex items-center gap-2 mb-5">
                    <span class="w-2 h-2 rounded-full bg-saffron-500"></span>
                    <span class="text-xs font-bold tracking-widest uppercase text-forest-900">Featured Causes</span>
                </div>
                <h2 class="font-sans text-4xl sm:text-5xl lg:text-6xl font-bold text-forest-950 leading-[1.05] tracking-tight">
                    Small Actions.<br />Lasting Impact.
                </h2>
            </div>

            <!-- Right: Description -->
            <div class="lg:pb-2">
                <p class="text-base sm:text-lg leading-relaxed text-forest-700 max-w-md lg:ml-auto">
                    From clean wells to hygiene training, your support delivers lasting change across communities.
                </p>
            </div>
        </div>

        <!-- Four full-bleed image cards (1 col mobile, 2x2 tablet, 4-up desktop) -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7">
            <?php
            $projects = [
                [
                    'title' => 'Early Childhood Care and Development',
                    'desc' => 'Nurturing the first 1,000 days of life through nutrition, health, and early learning for children in underserved communities.',
                    'img' => 'assets/img/card-images/children-c.jpg',
                ],
                [
                    'title' => 'Women Empowerment',
                    'desc' => 'Equipping women with skills, micro-enterprise support, and leadership opportunities to drive change in their families and villages.',
                    'img' => 'assets/img/card-images/women-e-c.jpg',
                ],
                [
                    'title' => 'Tribal Community',
                    'desc' => 'Partnering with tribal communities to preserve cultural heritage while expanding access to education, healthcare, and livelihoods.',
                    'img' => 'assets/img/card-images/tribal-c.jpg',
                ],
                [
                    'title' => 'Aarohan and 3rd Gender',
                    'desc' => 'Championing dignity, rights, and opportunities for transgender and gender-diverse individuals through advocacy, training, and inclusion.',
                    'img' => 'assets/img/card-images/3rd-gender-c.jpg',
                ],
            ];

            foreach ($projects as $i => $p): ?>
            <article class="card-lift group relative aspect-[3/4] rounded-3xl overflow-hidden img-zoom" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">

                <!-- Full-bleed background image -->
                <img
                    src="<?= $p['img'] ?>"
                    alt="<?= htmlspecialchars($p['title']) ?>"
                    class="absolute inset-0 w-full h-full object-cover"
                    loading="lazy"
                />

                <!-- Dark brown → transparent gradient at the bottom for legibility -->
                <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to top, rgba(60, 30, 10, 0.85) 0%, rgba(60, 30, 10, 0.45) 30%, transparent 60%);"></div>

                <!-- Full content overlay (hidden, shown on hover) -->
                <div class="project-content absolute inset-x-0 bottom-0 p-6 sm:p-7 hidden group-hover:block">
                    <h3 class="project-title font-sans text-2xl sm:text-[1.55rem] lg:text-2xl font-bold text-white leading-tight mb-2.5">
                        <?= htmlspecialchars($p['title']) ?>
                    </h3>
                    <p class="text-sm text-white/90 leading-relaxed mb-5 max-w-[95%]">
                        <?= htmlspecialchars($p['desc']) ?>
                    </p>
                    <a href="#donate" class="learn-more-btn inline-flex items-center gap-2 px-5 py-2.5 border border-white text-white text-sm font-semibold rounded-full hover:bg-white hover:text-forest-950 transition-all duration-300">
                        Learn More
                        <?= icon('arrow-right', 14) ?>
                    </a>
                </div>

                <!-- Title only overlay (always visible) -->
                <div class="project-title-only absolute inset-x-0 bottom-0 p-6 sm:p-7 group-hover:hidden">
                    <h3 class="font-sans text-2xl sm:text-[1.55rem] lg:text-2xl font-bold text-white leading-tight">
                        <?= htmlspecialchars($p['title']) ?>
                    </h3>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================
     OUR WORKS  (masonry gallery)
     ============================================ -->
<section class="py-20 sm:py-28 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-saffron-500"></span>
                <span class="text-xs font-bold tracking-widest uppercase text-forest-700">Our Work</span>
            </span>
            <h2 class="font-sans text-4xl sm:text-5xl lg:text-6xl font-bold text-forest-950 leading-[1.05] tracking-tight">
                See Our <span class="italic text-saffron-600">Impact</span>
            </h2>
        </div>

        <!-- Masonry Grid -->
        <div class="masonry-grid">

            <!-- Column 1 -->
            <div class="masonry-col">
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="0">
                    <img src="assets/img/our-works/v1.jpg" alt="Volunteer work" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="100">
                    <img src="assets/img/our-works/img6.jpg" alt="Community work" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="200">
                    <img src="assets/img/our-works/dsc8483.jpg" alt="Education" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="300">
                    <img src="assets/img/our-works/img301.jpg" alt="Field visit" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
            </div>

            <!-- Column 2 -->
            <div class="masonry-col">
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="50">
                    <img src="assets/img/our-works/camp4.jpg" alt="Camp activities" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="150">
                    <img src="assets/img/our-works/aa2.jpg" alt="Women empowerment" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="250">
                    <img src="assets/img/our-works/tri2.jpg" alt="Tribal community" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="350">
                    <img src="assets/img/our-works/cert.jpg" alt="Certificate" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
            </div>

            <!-- Column 3 -->
            <div class="masonry-col hidden md:block">
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="75">
                    <img src="assets/img/our-works/ccr4.jpg" alt="Community center" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="175">
                    <img src="assets/img/our-works/whatsapp1.jpg" alt="WhatsApp" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="275">
                    <img src="assets/img/our-works/comm3.jpg" alt="Community" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="375">
                    <img src="assets/img/our-works/z4.jpg" alt="Program" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
            </div>

            <!-- Column 4 -->
            <div class="masonry-col hidden lg:block">
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="125">
                    <img src="assets/img/our-works/aboutus4.jpg" alt="About us" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="225">
                    <img src="assets/img/our-works/whatsapp2.jpg" alt="WhatsApp" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="325">
                    <img src="assets/img/our-works/whatsapp2.jpg" alt="IMG" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="group relative rounded-xl overflow-hidden img-zoom mb-4" data-aos="fade-up" data-aos-delay="425">
                    <img src="assets/img/our-works/center1.jpg" alt="Center" class="w-full h-auto object-cover" loading="lazy"/>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
            </div>

        </div>

        <!-- View all button -->
        <div class="text-center mt-12" data-aos="fade-up" data-aos-delay="450">
            <a href="#causes" class="inline-flex items-center gap-2 px-8 py-4 bg-forest-900 hover:bg-forest-800 text-cream rounded-full font-semibold transition-all duration-300">
                View All Our Work
                <?= icon('arrow-right', 18) ?>
            </a>
        </div>
    </div>
</section>

<!-- ============================================
     FAQ SECTION  (two-column header + accordion list)
     ============================================ -->
<?php
$faqs = [
    [
        'q' => 'How does my donation create lasting change?',
        'a' => 'Every rupee you give goes directly to our field programs — teacher salaries, learning materials, healthcare supplies, and the women-led self-help groups that anchor our work. We publish a transparent annual report so you can see exactly where your money went.',
    ],
    [
        'q' => 'How do you ensure long-term impact, not just short-term aid?',
        'a' => 'We invest in people and systems, not one-off handouts. Our programs are designed in 3–5 year cycles with the same communities, and 92% of the families we served five years ago remain economically independent today. We measure success by what no longer needs our help.',
    ],
    [
        'q' => 'Where does Aarohan Foundation work?',
        'a' => 'We currently operate across 14 districts in India — Rajasthan, Bihar, Odisha, Tamil Nadu, and the Adivasi heartlands of central India. Every program is run in partnership with the local panchayat and led by community members from the villages we serve.',
    ],
    [
        'q' => 'Can I choose which program my donation supports?',
        'a' => 'Yes. You can direct your gift to Education, Healthcare, Women Empowerment, Tribal Community, or our Community Library initiative. If you do not choose, we allocate it to the area of greatest need, reviewed monthly by our program team.',
    ],
    [
        'q' => 'Is my donation tax-deductible? Will I get a receipt?',
        'a' => 'Aarohan Foundation is registered under Section 80G of the Income Tax Act, and Section 12A. You will receive an automated 80G tax receipt by email within minutes of donating, and a consolidated annual statement every financial year-end.',
    ],
    [
        'q' => 'Can I volunteer or partner with Aarohan?',
        'a' => 'Absolutely. We welcome skilled volunteers (teaching, medical, design, tech) and corporate CSR partners. Send us a note through the contact form below, or write to hello@aarohanngo.org — a real human from our team will reply within two working days.',
    ],
];
?>
<section id="faq" class="py-24 sm:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Two-column layout: left = intro, right = accordion list -->
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-16 items-start">

            <!-- LEFT: Sticky intro (label + headline + subtext) -->
            <div class="lg:col-span-5 lg:sticky lg:top-28" data-aos="fade-up">
                <div class="inline-flex items-center gap-2 mb-6">
                    <span class="w-2 h-2 rounded-full bg-saffron-500"></span>
                    <span class="text-xs font-bold tracking-widest uppercase text-forest-700">FAQS</span>
                </div>
                <h2 class="font-serif text-4xl sm:text-5xl lg:text-5xl font-bold text-forest-950 leading-[1.05] tracking-tight">
                    Frequently Asked <span class="italic text-saffron-600">Questions?</span>
                </h2>
                <p class="mt-8 text-lg sm:text-xl leading-relaxed text-forest-700 max-w-md">
                    Every rupee you contribute goes toward the teachers, learning materials, healthcare workers, and field teams needed to build sustainable futures — no admin bloat, no middlemen, just impact you can verify.
                </p>
            </div>

            <!-- RIGHT: Accordion list -->
            <div class="lg:col-span-7 space-y-4 sm:space-y-5" id="faq-list" data-aos="fade-up" data-aos-delay="100">
                <?php foreach ($faqs as $i => $f): ?>
                <details class="faq-item group bg-cream rounded-2xl border-2 border-transparent transition-all duration-300 open:bg-white open:border-forest-900 open:shadow-lg" <?= $i === 0 ? 'open' : '' ?>>
                    <summary class="faq-summary flex items-center justify-between gap-4 px-6 sm:px-8 py-6 sm:py-7 cursor-pointer list-none transition-colors duration-300">
                        <h3 class="font-serif text-lg sm:text-xl lg:text-xl font-bold text-forest-950 leading-snug pr-2">
                            <?= htmlspecialchars($f['q']) ?>
                        </h3>
                        <span class="faq-chevron flex-shrink-0 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white border border-forest-100 flex items-center justify-center text-forest-900 transition-all duration-300 group-open:bg-forest-900 group-open:text-cream group-open:rotate-180">
                            <?= icon('chevron-down', 20) ?>
                        </span>
                    </summary>
                    <div class="faq-answer-wrap px-6 sm:px-8 pb-7 sm:pb-8 -mt-1">
                        <div class="faq-answer-inner text-base sm:text-lg text-forest-700 leading-relaxed max-w-2xl pt-3 border-t border-forest-100/70">
                            <p class="pt-5"><?= htmlspecialchars($f['a']) ?></p>
                        </div>
                    </div>
                </details>
                <?php endforeach; ?>

                <!-- Bottom helper: still have questions? -->
                <div class="mt-12 sm:mt-14 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5 pt-4" data-aos="fade-up" data-aos-delay="200">
                    <p class="text-base text-forest-600 flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-saffron-100 text-saffron-700 flex-shrink-0">
                            <?= icon('help-circle', 16) ?>
                        </span>
                        Still have questions? We&rsquo;re happy to help.
                    </p>
                    <a href="#donate" class="inline-flex items-center gap-2 px-6 py-3 rounded-full border-2 border-forest-900 text-forest-900 text-base font-semibold hover:bg-forest-900 hover:text-cream transition-all duration-300">
                        Get in touch
                        <?= icon('arrow-right', 16) ?>
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ============================================
     ACHIEVEMENTS SECTION
     ============================================ -->
<?php require_once __DIR__ . '/includes/achievements.php'; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<script>
// Achievement Modal Functions
function openAchievementModal(img, title, desc) {
    const modal = document.getElementById('achievement-modal');
    const modalImg = document.getElementById('modal-image');
    const modalTitle = document.getElementById('modal-title');
    const modalDesc = document.getElementById('modal-desc');

    modalImg.src = img;
    modalTitle.textContent = title;
    modalDesc.textContent = desc;

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeAchievementModal() {
    const modal = document.getElementById('achievement-modal');
    modal.classList.add('hidden');
    document.body.style.overflow = '';
}

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAchievementModal();
    }
});

// Initialize Achievement Slider
document.addEventListener('DOMContentLoaded', function() {
    const achievementSwiper = new Swiper('.achievement-swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
            },
            1024: {
                slidesPerView: 3,
            },
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
    });
});
</script>
