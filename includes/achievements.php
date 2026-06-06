<?php
/**
 * Achievements Section - Slider with Modal
 */
$achievements = [
    [
        'img' => 'assets/img/acheivment/main-min.jpg',
        'title' => 'Main Achievement',
        'desc' => 'Our flagship achievement',
    ],
    [
        'img' => 'assets/img/acheivment/x1-1-min.jpg',
        'title' => 'Achievement 1',
        'desc' => 'Recognition for excellence',
    ],
    [
        'img' => 'assets/img/acheivment/x2-1-min.jpg',
        'title' => 'Achievement 2',
        'desc' => 'Community impact award',
    ],
    [
        'img' => 'assets/img/acheivment/x3-1-min.jpg',
        'title' => 'Achievement 3',
        'desc' => 'Education excellence',
    ],
    [
        'img' => 'assets/img/acheivment/x4-1-min.jpg',
        'title' => 'Achievement 4',
        'desc' => 'Healthcare recognition',
    ],
    // Duplicate slides for smooth loop (need at least slidesPerView * 2 for loop to work)
    [
        'img' => 'assets/img/acheivment/main-min.jpg',
        'title' => 'Main Achievement',
        'desc' => 'Our flagship achievement',
    ],
    [
        'img' => 'assets/img/acheivment/x1-1-min.jpg',
        'title' => 'Achievement 1',
        'desc' => 'Recognition for excellence',
    ],
    [
        'img' => 'assets/img/acheivment/x2-1-min.jpg',
        'title' => 'Achievement 2',
        'desc' => 'Community impact award',
    ],
];
?>

<!-- ============================================
     ACHIEVEMENTS SECTION (slider with modal)
============================================ -->
<section id="achievements" class="py-20 sm:py-28 bg-forest-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-saffron-500"></span>
                <span class="text-xs font-bold tracking-widest uppercase text-saffron-400">Recognition</span>
            </span>
            <h2 class="font-sans text-4xl sm:text-5xl lg:text-6xl font-bold text-cream leading-[1.05] tracking-tight">
                Our <span class="italic text-saffron-400">Achievements</span>
            </h2>
            <p class="mt-5 text-lg text-cream max-w-2xl mx-auto" style="opacity: 0.7;">
                Milestones that reflect our commitment to creating lasting change in communities across India.
            </p>
        </div>

        <!-- Achievement Slider (Swiper) -->
        <div class="relative" data-aos="fade-up" data-aos-delay="100">
            <div class="swiper achievement-swiper">
                <div class="swiper-wrapper">
                    <?php foreach ($achievements as $i => $a): ?>
                    <div class="swiper-slide">
                        <div class="achievement-card group relative rounded-2xl overflow-hidden cursor-pointer transition-all duration-300" onclick="openAchievementModal('<?= $a['img'] ?>', '<?= htmlspecialchars($a['title']) ?>', '<?= htmlspecialchars($a['desc']) ?>')">
                            <div class="aspect-[3/2] overflow-hidden rounded-2xl">
                                <img
                                    src="<?= $a['img'] ?>"
                                    alt="<?= htmlspecialchars($a['title']) ?>"
                                    class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500"
                                    loading="lazy"
                                />
                            </div>
                            <div class="absolute inset-x-0 bottom-0 p-5 bg-gradient-to-t from-forest-950/80 to-transparent">
                                <h3 class="font-serif text-xl font-bold text-white"><?= htmlspecialchars($a['title']) ?></h3>
                                <p class="text-sm text-cream" style="opacity: 0.7;"><?= htmlspecialchars($a['desc']) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Navigation Arrows -->
                <div class="swiper-button-prev !w-10 !h-10 !bg-cream/10 !backdrop-blur-md !rounded-full !text-cream hover:!bg-saffron-500 hover:!text-forest-950 !transition !shadow-lg after:!text-lg after:!font-bold"></div>
                <div class="swiper-button-next !w-10 !h-10 !bg-cream/10 !backdrop-blur-md !rounded-full !text-cream hover:!bg-saffron-500 hover:!text-forest-950 !transition !shadow-lg after:!text-lg after:!font-bold"></div>

                <!-- Pagination -->
                <div class="swiper-pagination !bottom-0"></div>
            </div>
        </div>

    </div>
</section>

<!-- Achievement Modal -->
<div id="achievement-modal" class="fixed inset-0 z-[100] hidden" role="dialog" aria-modal="true">
    <!-- Backdrop (click outside to close) -->
    <div class="absolute inset-0 bg-forest-950/95 backdrop-blur-md cursor-pointer" onclick="closeAchievementModal()"></div>

    <!-- Close button -->
    <button onclick="closeAchievementModal()" class="absolute top-4 right-4 z-10 w-10 h-10 rounded-full bg-cream/10 hover:bg-saffron-500 flex items-center justify-center text-cream hover:text-forest-950 transition-all duration-300" aria-label="Close modal">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>

    <!-- Modal Content -->
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-cream rounded-2xl overflow-hidden shadow-2xl max-w-5xl w-full max-h-[90vh] flex flex-col" onclick="event.stopPropagation()">
            <img id="modal-image" src="" alt="" class="w-full h-auto object-contain flex-grow" />
            <div class="p-6">
                <h3 id="modal-title" class="font-serif text-2xl font-bold text-forest-900 mb-2"></h3>
                <p id="modal-desc" class="text-forest-700"></p>
            </div>
        </div>
    </div>
</div>