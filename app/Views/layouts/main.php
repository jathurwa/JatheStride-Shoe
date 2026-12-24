<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ApexStride | Premium Footwear') ?></title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%231c1917'/%3E%3Ctext x='50%25' y='54%25' dominant-baseline='middle' text-anchor='middle' fill='%23f59e0b' font-family='Arial,sans-serif' font-weight='900' font-size='15'%3EAS%3C/text%3E%3C/svg%3E">
    <link rel="alternate icon" href="<?= base_url('favicon.ico') ?>">
    <!-- Tailwind CSS via Official CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            500: '#0ea5e9',
                            900: '#0f172a',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?php
    $seasonalOverride = isset($_GET['season']) ? strtolower(trim((string) $_GET['season'])) : '';
    $todayYmd = (int) date('Ymd');
    if (in_array($seasonalOverride, ['christmas', 'newyear', 'default'], true)) {
        $activeSeason = $seasonalOverride;
    } elseif ($todayYmd >= 20261201 && $todayYmd <= 20261231) {
        $activeSeason = 'christmas';
    } elseif ($todayYmd >= 20270101 && $todayYmd <= 20270106) {
        $activeSeason = 'newyear';
    } else {
        $activeSeason = 'default';
    }
    ?>
    <style>
        @keyframes seasonalSnowFall {
            0% { transform: translate3d(0, -12px, 0); }
            50% { transform: translate3d(var(--drift, 20px), 52vh, 0); }
            100% { transform: translate3d(0, 104vh, 0); }
        }
        @keyframes seasonalConfettiDrift {
            0% { transform: translate3d(0, -14px, 0) rotate(0deg); }
            50% { transform: translate3d(var(--drift, 24px), 52vh, 0) rotate(180deg); }
            100% { transform: translate3d(calc(var(--drift, 24px) * -0.4), 104vh, 0) rotate(360deg); }
        }
        .seasonal-snowflake {
            position: absolute;
            top: -12px;
            border-radius: 9999px;
            will-change: transform;
            animation: seasonalSnowFall linear infinite;
        }
        .seasonal-confetti {
            position: absolute;
            top: -14px;
            border-radius: 1px;
            will-change: transform;
            animation: seasonalConfettiDrift linear infinite;
        }
        @media (prefers-reduced-motion: reduce) {
            #seasonalEffectsLayer { display: none !important; }
        }

        /* Christmas Theme (Active through Dec 31, 2026) */
        body[data-season="christmas"] #seasonalBanner {
            display: flex !important;
            background-color: #0b2b20;
            color: #f8f5ef;
            border-bottom: 1px solid rgba(212, 168, 67, 0.35);
        }
        body[data-season="christmas"] .seasonal-hero {
            background: #0b2b20 !important;
            border-bottom-color: rgba(212, 168, 67, 0.35) !important;
        }
        body[data-season="christmas"] .seasonal-bg-christmas { display: block !important; }
        body[data-season="christmas"] .seasonal-hero-scrim {
            display: block !important;
            background: linear-gradient(90deg, rgba(7, 28, 21, 0.88) 0%, rgba(10, 35, 26, 0.62) 55%, rgba(20, 10, 12, 0.72) 100%);
        }
        body[data-season="christmas"] .seasonal-shoe-frame {
            background: rgba(11, 28, 21, 0.55);
            border: 1px solid rgba(212, 168, 67, 0.35);
            backdrop-filter: blur(8px);
        }
        body[data-season="christmas"] .seasonal-hero-edge {
            display: block !important;
            background: linear-gradient(90deg, #991b1b 0%, #d4a843 50%, #14532d 100%);
        }
        body[data-season="christmas"] .seasonal-hero-accent { color: #f3d27a !important; }
        body[data-season="christmas"] .seasonal-hero-cta {
            background-color: #b91c1c !important;
            color: #ffffff !important;
        }
        body[data-season="christmas"] .seasonal-hero-cta:hover { background-color: #991b1b !important; }
        body[data-season="christmas"] .seasonal-hero-glow {
            background: linear-gradient(45deg, rgba(185, 28, 28, 0.35), rgba(212, 168, 67, 0.24)) !important;
        }
        body[data-season="christmas"] .seasonal-footer {
            border-top: 2px solid #991b1b !important;
            box-shadow: inset 0 1px 0 rgba(212, 168, 67, 0.45);
        }

        /* New Year 2027 Theme (Active Jan 1 – Jan 6, 2027; resets Jan 7, 2027) */
        body[data-season="newyear"] #seasonalBanner {
            display: flex !important;
            background-color: #0a1022;
            color: #f1f5f9;
            border-bottom: 1px solid rgba(229, 193, 88, 0.35);
        }
        body[data-season="newyear"] .seasonal-hero {
            background: #070b18 !important;
            border-bottom-color: rgba(229, 193, 88, 0.35) !important;
        }
        body[data-season="newyear"] .seasonal-bg-newyear { display: block !important; }
        body[data-season="newyear"] .seasonal-hero-scrim {
            display: block !important;
            background: linear-gradient(90deg, rgba(5, 8, 20, 0.86) 0%, rgba(8, 13, 31, 0.62) 55%, rgba(9, 13, 26, 0.75) 100%);
        }
        body[data-season="newyear"] .seasonal-shoe-frame {
            background: rgba(9, 13, 26, 0.6);
            border: 1px solid rgba(229, 193, 88, 0.35);
            backdrop-filter: blur(8px);
        }
        body[data-season="newyear"] .seasonal-hero-edge {
            display: block !important;
            background: linear-gradient(90deg, transparent 0%, #e5c158 50%, transparent 100%);
        }
        body[data-season="newyear"] .seasonal-hero-accent { color: #e5c158 !important; }
        body[data-season="newyear"] .seasonal-hero-cta {
            background-color: #e5c158 !important;
            color: #090d1a !important;
        }
        body[data-season="newyear"] .seasonal-hero-cta:hover { background-color: #f0d16d !important; }
        body[data-season="newyear"] .seasonal-hero-glow {
            background: linear-gradient(45deg, rgba(229, 193, 88, 0.3), rgba(56, 189, 248, 0.14)) !important;
        }
        body[data-season="newyear"] .seasonal-footer {
            border-top: 2px solid #d4a843 !important;
            box-shadow: inset 0 1px 0 rgba(226, 232, 240, 0.25);
        }
    </style>
</head>
<body class="bg-stone-50 text-stone-900 min-h-screen flex flex-col font-sans antialiased"<?= $activeSeason !== 'default' ? ' data-season="' . esc($activeSeason) . '"' : '' ?>>
    <!-- Subtle non-blocking ambient seasonal overlay (auto-cleared on Jan 7, 2027) -->
    <div id="seasonalEffectsLayer" aria-hidden="true" class="pointer-events-none fixed inset-0 z-30 overflow-hidden"></div>

    <!-- Slim non-sticky seasonal greeting strip (shown only during active holiday window) -->
    <div id="seasonalBanner" role="region" aria-label="Seasonal greeting" class="relative z-50 h-9 px-4 text-xs items-center justify-center" style="display: none;">
        <div class="max-w-7xl w-full flex items-center justify-center gap-2 pr-7 min-w-0">
            <span id="seasonalBannerIcon" aria-hidden="true" class="shrink-0"></span>
            <p class="truncate whitespace-nowrap tracking-wide">
                <span id="seasonalBannerTitle" class="font-semibold"></span>
                <span class="hidden sm:inline opacity-60 mx-2" aria-hidden="true">&middot;</span>
                <span id="seasonalBannerSub" class="hidden sm:inline opacity-80"></span>
            </p>
        </div>
        <button id="seasonalBannerClose" type="button" aria-label="Dismiss seasonal banner" class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 w-6 h-6 rounded-md flex items-center justify-center opacity-75 hover:opacity-100 hover:bg-white/10 transition-colors">
            <i class="fa-solid fa-xmark text-xs"></i>
        </button>
    </div>

    <!-- Serverless Notice Banner -->
    <div class="bg-stone-900 text-stone-300 text-xs py-1.5 px-4 text-center flex items-center justify-center gap-2 border-b border-stone-800">
        <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
        <!--<span>Hosted on <strong>Vercel Serverless</strong> &bull; Media streamed via <strong>Cloudinary</strong> &bull; CI4 PHP Runtime</span>-->
    </div>

    <!-- Navigation Header -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <!-- Brand Logo -->
            <a href="<?= base_url() ?>" class="flex items-center gap-2 text-stone-950 font-black tracking-tighter text-2xl group flex-shrink-0">
                <span class="w-8 h-8 rounded-lg bg-stone-900 text-white flex items-center justify-center text-sm font-extrabold group-hover:bg-amber-600 transition-colors">
                    AS
                </span>
                <span>APEX<span class="text-amber-600">STRIDE</span></span>
            </a>

            <!-- Category Links (Desktop) -->
            <nav class="hidden lg:flex items-center gap-6 text-sm font-medium text-stone-600">
                <a href="<?= base_url() ?>#catalog" class="hover:text-stone-950 transition-colors">All Shoes</a>
                <a href="<?= base_url('offers') ?>#catalog" class="inline-flex items-center gap-1.5 text-rose-600 font-bold hover:text-rose-700 transition-colors">
                    <i class="fa-solid fa-tag text-xs text-rose-500"></i>
                    <span>Offers</span>
                </a>
                <a href="<?= base_url('category/sneakers') ?>#catalog" class="hover:text-stone-950 transition-colors">Sneakers</a>
                <a href="<?= base_url('category/running') ?>#catalog" class="hover:text-stone-950 transition-colors">Running</a>
                <a href="<?= base_url('category/boots') ?>#catalog" class="hover:text-stone-950 transition-colors">Boots</a>
                <a href="<?= base_url('category/formal') ?>#catalog" class="hover:text-stone-950 transition-colors">Formal</a>
            </nav>

            <!-- Search Bar (Desktop) -->
            <form action="<?= base_url('search') ?>#catalog" method="GET" class="hidden md:flex items-center relative flex-1 max-w-xs mx-2">
                <i class="fa-solid fa-magnifying-glass absolute left-3 text-stone-400 text-xs pointer-events-none"></i>
                <input type="search" 
                       name="q" 
                       value="<?= esc($searchTerm ?? '') ?>" 
                       placeholder="Search shoes, colors, sizes..." 
                       class="w-full pl-9 pr-3 py-1.5 bg-stone-100 hover:bg-stone-50 focus:bg-white text-stone-900 placeholder-stone-400 text-xs rounded-full border border-stone-200 focus:outline-none focus:border-stone-900 transition-colors"
                       autocomplete="off">
            </form>

            <!-- User / Admin Actions -->
            <div class="flex items-center gap-3 flex-shrink-0">
                <a href="<?= base_url('offers') ?>" class="md:hidden text-rose-600 font-bold text-xs flex items-center gap-1 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200">
                    <i class="fa-solid fa-tag text-[10px]"></i>
                    <span>Offers</span>
                </a>

                <a href="<?= base_url('admin') ?>" class="text-xs font-semibold px-3 py-1.5 rounded-full border border-stone-300 hover:border-stone-900 hover:text-stone-950 transition-all flex items-center gap-1.5 text-stone-700">
                    <i class="fa-solid fa-lock text-[10px]"></i>
                    <span class="hidden sm:inline">Admin Portal</span>
                    <span class="sm:hidden">Admin</span>
                </a>

                <a href="<?= base_url('cart') ?>" class="relative p-2 text-stone-700 hover:text-stone-950" aria-label="Shopping Bag">
                    <i class="fa-solid fa-bag-shopping text-lg"></i>
                    <span id="headerCartBadge" class="absolute top-1 right-0 w-4 h-4 rounded-full bg-amber-600 text-white text-[10px] font-bold flex items-center justify-center">0</span>
                </a>
            </div>
        </div>

        <!-- Dedicated Mobile Search Area (available prominently in mobile view) -->
        <div class="md:hidden bg-stone-50 border-t border-stone-200 px-4 py-2.5 shadow-2xs">
            <form action="<?= base_url('search') ?>#catalog" method="GET" class="relative flex items-center">
                <i class="fa-solid fa-magnifying-glass absolute left-3 text-stone-400 text-xs pointer-events-none"></i>
                <input type="search" 
                       name="q" 
                       value="<?= esc($searchTerm ?? '') ?>" 
                       placeholder="Search shoes, colors, sizes..." 
                       class="w-full pl-9 pr-16 py-2 bg-white text-stone-900 placeholder-stone-400 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 shadow-2xs"
                       autocomplete="off">
                <button type="submit" class="absolute right-1.5 px-2.5 py-1 bg-stone-900 text-white rounded-lg text-xs font-semibold hover:bg-amber-600 transition-colors">
                    Search
                </button>
            </form>
        </div>
    </header>

    <!-- Main Content Injection -->
    <main class="flex-grow">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="seasonal-footer bg-stone-950 text-stone-400 text-sm border-t border-stone-900 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="space-y-3">
                <span class="text-white font-black tracking-wider text-lg">APEX<span class="text-amber-600">STRIDE</span></span>
                <p class="text-xs text-stone-500 leading-relaxed">
                    Premium footwear engineered for comfort, performance, and everyday style. Find the perfect pair for every foot, style and occassion
                </p>
            </div>
            <div>
                <h4 class="text-white text-xs font-bold uppercase tracking-wider mb-3">Categories</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="<?= base_url('category/sneakers') ?>" class="hover:text-white transition-colors">Lifestyle &amp; Sneakers</a></li>
                    <li><a href="<?= base_url('category/running') ?>" class="hover:text-white transition-colors">Performance Running</a></li>
                    <li><a href="<?= base_url('category/boots') ?>" class="hover:text-white transition-colors">Rugged Leather Boots</a></li>
                    <li><a href="<?= base_url('category/formal') ?>" class="hover:text-white transition-colors">Handcrafted Formal</a></li>
                    <li><a href="<?= base_url('category/kids') ?>" class="hover:text-white transition-colors">Kids Collection</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white text-xs font-bold uppercase tracking-wider mb-3">Quick Links</h4>
                <ul class="space-y-2 text-xs">
                    <li>
                        <a href="<?= base_url('offers') ?>" class="text-rose-400 hover:text-rose-300 font-semibold transition-colors flex items-center gap-1.5">
                            <i class="fa-solid fa-tag text-[10px]"></i>
                            <span>Special Offers &amp; Discounts</span>
                        </a>
                    </li>
                    <li><a href="<?= base_url() ?>#catalog" class="hover:text-white transition-colors">All Footwear</a></li>
                    <li><a href="<?= base_url('cart') ?>" class="hover:text-white transition-colors">Shopping Bag</a></li>
                    <li><a href="<?= base_url('admin') ?>" class="hover:text-white transition-colors">Admin Portal</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-stone-900 py-6 text-center text-xs text-stone-400 space-y-1.5">
            <p class="font-medium text-stone-300">&copy; 2026 ApexStride E-Commerce. Vercel Serverless.</p>
            <p class="text-stone-400">Designed by <strong class="text-stone-200"><a href="https://elvis-portfolio-ejcb.vercel.app" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors underline decoration-stone-600 underline-offset-2">Elvis Ochieng</a></strong></p>
        </div>
    </footer>
    <script>
    (function () {
        try {
            var badge = document.getElementById('headerCartBadge');
            if (!badge) return;
            var cart = JSON.parse(localStorage.getItem('cart') || '[]');
            if (Array.isArray(cart)) {
                var count = cart.reduce(function (sum, item) { return sum + (Number(item.qty) || 1); }, 0);
                badge.textContent = String(count);
            }
        } catch (e) {}
    })();

    /* Automatic Seasonal Theme Controller:
     * Dec 1 – Dec 31, 2026: Christmas
     * Jan 1 – Jan 6, 2027:  New Year 2027
     * Jan 7, 2027 onward:   Default (normal site, zero interference)
     */
    (function () {
        var valid = { christmas: true, newyear: true, 'default': true };
        var season = 'default';
        try {
            var param = new URLSearchParams(window.location.search).get('season');
            if (param && valid[param.toLowerCase()]) {
                season = param.toLowerCase();
            } else {
                var now = new Date();
                var ymd = now.getFullYear() * 10000 + (now.getMonth() + 1) * 100 + now.getDate();
                if (ymd >= 20261201 && ymd <= 20261231) {
                    season = 'christmas';
                } else if (ymd >= 20270101 && ymd <= 20270106) {
                    season = 'newyear';
                }
            }
        } catch (e) {}

        var body = document.body;
        var banner = document.getElementById('seasonalBanner');
        var effects = document.getElementById('seasonalEffectsLayer');
        var heroDefaultKicker = document.getElementById('heroDefaultKicker');
        var heroSeasonalKicker = document.getElementById('heroSeasonalKicker');

        if (season === 'default') {
            body.removeAttribute('data-season');
            if (banner) banner.style.display = 'none';
            if (effects) effects.innerHTML = '';
            if (heroDefaultKicker) heroDefaultKicker.style.display = '';
            if (heroSeasonalKicker) heroSeasonalKicker.style.display = 'none';
            return;
        }

        body.setAttribute('data-season', season);

        var copy = season === 'christmas'
            ? {
                title: 'Merry Christmas from ApexStride',
                sub: 'Holiday edition through Dec 31',
                heroLabel: 'Merry Christmas',
                heroNote: 'Season’s greetings & holiday offers across every pair.',
                icon: '<i class="fa-regular fa-snowflake text-[#d4a843]"></i>',
                crest: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 2L9.2 8.2H14.8L12 2ZM12 6.5L7.3 13.4H16.7L12 6.5ZM12 11.4L5.8 18.8H18.2L12 11.4Z" fill="#1f6f4a" stroke="#f3d27a" stroke-width="1.2" stroke-linejoin="round"/><rect x="10.8" y="18.8" width="2.4" height="3.2" rx="0.5" fill="#d4a843"/><circle cx="12" cy="2.2" r="1.4" fill="#fde68a"/><circle cx="9.6" cy="15.2" r="1" fill="#dc2626"/><circle cx="14.2" cy="12" r="0.9" fill="#dc2626"/></svg>',
                headline: 'EVERY STRIDE.'
            }
            : {
                title: 'Happy New Year 2027 from ApexStride',
                sub: 'Celebrating through Jan 6',
                heroLabel: 'Happy New Year 2027',
                heroNote: 'Step boldly into 2027 with fresh drops & everyday essentials.',
                icon: '<i class="fa-solid fa-star text-[#e5c158] text-[11px]"></i>',
                crest: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 2L13.7 8.3L20 10L13.7 11.7L12 18L10.3 11.7L4 10L10.3 8.3L12 2Z" fill="#e5c158"/><path d="M18.5 14.5L19.2 16.8L21.5 17.5L19.2 18.2L18.5 20.5L17.8 18.2L15.5 17.5L17.8 16.8L18.5 14.5Z" fill="#fef08a"/></svg>',
                headline: 'EVERY STRIDE IN 2027.'
            };

        var iconEl = document.getElementById('seasonalBannerIcon');
        var titleEl = document.getElementById('seasonalBannerTitle');
        var subEl = document.getElementById('seasonalBannerSub');
        var closeBtn = document.getElementById('seasonalBannerClose');
        var dismissKey = 'seasonal_banner_dismissed_' + season;

        if (iconEl) iconEl.innerHTML = copy.icon;
        if (titleEl) titleEl.textContent = copy.title;
        if (subEl) subEl.textContent = copy.sub;

        var dismissed = false;
        try { dismissed = sessionStorage.getItem(dismissKey) === '1'; } catch (e) {}
        if (banner && dismissed) {
            banner.style.setProperty('display', 'none', 'important');
        }
        if (closeBtn && banner) {
            closeBtn.addEventListener('click', function () {
                banner.style.setProperty('display', 'none', 'important');
                try { sessionStorage.setItem(dismissKey, '1'); } catch (e) {}
            });
        }

        if (heroDefaultKicker && heroSeasonalKicker) {
            heroDefaultKicker.style.display = 'none';
            heroSeasonalKicker.style.display = 'flex';
            var hIcon = document.getElementById('heroSeasonalIcon');
            var hLabel = document.getElementById('heroSeasonalLabel');
            var hNote = document.getElementById('heroSeasonalNote');
            var hHeadline = document.getElementById('heroHeadlineAccent');
            if (hIcon) hIcon.innerHTML = copy.crest;
            if (hLabel) hLabel.textContent = copy.heroLabel;
            if (hNote) hNote.textContent = copy.heroNote;
            if (hHeadline) hHeadline.textContent = copy.headline;
        }

        // Lightweight ambient particles (snow for Christmas, gold confetti for New Year 2027)
        if (effects) {
            effects.innerHTML = '';
            var count = season === 'christmas' ? 22 : 18;
            var nyColors = ['#e5c158', '#f8fafc', '#d4a843', '#cbd5e1'];
            var frag = document.createDocumentFragment();
            for (var i = 0; i < count; i++) {
                var p = document.createElement('span');
                var seed = (i * 37 + 13) % 97;
                var left = Math.max(1, Math.min(98, (i * 100) / count + (seed % 5) - 2));
                var size = season === 'christmas' ? 3 + (i % 4) : 4 + (i % 4);
                var dur = (9 + (i % 6) * 2.1).toFixed(1);
                var del = (-(i * 1.35) % 12).toFixed(2);
                var drift = (i % 2 === 0 ? '' : '-') + (14 + (seed % 26)) + 'px';
                p.className = season === 'christmas' ? 'seasonal-snowflake' : 'seasonal-confetti';
                p.style.left = left.toFixed(1) + '%';
                p.style.width = size + 'px';
                p.style.height = (season === 'newyear' ? Math.max(2, Math.round(size * 0.55)) : size) + 'px';
                p.style.opacity = String((season === 'christmas' ? 0.35 : 0.4) + (i % 3) * 0.12);
                p.style.backgroundColor = season === 'newyear' ? nyColors[i % nyColors.length] : '#ffffff';
                p.style.animationDuration = dur + 's';
                p.style.animationDelay = del + 's';
                p.style.setProperty('--drift', drift);
                frag.appendChild(p);
            }
            effects.appendChild(frag);
        }
    })();
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
