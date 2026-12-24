import React from 'react';
import { X } from 'lucide-react';
import { SEASONAL_THEMES, SeasonalThemeId } from '../utils/seasonalTheme';

interface SeasonalBannerProps {
  season: SeasonalThemeId;
  onDismiss: () => void;
}

export const SeasonalBanner: React.FC<SeasonalBannerProps> = ({ season, onDismiss }) => {
  if (season === 'default') return null;

  const config = SEASONAL_THEMES[season];
  const isChristmas = season === 'christmas';

  return (
    <div
      role="region"
      aria-label={config.label}
      className={`relative z-50 h-9 px-4 text-xs flex items-center justify-center border-b ${
        isChristmas
          ? 'bg-[#0b2b20] text-[#f8f5ef] border-[#d4a843]/35'
          : 'bg-[#0a1022] text-[#f1f5f9] border-[#e5c158]/35'
      }`}
    >
      <div className="max-w-7xl w-full flex items-center justify-center gap-2 pr-7 min-w-0">
        {isChristmas ? (
          <svg
            width="14"
            height="14"
            viewBox="0 0 24 24"
            fill="none"
            aria-hidden="true"
            className="shrink-0 text-[#d4a843]"
          >
            <path
              d="M12 2v20M2 12h20M4.93 4.93l14.14 14.14M19.07 4.93L4.93 19.07"
              stroke="currentColor"
              strokeWidth="1.8"
              strokeLinecap="round"
            />
          </svg>
        ) : (
          <svg
            width="14"
            height="14"
            viewBox="0 0 24 24"
            fill="currentColor"
            aria-hidden="true"
            className="shrink-0 text-[#e5c158]"
          >
            <path d="M12 1.5l2.2 7.3L21.5 11l-7.3 2.2L12 20.5l-2.2-7.3L2.5 11l7.3-2.2L12 1.5z" />
          </svg>
        )}
        <p className="truncate whitespace-nowrap tracking-wide">
          <span className="font-semibold">{config.bannerText}</span>
          <span className="hidden sm:inline opacity-60 mx-2" aria-hidden="true">
            ·
          </span>
          <span className="hidden sm:inline opacity-80">{config.bannerSubtext}</span>
        </p>
      </div>

      <button
        type="button"
        onClick={onDismiss}
        aria-label="Dismiss seasonal banner"
        className="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 w-6 h-6 rounded-md flex items-center justify-center opacity-75 hover:opacity-100 hover:bg-white/10 transition-colors focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-white"
      >
        <X className="w-3.5 h-3.5" />
      </button>
    </div>
  );
};
