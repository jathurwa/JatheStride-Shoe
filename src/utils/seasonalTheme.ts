export type SeasonalThemeId = 'christmas' | 'newyear' | 'default';

export interface SeasonalThemeConfig {
  id: SeasonalThemeId;
  label: string;
  bannerText: string;
  bannerSubtext: string;
  heroLabel: string;
  heroGreeting: string;
  heroAccentWord: string;
}

const VALID_SEASONS: SeasonalThemeId[] = ['christmas', 'newyear', 'default'];

/**
 * Resolves the active seasonal theme from the current date:
 * - Dec 1 – Dec 31, 2026: 'christmas'
 * - Jan 1 – Jan 6, 2027:  'newyear'
 * - Jan 7, 2027 onward:   'default' (normal storefront)
 *
 * Also supports an optional `?season=christmas|newyear|default` query param
 * for testing/previewing transitions without affecting normal visitors.
 */
export function resolveSeasonalTheme(now: Date = new Date()): SeasonalThemeId {
  if (typeof window !== 'undefined') {
    const param = new URLSearchParams(window.location.search).get('season');
    if (param && VALID_SEASONS.includes(param as SeasonalThemeId)) {
      return param as SeasonalThemeId;
    }
  }

  const y = now.getFullYear();
  const m = now.getMonth() + 1; // 1–12
  const d = now.getDate(); // 1–31
  const ymd = y * 10000 + m * 100 + d;

  if (ymd >= 20261201 && ymd <= 20261231) {
    return 'christmas';
  }
  if (ymd >= 20270101 && ymd <= 20270106) {
    return 'newyear';
  }
  return 'default';
}

export const SEASONAL_THEMES: Record<Exclude<SeasonalThemeId, 'default'>, SeasonalThemeConfig> = {
  christmas: {
    id: 'christmas',
    label: 'Christmas Edition',
    bannerText: 'Merry Christmas from ApexStride',
    bannerSubtext: 'Holiday edition through Dec 31',
    heroLabel: 'Merry Christmas',
    heroGreeting: 'Season’s greetings & holiday offers across every pair.',
    heroAccentWord: 'Christmas',
  },
  newyear: {
    id: 'newyear',
    label: 'New Year 2027',
    bannerText: 'Happy New Year 2027 from ApexStride',
    bannerSubtext: 'Celebrating through Jan 6',
    heroLabel: 'Happy New Year 2027',
    heroGreeting: 'Step boldly into 2027 with fresh drops & everyday essentials.',
    heroAccentWord: '2027',
  },
};
