<?php
/**
 * Aarohan NGO - Standalone Footer Component
 * Modern dark footer with glassmorphism, matching the PureFlow header aesthetic.
 * Include this file at the end of your page content.
 */
$year = date('Y');
?>

    <!-- Main Footer -->
    <footer class="relative bg-forest-900 text-forest-100 overflow-hidden pt-32 pb-20">
        <!-- Subtle background pattern -->
        <div class="absolute inset-0 opacity-5">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5" opacity="0.3"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid)" />
            </svg>
        </div>

        <!-- Decorative gradient accent -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-saffron-500 to-transparent opacity-30"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-8">

                <!-- Brand column -->
                <div class="lg:col-span-1">
                    <a href="index.php" class="inline-flex items-center gap-3 mb-6 group">
                        <div class="relative">
                            <div class="absolute -inset-0.5 bg-gradient-to-br from-saffron-400 to-saffron-600 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-500"></div>
                            <div class="relative w-12 h-12 rounded-2xl bg-gradient-to-br from-saffron-500 to-saffron-700 flex items-center justify-center shadow-lg">
                                <svg viewBox="0 0 24 24" class="w-7 h-7 text-cream" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2L4 7v10l8 5 8-5V7l-8-5z" />
                                    <path d="M12 22V12" />
                                    <path d="M4 7l8 5 8-5" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h3 class="font-serif text-2xl font-bold text-cream leading-none tracking-tight">Aarohan</h3>
                            <p class="text-[11px] tracking-wider uppercase text-saffron-400 font-medium mt-0.5 opacity-80">Rising Together</p>
                        </div>
                    </a>

                    <p class="text-forest-400 leading-relaxed mb-6 text-sm">
                        A registered non-profit organization committed to creating lasting change through education, healthcare, and sustainable livelihood programs in underserved communities across India.
                    </p>

                    <!-- Trust badges -->
                    <div class="flex flex-wrap gap-3 mb-8">
                        <span class="relative group">
                            <span class="absolute -inset-0.5 bg-saffron-500/30 rounded-full blur opacity-0 group-hover:opacity-30 transition duration-500"></span>
                            <span class="relative inline-flex items-center gap-2 px-4 py-2 bg-forest-800/50 backdrop-blur rounded-full text-xs font-semibold text-forest-100 border border-forest-700/50 hover:border-saffron-400/50 transition">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#ffbc70" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                80G Tax Exempt
                            </span>
                        </span>
                        <span class="relative group">
                            <span class="absolute -inset-0.5 bg-saffron-500/30 rounded-full blur opacity-0 group-hover:opacity-30 transition duration-500"></span>
                            <span class="relative inline-flex items-center gap-2 px-4 py-2 bg-forest-800/50 backdrop-blur rounded-full text-xs font-semibold text-forest-100 border border-forest-700/50 hover:border-saffron-400/50 transition">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#ffbc70" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                                12A Registered
                            </span>
                        </span>
                        <span class="relative group">
                            <span class="absolute -inset-0.5 bg-saffron-500/30 rounded-full blur opacity-0 group-hover:opacity-30 transition duration-500"></span>
                            <span class="relative inline-flex items-center gap-2 px-4 py-2 bg-forest-800/50 backdrop-blur rounded-full text-xs font-semibold text-forest-100 border border-forest-700/50 hover:border-saffron-400/50 transition">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#ffbc70" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="m9 15 2 2 4-4"/></svg>
                                FCRA Approved
                            </span>
                        </span>
                    </div>

                    <!-- Socials -->
                    <div class="flex items-center gap-4">
                        <a href="#" class="relative group" aria-label="Instagram">
                            <span class="absolute -inset-1 bg-saffron-500 rounded-full blur opacity-0 group-hover:opacity-30 transition duration-300"></span>
                            <span class="relative w-11 h-11 rounded-full bg-forest-800 flex items-center justify-center hover:bg-saffron-500 hover:text-forest-950 transition-all duration-300 shadow-lg">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                            </span>
                        </a>
                        <a href="#" class="relative group" aria-label="Facebook">
                            <span class="absolute -inset-1 bg-saffron-500 rounded-full blur opacity-0 group-hover:opacity-30 transition duration-300"></span>
                            <span class="relative w-11 h-11 rounded-full bg-forest-800 flex items-center justify-center hover:bg-saffron-500 hover:text-forest-950 transition-all duration-300 shadow-lg">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
                            </span>
                        </a>
                        <a href="#" class="relative group" aria-label="X (Twitter)">
                            <span class="absolute -inset-1 bg-saffron-500 rounded-full blur opacity-0 group-hover:opacity-30 transition duration-300"></span>
                            <span class="relative w-11 h-11 rounded-full bg-forest-800 flex items-center justify-center hover:bg-saffron-500 hover:text-forest-950 transition-all duration-300 shadow-lg">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </span>
                        </a>
                        <a href="#" class="relative group" aria-label="LinkedIn">
                            <span class="absolute -inset-1 bg-saffron-500 rounded-full blur opacity-0 group-hover:opacity-30 transition duration-300"></span>
                            <span class="relative w-11 h-11 rounded-full bg-forest-800 flex items-center justify-center hover:bg-saffron-500 hover:text-forest-950 transition-all duration-300 shadow-lg">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Newsletter Section -->
                <div class="lg:col-span-1">
                    <div class="bg-gradient-to-br from-saffron-500/10 via-forest-800/30 to-forest-900 backdrop-blur-xl rounded-2xl p-6 border border-saffron-500/20 relative overflow-visible pt-8 pb-8">
                        <!-- Decorative circles -->
                        <div class="absolute -top-4 -right-4 w-24 h-24 bg-saffron-500/10 rounded-full blur-3xl"></div>
                        <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-saffron-500/5 rounded-full blur-3xl"></div>

                        <h4 class="font-serif text-lg font-semibold text-cream mb-2 relative z-10">Stay Connected</h4>
                        <p class="text-forest-300 text-sm mb-5 leading-relaxed relative z-10">
                            Subscribe to our newsletter for updates on our impact stories and upcoming initiatives.
                        </p>

                        <form class="relative" id="newsletter-form">
                            <input
                                type="email"
                                placeholder="Enter your email"
                                class="w-full px-4 py-3 bg-forest-800/50 backdrop-blur border border-forest-700/50 rounded-lg text-forest-100 placeholder-forest-500 text-sm focus:outline-none focus:border-saffron-400/50 transition"
                                required
                            />
                            <button
                                type="submit"
                                class="absolute right-2 top-1/2 -translate-y-1/2 bg-saffron-500 text-white px-4 py-1.5 rounded-full text-xs font-semibold hover:bg-saffron-600 transition-all duration-300 flex items-center gap-1.5 group"
                            >
                                Subscribe
                                <svg class="w-3 h-3 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                                </svg>
                            </button>
                        </form>

                        <p class="text-forest-400 text-xs mt-3 relative z-10 opacity-70">
                            We respect your privacy. Unsubscribe anytime.
                        </p>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="lg:col-span-1">
                    <h4 class="font-serif text-lg font-semibold text-cream mb-6 flex items-center gap-2">
                        <span class="w-1 h-5 bg-saffron-500 rounded-full"></span>
                        Explore
                    </h4>
                    <ul class="space-y-3">
                        <li>
                            <a href="#about" class="text-forest-400 hover:text-saffron-400 transition flex items-center gap-3 group">
                                <span class="w-0.5 h-0.5 bg-forest-600 group-hover:bg-saffron-400 rounded-full transition"></span>
                                About Us
                            </a>
                        </li>
                        <li>
                            <a href="#causes" class="text-forest-400 hover:text-saffron-400 transition flex items-center gap-3 group">
                                <span class="w-0.5 h-0.5 bg-forest-600 group-hover:bg-saffron-400 rounded-full transition"></span>
                                Our Work
                            </a>
                        </li>
                        <li>
                            <a href="#impact" class="text-forest-400 hover:text-saffron-400 transition flex items-center gap-3 group">
                                <span class="w-0.5 h-0.5 bg-forest-600 group-hover:bg-saffron-400 rounded-full transition"></span>
                                Impact
                            </a>
                        </li>
                        <li>
                            <a href="#stories" class="text-forest-400 hover:text-saffron-400 transition flex items-center gap-3 group">
                                <span class="w-0.5 h-0.5 bg-forest-600 group-hover:bg-saffron-400 rounded-full transition"></span>
                                Stories
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-forest-400 hover:text-saffron-400 transition flex items-center gap-3 group">
                                <span class="w-0.5 h-0.5 bg-forest-600 group-hover:bg-saffron-400 rounded-full transition"></span>
                                Reports
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-forest-400 hover:text-saffron-400 transition flex items-center gap-3 group">
                                <span class="w-0.5 h-0.5 bg-forest-600 group-hover:bg-saffron-400 rounded-full transition"></span>
                                Careers
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Card -->
                <div class="lg:col-span-1">
                    <div class="bg-forest-800/30 backdrop-blur-xl rounded-2xl p-6 border border-forest-700/50 relative overflow-visible">
                        <div class="absolute inset-0 bg-gradient-to-br from-saffron-500/5 to-transparent opacity-50"></div>

                        <h4 class="font-serif text-lg font-semibold text-cream mb-5 relative flex items-center gap-2">
                            <span class="w-1 h-5 bg-saffron-500 rounded-full"></span>
                            Reach Us
                        </h4>

                        <div class="space-y-4 relative">
                            <div class="flex items-start gap-3">
                                <div class="relative">
                                    <div class="absolute -inset-0.5 bg-saffron-500 rounded-lg blur opacity-0 group-hover:opacity-30 transition duration-300"></div>
                                    <div class="relative w-10 h-10 rounded-xl bg-forest-800/50 flex items-center justify-center flex-shrink-0">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#ffbc70" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-forest-300 text-sm leading-relaxed group">
                                        Aarohan Foundation<br />
                                        42, Vasant Kunj, New Delhi — 110070, India
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="relative">
                                    <div class="absolute -inset-0.5 bg-saffron-500 rounded-lg blur opacity-0 group-hover:opacity-30 transition duration-300"></div>
                                    <div class="relative w-10 h-10 rounded-xl bg-forest-800/50 flex items-center justify-center flex-shrink-0">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#ffbc70" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.37 1.9.72 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.35 1.85.59 2.81.72A2 2 0 0 1 22 16.92z"/></svg>
                                    </div>
                                </div>
                                <div>
                                    <a href="tel:+911234567890" class="text-forest-300 text-sm hover:text-saffron-400 transition block group">+91 12345 67890</a>
                                    <a href="tel:+919876543210" class="text-forest-300 text-sm hover:text-saffron-400 transition block group">+91 98765 43210</a>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="relative">
                                    <div class="absolute -inset-0.5 bg-saffron-500 rounded-lg blur opacity-0 group-hover:opacity-30 transition duration-300"></div>
                                    <div class="relative w-10 h-10 rounded-xl bg-forest-800/50 flex items-center justify-center flex-shrink-0">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#ffbc70" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                    </div>
                                </div>
                                <div>
                                    <a href="mailto:hello@aarohanngo.org" class="text-forest-300 text-sm hover:text-saffron-400 transition block group">hello@aarohanngo.org</a>
                                    <a href="mailto:donate@aarohanngo.org" class="text-forest-300 text-sm hover:text-saffron-400 transition block group">donate@aarohanngo.org</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom bar -->
            <div class="mt-16 pt-12 border-t border-forest-800/50 flex flex-col md:flex-row items-center justify-between gap-6">
                <p class="text-forest-400 text-xs flex items-center gap-2">
                    <svg class="w-4 h-4 text-saffron-500/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    © <?php echo $year; ?> Aarohan Foundation. All rights reserved. Built with care.
                </p>
                <div class="flex flex-wrap items-center gap-x-8 gap-y-2 text-xs text-forest-400">
                    <a href="#" class="hover:text-saffron-400 transition group">
                        Privacy Policy
                        <span class="inline-block w-0.5 h-0.5 bg-forest-600 rounded-full ml-1.5 group-hover:bg-saffron-400"></span>
                    </a>
                    <a href="#" class="hover:text-saffron-400 transition group">
                        Terms of Service
                        <span class="inline-block w-0.5 h-0.5 bg-forest-600 rounded-full ml-1.5 group-hover:bg-saffron-400"></span>
                    </a>
                    <a href="#" class="hover:text-saffron-400 transition group">
                        Transparency Report
                        <span class="inline-block w-0.5 h-0.5 bg-forest-600 rounded-full ml-1.5 group-hover:bg-saffron-400"></span>
                    </a>
                    <a href="#" class="hover:text-saffron-400 transition group">
                        Sitemap
                        <span class="inline-block w-0.5 h-0.5 bg-forest-600 rounded-full ml-1.5 group-hover:bg-saffron-400"></span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Decorative bottom accent -->
        <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-transparent via-saffron-500 to-transparent opacity-30"></div>
    </footer>