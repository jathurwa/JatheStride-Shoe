import React, { useMemo } from 'react';
import { SeasonalThemeId } from '../utils/seasonalTheme';

interface SeasonalEffectsProps {
  season: SeasonalThemeId;
}

interface ParticleSpec {
  left: string;
  size: number;
  duration: string;
  delay: string;
  drift: string;
  opacity: number;
  color?: string;
}

export const SeasonalEffects: React.FC<SeasonalEffectsProps> = ({ season }) => {
  const particles = useMemo<ParticleSpec[]>(() => {
    if (season === 'default') return [];
    const count = season === 'christmas' ? 22 : 18;
    const nyColors = ['#e5c158', '#f8fafc', '#d4a843', '#cbd5e1'];

    return Array.from({ length: count }, (_, idx) => {
      // Deterministic spread so particles never bunch up or jitter across renders
      const seed = (idx * 37 + 13) % 97;
      const leftPct = ((idx * 100) / count + (seed % 5) - 2).toFixed(1);
      const size = season === 'christmas' ? 3 + (idx % 4) : 4 + (idx % 4);
      const duration = (9 + (idx % 6) * 2.1).toFixed(1);
      const delay = (-(idx * 1.35) % 12).toFixed(2);
      const drift = `${idx % 2 === 0 ? '' : '-'}${14 + (seed % 26)}px`;
      const opacity = season === 'christmas' ? 0.35 + (idx % 3) * 0.12 : 0.4 + (idx % 3) * 0.14;

      return {
        left: `${Math.max(1, Math.min(98, Number(leftPct)))}%`,
        size,
        duration: `${duration}s`,
        delay: `${delay}s`,
        drift,
        opacity,
        color: season === 'newyear' ? nyColors[idx % nyColors.length] : '#ffffff',
      };
    });
  }, [season]);

  if (season === 'default') return null;

  return (
    <div
      aria-hidden="true"
      className="seasonal-effects-layer pointer-events-none fixed inset-0 z-30 overflow-hidden"
    >
      {particles.map((p, idx) => (
        <span
          key={`${season}-${idx}`}
          className={season === 'christmas' ? 'seasonal-snowflake' : 'seasonal-confetti'}
          style={
            {
              left: p.left,
              width: `${p.size}px`,
              height: season === 'newyear' ? `${Math.max(2, Math.round(p.size * 0.55))}px` : `${p.size}px`,
              opacity: p.opacity,
              backgroundColor: p.color,
              animationDuration: p.duration,
              animationDelay: p.delay,
              '--drift': p.drift,
            } as React.CSSProperties
          }
        />
      ))}
    </div>
  );
};
