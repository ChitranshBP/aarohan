/**
 * Aarohan NGO — Main JS
 * Lightweight, no external dependencies, deferred loading.
 */
(function () {
    'use strict';

    // ===== Sticky Header Scroll State =====
    const header = document.getElementById('header');
    const handleScroll = () => {
        if (!header) return;
        if (window.scrollY > 30) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    };
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    // ===== Mobile Menu Toggle =====
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');
    let menuOpen = false;

    menuBtn?.addEventListener('click', () => {
        menuOpen = !menuOpen;
        if (mobileMenu) {
            mobileMenu.classList.toggle('hidden');
        }
        if (menuIcon) {
            menuIcon.innerHTML = menuOpen
                ? '<line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line>'
                : '<line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line>';
        }
    });

    // Close mobile menu on link click
    document.querySelectorAll('#mobile-menu a').forEach((link) => {
        link.addEventListener('click', () => {
            menuOpen = false;
            mobileMenu?.classList.add('hidden');
            if (menuIcon) {
                menuIcon.innerHTML = '<line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line>';
            }
        });
    });

    // ===== About-section image slider (Swiper) =====
    const aboutSwiperEl = document.querySelector('.about-swiper');
    if (aboutSwiperEl && typeof Swiper !== 'undefined') {
        new Swiper(aboutSwiperEl, {
            loop: true,
            speed: 700,
            effect: 'slide',
            autoplay: { delay: 5000, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        });
    }

    // ===== AOS (Animate On Scroll) — native, no library =====
    const aosElements = document.querySelectorAll('[data-aos]');
    if (aosElements.length > 0 && 'IntersectionObserver' in window) {
        const aosObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const delay = parseInt(entry.target.dataset.aosDelay || '0', 10);
                        setTimeout(() => {
                            entry.target.classList.add('aos-animate');
                        }, delay);
                        aosObserver.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.1, rootMargin: '0px 0px -50px 0px' }
        );
        aosElements.forEach((el) => aosObserver.observe(el));
    } else {
        // Fallback: just show everything
        aosElements.forEach((el) => el.classList.add('aos-animate'));
    }

    // ===== Counter Animation =====
    const counters = document.querySelectorAll('.counter[data-target]');
    const animateCounter = (el) => {
        const target = parseInt(el.dataset.target, 10);
        const suffix = el.dataset.suffix || '';
        const duration = 2000;
        const startTime = performance.now();

        const step = (now) => {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
            const value = Math.floor(eased * target);
            el.textContent = value.toLocaleString('en-IN') + suffix;
            if (progress < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };

    if (counters.length > 0 && 'IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        counterObserver.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.4 }
        );
        counters.forEach((c) => counterObserver.observe(c));
    } else {
        // Fallback: set final value
        counters.forEach((c) => {
            const target = parseInt(c.dataset.target, 10);
            const suffix = c.dataset.suffix || '';
            c.textContent = target.toLocaleString('en-IN') + suffix;
        });
    }

    // ===== Progress bar animation =====
    const progressFills = document.querySelectorAll('.progress-fill');
    if (progressFills.length > 0 && 'IntersectionObserver' in window) {
        const progressObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.style.width = entry.target.dataset.width || '0%';
                        progressObserver.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.3 }
        );
        progressFills.forEach((p) => {
            p.style.width = '0';
            progressObserver.observe(p);
        });
    } else {
        progressFills.forEach((p) => {
            p.style.width = p.dataset.width || '0%';
        });
    }

    // ===== Smooth scroll for in-page anchors =====
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId && targetId.length > 1) {
                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });

    // ===== Donation amount selector + custom input reveal =====
    const amountButtons = document.querySelectorAll('.amount-btn');
    const amountInput = document.getElementById('custom-amount');
    const customAmountBtn = document.getElementById('custom-amount-btn');
    const customAmountWrap = document.getElementById('custom-amount-wrap');

    amountButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            amountButtons.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');

            if (btn === customAmountBtn) {
                // "Other" — reveal the custom input, focus it
                customAmountWrap?.classList.remove('hidden');
                if (amountInput) {
                    amountInput.value = '';
                    amountInput.focus();
                }
            } else {
                // Preset amount — hide custom input, sync value
                customAmountWrap?.classList.add('hidden');
                if (amountInput) amountInput.value = btn.dataset.amount || '';
            }
        });
    });

    // Typing in custom input clears the active state on the preset buttons
    amountInput?.addEventListener('input', () => {
        amountButtons.forEach((b) => b.classList.remove('active'));
        customAmountBtn?.classList.add('active');
    });

    // ===== Frequency toggle: keep both radios in sync, update CTA copy =====
    const freqRadios = document.querySelectorAll('input[name="freq"]');
    const submitBtn = document.querySelector('#donation-form button[type="submit"]');
    const updateSubmitCopy = () => {
        if (!submitBtn) return;
        const checked = document.querySelector('input[name="freq"]:checked');
        const isMonthly = checked && checked.value === 'monthly';
        // First text node of the button
        const label = isMonthly ? 'Donate Monthly' : 'Join Today';
        const firstText = Array.from(submitBtn.childNodes).find((n) => n.nodeType === 3);
        if (firstText) firstText.textContent = label;
    };
    freqRadios.forEach((r) => r.addEventListener('change', updateSubmitCopy));
    updateSubmitCopy();

    // ===== Newsletter form =====
    const newsletterForm = document.getElementById('newsletter-form');
    newsletterForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        const btn = newsletterForm.querySelector('button');
        if (btn) {
            btn.textContent = 'Subscribed ✓';
            btn.style.backgroundColor = '#ff7a0d';
            btn.style.color = '#0a1f15';
        }
    });

    // ===== FAQ accordion (single-open behavior) =====
    // Native <details>/<summary> handles open/close & a11y; we add:
    //   1) closing an item when another opens
    //   2) smooth height animation via a class toggle (the CSS uses
    //      grid-template-rows transition, but a brief .is-animating
    //      class keeps the layout stable during the open animation)
    const faqItems = document.querySelectorAll('#faq-list .faq-item');
    faqItems.forEach((item) => {
        item.addEventListener('toggle', () => {
            if (item.open) {
                faqItems.forEach((other) => {
                    if (other !== item && other.open) other.open = false;
                });
            }
        });
    });
})();
