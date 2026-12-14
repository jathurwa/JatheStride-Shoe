<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$displayPrice = !empty($shoe['sale_price']) ? (float) $shoe['sale_price'] : (float) $shoe['price'];
$rawGalleryField = $shoe['gallery_images'] ?? '';
$parsedGallery = [];
if (is_array($rawGalleryField)) {
    $parsedGallery = $rawGalleryField;
} elseif (is_string($rawGalleryField) && trim($rawGalleryField) !== '') {
    $decoded = json_decode($rawGalleryField, true);
    if (is_array($decoded)) {
        $parsedGallery = $decoded;
    } else {
        $parsedGallery = preg_split('/[\r\n,]+/', $rawGalleryField) ?: [];
    }
}

$rawSlides = array_values(array_unique(array_filter(array_map(
    static fn($url) => is_string($url) ? trim($url) : '',
    array_merge([$shoe['image_url'] ?? ''], $parsedGallery)
))));

if (empty($rawSlides)) {
    $rawSlides = ['https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1000&q=80'];
}

$gallerySlides = [];
if (count($rawSlides) > 1) {
    foreach ($rawSlides as $idx => $url) {
        $gallerySlides[] = [
            'src'       => $url,
            'label'     => 'Angle ' . ($idx + 1),
            'transform' => 'scale(1) translate3d(0, 0, 0)',
        ];
    }
} else {
    $singleSrc = $rawSlides[0];
    $gallerySlides = [
        [
            'src'       => $singleSrc,
            'label'     => 'Full View',
            'transform' => 'scale(1) translate3d(0, 0, 0)',
        ],
        [
            'src'       => $singleSrc,
            'label'     => 'Upper & Toe Detail',
            'transform' => 'scale(1.24) translate3d(6%, -4%, 0)',
        ],
        [
            'src'       => $singleSrc,
            'label'     => 'Midsole & Heel Profile',
            'transform' => 'scale(1.24) translate3d(-6%, 5%, 0)',
        ],
        [
            'src'       => $singleSrc,
            'label'     => 'Showcase Perspective',
            'transform' => 'scale(1.12) rotate(-4deg)',
        ],
    ];
}
$hasMultipleSlides = count($gallerySlides) > 1;
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-stone-500 mb-8">
        <a href="<?= base_url() ?>" class="hover:text-stone-900">Home</a>
        <span>/</span>
        <a href="<?= base_url('category/' . esc($shoe['category_slug'] ?? 'all')) ?>" class="hover:text-stone-900">
            <?= esc($shoe['category_name'] ?? 'Footwear') ?>
        </a>
        <span>/</span>
        <span class="text-stone-900 font-semibold truncate"><?= esc($shoe['name']) ?></span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">
        <!-- Image Slideshow Display (Auto-playing by default for every shoe) -->
        <div class="space-y-4">
            <div id="galleryStage" class="group bg-white rounded-3xl border border-stone-200 p-8 sm:p-12 flex items-center justify-center min-h-[420px] relative overflow-hidden shadow-xs select-none">
                <?php if (!empty($shoe['is_featured'])): ?>
                    <span class="absolute top-5 left-5 z-10 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-amber-500 text-stone-950 shadow-xs">
                        Featured Release
                    </span>
                <?php endif; ?>

                <?php if ($hasMultipleSlides): ?>
                    <!-- Slideshow Counter & Auto-play Toggle -->
                    <div class="absolute top-5 right-5 z-10 flex items-center gap-1.5">
                        <span id="galleryCounter" class="px-2.5 py-1 rounded-full bg-stone-900/80 text-white text-[11px] font-bold backdrop-blur-xs">
                            1 / <?= count($gallerySlides) ?>
                        </span>
                        <button type="button"
                                id="galleryToggleAuto"
                                aria-label="Pause slideshow"
                                title="Pause or resume automatic slideshow"
                                class="w-8 h-8 rounded-full bg-white/90 hover:bg-white border border-stone-200 text-stone-800 flex items-center justify-center text-xs shadow-xs transition-colors">
                            <i id="galleryAutoIcon" class="fa-solid fa-pause"></i>
                        </button>
                    </div>

                    <!-- Overlay Prev / Next Controls -->
                    <button type="button"
                            id="galleryStagePrev"
                            aria-label="Previous slide"
                            class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white/90 hover:bg-stone-900 text-stone-800 hover:text-white border border-stone-200 flex items-center justify-center shadow-md transition-all opacity-85 sm:opacity-0 sm:group-hover:opacity-100">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <button type="button"
                            id="galleryStageNext"
                            aria-label="Next slide"
                            class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white/90 hover:bg-stone-900 text-stone-800 hover:text-white border border-stone-200 flex items-center justify-center shadow-md transition-all opacity-85 sm:opacity-0 sm:group-hover:opacity-100">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                <?php endif; ?>

                <img id="mainShoeImage"
                     src="<?= esc($gallerySlides[0]['src']) ?>"
                     alt="<?= esc($shoe['name']) ?>"
                     style="transform: <?= esc($gallerySlides[0]['transform']) ?>; transition: opacity 260ms ease, transform 750ms cubic-bezier(0.22, 1, 0.36, 1);"
                     class="max-w-full max-h-[380px] object-contain drop-shadow-xl"
                     onerror="this.src='https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1000&q=80'">

                <?php if ($hasMultipleSlides): ?>
                    <span id="gallerySlideLabel" class="absolute bottom-4 left-4 z-10 px-2.5 py-1 rounded-full bg-stone-100/95 border border-stone-200 text-stone-700 text-[10px] font-bold uppercase tracking-wider">
                        <?= esc($gallerySlides[0]['label']) ?>
                    </span>

                    <!-- Slide Dot Indicators -->
                    <div class="absolute bottom-4 inset-x-0 flex items-center justify-center gap-1.5 z-10 pointer-events-none">
                        <?php foreach ($gallerySlides as $index => $slide): ?>
                            <button type="button"
                                    data-gallery-dot="<?= $index ?>"
                                    aria-label="Go to slide <?= $index + 1 ?>"
                                    class="gallery-dot pointer-events-auto h-2 rounded-full transition-all <?= $index === 0 ? 'w-6 bg-amber-500' : 'w-2 bg-stone-300 hover:bg-stone-400' ?>"></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($hasMultipleSlides): ?>
                <div class="flex items-center justify-between gap-3">
                    <button type="button" id="galleryPrevious" aria-label="Previous product image" class="w-10 h-10 shrink-0 rounded-full border border-stone-300 bg-white text-stone-800 hover:bg-stone-100 transition-colors">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <div class="flex min-w-0 items-center justify-center gap-2 overflow-x-auto py-1" aria-label="Product images">
                        <?php foreach ($gallerySlides as $index => $slide): ?>
                            <button type="button" data-gallery-index="<?= $index ?>" aria-label="Show <?= esc($slide['label']) ?>" title="<?= esc($slide['label']) ?>" class="gallery-thumb h-14 w-14 shrink-0 overflow-hidden rounded-lg border-2 <?= $index === 0 ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-stone-200' ?> bg-white p-1 transition-all">
                                <img src="<?= esc($slide['src']) ?>" alt="" style="transform: <?= esc($slide['transform']) ?>;" class="h-full w-full object-contain">
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" id="galleryNext" aria-label="Next product image" class="w-10 h-10 shrink-0 rounded-full border border-stone-300 bg-white text-stone-800 hover:bg-stone-100 transition-colors">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            <?php endif; ?>

            <!-- Serverless Cloud Storage Metadata Badge -->
            <div class="bg-stone-100 rounded-xl p-3 border border-stone-200 flex items-center justify-between text-xs text-stone-600">
                <span class="flex items-center gap-1.5">
                    <i class="fa-solid fa-cloud text-amber-600"></i>
                    <span>Image Provider: <strong><?= !empty($shoe['cloudinary_public_id']) ? 'Cloudinary CDN (Signed)' : 'Cloud Storage CDN' ?></strong></span>
                </span>
                <span class="font-mono text-[10px] text-stone-500">ID: <?= esc($shoe['id']) ?></span>
            </div>
        </div>

        <!-- Product Information & Purchasing -->
        <div class="space-y-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-amber-600">
                    <?= esc($shoe['category_name'] ?? 'Signature Series') ?>
                </span>
                <h1 class="text-3xl sm:text-4xl font-black text-stone-950 tracking-tight mt-1">
                    <?= esc($shoe['name']) ?>
                </h1>
            </div>

            <!-- Price & Stock -->
            <div class="flex items-baseline gap-4 flex-wrap">
                <span class="text-3xl font-black text-stone-950">
                    KSH <?= number_format($displayPrice, 2) ?>
                </span>
                <?php if (!empty($shoe['sale_price']) && (float)$shoe['sale_price'] < (float)$shoe['price']): ?>
                    <span class="text-lg text-stone-400 line-through">
                        KSH <?= number_format((float)$shoe['price'], 2) ?>
                    </span>
                <?php endif; ?>

                <div class="ml-auto">
                    <?php if (($shoe['stock_quantity'] ?? 0) > 0): ?>
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>In Stock (<?= esc($shoe['stock_quantity']) ?> pairs)</span>
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-700 bg-rose-50 px-2.5 py-1 rounded-full border border-rose-200">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            <span>Out of Stock</span>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Description -->
            <div class="border-t border-stone-200 pt-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-2">Description &amp; Build</h3>
                <p class="text-sm text-stone-600 leading-relaxed">
                    <?= nl2br(esc($shoe['description'])) ?>
                </p>
            </div>

            <!-- Size Selector -->
            <?php
                $sizes = !empty($shoe['sizes_available']) ? explode(',', $shoe['sizes_available']) : ['8', '8.5', '9', '9.5', '10', '10.5', '11', '12'];
                $sizeStock = $sizeStock ?? [];
                $firstAvailableSize = null;
                foreach ($sizes as $size) {
                    $normalizedSize = trim($size);
                    if (!array_key_exists($normalizedSize, $sizeStock) || $sizeStock[$normalizedSize] > 0) {
                        $firstAvailableSize = $normalizedSize;
                        break;
                    }
                }
            ?>
            <div class="border-t border-stone-200 pt-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-700">Select EU Size</span>
                    <a href="https://www.grivetoutdoors.com/pages/shoe-size-chart?srsltid=AU7gw4U9UU6lVDLBa1onkWqQFVwEk9FVsNgtu6PkGaHvesHltZgBuxuS" target="_blank" rel="noopener noreferrer" class="text-xs text-amber-600 font-semibold hover:text-amber-500 hover:underline">
                        View Size Guide
                    </a>
                </div>
                <div class="grid grid-cols-4 sm:grid-cols-6 gap-2">
                    <?php foreach ($sizes as $size): ?>
                        <?php
                            $normalizedSize = trim($size);
                            $isTrackedSize = array_key_exists($normalizedSize, $sizeStock);
                            $sizeQuantity = $isTrackedSize ? (int) $sizeStock[$normalizedSize] : null;
                            $isOutOfStock = $isTrackedSize && $sizeQuantity < 1;
                            $isSelectedSize = $normalizedSize === $firstAvailableSize;
                        ?>
                        <button type="button"
                                data-size="<?= esc($normalizedSize) ?>"
                                <?= $isOutOfStock ? 'disabled aria-disabled="true"' : '' ?>
                                class="size-btn py-2.5 text-xs font-bold rounded-xl border border-stone-300 hover:border-stone-900 text-stone-800 transition-all <?= $isSelectedSize ? 'bg-stone-950 text-white' : 'bg-white' ?> <?= $isOutOfStock ? 'opacity-40 cursor-not-allowed line-through' : '' ?>">
                            <?= esc($normalizedSize) ?>
                            <?php if ($isTrackedSize): ?><span class="block text-[10px] font-medium"><?= $sizeQuantity ?> left</span><?php endif; ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Purchase CTAs -->
            <div class="pt-4 space-y-3">
                <input type="hidden" id="selectedSize" name="selectedSize" value="<?= esc($firstAvailableSize ?? '') ?>">
                <button id="addToBagBtn" type="button" class="w-full py-4 rounded-2xl bg-amber-500 hover:bg-amber-400 text-stone-950 font-black text-sm uppercase tracking-wider transition-all shadow-lg hover:shadow-amber-500/20 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <span>Add to Bag</span>
                </button>
                <div class="grid grid-cols-2 gap-3">
                    <?php if (session()->get('is_logged_in') && session()->get('user_role') !== 'admin'): ?>
                        <button id="saveWishlistBtn" type="button" class="py-3 rounded-xl border border-stone-300 hover:border-stone-900 bg-white text-stone-800 text-xs font-bold transition-all flex items-center justify-center gap-2">
                            <i class="fa-regular fa-heart"></i>
                            <span>Save to Wishlist</span>
                        </button>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="py-3 rounded-xl border border-stone-300 hover:bg-stone-100 text-stone-700 text-xs font-semibold text-center transition-all flex items-center justify-center gap-2">
                            <i class="fa-regular fa-heart"></i>
                            <span>Sign in to Save</span>
                        </a>
                    <?php endif; ?>

                    <?php if (session()->get('is_logged_in') && session()->get('user_role') === 'admin'): ?>
                        <a href="<?= base_url('admin/shoes/edit/' . $shoe['id']) ?>" class="py-3 rounded-xl border border-stone-300 hover:bg-stone-100 text-stone-700 text-xs font-semibold text-center transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>Edit (Admin)</span>
                        </a>
                    <?php else: ?>
                        <div class="py-3"></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Footwear Collection -->
    <?php if (!empty($relatedShoes)): ?>
        <div class="mt-16 border-t border-stone-200 pt-10">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-black text-stone-900 tracking-tight">You Might Also Like</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Explore similar styles in <?= esc($shoe['category_name'] ?? 'Footwear') ?></p>
                </div>
                <a href="<?= base_url('category/' . esc($shoe['category_slug'] ?? '')) ?>" class="text-xs font-bold text-amber-600 hover:text-amber-500">
                    View More &rarr;
                </a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6">
                <?php foreach ($relatedShoes as $rel): ?>
                    <a href="<?= base_url('product/' . ($rel['slug'] ?: $rel['id'])) ?>" class="group block bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-amber-500/50 hover:shadow-md transition-all">
                        <div class="aspect-square bg-stone-100 p-4 flex items-center justify-center relative overflow-hidden">
                            <img src="<?= esc($rel['image_url']) ?>" alt="<?= esc($rel['name']) ?>" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                            <?php if (!empty($rel['sale_price'])): ?>
                                <span class="absolute top-2 left-2 px-2 py-0.5 text-[10px] font-black bg-rose-600 text-white rounded-md uppercase">Sale</span>
                            <?php endif; ?>
                        </div>
                        <div class="p-3">
                            <h3 class="text-xs font-bold text-stone-900 truncate group-hover:text-amber-600 transition-colors"><?= esc($rel['name']) ?></h3>
                            <div class="mt-1 flex items-center gap-2">
                                <span class="text-xs font-black text-stone-900">KSH <?= number_format(!empty($rel['sale_price']) ? (float)$rel['sale_price'] : (float)$rel['price'], 2) ?></span>
                                <?php if (!empty($rel['sale_price'])): ?>
                                    <span class="text-[10px] text-stone-400 line-through">KSH <?= number_format((float)$rel['price'], 2) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const gallerySlides = <?= json_encode($gallerySlides, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const galleryStage = document.getElementById('galleryStage');
    const mainImage = document.getElementById('mainShoeImage');
    const gallerySlideLabel = document.getElementById('gallerySlideLabel');
    const galleryThumbs = document.querySelectorAll('.gallery-thumb');
    const galleryDots = document.querySelectorAll('.gallery-dot');
    const galleryCounter = document.getElementById('galleryCounter');
    const galleryToggleAuto = document.getElementById('galleryToggleAuto');
    const galleryAutoIcon = document.getElementById('galleryAutoIcon');

    let activeGalleryIndex = 0;
    let isAutoPlaying = gallerySlides.length > 1;
    let isHovered = false;
    let slideTimer = null;

    const showGallerySlide = (index, animate = true) => {
        if (!gallerySlides.length) return;
        activeGalleryIndex = (index + gallerySlides.length) % gallerySlides.length;
        const slide = gallerySlides[activeGalleryIndex] || {};
        const nextSrc = slide.src || '';
        const nextTransform = slide.transform || 'scale(1) translate3d(0, 0, 0)';
        const nextLabel = slide.label || ('Angle ' + (activeGalleryIndex + 1));

        if (mainImage) {
            const switchingSrc = mainImage.getAttribute('src') !== nextSrc && mainImage.src !== nextSrc;
            if (animate && switchingSrc) {
                mainImage.style.opacity = '0.35';
                setTimeout(() => {
                    mainImage.src = nextSrc;
                    mainImage.style.transform = nextTransform;
                    mainImage.style.opacity = '1';
                }, 130);
            } else {
                if (nextSrc) mainImage.src = nextSrc;
                mainImage.style.transform = nextTransform;
            }
        }

        if (galleryCounter) {
            galleryCounter.textContent = (activeGalleryIndex + 1) + ' / ' + gallerySlides.length;
        }
        if (gallerySlideLabel) {
            gallerySlideLabel.textContent = nextLabel;
        }

        galleryThumbs.forEach((thumb, thumbIndex) => {
            const active = thumbIndex === activeGalleryIndex;
            thumb.classList.toggle('border-amber-500', active);
            thumb.classList.toggle('ring-2', active);
            thumb.classList.toggle('ring-amber-500/20', active);
            thumb.classList.toggle('border-stone-200', !active);
        });

        galleryDots.forEach((dot, dotIndex) => {
            const active = dotIndex === activeGalleryIndex;
            dot.classList.toggle('w-6', active);
            dot.classList.toggle('bg-amber-500', active);
            dot.classList.toggle('w-2', !active);
            dot.classList.toggle('bg-stone-300', !active);
        });
    };

    const stopSlideshowTimer = () => {
        if (slideTimer) {
            clearInterval(slideTimer);
            slideTimer = null;
        }
    };

    const startSlideshowTimer = () => {
        stopSlideshowTimer();
        if (gallerySlides.length > 1 && isAutoPlaying && !isHovered) {
            slideTimer = setInterval(() => {
                showGallerySlide(activeGalleryIndex + 1, true);
            }, 3000);
        }
    };

    const navigateManual = (targetIndex) => {
        showGallerySlide(targetIndex, true);
        startSlideshowTimer();
    };

    if (gallerySlides.length > 1) {
        document.getElementById('galleryPrevious')?.addEventListener('click', () => navigateManual(activeGalleryIndex - 1));
        document.getElementById('galleryNext')?.addEventListener('click', () => navigateManual(activeGalleryIndex + 1));
        document.getElementById('galleryStagePrev')?.addEventListener('click', () => navigateManual(activeGalleryIndex - 1));
        document.getElementById('galleryStageNext')?.addEventListener('click', () => navigateManual(activeGalleryIndex + 1));

        galleryThumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => navigateManual(Number(thumb.dataset.galleryIndex)));
        });

        galleryDots.forEach((dot) => {
            dot.addEventListener('click', () => navigateManual(Number(dot.dataset.galleryDot)));
        });

        galleryToggleAuto?.addEventListener('click', () => {
            isAutoPlaying = !isAutoPlaying;
            if (galleryAutoIcon) {
                galleryAutoIcon.className = isAutoPlaying ? 'fa-solid fa-pause' : 'fa-solid fa-play';
            }
            galleryToggleAuto.setAttribute('aria-label', isAutoPlaying ? 'Pause slideshow' : 'Play slideshow');
            if (isAutoPlaying) {
                startSlideshowTimer();
            } else {
                stopSlideshowTimer();
            }
        });

        // Pause temporarily while hovering with a desktop pointer
        galleryStage?.addEventListener('mouseenter', () => {
            isHovered = true;
            stopSlideshowTimer();
        });
        galleryStage?.addEventListener('mouseleave', () => {
            isHovered = false;
            startSlideshowTimer();
        });

        // Touch swipe support on mobile
        let touchStartX = 0;
        galleryStage?.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0]?.clientX || 0;
        }, { passive: true });
        galleryStage?.addEventListener('touchend', (e) => {
            const touchEndX = e.changedTouches[0]?.clientX || 0;
            const deltaX = touchEndX - touchStartX;
            if (Math.abs(deltaX) > 40) {
                navigateManual(deltaX < 0 ? activeGalleryIndex + 1 : activeGalleryIndex - 1);
            }
        }, { passive: true });

        // Start slideshow automatically by default
        startSlideshowTimer();
    }

    const sizeButtons = document.querySelectorAll('.size-btn');
    const selectedInput = document.getElementById('selectedSize');
    const addBtn = document.getElementById('addToBagBtn');

    sizeButtons.forEach((btn) => {
        if (btn.disabled) return;
        btn.addEventListener('click', () => {
            sizeButtons.forEach((b) => b.classList.remove('bg-stone-950', 'text-white'));
            btn.classList.add('bg-stone-950', 'text-white');
            const sz = btn.getAttribute('data-size');
            if (selectedInput) selectedInput.value = sz;
        });
    });

    if (addBtn) {
        addBtn.addEventListener('click', () => {
            const size = selectedInput ? selectedInput.value : '';
            if (!size) {
                alert('Please select a size before adding to bag.');
                return;
            }

            const shoe = {
                id: <?= (int) $shoe['id'] ?>,
                name: <?= json_encode($shoe['name'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
                price: <?= $displayPrice ?>,
                image_url: (gallerySlides[activeGalleryIndex] && gallerySlides[activeGalleryIndex].src) || <?= json_encode($shoe['image_url'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
                size: size,
                qty: 1,
            };

            let cart = [];
            try {
                const storedCart = JSON.parse(localStorage.getItem('cart') || '[]');
                if (Array.isArray(storedCart)) cart = storedCart;
            } catch (error) {
                localStorage.removeItem('cart');
            }

            const idx = cart.findIndex((i) => i.id === shoe.id && i.size === shoe.size);
            if (idx > -1) {
                cart[idx].qty += 1;
                cart[idx].image_url = shoe.image_url;
            } else {
                cart.push(shoe);
            }
            localStorage.setItem('cart', JSON.stringify(cart));
            window.location.href = <?= json_encode(base_url('cart')) ?>;
        });
    }
});
</script>
<?php $this->endSection() ?>
