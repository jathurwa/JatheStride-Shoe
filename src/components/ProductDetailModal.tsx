import React, { useState, useEffect, useMemo } from 'react';
import { 
  X, 
  ShoppingBag, 
  Heart, 
  Cloud, 
  Check, 
  Sparkles, 
  Edit3,
  MessageCircle,
  ChevronLeft,
  ChevronRight,
  Pause,
  Play
} from 'lucide-react';
import { Shoe } from '../types';
import { 
  DEFAULT_WHATSAPP_NUMBER, 
  DEFAULT_COUNTRY_CODE, 
  formatWhatsAppPhone, 
  generateSingleShoeWhatsAppMessage, 
  getWhatsAppApiUrl 
} from '../utils/whatsapp';

interface ProductDetailModalProps {
  shoe: Shoe | null;
  onClose: () => void;
  onAddToCart: (shoe: Shoe, size: string) => void;
  onEditInAdmin: (shoe: Shoe) => void;
}

export const ProductDetailModal: React.FC<ProductDetailModalProps> = ({
  shoe,
  onClose,
  onAddToCart,
  onEditInAdmin,
}) => {
  const sizes = shoe?.sizes_available
    ? shoe.sizes_available.split(',').map((s) => s.trim())
    : ['8', '8.5', '9', '9.5', '10', '10.5', '11', '12'];

  const slides = useMemo(() => {
    if (!shoe) return [];
    const rawList = Array.from(new Set([shoe.image_url, ...(shoe.gallery_images || [])].filter(Boolean)));
    if (rawList.length > 1) {
      return rawList.map((src, idx) => ({
        src,
        label: `Angle ${idx + 1}`,
        transform: 'scale(1) translate3d(0, 0, 0)',
      }));
    }
    const singleSrc = rawList[0] || shoe.image_url;
    return [
      { src: singleSrc, label: 'Full View', transform: 'scale(1) translate3d(0, 0, 0)' },
      { src: singleSrc, label: 'Upper & Toe Detail', transform: 'scale(1.24) translate3d(6%, -4%, 0)' },
      { src: singleSrc, label: 'Midsole & Heel Profile', transform: 'scale(1.24) translate3d(-6%, 5%, 0)' },
      { src: singleSrc, label: 'Showcase Perspective', transform: 'scale(1.12) rotate(-4deg)' },
    ];
  }, [shoe]);

  const [selectedSize, setSelectedSize] = useState<string>(sizes[0] || '9');
  const [isAdded, setIsAdded] = useState(false);
  const [isWishlisted, setIsWishlisted] = useState(false);
  const [activeSlide, setActiveSlide] = useState(0);
  const [isAutoPlaying, setIsAutoPlaying] = useState(true);
  const [isHovered, setIsHovered] = useState(false);

  useEffect(() => {
    setActiveSlide(0);
    setIsAutoPlaying(true);
    setSelectedSize(sizes[0] || '9');
  }, [shoe?.id]);

  useEffect(() => {
    if (!shoe || slides.length <= 1 || !isAutoPlaying || isHovered) return;
    const timer = window.setInterval(() => {
      setActiveSlide((prev) => (prev + 1) % slides.length);
    }, 3000);
    return () => window.clearInterval(timer);
  }, [shoe, slides.length, isAutoPlaying, isHovered]);

  if (!shoe) return null;

  const activeSlideObj = slides[activeSlide] || slides[0];
  const currentImageUrl = activeSlideObj?.src || shoe.image_url;

  const handleAdd = () => {
    onAddToCart(shoe, selectedSize);
    setIsAdded(true);
    setTimeout(() => setIsAdded(false), 2000);
  };

  return (
    <div className="fixed inset-0 z-50 overflow-y-auto bg-stone-950/70 backdrop-blur-xs flex items-center justify-center p-4" onClick={onClose}>
      <div 
        className="relative w-full max-w-4xl bg-white rounded-3xl border border-stone-200 shadow-2xl overflow-hidden animate-in fade-in zoom-in-95 duration-200"
        onClick={(e) => e.stopPropagation()}
      >
        {/* Close Button */}
        <button
          onClick={onClose}
          className="absolute top-4 right-4 z-20 w-10 h-10 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-700 flex items-center justify-center transition-colors"
          aria-label="Close"
        >
          <X className="w-5 h-5" />
        </button>

        <div className="grid grid-cols-1 md:grid-cols-2">
          {/* Left Column: Auto-Playing Image Slideshow Stage */}
          <div className="bg-stone-100 p-6 sm:p-10 flex flex-col items-center justify-center relative border-b md:border-b-0 md:border-r border-stone-200">
            <div
              className="group relative w-full bg-white rounded-2xl border border-stone-200 p-6 flex items-center justify-center h-72 sm:h-80 overflow-hidden shadow-2xs"
              onMouseEnter={() => setIsHovered(true)}
              onMouseLeave={() => setIsHovered(false)}
            >
              {shoe.is_featured === 1 && (
                <span className="absolute top-3 left-3 z-10 px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-amber-500 text-stone-950 flex items-center gap-1 shadow-xs">
                  <Sparkles className="w-3 h-3" />
                  <span>Featured</span>
                </span>
              )}

              {slides.length > 1 && (
                <>
                  <div className="absolute top-3 right-3 z-10 flex items-center gap-1.5">
                    <span className="px-2 py-0.5 rounded-full bg-stone-900/80 text-white text-[10px] font-bold">
                      {activeSlide + 1} / {slides.length}
                    </span>
                    <button
                      type="button"
                      onClick={() => setIsAutoPlaying((prev) => !prev)}
                      aria-label={isAutoPlaying ? 'Pause slideshow' : 'Play slideshow'}
                      className="w-7 h-7 rounded-full bg-white/90 hover:bg-white border border-stone-200 text-stone-800 flex items-center justify-center shadow-xs"
                    >
                      {isAutoPlaying ? <Pause className="w-3 h-3" /> : <Play className="w-3 h-3" />}
                    </button>
                  </div>

                  <button
                    type="button"
                    onClick={() => setActiveSlide((prev) => (prev - 1 + slides.length) % slides.length)}
                    aria-label="Previous image"
                    className="absolute left-2.5 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white/90 hover:bg-stone-900 text-stone-800 hover:text-white border border-stone-200 flex items-center justify-center shadow-sm opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-all"
                  >
                    <ChevronLeft className="w-4 h-4" />
                  </button>
                  <button
                    type="button"
                    onClick={() => setActiveSlide((prev) => (prev + 1) % slides.length)}
                    aria-label="Next image"
                    className="absolute right-2.5 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white/90 hover:bg-stone-900 text-stone-800 hover:text-white border border-stone-200 flex items-center justify-center shadow-sm opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-all"
                  >
                    <ChevronRight className="w-4 h-4" />
                  </button>
                </>
              )}

              <img
                src={currentImageUrl}
                alt={shoe.name}
                style={{ transform: activeSlideObj?.transform }}
                className="max-h-full max-w-full object-contain drop-shadow-xl transition-all duration-700"
                onError={(e) => {
                  (e.target as HTMLImageElement).src =
                    'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80';
                }}
              />

              {slides.length > 1 && (
                <>
                  <span className="absolute bottom-2.5 left-3 z-10 px-2 py-0.5 rounded-full bg-stone-100/95 border border-stone-200 text-stone-700 text-[10px] font-bold">
                    {activeSlideObj?.label}
                  </span>
                  <div className="absolute bottom-3 inset-x-0 flex items-center justify-center gap-1.5 z-10 pointer-events-none">
                    {slides.map((_, idx) => (
                      <button
                        key={idx}
                        type="button"
                        onClick={() => setActiveSlide(idx)}
                        aria-label={`Slide ${idx + 1}`}
                        className={`pointer-events-auto h-1.5 rounded-full transition-all ${
                          idx === activeSlide ? 'w-5 bg-amber-500' : 'w-1.5 bg-stone-300 hover:bg-stone-400'
                        }`}
                      />
                    ))}
                  </div>
                </>
              )}
            </div>

            {slides.length > 1 && (
              <div className="mt-3 flex items-center justify-center gap-2 w-full overflow-x-auto py-1">
                {slides.map((slide, idx) => (
                  <button
                    key={slide.src + slide.label + idx}
                    type="button"
                    title={slide.label}
                    onClick={() => setActiveSlide(idx)}
                    className={`h-12 w-12 shrink-0 overflow-hidden rounded-lg border-2 bg-white p-1 transition-all ${
                      idx === activeSlide ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-stone-200 hover:border-stone-300'
                    }`}
                  >
                    <img src={slide.src} alt="" style={{ transform: slide.transform }} className="h-full w-full object-contain" />
                  </button>
                ))}
              </div>
            )}

            {/* Cloudinary CDN Indicator */}
            <div className="mt-4 w-full bg-white/80 backdrop-blur-xs border border-stone-200 rounded-xl px-3 py-2 text-[11px] text-stone-600 flex items-center justify-between">
              <span className="flex items-center gap-1.5 font-medium">
                <Cloud className="w-3.5 h-3.5 text-amber-600" />
                <span>CDN: {shoe.cloudinary_public_id ? 'Cloudinary (Signed Direct)' : 'Cloud Storage CDN'}</span>
              </span>
              <span className="font-mono text-[10px] text-stone-400">ID #{shoe.id}</span>
            </div>
          </div>

          {/* Right Column: Info & Actions */}
          <div className="p-6 sm:p-8 flex flex-col justify-between space-y-6">
            <div>
              {/* Category & Badge */}
              <div className="flex items-center justify-between">
                <span className="text-xs font-bold uppercase tracking-widest text-amber-600">
                  {shoe.category_name || 'Footwear'}
                </span>
                {shoe.stock_quantity <= 5 ? (
                  <span className="text-[11px] font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full border border-rose-200">
                    Low Stock: {shoe.stock_quantity} left
                  </span>
                ) : (
                  <span className="text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                    In Stock ({shoe.stock_quantity} pairs)
                  </span>
                )}
              </div>

              {/* Title */}
              <h2 className="text-2xl sm:text-3xl font-black text-stone-900 tracking-tight mt-1">
                {shoe.name}
              </h2>

              {/* Price Display */}
              <div className="flex items-baseline gap-3 mt-3">
                <span className="text-2xl font-black text-stone-950">
                  ${shoe.price.toFixed(2)}
                </span>
                {shoe.sale_price && (
                  <span className="text-sm font-semibold text-stone-400 line-through">
                    ${shoe.sale_price.toFixed(2)}
                  </span>
                )}
                {shoe.sale_price && (
                  <span className="text-xs font-extrabold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">
                    Save ${(shoe.price - shoe.sale_price).toFixed(2)}
                  </span>
                )}
              </div>

              {/* Description */}
              <div className="mt-4 pt-4 border-t border-stone-100">
                <h4 className="text-xs font-bold uppercase tracking-wider text-stone-400 mb-1.5">
                  Specification & Details
                </h4>
                <p className="text-xs text-stone-600 leading-relaxed">
                  {shoe.description}
                </p>
              </div>

              {/* Size Selector */}
              <div className="mt-5 pt-4 border-t border-stone-100">
                <div className="flex items-center justify-between mb-2">
                  <span className="text-xs font-bold uppercase tracking-wider text-stone-800">
                    Select US Size:
                  </span>
                  <span className="text-[11px] text-stone-500 font-medium">Standard Fit</span>
                </div>
                <div className="grid grid-cols-4 sm:grid-cols-6 gap-2">
                  {sizes.map((sz) => (
                    <button
                      key={sz}
                      type="button"
                      onClick={() => setSelectedSize(sz)}
                      className={`py-2 text-xs font-bold rounded-xl border transition-all ${
                        selectedSize === sz
                          ? 'bg-stone-950 text-white border-stone-950 shadow-xs'
                          : 'bg-stone-50 hover:bg-stone-100 text-stone-800 border-stone-200'
                      }`}
                    >
                      {sz}
                    </button>
                  ))}
                </div>
              </div>
            </div>

            {/* CTAs */}
            <div className="space-y-2.5 pt-2">
              <button
                onClick={handleAdd}
                disabled={shoe.stock_quantity === 0}
                className={`w-full py-3.5 rounded-2xl font-black text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 shadow-md ${
                  shoe.stock_quantity === 0
                    ? 'bg-stone-200 text-stone-400 cursor-not-allowed'
                    : isAdded
                    ? 'bg-emerald-600 text-white'
                    : 'bg-amber-500 hover:bg-amber-400 text-stone-950 hover:shadow-amber-500/20'
                }`}
              >
                {isAdded ? (
                  <>
                    <Check className="w-4 h-4" />
                    <span>Added to Bag!</span>
                  </>
                ) : (
                  <>
                    <ShoppingBag className="w-4 h-4" />
                    <span>Add to Bag - ${shoe.price.toFixed(2)}</span>
                  </>
                )}
              </button>

              {/* Direct WhatsApp Order Button */}
              {(() => {
                const formattedPhone = formatWhatsAppPhone(DEFAULT_WHATSAPP_NUMBER, DEFAULT_COUNTRY_CODE);
                const msg = generateSingleShoeWhatsAppMessage(shoe, selectedSize);
                const waUrl = getWhatsAppApiUrl(formattedPhone, msg);
                return (
                  <a
                    href={waUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="w-full py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-sm transition-all"
                  >
                    <MessageCircle className="w-4 h-4" />
                    <span>Order via WhatsApp ({DEFAULT_WHATSAPP_NUMBER})</span>
                  </a>
                );
              })()}

              <div className="grid grid-cols-2 gap-2">
                <button
                  type="button"
                  onClick={() => setIsWishlisted(!isWishlisted)}
                  className={`py-2.5 rounded-xl border text-xs font-bold flex items-center justify-center gap-1.5 transition-colors ${
                    isWishlisted
                      ? 'border-rose-300 bg-rose-50 text-rose-600'
                      : 'border-stone-200 hover:bg-stone-50 text-stone-700'
                  }`}
                >
                  <Heart
                    className={`w-3.5 h-3.5 ${
                      isWishlisted ? 'fill-rose-500 text-rose-500' : ''
                    }`}
                  />
                  <span>{isWishlisted ? 'Saved' : 'Wishlist'}</span>
                </button>

                <button
                  type="button"
                  onClick={() => {
                    onClose();
                    onEditInAdmin(shoe);
                  }}
                  className="py-2.5 rounded-xl border border-stone-200 hover:bg-stone-50 text-stone-700 text-xs font-bold flex items-center justify-center gap-1.5 transition-colors"
                >
                  <Edit3 className="w-3.5 h-3.5 text-amber-600" />
                  <span>Edit in Admin</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};
